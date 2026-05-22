<?php

namespace App\Services;

use App\Models\Penghuni;
use App\Models\Tagihan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BillingService
{
    /**
     * ──────────────────────────────────────────────────────────────────────────
     * CORE ENGINE: Generate monthly bills for ALL active tenants.
     *
     * Called by the scheduler daily via: php artisan billing:generate
     *
     * Logic:
     *  1. Load all active tenants with their last bill
     *  2. Calculate next billing date from tanggal_masuk cycle
     *  3. If today >= next billing date → create new Tagihan in a transaction
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function generateMonthlyBills(): array
    {
        $stats = ['generated' => 0, 'skipped' => 0, 'errors' => 0];

        $tenants = Penghuni::aktif()
            ->with(['kamar.kos', 'tagihan' => fn ($q) => $q->orderByDesc('bulan')])
            ->get();

        foreach ($tenants as $penghuni) {
            try {
                $this->generateForPenghuni($penghuni, $stats);
            } catch (\Throwable $e) {
                $stats['errors']++;
                Log::error("BillingService Error — Penghuni #{$penghuni->id}: {$e->getMessage()}");
            }
        }

        return $stats;
    }

    /**
     * Generate a single bill for one tenant if their cycle is due.
     */
    private function generateForPenghuni(Penghuni $penghuni, array &$stats): void
    {
        $tanggalMasuk   = Carbon::parse($penghuni->tanggal_masuk);
        $hargaKamar     = $penghuni->kamar->harga;
        $latestTagihan  = $penghuni->tagihan->first(); // already ordered by desc bulan

        // Determine what the NEXT billing month should be
        if ($latestTagihan) {
            $nextBulan = Carbon::parse($latestTagihan->bulan)->addMonthsNoOverflow(1);
        } else {
            // First ever bill: start from tanggal_masuk month
            $nextBulan = $tanggalMasuk->copy()->startOfMonth();
        }

        // Only generate if we've reached the next cycle date
        // Use the same day-of-month as tanggal_masuk for the trigger
        $triggerDate = $nextBulan->copy()->setDay(
            min($tanggalMasuk->day, $nextBulan->daysInMonth)
        );

        if (Carbon::today()->lt($triggerDate)) {
            $stats['skipped']++;
            return;
        }

        // Check for duplicate (idempotent safety)
        $alreadyExists = Tagihan::withTrashed()
            ->where('penghuni_id', $penghuni->id)
            ->whereDate('bulan', $nextBulan->startOfMonth())
            ->exists();

        if ($alreadyExists) {
            $stats['skipped']++;
            return;
        }

        // ── Create the Tagihan inside a transaction ────────────────────────
        DB::transaction(function () use ($penghuni, $nextBulan, $tanggalMasuk, $hargaKamar, &$stats) {
            $jatuhTempo = $nextBulan->copy()->setDay(
                min($tanggalMasuk->day, $nextBulan->daysInMonth)
            )->addDays(7); // 7-day grace period after billing date

            Tagihan::create([
                'penghuni_id' => $penghuni->id,
                'bulan'       => $nextBulan->startOfMonth()->toDateString(),
                'nominal'     => $hargaKamar,
                'jatuh_tempo' => $jatuhTempo->toDateString(),
                'status'      => 'belum_bayar',
            ]);

            $stats['generated']++;
        });
    }

    /**
     * ──────────────────────────────────────────────────────────────────────────
     * AUTO-STATUS: Mark overdue bills as 'telat'.
     *
     * Run daily by the scheduler after generateMonthlyBills().
     * Updates all unpaid bills whose jatuh_tempo < today → status = 'telat'
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function updateOverdueStatus(): int
    {
        return DB::transaction(function () {
            return Tagihan::where('status', 'belum_bayar')
                ->whereDate('jatuh_tempo', '<', Carbon::today())
                ->update(['status' => 'telat']);
        });
    }

    /**
     * ──────────────────────────────────────────────────────────────────────────
     * CHECKIN ENGINE: Create the very first bill when a tenant moves in.
     * Called inside PenghuniService::checkIn() — wrapped in its own transaction.
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function createFirstBill(Penghuni $penghuni): Tagihan
    {
        $tanggalMasuk = Carbon::parse($penghuni->tanggal_masuk);
        $bulan        = $tanggalMasuk->copy()->startOfMonth();
        $jatuhTempo   = $tanggalMasuk->copy()->addDays(7);

        return Tagihan::create([
            'penghuni_id' => $penghuni->id,
            'bulan'       => $bulan->toDateString(),
            'nominal'     => $penghuni->kamar->harga,
            'jatuh_tempo' => $jatuhTempo->toDateString(),
            'status'      => 'belum_bayar',
        ]);
    }

    /**
     * ──────────────────────────────────────────────────────────────────────────
     * PAYMENT ENGINE: Record a payment and update bill status atomically.
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function recordPayment(Tagihan $tagihan, array $data): \App\Models\Pembayaran
    {
        return DB::transaction(function () use ($tagihan, $data) {
            $pembayaran = $tagihan->pembayaran()->create([
                'tanggal_bayar'     => $data['tanggal_bayar'] ?? now()->toDateString(),
                'nominal'           => $data['nominal'],
                'metode_pembayaran' => $data['metode_pembayaran'] ?? 'tunai',
                'bukti_transfer'    => $data['bukti_transfer'] ?? null,
                'catatan'           => $data['catatan'] ?? null,
            ]);

            // Recalculate remaining balance
            $totalBayar = $tagihan->pembayaran()->sum('nominal');

            if ($totalBayar >= $tagihan->nominal) {
                $tagihan->update(['status' => 'lunas']);
            }

            return $pembayaran;
        });
    }

    /**
     * Monthly billing summary for a specific owner's kos portfolio.
     * Returns array keyed by 'YYYY-MM' => total collected.
     */
    public function getMonthlySummaryForOwner(int $ownerId, int $months = 12): array
    {
        return \App\Models\Pembayaran::query()
            ->join('tagihan', 'pembayaran.tagihan_id', '=', 'tagihan.id')
            ->join('penghuni', 'tagihan.penghuni_id', '=', 'penghuni.id')
            ->join('kamar', 'penghuni.kamar_id', '=', 'kamar.id')
            ->join('kos', 'kamar.kos_id', '=', 'kos.id')
            ->where('kos.owner_id', $ownerId)
            ->where('pembayaran.tanggal_bayar', '>=', now()->subMonths($months - 1)->startOfMonth())
            ->selectRaw("DATE_FORMAT(pembayaran.tanggal_bayar, '%Y-%m') as bulan, SUM(pembayaran.nominal) as total")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();
    }
}

<?php

namespace App\Services;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * ──────────────────────────────────────────────────────────────────────────
     * OWNER DASHBOARD STATS
     * Returns KPI cards + chart data for a specific owner.
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function getOwnerStats(int $ownerId): array
    {
        $kosIds   = Kos::where('owner_id', $ownerId)->pluck('id');
        $kamarIds = Kamar::whereIn('kos_id', $kosIds)->pluck('id');

        $totalKamar         = $kamarIds->count();
        $kamarKosong        = Kamar::whereIn('id', $kamarIds)->where('status', 'kosong')->count();
        $kamarTerisi        = Kamar::whereIn('id', $kamarIds)->where('status', 'terisi')->count();
        $kamarMaintenance   = Kamar::whereIn('id', $kamarIds)->where('status', 'maintenance')->count();

        $penghuniAktif      = Penghuni::whereIn('kamar_id', $kamarIds)->aktif()->count();
        $penghuniMenunggak  = Penghuni::whereIn('kamar_id', $kamarIds)->aktif()->menunggak()->count();

        $pemasukanBulanIni  = Pembayaran::join('tagihan', 'pembayaran.tagihan_id', '=', 'tagihan.id')
            ->join('penghuni', 'tagihan.penghuni_id', '=', 'penghuni.id')
            ->whereIn('penghuni.kamar_id', $kamarIds)
            ->whereMonth('pembayaran.tanggal_bayar', now()->month)
            ->whereYear('pembayaran.tanggal_bayar', now()->year)
            ->sum('pembayaran.nominal');

        $totalTagihanBelumLunas = Tagihan::whereIn('penghuni_id',
            Penghuni::whereIn('kamar_id', $kamarIds)->pluck('id')
        )->whereIn('status', ['belum_bayar', 'telat'])->count();

        return [
            'total_kamar'               => $totalKamar,
            'kamar_kosong'              => $kamarKosong,
            'kamar_terisi'              => $kamarTerisi,
            'kamar_maintenance'         => $kamarMaintenance,
            'penghuni_aktif'            => $penghuniAktif,
            'penghuni_menunggak'        => $penghuniMenunggak,
            'pemasukan_bulan_ini'       => (float) $pemasukanBulanIni,
            'tagihan_belum_lunas'       => $totalTagihanBelumLunas,
            'okupansi_persen'           => $totalKamar > 0
                ? round(($kamarTerisi / $totalKamar) * 100, 1)
                : 0,
        ];
    }

    /**
     * ──────────────────────────────────────────────────────────────────────────
     * OWNER CHART DATA: Pemasukan bulanan (last N months)
     * Returns ['labels' => [...], 'data' => [...]]
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function getOwnerMonthlyIncome(int $ownerId, int $months = 12): array
    {
        $kosIds   = Kos::where('owner_id', $ownerId)->pluck('id');
        $kamarIds = Kamar::whereIn('kos_id', $kosIds)->pluck('id');
        $penghuniIds = Penghuni::whereIn('kamar_id', $kamarIds)->pluck('id');

        $raw = Pembayaran::join('tagihan', 'pembayaran.tagihan_id', '=', 'tagihan.id')
            ->whereIn('tagihan.penghuni_id', $penghuniIds)
            ->where('pembayaran.tanggal_bayar', '>=', now()->subMonths($months - 1)->startOfMonth())
            ->selectRaw("DATE_FORMAT(pembayaran.tanggal_bayar, '%Y-%m') as bulan, SUM(pembayaran.nominal) as total")
            ->groupByRaw("DATE_FORMAT(pembayaran.tanggal_bayar, '%Y-%m')")
            ->orderByRaw("DATE_FORMAT(pembayaran.tanggal_bayar, '%Y-%m')")
            ->pluck('total', 'bulan')
            ->toArray();

        // Fill in missing months with 0
        $labels = [];
        $data   = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $month          = now()->subMonths($i)->format('Y-m');
            $labels[]       = now()->subMonths($i)->translatedFormat('M Y');
            $data[]         = (float) ($raw[$month] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * ──────────────────────────────────────────────────────────────────────────
     * OWNER CHART DATA: Occupancy per Kos
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function getOwnerOkupansiPerKos(int $ownerId): array
    {
        $kosList = Kos::where('owner_id', $ownerId)
            ->withCount([
                'kamar',
                'kamar as kamar_terisi_count' => fn ($q) => $q->where('status', 'terisi'),
            ])
            ->get();

        return $kosList->map(fn ($kos) => [
            'nama'       => $kos->nama_kos,
            'total'      => $kos->kamar_count,
            'terisi'     => $kos->kamar_terisi_count,
            'kosong'     => $kos->kamar_count - $kos->kamar_terisi_count,
            'persen'     => $kos->kamar_count > 0
                ? round(($kos->kamar_terisi_count / $kos->kamar_count) * 100, 1)
                : 0,
        ])->toArray();
    }

    /**
     * ──────────────────────────────────────────────────────────────────────────
     * SUPER ADMIN GLOBAL STATS
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function getGlobalStats(): array
    {
        $totalOwners    = User::role('owner')->count();
        $totalKos       = Kos::count();
        $totalKamar     = Kamar::count();
        $totalPenghuni  = Penghuni::aktif()->count();

        $totalPembayaran = Pembayaran::whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('nominal');

        $totalTagihanTelat = Tagihan::where('status', 'telat')->count();

        return [
            'total_owner'           => $totalOwners,
            'total_kos'             => $totalKos,
            'total_kamar'           => $totalKamar,
            'total_penghuni'        => $totalPenghuni,
            'total_pembayaran'      => (float) $totalPembayaran,
            'total_tagihan_telat'   => $totalTagihanTelat,
        ];
    }

    /**
     * ──────────────────────────────────────────────────────────────────────────
     * SUPER ADMIN: Per-owner summary table
     * ──────────────────────────────────────────────────────────────────────────
     */
    public function getOwnerSummaryTable(): array
    {
        return User::role('owner')
            ->withCount('kos')
            ->with(['kos' => fn ($q) => $q->withCount([
                'kamar',
                'kamar as kamar_terisi_count' => fn ($q) => $q->where('status', 'terisi'),
            ])])
            ->get()
            ->map(function ($owner) {
                $totalKamar  = $owner->kos->sum('kamar_count');
                $terisi      = $owner->kos->sum('kamar_terisi_count');

                return [
                    'id'             => $owner->id,
                    'nama'           => $owner->name,
                    'email'          => $owner->email,
                    'jumlah_kos'     => $owner->kos_count,
                    'total_kamar'    => $totalKamar,
                    'kamar_terisi'   => $terisi,
                    'kamar_kosong'   => $totalKamar - $terisi,
                    'okupansi'       => $totalKamar > 0
                        ? round(($terisi / $totalKamar) * 100, 1)
                        : 0,
                ];
            })->toArray();
    }
}

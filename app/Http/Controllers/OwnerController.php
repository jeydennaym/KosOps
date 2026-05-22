<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OwnerController extends Controller
{
    public function dataKamar(Request $request): Response
    {
        $kamar = Kamar::with(['kos', 'penghuniAktif'])
            ->whereHas('kos', fn ($q) => $q->where('owner_id', $request->user()->id))
            ->orderBy('kos_id')
            ->orderBy('nomor_kamar')
            ->get()
            ->map(fn($k) => [
                'id' => $k->id,
                'nomor_kamar' => $k->nomor_kamar,
                'kos' => $k->kos ? ['nama' => $k->kos->nama_kos] : null,
                'tipe' => $k->ukuran ?? 'Standar',
                'harga_formatted' => 'Rp ' . number_format($k->harga, 0, ',', '.'),
                'penghuni' => $k->penghuniAktif ? ['name' => $k->penghuniAktif->nama] : null,
                'status' => $k->status,
            ]);

        return Inertia::render('Owner/DataKamar', [
            'kamarList' => $kamar
        ]);
    }

    public function dataPenghuni(Request $request): Response
    {
        $penghuni = Penghuni::with(['kamar.kos'])
            ->whereHas('kamar.kos', fn ($q) => $q->where('owner_id', $request->user()->id))
            ->orderBy('status')
            ->orderBy('nama')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->nama, // mapped for vue expecting name instead of nama
                'alamat_asal' => $p->alamat_asal,
                'no_hp' => $p->nomor_hp,
                'kamar' => $p->kamar,
                'tanggal_masuk' => $p->tanggal_masuk->format('Y-m-d'),
                'status' => $p->status,
            ]);

        return Inertia::render('Owner/DataPenghuni', [
            'penghuni' => $penghuni
        ]);
    }

    public function tagihan(Request $request): Response
    {
        $tagihan = Tagihan::with(['penghuni.kamar.kos'])
            ->whereHas('penghuni.kamar.kos', fn ($q) => $q->where('owner_id', $request->user()->id))
            ->orderByDesc('bulan')
            ->get()
            ->map(fn($t) => [
                'id' => $t->id,
                'periode' => $t->bulan->translatedFormat('F Y'),
                'nominal_formatted' => 'Rp ' . number_format($t->nominal, 0, ',', '.'),
                'status' => $t->status,
                'jatuh_tempo' => $t->jatuh_tempo->format('Y-m-d'),
                'penghuni' => $t->penghuni ? [
                    'name' => $t->penghuni->nama,
                    'kamar' => $t->penghuni->kamar ? ['nomor_kamar' => $t->penghuni->kamar->nomor_kamar] : null
                ] : null
            ]);

        return Inertia::render('Owner/Tagihan', [
            'tagihan' => $tagihan
        ]);
    }

    public function pembayaran(Request $request): Response
    {
        $pembayaran = Pembayaran::with(['tagihan.penghuni.kamar.kos'])
            ->whereHas('tagihan.penghuni.kamar.kos', fn ($q) => $q->where('owner_id', $request->user()->id))
            ->orderByDesc('tanggal_bayar')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'tanggal_bayar' => $p->tanggal_bayar->format('Y-m-d'),
                'nominal_formatted' => 'Rp ' . number_format($p->nominal, 0, ',', '.'),
                'metode_pembayaran' => $p->metode_pembayaran,
                'tagihan' => $p->tagihan ? [
                    'periode' => $p->tagihan->bulan->translatedFormat('F Y'),
                    'penghuni' => $p->tagihan->penghuni ? [
                        'name' => $p->tagihan->penghuni->nama,
                        'kamar' => $p->tagihan->penghuni->kamar ? ['nomor_kamar' => $p->tagihan->penghuni->kamar->nomor_kamar] : null
                    ] : null
                ] : null
            ]);

        return Inertia::render('Owner/Pembayaran', [
            'pembayaran' => $pembayaran
        ]);
    }

    public function maintenance(Request $request): Response
    {
        $maintenance = Maintenance::with(['kamar.penghuniAktif'])
            ->whereHas('kamar.kos', fn ($q) => $q->where('owner_id', $request->user()->id))
            ->orWhereHas('kos', fn ($q) => $q->where('owner_id', $request->user()->id))
            ->orderByDesc('tanggal_laporan')
            ->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'judul' => $m->nama_kerusakan,
                'kamar' => $m->kamar ? ['nomor_kamar' => $m->kamar->nomor_kamar] : null,
                'penghuni' => $m->kamar && $m->kamar->penghuniAktif ? ['name' => $m->kamar->penghuniAktif->nama] : null,
                'prioritas' => 'sedang', // Hardcoded fallback since not in DB
                'created_at' => $m->tanggal_laporan ? \Carbon\Carbon::parse($m->tanggal_laporan)->format('Y-m-d') : $m->created_at->format('Y-m-d'),
                'status' => $m->status,
            ]);

        return Inertia::render('Owner/Maintenance', [
            'maintenance' => $maintenance
        ]);
    }

    public function laporan(Request $request): Response
    {
        $userId = $request->user()->id;

        // Basic stats
        $kamar = Kamar::whereHas('kos', fn($q) => $q->where('owner_id', $userId))->get();
        $totalKamar = $kamar->count();
        $penghuniAktif = Penghuni::whereHas('kamar.kos', fn($q) => $q->where('owner_id', $userId))->where('status', 'aktif')->count();
        $tingkatHunian = $totalKamar > 0 ? round(($penghuniAktif / $totalKamar) * 100) : 0;

        $tagihanTertunggak = Tagihan::whereHas('penghuni.kamar.kos', fn($q) => $q->where('owner_id', $userId))
            ->where('status', 'telat')->count();

        $pendapatanBulanIni = Pembayaran::whereHas('tagihan.penghuni.kamar.kos', fn($q) => $q->where('owner_id', $userId))
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('nominal');

        $tagihanBelumLunas = Tagihan::whereHas('penghuni.kamar.kos', fn($q) => $q->where('owner_id', $userId))
            ->where('status', 'belum_bayar')->count();

        return Inertia::render('Owner/Laporan', [
            'report' => [
                'kpi' => [
                    'pendapatanBulanIni' => 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.'),
                    'penghuniAktif' => $penghuniAktif,
                    'tingkatHunian' => $tingkatHunian . '%',
                    'tagihanTertunggak' => $tagihanTertunggak,
                ],
                'ringkasan' => [
                    'pemasukanSewa' => 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.'),
                    'penghuniBaru' => Penghuni::whereHas('kamar.kos', fn($q) => $q->where('owner_id', $userId))->whereMonth('tanggal_masuk', now()->month)->count(),
                    'penghuniKeluar' => 0, // Placeholder
                    'biayaMaintenance' => 'Rp 0', // Placeholder
                    'tagihanBelumLunas' => $tagihanBelumLunas,
                ]
            ]
        ]);
    }

    public function notifikasi(Request $request): Response
    {
        $userId = $request->user()->id;
        $notifikasi = collect();

        // Tagihan belum bayar
        $tagihanBelumBayar = Tagihan::with('penghuni.kamar')
            ->whereHas('penghuni.kamar.kos', fn($q) => $q->where('owner_id', $userId))
            ->where('status', 'belum_bayar')
            ->get();
            
        foreach ($tagihanBelumBayar as $t) {
            $notifikasi->push([
                'id' => 't_' . $t->id,
                'tipe' => 'tagihan',
                'judul' => 'Tagihan Belum Lunas',
                'pesan' => "Penghuni {$t->penghuni->nama} (Kamar {$t->penghuni->kamar->nomor_kamar}) belum membayar tagihan bulan " . $t->bulan->translatedFormat('F Y') . ".",
                'waktu' => $t->created_at->diffForHumans(),
                'dibaca' => false,
                'created_at' => $t->created_at
            ]);
        }

        // Maintenance open
        $maintenanceOpen = Maintenance::with('kamar')
            ->whereHas('kamar.kos', fn($q) => $q->where('owner_id', $userId))
            ->where('status', 'open')
            ->get();
            
        foreach ($maintenanceOpen as $m) {
            $notifikasi->push([
                'id' => 'm_' . $m->id,
                'tipe' => 'maintenance',
                'judul' => 'Laporan Maintenance Baru',
                'pesan' => "Laporan: {$m->nama_kerusakan} di Kamar " . ($m->kamar ? $m->kamar->nomor_kamar : 'Umum') . ".",
                'waktu' => $m->created_at->diffForHumans(),
                'dibaca' => false,
                'created_at' => $m->created_at
            ]);
        }

        return Inertia::render('Owner/Notifikasi', [
            'notifikasi' => $notifikasi->sortByDesc('created_at')->values()
        ]);
    }
}

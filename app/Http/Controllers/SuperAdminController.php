<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Inertia\Inertia;

class SuperAdminController extends Controller
{
    /**
     * Display the Manajemen Owner page with real data.
     */
    public function manajemenOwner()
    {
        $totalOwners = User::role('owner')->count();
        $totalProperties = Kos::count();
        $activeOwners = User::role('owner')->whereHas('kos')->count();

        $owners = User::role('owner')
            ->withCount('kos')
            ->get()
            ->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'kos_count' => $user->kos_count,
                'is_active' => $user->kos_count > 0,
                'created_at' => $user->created_at->format('d M Y'),
            ]);

        return Inertia::render('SuperAdmin/ManajemenOwner', [
            'totalOwners' => $totalOwners,
            'activeOwners' => $activeOwners,
            'totalProperties' => $totalProperties,
            'owners' => $owners,
        ]);
    }

    public function monitoringKos()
    {
        $totalKos = Kos::count();
        $totalKamar = Kamar::count();
        $totalPenghuni = Penghuni::count();
        
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        $tingkatHunian = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;

        $kosList = Kos::with('owner')->withCount('kamar')->get()->map(function ($kos) {
            $kamarTerisi = $kos->kamar()->where('status', 'terisi')->count();
            $occupancy = $kos->kamar_count > 0 ? round(($kamarTerisi / $kos->kamar_count) * 100) : 0;
            return [
                'id' => $kos->id,
                'nama' => $kos->nama_kos,
                'owner' => ['name' => $kos->owner->name ?? 'Unknown'],
                'kota' => $kos->alamat ?? 'Unknown',
                'jumlah_kamar' => $kos->kamar_count,
                'occupancy' => $occupancy,
                'status' => 'aktif',
            ];
        });

        return Inertia::render('SuperAdmin/MonitoringKos', [
            'stats' => [
                'totalKos' => number_format($totalKos, 0, ',', '.'),
                'totalKamar' => number_format($totalKamar, 0, ',', '.'),
                'totalPenghuni' => number_format($totalPenghuni, 0, ',', '.'),
                'tingkatHunian' => $tingkatHunian . '%',
            ],
            'kosList' => $kosList,
        ]);
    }

    public function monitoringPembayaran()
    {
        $pemasukanBulanIni = Pembayaran::whereMonth('tanggal_bayar', now()->month)
                                        ->whereYear('tanggal_bayar', now()->year)
                                        ->sum('nominal');
        $transaksiLunas = Tagihan::where('status', 'lunas')->count();
        $tagihanMenunggak = Tagihan::whereIn('status', ['belum_bayar', 'telat'])->count();

        $pembayaran = Tagihan::with(['penghuni.kamar.kos', 'pembayaran'])->latest()->take(50)->get()->map(function($t) {
            return [
                'id' => $t->id,
                'penghuni' => ['name' => $t->penghuni->nama ?? 'Unknown'],
                'kos' => ['nama' => $t->penghuni->kamar->kos->nama_kos ?? 'Unknown'],
                'nominal_formatted' => 'Rp ' . number_format($t->nominal, 0, ',', '.'),
                'tanggal_bayar' => $t->pembayaran->first() ? $t->pembayaran->first()->tanggal_bayar->format('d M Y') : '-',
                'status' => $t->status,
            ];
        });

        return Inertia::render('SuperAdmin/MonitoringPembayaran', [
            'stats' => [
                'pemasukanBulanIni' => 'Rp ' . number_format($pemasukanBulanIni, 0, ',', '.'),
                'transaksiLunas' => number_format($transaksiLunas, 0, ',', '.'),
                'tagihanMenunggak' => number_format($tagihanMenunggak, 0, ',', '.'),
            ],
            'pembayaran' => $pembayaran,
        ]);
    }

    public function globalReport()
    {
        $totalPendapatan = Pembayaran::sum('nominal');
        $totalOwner = User::role('owner')->count();
        $totalKos = Kos::count();
        
        $totalTagihan = Tagihan::count();
        $tagihanLunas = Tagihan::where('status', 'lunas')->count();
        $tingkatKoleksi = $totalTagihan > 0 ? round(($tagihanLunas / $totalTagihan) * 100) : 0;

        $topKos = Kos::with(['kamar.penghuni.tagihan.pembayaran'])->get()->map(function($kos) {
            $pendapatan = $kos->kamar->flatMap->penghuni->flatMap->tagihan->flatMap->pembayaran->sum('nominal');
            return [
                'nama' => $kos->nama_kos,
                'pendapatan' => $pendapatan
            ];
        })->sortByDesc('pendapatan')->take(5)->values();

        $maxPendapatan = $topKos->max('pendapatan') ?: 1;
        $topKos = $topKos->map(function($k) use ($maxPendapatan) {
            return [
                'nama' => $k['nama'],
                'pct' => round(($k['pendapatan'] / $maxPendapatan) * 100),
            ];
        });

        // Mock chart data for now since generating 12 months data requires more complex querying
        $chartData = [55, 70, 45, 80, 65, 90, 75, 85, 60, 95, 88, 100];

        return Inertia::render('SuperAdmin/GlobalReport', [
            'report' => [
                'totalPendapatan' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
                'totalOwner' => number_format($totalOwner, 0, ',', '.'),
                'totalKos' => number_format($totalKos, 0, ',', '.'),
                'tingkatKoleksi' => $tingkatKoleksi . '%',
                'topKos' => $topKos,
                'chartData' => $chartData,
            ]
        ]);
    }
}

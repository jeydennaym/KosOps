<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class KosController extends Controller
{
    /**
     * Display a list of Kos belonging to the authenticated owner,
     * with room counts and occupancy stats.
     */
    public function index(): Response
    {
        $kosList = Kos::where('owner_id', Auth::id())
            ->withCount([
                'kamar',
                'kamar as kamar_terisi_count'     => fn ($q) => $q->where('status', 'terisi'),
                'kamar as kamar_kosong_count'      => fn ($q) => $q->where('status', 'kosong'),
                'kamar as kamar_maintenance_count' => fn ($q) => $q->where('status', 'maintenance'),
            ])
            ->orderBy('nama_kos')
            ->get()
            ->map(fn ($kos) => [
                'id'               => $kos->id,
                'nama'             => $kos->nama_kos,
                'alamat'           => $kos->alamat,
                'deskripsi'        => $kos->deskripsi,
                'fasilitas'        => $kos->fasilitas ?? [],
                'jumlah_kamar'     => $kos->kamar_count,
                'terisi'           => $kos->kamar_terisi_count,
                'kosong'           => $kos->kamar_kosong_count,
                'maintenance'      => $kos->kamar_maintenance_count,
                'okupansi'         => $kos->kamar_count > 0
                    ? round(($kos->kamar_terisi_count / $kos->kamar_count) * 100, 1)
                    : 0,
            ]);

        return Inertia::render('Owner/DataKos', [
            'kosList' => $kosList,
        ]);
    }
}

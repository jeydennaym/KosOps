<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Roles ──────────────────────────────────────────────────────────
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $ownerRole      = Role::firstOrCreate(['name' => 'owner']);

        // ── 2. Super Admin ─────────────────────────────────────────────────────
        $superAdmin = User::create([
            'name'     => 'Super Admin KosOps',
            'email'    => 'superadmin@kosops.com',
            'password' => 'password',
        ]);
        $superAdmin->assignRole($superAdminRole);

        // ── 3. Owners ──────────────────────────────────────────────────────────
        $owner1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'owner1@kosops.com',
            'password' => 'password',
        ]);
        $owner1->assignRole($ownerRole);

        $owner2 = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'owner2@kosops.com',
            'password' => 'password',
        ]);
        $owner2->assignRole($ownerRole);

        // ── 4. Kos ─────────────────────────────────────────────────────────────
        // Owner 1 → 2 Kos
        $kos1 = Kos::create([
            'owner_id'    => $owner1->id,
            'nama_kos'    => 'Kos Melati Indah',
            'alamat'      => 'Jl. Cendrawasih No. 12, Yogyakarta',
            'deskripsi'   => 'Kos nyaman dan strategis dekat kampus UGM.',
            'fasilitas'   => ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Laundry'],
            'peraturan'   => 'Tidak boleh membawa tamu menginap. Bayar sewa sebelum tanggal 10.',
            'jumlah_kamar'=> 5,
        ]);

        $kos2 = Kos::create([
            'owner_id'    => $owner1->id,
            'nama_kos'    => 'Kos Mawar Putih',
            'alamat'      => 'Jl. Veteran No. 7A, Yogyakarta',
            'deskripsi'   => 'Kos eksklusif khusus putri dengan keamanan 24 jam.',
            'fasilitas'   => ['WiFi', 'Dapur Bersama', 'CCTV', 'Parkir Motor'],
            'peraturan'   => 'Khusus penghuni putri. Jam malam pukul 22:00.',
            'jumlah_kamar'=> 5,
        ]);

        // Owner 2 → 1 Kos
        $kos3 = Kos::create([
            'owner_id'    => $owner2->id,
            'nama_kos'    => 'Kos Anggrek Sejahtera',
            'alamat'      => 'Jl. Soekarno-Hatta No. 55, Semarang',
            'deskripsi'   => 'Kos modern dengan fasilitas lengkap di pusat kota Semarang.',
            'fasilitas'   => ['WiFi', 'AC', 'TV', 'Kulkas', 'Parkir Mobil'],
            'peraturan'   => 'Dilarang merokok di dalam kamar. Sampah dibuang setiap hari.',
            'jumlah_kamar'=> 5,
        ]);

        // ── 5. Kamar & Penghuni per Kos ────────────────────────────────────────
        foreach ([$kos1, $kos2, $kos3] as $kos) {
            $this->seedKamarDanPenghuni($kos);
        }
    }

    private function seedKamarDanPenghuni(Kos $kos): void
    {
        // Room status mix: 3 terisi, 1 kosong, 1 maintenance
        $statusMap = ['terisi', 'terisi', 'terisi', 'kosong', 'maintenance'];
        $hargaBase = match($kos->id % 3) {
            0 => 1_800_000,
            1 => 1_500_000,
            default => 1_200_000,
        };

        $namaList = [
            ['Ahmad Fauzi', '0812-3456-7890'],
            ['Dewi Lestari', '0857-1122-3344'],
            ['Rizki Pratama', '0878-5566-7788'],
        ];
        $penghuniIdx = 0;

        for ($i = 1; $i <= 5; $i++) {
            $status = $statusMap[$i - 1];
            $harga  = $hargaBase + (($i % 2 === 0) ? 200_000 : 0); // slight price variation

            $kamar = Kamar::create([
                'kos_id'      => $kos->id,
                'nomor_kamar' => 'K-0' . $i,
                'harga'       => $harga,
                'ukuran'      => '3x4',
                'fasilitas'   => ['Kasur', 'Meja', 'Lemari'],
                'status'      => $status,
            ]);

            if ($status === 'terisi') {
                [$nama, $noHp] = $namaList[$penghuniIdx % count($namaList)];
                $penghuniIdx++;

                $tanggalMasuk = Carbon::now()->subMonths(3)->startOfMonth();

                $penghuni = Penghuni::create([
                    'kamar_id'      => $kamar->id,
                    'nama'          => $nama . ' (' . $kos->id . '-' . $i . ')',
                    'nomor_hp'      => $noHp,
                    'alamat_asal'   => 'Jl. Contoh No. ' . ($i * 10) . ', Jakarta',
                    'tanggal_masuk' => $tanggalMasuk,
                    'status'        => 'aktif',
                ]);

                // Generate 2 months of tagihan
                $this->seedTagihan($penghuni, $kamar->harga, $tanggalMasuk);
            }
        }
    }

    private function seedTagihan(Penghuni $penghuni, float $harga, Carbon $tanggalMasuk): void
    {
        // Month 1 → lunas (with payment record)
        $bulan1      = $tanggalMasuk->copy()->startOfMonth();
        $jatuhTempo1 = $bulan1->copy()->day(10);

        $tagihan1 = Tagihan::create([
            'penghuni_id' => $penghuni->id,
            'bulan'       => $bulan1->toDateString(),
            'nominal'     => $harga,
            'jatuh_tempo' => $jatuhTempo1->toDateString(),
            'status'      => 'lunas',
        ]);

        Pembayaran::create([
            'tagihan_id'        => $tagihan1->id,
            'tanggal_bayar'     => $bulan1->copy()->day(8)->toDateString(),
            'nominal'           => $harga,
            'metode_pembayaran' => collect(['tunai', 'transfer', 'qris'])->random(),
            'catatan'           => 'Pembayaran sewa bulan ' . $bulan1->translatedFormat('F Y'),
        ]);

        // Month 2 → belum_bayar (no payment record)
        $bulan2      = $tanggalMasuk->copy()->addMonth()->startOfMonth();
        $jatuhTempo2 = $bulan2->copy()->day(10);

        Tagihan::create([
            'penghuni_id' => $penghuni->id,
            'bulan'       => $bulan2->toDateString(),
            'nominal'     => $harga,
            'jatuh_tempo' => $jatuhTempo2->toDateString(),
            'status'      => 'belum_bayar',
        ]);
    }
}

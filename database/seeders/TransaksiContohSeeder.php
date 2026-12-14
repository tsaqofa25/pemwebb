<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Services\TransaksiService;
use DomainException;
use Illuminate\Database\Seeder;
use Illuminate\Validation\ValidationException;

/**
 * Data contoh untuk demo grafik: ~6 bulan transaksi selesai (sebagian terlambat),
 * 1 sewa yang sedang berjalan & terlambat, 1 sewa berjalan normal, dan 1 pesanan mendatang.
 *
 * Semua dibuat lewat TransaksiService yang sama dengan fitur asli, jadi harga weekend,
 * diskon member, dan denda terhitung dengan aturan yang sebenarnya.
 *
 * Jalankan:  php artisan db:seed --class=TransaksiContohSeeder
 */
class TransaksiContohSeeder extends Seeder
{
    public function run(TransaksiService $service): void
    {
        $kendaraan = Kendaraan::all();
        $pelanggan = Pelanggan::all()->values();

        if ($kendaraan->isEmpty() || $pelanggan->isEmpty()) {
            $this->command->warn('Data kendaraan/pelanggan kosong. Jalankan "php artisan migrate:fresh --seed" dulu.');
            return;
        }

        mt_srand(2026);   // hasil acak selalu sama setiap kali seeder dijalankan

        // Kendaraan populer muncul lebih sering
        $bobot = ['Toyota Avanza' => 4, 'Toyota Innova Reborn' => 2, 'Honda Brio' => 3,
                  'Honda PCX 160' => 3, 'Yamaha NMAX' => 2];
        $kolam = [];
        foreach ($kendaraan as $k) {
            for ($i = 0; $i < ($bobot[$k->nama] ?? 1); $i++) {
                $kolam[] = $k->id;
            }
        }

        $catatan = ['Kondisi baik, bensin penuh.', 'Kondisi baik.', 'Ada goresan kecil di bodi, tidak mengganggu.',
                    'Bersih dan lengkap.', 'Kondisi baik, kilometer sesuai.'];

        // 1) Siapkan rencana sewa selama 6 bulan terakhir
        $batas = now()->subDays(4);   // sewa contoh harus selesai sebelum batas ini
        $rencana = [];

        for ($i = 5; $i >= 0; $i--) {
            $awalBulan = now()->startOfMonth()->subMonths($i);

            for ($j = 0, $n = mt_rand(5, 8); $j < $n; $j++) {
                $mulai = $awalBulan->copy()->addDays(mt_rand(0, 26))->setTime(mt_rand(7, 16), 0);
                $hari = mt_rand(1, 4);

                if ($mulai->copy()->addDays($hari)->gt($batas)) {
                    continue;
                }

                $rencana[] = [
                    'mulai' => $mulai,
                    'hari' => $hari,
                    'kendaraan' => $kolam[mt_rand(0, count($kolam) - 1)],
                    'pelanggan' => mt_rand(0, $pelanggan->count() - 1),
                ];
            }
        }

        // Urutkan dari yang paling lama, agar diskon member terbentuk secara alami
        usort($rencana, fn ($a, $b) => $a['mulai'] <=> $b['mulai']);

        // 2) Buat transaksi selesai
        $dibuat = 0;
        foreach ($rencana as $r) {
            try {
                $transaksi = $service->buat(
                    $pelanggan[$r['pelanggan']],
                    $kendaraan->firstWhere('id', $r['kendaraan']),
                    $r['mulai'],
                    $r['hari'],
                );
            } catch (ValidationException) {
                continue;   // jadwal bentrok, lewati
            }

            $transaksi->update(['status' => 'disewa']);

            // 25% terlambat 1-5 jam, sisanya kembali tepat waktu / sedikit lebih awal
            $kembali = mt_rand(1, 100) <= 25
                ? $transaksi->waktu_selesai->copy()->addHours(mt_rand(1, 5))->addMinutes(mt_rand(0, 45))
                : $transaksi->waktu_selesai->copy()->subMinutes(mt_rand(0, 120));

            $service->kembalikan($transaksi, $kembali, $catatan[array_rand($catatan)]);
            $dibuat++;
        }

        // 3) Kondisi saat ini: 1 sewa terlambat, 1 sewa normal, 1 pesanan mendatang
        $this->buatAktif($service, $kendaraan, $pelanggan, 'Honda Brio', now()->subDays(2)->subHours(3), 2, true);
        $this->buatAktif($service, $kendaraan, $pelanggan, 'Toyota Innova Reborn', now()->subHours(5), 2, true);
        $this->buatAktif($service, $kendaraan, $pelanggan, 'Honda PCX 160', now()->addDays(5)->setTime(9, 0), 2, false);

        $this->command->info("Selesai: {$dibuat} transaksi selesai + 3 transaksi aktif/mendatang dibuat.");
    }

    private function buatAktif(TransaksiService $service, $kendaraan, $pelanggan, string $nama, $mulai, int $hari, bool $langsungMulai): void
    {
        $k = $kendaraan->firstWhere('nama', $nama);
        if (! $k) {
            return;
        }

        try {
            $transaksi = $service->buat($pelanggan[mt_rand(0, $pelanggan->count() - 1)], $k, $mulai, $hari);

            if ($langsungMulai) {
                $service->mulaiSewa($transaksi);
            }
        } catch (ValidationException | DomainException) {
            // dilewati bila jadwal bentrok atau kendaraan tidak tersedia
        }
    }
}

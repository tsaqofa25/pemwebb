<?php

namespace Database\Seeders;

use App\Models\HariLibur;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun admin (password otomatis di-hash oleh model User)
        User::create([
            'name' => 'Admin Traventure',
            'email' => 'admin@traventure.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // 2. Data kendaraan
        $kendaraan = [
            ['Toyota Avanza', 'mobil', 'Toyota', 'BP 1234 AA', 7, 350000, 420000],
            ['Toyota Innova Reborn', 'mobil', 'Toyota', 'BP 2345 AB', 7, 550000, 650000],
            ['Honda Brio', 'mobil', 'Honda', 'BP 3456 AC', 5, 300000, 360000],
            ['Honda PCX 160', 'motor', 'Honda', 'BP 4567 AD', 2, 120000, 150000],
            ['Yamaha NMAX', 'motor', 'Yamaha', 'BP 5678 AE', 2, 110000, 140000],
        ];

        foreach ($kendaraan as [$nama, $jenis, $merk, $plat, $kapasitas, $harian, $weekend]) {
            Kendaraan::create([
                'nama' => $nama,
                'jenis' => $jenis,
                'merk' => $merk,
                'plat_nomor' => $plat,
                'kapasitas' => $kapasitas,
                'harga_harian' => $harian,
                'harga_weekend' => $weekend,
                'status' => 'tersedia',
            ]);
        }

        // 3. Pelanggan beserta akun login masing-masing (data fiktif)
        $pelanggan = [
            ['Budi Santoso', 'budi@traventure.test', '3201010101900001', '081234567801', 'Jl. Merdeka No. 10'],
            ['Siti Aminah', 'siti@traventure.test', '3201010101900002', '081234567802', 'Jl. Sudirman No. 25'],
            ['Andi Pratama', 'andi@traventure.test', '3201010101900003', '081234567803', 'Jl. Diponegoro No. 7'],
        ];

        foreach ($pelanggan as [$nama, $email, $nik, $hp, $alamat]) {
            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => 'password',
                'role' => 'pelanggan',
            ]);

            Pelanggan::create([
                'user_id' => $user->id,
                'nama' => $nama,
                'nik' => $nik,
                'no_hp' => $hp,
                'alamat' => $alamat,
            ]);
        }

        // 4. Hari libur nasional bertanggal tetap.
        //    Libur yang tanggalnya berubah tiap tahun (Idul Fitri, Imlek, dll.)
        //    ditambahkan admin lewat menu Hari Libur nanti.
        $libur = [
            ['2026-12-25', 'Hari Raya Natal'],
            ['2027-01-01', 'Tahun Baru Masehi'],
            ['2027-05-01', 'Hari Buruh Internasional'],
            ['2027-06-01', 'Hari Lahir Pancasila'],
            ['2027-08-17', 'Hari Kemerdekaan RI'],
            ['2027-12-25', 'Hari Raya Natal'],
        ];

        foreach ($libur as [$tanggal, $keterangan]) {
            HariLibur::create(['tanggal' => $tanggal, 'keterangan' => $keterangan]);
        }
    }
}

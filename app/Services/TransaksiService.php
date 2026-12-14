<?php

namespace App\Services;

use App\Models\HariLibur;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Pengembalian;
use App\Models\Transaksi;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Seluruh logika inti sewa ada di sini:
 * harga weekend/libur, diskon member, cek bentrok jadwal, kode otomatis, dan perubahan status.
 */
class TransaksiService
{
    // Denda keterlambatan: 10% dari harga harian untuk setiap jam terlambat
    public const PERSEN_DENDA = 10;

    /**
     * Hitung biaya sewa.
     * Tiap hari sewa dicek satu per satu: Sabtu, Minggu, atau tanggal di tabel hari_libur
     * memakai harga_weekend; selain itu memakai harga_harian.
     */
    public function hitung(Kendaraan $kendaraan, Carbon $mulai, int $hari, ?Pelanggan $pelanggan = null): array
    {
        $tanggalAwal = $mulai->copy()->startOfDay();
        $selesai = $mulai->copy()->addDays($hari);

        // Ambil semua hari libur pada rentang sewa dengan satu query
        $libur = HariLibur::whereBetween('tanggal', [
                $tanggalAwal->toDateString(),
                $tanggalAwal->copy()->addDays($hari - 1)->toDateString(),
            ])->get()->keyBy(fn ($h) => $h->tanggal->toDateString());

        $rincian = [];
        $subtotal = 0;

        for ($i = 0; $i < $hari; $i++) {
            $tanggal = $tanggalAwal->copy()->addDays($i);
            $kunci = $tanggal->toDateString();

            if ($libur->has($kunci)) {
                $tarif = 'Hari libur: ' . $libur[$kunci]->keterangan;
                $harga = $kendaraan->harga_weekend;
            } elseif ($tanggal->dayOfWeekIso >= 6) {   // 6 = Sabtu, 7 = Minggu
                $tarif = 'Weekend';
                $harga = $kendaraan->harga_weekend;
            } else {
                $tarif = 'Hari biasa';
                $harga = $kendaraan->harga_harian;
            }

            $subtotal += $harga;
            $rincian[] = [
                'tanggal' => $tanggal->translatedFormat('D, d M Y'),
                'tarif' => $tarif,
                'harga' => $harga,
            ];
        }

        // Diskon member: pelanggan dengan 3 sewa selesai mendapat potongan 10% dari subtotal
        $isMember = $pelanggan ? $pelanggan->isMember() : false;
        $diskon = $isMember ? (int) round($subtotal * Pelanggan::PERSEN_DISKON / 100) : 0;

        return [
            'rincian' => $rincian,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $subtotal - $diskon,
            'is_member' => $isMember,
            'selesai' => $selesai,
        ];
    }

    /**
     * Cek bentrok jadwal: dua sewa bentrok jika periodenya saling tumpang tindih.
     * Hanya transaksi "menunggu" dan "disewa" yang memblokir kendaraan.
     */
    public function bentrok(Kendaraan $kendaraan, Carbon $mulai, Carbon $selesai): bool
    {
        return Transaksi::where('kendaraan_id', $kendaraan->id)
            ->whereIn('status', ['menunggu', 'disewa'])
            ->where('waktu_mulai', '<', $selesai)
            ->where('waktu_selesai', '>', $mulai)
            ->exists();
    }

    /** Buat transaksi baru (status awal: menunggu). */
    public function buat(Pelanggan $pelanggan, Kendaraan $kendaraan, Carbon $mulai, int $hari): Transaksi
    {
        return DB::transaction(function () use ($pelanggan, $kendaraan, $mulai, $hari) {
            // Kunci baris kendaraan supaya dua pemesanan bersamaan tidak lolos cek bentrok
            $kendaraan = Kendaraan::whereKey($kendaraan->id)->lockForUpdate()->firstOrFail();

            if ($kendaraan->status === 'servis') {
                throw ValidationException::withMessages([
                    'kendaraan_id' => 'Kendaraan sedang dalam servis dan tidak dapat disewa.',
                ]);
            }

            $hasil = $this->hitung($kendaraan, $mulai, $hari, $pelanggan);

            if ($this->bentrok($kendaraan, $mulai, $hasil['selesai'])) {
                throw ValidationException::withMessages([
                    'tanggal' => 'Kendaraan sudah dipesan pada rentang waktu tersebut. Silakan pilih tanggal lain.',
                ]);
            }

            // Kode otomatis: TRV-0001, TRV-0002, dst.
            $nomor = (Transaksi::max('id') ?? 0) + 1;

            return Transaksi::create([
                'kode' => 'TRV-' . str_pad($nomor, 4, '0', STR_PAD_LEFT),
                'pelanggan_id' => $pelanggan->id,
                'kendaraan_id' => $kendaraan->id,
                'waktu_mulai' => $mulai,
                'waktu_selesai' => $hasil['selesai'],
                'jumlah_hari' => $hari,
                'subtotal' => $hasil['subtotal'],
                'diskon' => $hasil['diskon'],
                'total' => $hasil['total'],
                'status' => 'menunggu',
            ]);
        });
    }

    /** Admin menyerahkan kendaraan: menunggu -> disewa. */
    public function mulaiSewa(Transaksi $transaksi): void
    {
        DB::transaction(function () use ($transaksi) {
            $kendaraan = Kendaraan::whereKey($transaksi->kendaraan_id)->lockForUpdate()->firstOrFail();

            if ($transaksi->status !== 'menunggu') {
                throw new DomainException('Hanya transaksi berstatus "menunggu" yang dapat dimulai.');
            }
            if (now()->lt($transaksi->waktu_mulai->copy()->startOfDay())) {
                throw new DomainException(
                    'Sewa baru dapat dimulai pada tanggal ' . $transaksi->waktu_mulai->translatedFormat('d F Y') . '.');
            }
            if ($kendaraan->status !== 'tersedia') {
                throw new DomainException(
                    'Kendaraan belum bisa diserahkan karena berstatus "' . $kendaraan->status . '".');
            }

            $kendaraan->update(['status' => 'disewa']);
            $transaksi->update(['status' => 'disewa']);
        });
    }

    /** Batalkan pesanan: hanya untuk transaksi yang belum dimulai. */
    public function batalkan(Transaksi $transaksi): void
    {
        if ($transaksi->status !== 'menunggu') {
            throw new DomainException('Hanya pesanan berstatus "menunggu" yang dapat dibatalkan.');
        }

        $transaksi->update(['status' => 'batal']);
    }

    /**
     * Hitung denda keterlambatan.
     * Keterlambatan dibulatkan KE ATAS per jam (terlambat 1 jam 10 menit = 2 jam).
     * Rumus: jam terlambat x 10% x harga harian.
     */
    public function hitungDenda(Transaksi $transaksi, Carbon $waktuKembali): array
    {
        $selisihMenit = ($waktuKembali->timestamp - $transaksi->waktu_selesai->timestamp) / 60;

        if ($selisihMenit <= 0) {
            return ['jam_terlambat' => 0, 'denda' => 0];
        }

        $jam = (int) ceil($selisihMenit / 60);
        $dendaPerJam = $transaksi->kendaraan->harga_harian * self::PERSEN_DENDA / 100;

        return [
            'jam_terlambat' => $jam,
            'denda' => (int) round($jam * $dendaPerJam),
        ];
    }

    /**
     * Proses pengembalian kendaraan:
     * simpan data pengembalian + denda, transaksi jadi "selesai", kendaraan kembali "tersedia"
     * (atau "servis" jika admin menandai kendaraan perlu perbaikan).
     */
    public function kembalikan(Transaksi $transaksi, Carbon $waktuKembali, ?string $catatan = null, bool $perluServis = false): Pengembalian
    {
        return DB::transaction(function () use ($transaksi, $waktuKembali, $catatan, $perluServis) {
            $kendaraan = Kendaraan::whereKey($transaksi->kendaraan_id)->lockForUpdate()->firstOrFail();
            $transaksi = Transaksi::with('kendaraan')->whereKey($transaksi->id)->lockForUpdate()->firstOrFail();

            if ($transaksi->status !== 'disewa') {
                throw new DomainException('Hanya transaksi berstatus "disewa" yang dapat diproses pengembaliannya.');
            }
            if ($waktuKembali->lt($transaksi->waktu_mulai)) {
                throw ValidationException::withMessages([
                    'waktu_kembali' => 'Waktu kembali tidak boleh sebelum waktu mulai sewa.',
                ]);
            }

            $denda = $this->hitungDenda($transaksi, $waktuKembali);

            $pengembalian = Pengembalian::create([
                'transaksi_id' => $transaksi->id,
                'waktu_kembali' => $waktuKembali,
                'jam_terlambat' => $denda['jam_terlambat'],
                'denda' => $denda['denda'],
                'catatan_kondisi' => $catatan,
            ]);

            $transaksi->update(['status' => 'selesai']);
            $kendaraan->update(['status' => $perluServis ? 'servis' : 'tersedia']);

            return $pengembalian;
        });
    }
}

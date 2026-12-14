<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Pengembalian;
use App\Models\Transaksi;
use App\Services\TransaksiService;

class DashboardController extends Controller
{
    public function index(TransaksiService $service)
    {
        // Data grafik pendapatan 12 bulan terakhir (bulan terakhir = bulan ini)
        $grafikBulanan = $this->pendapatanBulanan(12);
        $pendapatanBulanIni = $grafikBulanan['sewa'][11] + $grafikBulanan['denda'][11];
        $pendapatan12Bulan = array_sum($grafikBulanan['sewa']) + array_sum($grafikBulanan['denda']);

        // Data grafik kendaraan terlaris (5 teratas berdasarkan sewa yang sudah selesai)
        $terlaris = Kendaraan::withCount(['transaksi as jumlah_sewa' => fn ($q) => $q->where('status', 'selesai')])
            ->orderByDesc('jumlah_sewa')
            ->take(5)
            ->get()
            ->filter(fn ($k) => $k->jumlah_sewa > 0)
            ->values();

        $grafikTerlaris = [
            'labels' => $terlaris->pluck('nama')->all(),
            'jumlah' => $terlaris->pluck('jumlah_sewa')->all(),
        ];

        // Kendaraan yang sedang disewa; yang lewat batas waktu ditandai "terlambat"
        $sedangDisewa = Transaksi::with(['pelanggan', 'kendaraan'])
            ->where('status', 'disewa')
            ->get()
            ->map(fn ($t) => ['transaksi' => $t, 'telat' => $service->hitungDenda($t, now())]);

        $terlambat = $sedangDisewa->filter(fn ($i) => $i['telat']['jam_terlambat'] > 0)->values();

        return view('admin.dashboard', [
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'pendapatan12Bulan' => $pendapatan12Bulan,
            'transaksiBulanIni' => Transaksi::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)->count(),
            'totalKendaraan' => Kendaraan::count(),
            'kendaraanTersedia' => Kendaraan::where('status', 'tersedia')->count(),
            'totalPelanggan' => Pelanggan::count(),
            'jumlahDisewa' => $sedangDisewa->count(),
            'terlambat' => $terlambat,
            'grafikBulanan' => $grafikBulanan,
            'grafikTerlaris' => $grafikTerlaris,
        ]);
    }

    /**
     * Pendapatan per bulan dari transaksi yang sudah selesai (dihitung pada bulan pengembalian):
     * pendapatan sewa (kolom total) dan pendapatan denda dipisahkan agar bisa dibandingkan.
     */
    private function pendapatanBulanan(int $jumlahBulan): array
    {
        $daftarBulan = collect(range($jumlahBulan - 1, 0))
            ->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        // Satu query: kelompokkan per bulan (format 2026-12) lalu jumlahkan
        $data = Pengembalian::query()
            ->join('transaksi', 'transaksi.id', '=', 'pengembalian.transaksi_id')
            ->where('transaksi.status', 'selesai')
            ->where('pengembalian.waktu_kembali', '>=', $daftarBulan->first())
            ->selectRaw("DATE_FORMAT(pengembalian.waktu_kembali, '%Y-%m') as bulan,
                         SUM(transaksi.total) as sewa,
                         SUM(pengembalian.denda) as denda")
            ->groupBy('bulan')
            ->get()
            ->keyBy('bulan');

        // Bulan tanpa transaksi tetap ditampilkan dengan nilai 0
        return [
            'labels' => $daftarBulan->map(fn ($b) => $b->translatedFormat('M Y'))->all(),
            'sewa' => $daftarBulan->map(fn ($b) => (int) ($data->get($b->format('Y-m'))->sewa ?? 0))->all(),
            'denda' => $daftarBulan->map(fn ($b) => (int) ($data->get($b->format('Y-m'))->denda ?? 0))->all(),
        ];
    }
}

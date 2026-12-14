<?php

namespace App\Http\Controllers;

use App\Models\HariLibur;
use App\Models\Kendaraan;
use App\Models\Transaksi;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            // Kendaraan yang sedang servis tidak ditampilkan ke pengunjung
            'kendaraan' => Kendaraan::where('status', '!=', 'servis')
                ->orderBy('jenis')->orderBy('nama')->get(),
            'totalKendaraan' => Kendaraan::count(),
            'totalSelesai' => Transaksi::where('status', 'selesai')->count(),
            // Hari libur terdekat (berlaku harga weekend)
            'hariLibur' => HariLibur::whereDate('tanggal', '>=', today())
                ->orderBy('tanggal')->take(4)->get(),
        ]);
    }
}

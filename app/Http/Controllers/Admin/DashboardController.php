<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalKendaraan' => Kendaraan::count(),
            'kendaraanTersedia' => Kendaraan::where('status', 'tersedia')->count(),
            'totalPelanggan' => Pelanggan::count(),
            'transaksiBulanIni' => Transaksi::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ]);
    }
}

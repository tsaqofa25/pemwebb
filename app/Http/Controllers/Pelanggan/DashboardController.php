<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = $request->user()->pelanggan;

        $riwayat = $pelanggan
            ? $pelanggan->transaksi()->with('kendaraan')->latest()->take(5)->get()
            : collect();

        return view('pelanggan.dashboard', compact('pelanggan', 'riwayat'));
    }
}

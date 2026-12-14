<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Services\TransaksiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HitungSewaController extends Controller
{
    public function __invoke(Request $request, TransaksiService $service)
    {
        $validator = Validator::make($request->all(), [
            'kendaraan_id' => 'required|exists:kendaraan,id',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'hari' => 'required|integer|min:1|max:30',
        ]);

        if ($validator->fails()) {
            return response()->json(['valid' => false]);
        }

        $user = $request->user();
        // Admin memilih pelanggan di form; pelanggan memakai datanya sendiri
        $pelanggan = $user->isAdmin()
            ? Pelanggan::find($request->pelanggan_id)
            : $user->pelanggan;

        $kendaraan = Kendaraan::find($request->kendaraan_id);
        $mulai = Carbon::parse($request->tanggal . ' ' . $request->jam);
        $hasil = $service->hitung($kendaraan, $mulai, (int) $request->hari, $pelanggan);

        return response()->json([
            'valid' => true,
            'rincian' => $hasil['rincian'],
            'subtotal' => $hasil['subtotal'],
            'diskon' => $hasil['diskon'],
            'total' => $hasil['total'],
            'is_member' => $hasil['is_member'],
            'persen_diskon' => Pelanggan::PERSEN_DISKON,
            'selesai' => $hasil['selesai']->translatedFormat('l, d F Y H:i'),
            'bentrok' => $service->bentrok($kendaraan, $mulai, $hasil['selesai']),
            'servis' => $kendaraan->status === 'servis',
        ]);
    }
}

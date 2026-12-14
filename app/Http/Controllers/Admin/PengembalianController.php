<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request, TransaksiService $service)
    {
        // Kendaraan yang sedang disewa + status keterlambatannya saat ini
        $aktif = Transaksi::with(['pelanggan', 'kendaraan'])
            ->where('status', 'disewa')
            ->orderBy('waktu_selesai')
            ->get()
            ->map(fn ($t) => [
                'transaksi' => $t,
                'telat' => $service->hitungDenda($t, now()),
            ]);

        // Riwayat pengembalian
        $riwayat = Pengembalian::with(['transaksi.pelanggan', 'transaksi.kendaraan'])
            ->when($request->cari, function ($query, $cari) {
                $query->whereHas('transaksi', function ($t) use ($cari) {
                    $t->where('kode', 'like', "%{$cari}%")
                      ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengembalian.index', compact('aktif', 'riwayat'));
    }

    public function create(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'disewa') {
            return redirect()->route('admin.transaksi.show', $transaksi)
                ->with('error', 'Pengembalian hanya dapat diproses untuk transaksi berstatus "disewa".');
        }

        $transaksi->load(['pelanggan', 'kendaraan']);

        return view('admin.pengembalian.create', compact('transaksi'));
    }

    public function store(Request $request, Transaksi $transaksi, TransaksiService $service)
    {
        $data = $request->validate([
            'waktu_kembali' => 'required|date|before_or_equal:now',
            'catatan_kondisi' => 'nullable|string|max:500',
        ], [
            'waktu_kembali.required' => 'Waktu kembali wajib diisi.',
            'waktu_kembali.before_or_equal' => 'Waktu kembali tidak boleh melebihi waktu sekarang.',
            'catatan_kondisi.max' => 'Catatan maksimal 500 karakter.',
        ]);

        try {
            $service->kembalikan(
                $transaksi,
                Carbon::parse($data['waktu_kembali']),
                $data['catatan_kondisi'] ?? null,
                $request->boolean('perlu_servis'),
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.transaksi.nota', $transaksi)
            ->with('success', 'Pengembalian berhasil diproses. Transaksi ' . $transaksi->kode . ' selesai.');
    }

    // Estimasi denda langsung (dipanggil JavaScript di form pengembalian)
    public function estimasi(Request $request, Transaksi $transaksi, TransaksiService $service)
    {
        if (! $request->filled('waktu_kembali') || strtotime($request->waktu_kembali) === false) {
            return response()->json(['valid' => false]);
        }

        $transaksi->load('kendaraan');
        $hasil = $service->hitungDenda($transaksi, Carbon::parse($request->waktu_kembali));

        return response()->json([
            'valid' => true,
            'jam_terlambat' => $hasil['jam_terlambat'],
            'denda' => $hasil['denda'],
            'total_sewa' => $transaksi->total,
            'total_bayar' => $transaksi->total + $hasil['denda'],
        ]);
    }
}

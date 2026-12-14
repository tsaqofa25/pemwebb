<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;

class SewaController extends Controller
{
    public function index(Request $request)
    {
        $transaksi = $this->pelangganSaya($request)
            ->transaksi()->with('kendaraan')->latest()->paginate(10);

        return view('pelanggan.sewa.index', compact('transaksi'));
    }

    public function create()
    {
        return view('pelanggan.sewa.create', [
            'daftarKendaraan' => Kendaraan::where('status', '!=', 'servis')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, TransaksiService $service)
    {
        $pelanggan = $this->pelangganSaya($request);

        $data = $request->validate([
            'kendaraan_id' => 'required|exists:kendaraan,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|date_format:H:i',
            'hari' => 'required|integer|min:1|max:30',
        ], [
            'required' => ':attribute wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'hari.min' => 'Lama sewa minimal 1 hari.',
            'hari.max' => 'Lama sewa maksimal 30 hari.',
        ], [
            'kendaraan_id' => 'Kendaraan',
            'tanggal' => 'Tanggal mulai',
            'jam' => 'Jam mulai',
            'hari' => 'Lama sewa',
        ]);

        $transaksi = $service->buat(
            $pelanggan,
            Kendaraan::findOrFail($data['kendaraan_id']),
            Carbon::parse($data['tanggal'] . ' ' . $data['jam']),
            (int) $data['hari'],
        );

        return redirect()->route('pelanggan.sewa.show', $transaksi)
            ->with('success', 'Pesanan ' . $transaksi->kode . ' berhasil dibuat. ' .
                'Silakan datang ke kantor Traventure untuk pengambilan kendaraan.');
    }

    public function show(Request $request, Transaksi $transaksi, TransaksiService $service)
    {
        $this->pastikanMilikSaya($request, $transaksi);
        $transaksi->load(['pelanggan', 'kendaraan', 'pengembalian']);

        $dendaBerjalan = $transaksi->status === 'disewa'
            ? $service->hitungDenda($transaksi, now())
            : null;

        return view('pelanggan.sewa.show', compact('transaksi', 'dendaBerjalan'));
    }

    public function nota(Request $request, Transaksi $transaksi)
    {
        $this->pastikanMilikSaya($request, $transaksi);

        if ($transaksi->status !== 'selesai') {
            return back()->with('error', 'Nota hanya tersedia untuk transaksi yang sudah selesai.');
        }

        $transaksi->load(['pelanggan', 'kendaraan', 'pengembalian']);

        return view('nota', [
            'transaksi' => $transaksi,
            'kembali' => route('pelanggan.sewa.show', $transaksi),
        ]);
    }

    public function batal(Request $request, Transaksi $transaksi, TransaksiService $service)
    {
        $this->pastikanMilikSaya($request, $transaksi);

        try {
            $service->batalkan($transaksi);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    private function pelangganSaya(Request $request)
    {
        $pelanggan = $request->user()->pelanggan;
        abort_unless($pelanggan, 403, 'Data pelanggan tidak ditemukan.');

        return $pelanggan;
    }

    // Pelanggan hanya boleh melihat/membatalkan transaksinya sendiri
    private function pastikanMilikSaya(Request $request, Transaksi $transaksi): void
    {
        abort_unless($transaksi->pelanggan_id === $request->user()->pelanggan?->id, 403);
    }
}

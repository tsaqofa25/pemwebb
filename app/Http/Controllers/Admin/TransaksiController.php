<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $transaksi = Transaksi::query()
            ->with(['pelanggan', 'kendaraan'])
            ->when($request->cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('kode', 'like', "%{$cari}%")
                      ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"))
                      ->orWhereHas('kendaraan', fn ($k) => $k->where('nama', 'like', "%{$cari}%")
                          ->orWhere('plat_nomor', 'like', "%{$cari}%"));
                });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function create(Request $request)
    {
        return view('admin.transaksi.create', [
            'daftarPelanggan' => Pelanggan::orderBy('nama')->get(),
            'daftarKendaraan' => Kendaraan::where('status', '!=', 'servis')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, TransaksiService $service)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'kendaraan_id' => 'required|exists:kendaraan,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|date_format:H:i',
            'hari' => 'required|integer|min:1|max:30',
        ], $this->pesan(), $this->atribut());

        $transaksi = $service->buat(
            Pelanggan::findOrFail($data['pelanggan_id']),
            Kendaraan::findOrFail($data['kendaraan_id']),
            Carbon::parse($data['tanggal'] . ' ' . $data['jam']),
            (int) $data['hari'],
        );

        return redirect()->route('admin.transaksi.show', $transaksi)
            ->with('success', 'Transaksi ' . $transaksi->kode . ' berhasil dibuat.');
    }

    public function show(Transaksi $transaksi, TransaksiService $service)
    {
        $transaksi->load(['pelanggan', 'kendaraan', 'pengembalian']);

        // Jika masih disewa dan sudah lewat batas, tampilkan denda yang sedang berjalan
        $dendaBerjalan = $transaksi->status === 'disewa'
            ? $service->hitungDenda($transaksi, now())
            : null;

        return view('admin.transaksi.show', compact('transaksi', 'dendaBerjalan'));
    }

    public function nota(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'selesai') {
            return back()->with('error', 'Nota hanya tersedia untuk transaksi yang sudah selesai.');
        }

        $transaksi->load(['pelanggan', 'kendaraan', 'pengembalian']);

        return view('nota', [
            'transaksi' => $transaksi,
            'kembali' => route('admin.transaksi.show', $transaksi),
        ]);
    }

    public function mulai(Transaksi $transaksi, TransaksiService $service)
    {
        try {
            $service->mulaiSewa($transaksi);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Sewa dimulai. Status kendaraan berubah menjadi "disewa".');
    }

    public function batal(Transaksi $transaksi, TransaksiService $service)
    {
        try {
            $service->batalkan($transaksi);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Transaksi berhasil dibatalkan.');
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'hari.min' => 'Lama sewa minimal 1 hari.',
            'hari.max' => 'Lama sewa maksimal 30 hari.',
        ];
    }

    private function atribut(): array
    {
        return [
            'pelanggan_id' => 'Pelanggan',
            'kendaraan_id' => 'Kendaraan',
            'tanggal' => 'Tanggal mulai',
            'jam' => 'Jam mulai',
            'hari' => 'Lama sewa',
        ];
    }
}

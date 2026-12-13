<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $kendaraan = Kendaraan::query()
            // Pencarian berdasarkan nama, merk, atau plat nomor
            ->when($request->cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('merk', 'like', "%{$cari}%")
                      ->orWhere('plat_nomor', 'like', "%{$cari}%");
                });
            })
            // Filter jenis dan status
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kendaraan.index', compact('kendaraan'));
    }

    public function create()
    {
        return view('admin.kendaraan.create', ['kendaraan' => new Kendaraan()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            // Disimpan di storage/app/public/kendaraan
            $data['foto'] = $request->file('foto')->store('kendaraan', 'public');
        }

        Kendaraan::create($data);

        return redirect()->route('admin.kendaraan.index')
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('admin.kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $data = $this->validasi($request, $kendaraan);

        if ($request->hasFile('foto')) {
            // Hapus foto lama agar tidak menumpuk di server
            if ($kendaraan->foto) {
                Storage::disk('public')->delete($kendaraan->foto);
            }
            $data['foto'] = $request->file('foto')->store('kendaraan', 'public');
        }

        $kendaraan->update($data);

        return redirect()->route('admin.kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        // Kendaraan dengan riwayat transaksi tidak boleh dihapus agar laporan pendapatan tetap utuh
        if ($kendaraan->transaksi()->exists()) {
            return back()->with('error',
                'Kendaraan tidak dapat dihapus karena memiliki riwayat transaksi. ' .
                'Ubah statusnya menjadi "servis" jika tidak ingin disewakan lagi.');
        }

        if ($kendaraan->foto) {
            Storage::disk('public')->delete($kendaraan->foto);
        }

        $kendaraan->delete();

        return back()->with('success', 'Kendaraan berhasil dihapus.');
    }

    private function validasi(Request $request, ?Kendaraan $kendaraan = null): array
    {
        $aturan = [
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:mobil,motor',
            'merk' => 'required|string|max:50',
            'plat_nomor' => ['required', 'string', 'max:15',
                Rule::unique('kendaraan', 'plat_nomor')->ignore($kendaraan?->id)],
            'kapasitas' => 'required|integer|min:1|max:50',
            'harga_harian' => 'required|integer|min:0',
            'harga_weekend' => 'required|integer|gte:harga_harian',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        // Status "disewa" diatur otomatis oleh transaksi (Tahap 5),
        // jadi admin hanya boleh memilih "tersedia" atau "servis".
        if (! $kendaraan || $kendaraan->status !== 'disewa') {
            $aturan['status'] = 'required|in:tersedia,servis';
        }

        $data = $request->validate($aturan, [
            'required' => ':attribute wajib diisi.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
            'harga_weekend.gte' => 'Harga weekend tidak boleh lebih murah dari harga harian.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ], [
            'nama' => 'Nama kendaraan',
            'plat_nomor' => 'Plat nomor',
            'harga_harian' => 'Harga harian',
            'harga_weekend' => 'Harga weekend',
        ]);

        $data['plat_nomor'] = strtoupper($data['plat_nomor']);

        return $data;
    }
}

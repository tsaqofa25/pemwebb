<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HariLiburController extends Controller
{
    public function index(Request $request)
    {
        $libur = HariLibur::query()
            ->when($request->tahun, fn ($q, $tahun) => $q->whereYear('tanggal', $tahun))
            ->orderBy('tanggal')
            ->paginate(15)
            ->withQueryString();

        // Daftar tahun untuk dropdown filter
        $daftarTahun = HariLibur::selectRaw('YEAR(tanggal) as tahun')
            ->distinct()->orderBy('tahun')->pluck('tahun');

        return view('admin.hari-libur.index', compact('libur', 'daftarTahun'));
    }

    // Form tambah ada di halaman index, jadi tidak ada method create()
    public function store(Request $request)
    {
        HariLibur::create($this->validasi($request));

        return redirect()->route('admin.hari-libur.index')
            ->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function edit(HariLibur $hariLibur)
    {
        return view('admin.hari-libur.edit', compact('hariLibur'));
    }

    public function update(Request $request, HariLibur $hariLibur)
    {
        $hariLibur->update($this->validasi($request, $hariLibur));

        return redirect()->route('admin.hari-libur.index')
            ->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(HariLibur $hariLibur)
    {
        $hariLibur->delete();

        return back()->with('success', 'Hari libur berhasil dihapus.');
    }

    private function validasi(Request $request, ?HariLibur $hariLibur = null): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date', Rule::unique('hari_libur', 'tanggal')->ignore($hariLibur?->id)],
            'keterangan' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'date' => 'Format tanggal tidak valid.',
            'tanggal.unique' => 'Tanggal tersebut sudah terdaftar sebagai hari libur.',
        ], [
            'tanggal' => 'Tanggal',
            'keterangan' => 'Keterangan',
        ]);
    }
}

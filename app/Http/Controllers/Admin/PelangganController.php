<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggan = Pelanggan::query()
            ->with('user')
            // Hitung sewa selesai tiap pelanggan dalam satu query (untuk status member)
            ->withCount(['transaksi as sewa_selesai' => fn ($q) => $q->where('status', 'selesai')])
            ->when($request->cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('nik', 'like', "%{$cari}%")
                      ->orWhere('no_hp', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('admin.pelanggan.create', ['pelanggan' => new Pelanggan()]);
    }

    public function store(Request $request)
    {
        // Pelanggan yang dibuat admin = pelanggan datang langsung, tanpa akun login (user_id kosong)
        Pelanggan::create($this->validasi($request));

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $this->validasi($request, $pelanggan);

        DB::transaction(function () use ($pelanggan, $data) {
            $pelanggan->update($data);

            // Jika pelanggan punya akun login, nama akunnya ikut diperbarui
            if ($pelanggan->user) {
                $pelanggan->user->update(['name' => $data['nama']]);
            }
        });

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksi()->exists()) {
            return back()->with('error',
                'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        DB::transaction(function () use ($pelanggan) {
            $user = $pelanggan->user;
            $pelanggan->delete();
            $user?->delete();   // akun login ikut dihapus bila ada
        });

        return back()->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pelanggan $pelanggan = null): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'nik' => ['required', 'digits:16', Rule::unique('pelanggan', 'nik')->ignore($pelanggan?->id)],
            'no_hp' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'alamat' => 'required|string|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'no_hp.regex' => 'Nomor HP tidak valid (8–20 karakter, hanya angka, +, - dan spasi).',
        ], [
            'nama' => 'Nama',
            'nik' => 'NIK',
            'no_hp' => 'Nomor HP',
            'alamat' => 'Alamat',
        ]);
    }
}

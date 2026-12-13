@extends('layouts.admin')
@section('title', 'Data Kendaraan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        {{-- Pencarian & filter --}}
        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control"
                       placeholder="Cari nama, merk, atau plat...">
            </div>
            <div class="col-6 col-md-2">
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="mobil" @selected(request('jenis') === 'mobil')>Mobil</option>
                    <option value="motor" @selected(request('jenis') === 'motor')>Motor</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach (['tersedia', 'disewa', 'servis'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-navy"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-light">Reset</a>
                <a href="{{ route('admin.kendaraan.create') }}" class="btn btn-orange ms-auto">
                    <i class="bi bi-plus-lg"></i> Tambah
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Foto</th><th>Kendaraan</th><th>Jenis</th><th>Plat</th><th>Kursi</th>
                        <th>Harga Harian</th><th>Harga Weekend</th><th>Status</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kendaraan as $k)
                    <tr>
                        <td>
                            @if ($k->foto)
                                <img src="{{ asset('storage/' . $k->foto) }}" alt="{{ $k->nama }}" class="foto-thumb">
                            @else
                                <div class="foto-kosong"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $k->nama }}</div>
                            <div class="small text-muted">{{ $k->merk }}</div>
                        </td>
                        <td>{{ ucfirst($k->jenis) }}</td>
                        <td class="text-nowrap">{{ $k->plat_nomor }}</td>
                        <td>{{ $k->kapasitas }}</td>
                        <td class="text-nowrap">Rp{{ number_format($k->harga_harian, 0, ',', '.') }}</td>
                        <td class="text-nowrap">Rp{{ number_format($k->harga_weekend, 0, ',', '.') }}</td>
                        <td>
                            @php $warna = ['tersedia' => 'success', 'disewa' => 'primary', 'servis' => 'warning'][$k->status]; @endphp
                            <span class="badge text-bg-{{ $warna }}">{{ ucfirst($k->status) }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.kendaraan.edit', $k) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.kendaraan.destroy', $k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kendaraan {{ $k->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">Data kendaraan tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $kendaraan->links() }}
    </div>
</div>
@endsection

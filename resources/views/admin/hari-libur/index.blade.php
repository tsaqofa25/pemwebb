@extends('layouts.admin')
@section('title', 'Hari Libur')

@section('content')
<div class="alert alert-info small">
    <i class="bi bi-info-circle me-1"></i>
    Tanggal yang terdaftar di sini otomatis dikenai <strong>harga weekend</strong> saat transaksi sewa.
    Sabtu dan Minggu sudah otomatis, jadi cukup isi hari libur nasional dan cuti bersama.
</div>

{{-- Form tambah --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h6 class="fw-semibold text-navy mb-3">Tambah Hari Libur</h6>
        <form action="{{ route('admin.hari-libur.store') }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-3">
                <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                       class="form-control @error('tanggal') is-invalid @enderror" required>
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Contoh: Hari Raya Idul Fitri"
                       class="form-control @error('keterangan') is-invalid @enderror" required>
                @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <button class="btn btn-orange w-100"><i class="bi bi-plus-lg"></i> Tambah</button>
            </div>
        </form>
    </div>
</div>

{{-- Daftar --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="GET" class="d-flex gap-2 mb-4">
            <select name="tahun" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">Semua Tahun</option>
                @foreach ($daftarTahun as $t)
                    <option value="{{ $t }}" @selected(request('tahun') == $t)>{{ $t }}</option>
                @endforeach
            </select>
            @if (request('tahun'))
                <a href="{{ route('admin.hari-libur.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Tanggal</th><th>Hari</th><th>Keterangan</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($libur as $h)
                    <tr>
                        <td class="text-nowrap">{{ $h->tanggal->translatedFormat('d F Y') }}</td>
                        <td>{{ $h->tanggal->translatedFormat('l') }}</td>
                        <td class="fw-semibold">{{ $h->keterangan }}</td>
                        <td>
                            @if ($h->tanggal->isFuture() || $h->tanggal->isToday())
                                <span class="badge text-bg-success">Akan datang</span>
                            @else
                                <span class="badge text-bg-secondary">Sudah lewat</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.hari-libur.edit', $h) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.hari-libur.destroy', $h) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus hari libur {{ $h->keterangan }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data hari libur.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $libur->links() }}
    </div>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Data Pelanggan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control"
                       placeholder="Cari nama, NIK, atau nomor HP...">
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button class="btn btn-navy"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-light">Reset</a>
                <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-orange ms-auto">
                    <i class="bi bi-plus-lg"></i> Tambah
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nama</th><th>NIK</th><th>No. HP</th><th>Alamat</th>
                        <th>Akun</th><th>Sewa Selesai</th><th>Status</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($pelanggan as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->nama }}</td>
                        <td>{{ $p->nik }}</td>
                        <td class="text-nowrap">{{ $p->no_hp }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($p->alamat, 35) }}</td>
                        <td>
                            @if ($p->user)
                                <span class="badge text-bg-info">Online</span>
                            @else
                                <span class="badge text-bg-secondary">Datang langsung</span>
                            @endif
                        </td>
                        <td>{{ $p->sewa_selesai }}x</td>
                        <td>
                            @if ($p->sewa_selesai >= \App\Models\Pelanggan::SYARAT_MEMBER)
                                <span class="badge badge-member"><i class="bi bi-star-fill me-1"></i>Member</span>
                            @else
                                <span class="text-muted small">Reguler</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.pelanggan.edit', $p) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.pelanggan.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pelanggan {{ $p->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Data pelanggan tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $pelanggan->links() }}
    </div>
</div>
@endsection

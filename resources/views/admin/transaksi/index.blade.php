@extends('layouts.admin')
@section('title', 'Data Transaksi')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-5">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control"
                       placeholder="Cari kode, pelanggan, kendaraan, atau plat...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach (['menunggu', 'disewa', 'selesai', 'batal'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-navy"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-light">Reset</a>
                <a href="{{ route('admin.transaksi.create') }}" class="btn btn-orange ms-auto">
                    <i class="bi bi-plus-lg"></i> Baru
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>No</th><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Periode</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($transaksi as $t)
                    <tr>
                        <td>{{ $transaksi->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $t->kode }}</td>
                        <td>{{ $t->pelanggan->nama }}</td>
                        <td>{{ $t->kendaraan->nama }}<div class="small text-muted">{{ $t->kendaraan->plat_nomor }}</div></td>
                        <td class="text-nowrap small">
                            {{ $t->waktu_mulai->format('d/m/Y H:i') }}<br>
                            s/d {{ $t->waktu_selesai->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-nowrap">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-{{ $t->warnaStatus() }}">{{ ucfirst($t->status) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.transaksi.show', $t) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>

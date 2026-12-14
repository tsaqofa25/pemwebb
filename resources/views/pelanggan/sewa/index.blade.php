@extends('layouts.app')
@section('title', 'Riwayat Sewa')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-navy mb-0">Riwayat Sewa</h3>
        <a href="{{ route('pelanggan.sewa.create') }}" class="btn btn-orange px-4">
            <i class="bi bi-plus-lg me-1"></i> Sewa Kendaraan
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Kode</th><th>Kendaraan</th><th>Periode</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($transaksi as $t)
                        <tr>
                            <td class="fw-semibold">{{ $t->kode }}</td>
                            <td>{{ $t->kendaraan->nama }}</td>
                            <td class="small text-nowrap">
                                {{ $t->waktu_mulai->format('d/m/Y H:i') }}<br>s/d {{ $t->waktu_selesai->format('d/m/Y H:i') }}
                            </td>
                            <td class="text-nowrap">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ $t->warnaStatus() }}">{{ ucfirst($t->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('pelanggan.sewa.show', $t) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat sewa.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transaksi->links() }}
        </div>
    </div>
</div>
@endsection

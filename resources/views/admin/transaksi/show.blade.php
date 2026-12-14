@extends('layouts.admin')
@section('title', 'Detail Transaksi')

@section('aksi')
    @if ($transaksi->status === 'menunggu')
        <div class="d-grid gap-2">
            <form action="{{ route('admin.transaksi.mulai', $transaksi) }}" method="POST"
                  onsubmit="return confirm('Serahkan kendaraan dan mulai sewa?')">
                @csrf @method('PATCH')
                <button class="btn btn-orange w-100"><i class="bi bi-key me-1"></i> Mulai Sewa (Serahkan Kendaraan)</button>
            </form>
            <form action="{{ route('admin.transaksi.batal', $transaksi) }}" method="POST"
                  onsubmit="return confirm('Batalkan transaksi ini?')">
                @csrf @method('PATCH')
                <button class="btn btn-outline-danger w-100">Batalkan Transaksi</button>
            </form>
        </div>
    @elseif ($transaksi->status === 'disewa')
        <button class="btn btn-secondary w-100" disabled>Proses Pengembalian (Tahap 6)</button>
    @endif
@endsection

@section('content')
    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-light btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    @include('transaksi._detail')
@endsection

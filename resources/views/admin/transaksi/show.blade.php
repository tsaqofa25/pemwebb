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
        <a href="{{ route('admin.pengembalian.create', $transaksi) }}" class="btn btn-orange w-100">
            <i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian
        </a>
    @elseif ($transaksi->status === 'selesai')
        <a href="{{ route('admin.transaksi.nota', $transaksi) }}" target="_blank" class="btn btn-navy w-100">
            <i class="bi bi-printer me-1"></i> Lihat & Cetak Nota
        </a>
    @endif
@endsection

@section('content')
    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-light btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    @include('transaksi._detail')
@endsection

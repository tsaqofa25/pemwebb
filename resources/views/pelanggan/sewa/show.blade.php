@extends('layouts.app')
@section('title', 'Detail Sewa')

@section('aksi')
    @if ($transaksi->status === 'menunggu')
        <form action="{{ route('pelanggan.sewa.batal', $transaksi) }}" method="POST"
              onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf @method('PATCH')
            <button class="btn btn-outline-danger w-100">Batalkan Pesanan</button>
        </form>
    @endif
@endsection

@section('content')
<div class="container py-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('pelanggan.sewa.index') }}" class="btn btn-light btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    @include('transaksi._detail')
</div>
@endsection

@extends('layouts.app')
@section('title', 'Sewa Kendaraan')

@section('content')
<div class="container py-5">
    <h3 class="fw-bold text-navy mb-4">Sewa Kendaraan</h3>
    @include('transaksi._form_sewa', [
        'aksi' => route('pelanggan.sewa.store'),
        'kembali' => route('pelanggan.dashboard'),
        'tombol' => 'Pesan Sekarang',
    ])
</div>
@endsection

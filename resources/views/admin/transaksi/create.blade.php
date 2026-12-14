@extends('layouts.admin')
@section('title', 'Transaksi Baru')

@section('content')
    @include('transaksi._form_sewa', [
        'aksi' => route('admin.transaksi.store'),
        'kembali' => route('admin.transaksi.index'),
    ])
@endsection

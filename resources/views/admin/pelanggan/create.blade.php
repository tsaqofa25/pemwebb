@extends('layouts.admin')
@section('title', 'Tambah Pelanggan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="alert alert-info small">
            <i class="bi bi-info-circle me-1"></i>
            Form ini untuk pelanggan yang <strong>datang langsung</strong> (tanpa akun).
            Pelanggan online mendaftar sendiri lewat halaman Daftar.
        </div>
        <form action="{{ route('admin.pelanggan.store') }}" method="POST">
            @csrf
            @include('admin.pelanggan._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-orange px-4">Simpan</button>
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Edit Pelanggan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.pelanggan.update', $pelanggan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.pelanggan._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-orange px-4">Simpan Perubahan</button>
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

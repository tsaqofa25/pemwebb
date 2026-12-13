@extends('layouts.admin')
@section('title', 'Edit Kendaraan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.kendaraan.update', $kendaraan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.kendaraan._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-orange px-4">Simpan Perubahan</button>
                <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

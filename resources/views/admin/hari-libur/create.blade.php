@extends('layouts.admin')
@section('title', 'Tambah Hari Libur')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.hari-libur.store') }}" method="POST">
            @csrf

            @include('admin.hari-libur._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-orange px-4">Simpan</button>
                <a href="{{ route('admin.hari-libur.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

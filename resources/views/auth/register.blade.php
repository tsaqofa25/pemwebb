@extends('layouts.auth')
@section('title', 'Daftar')
@section('card_size', 'lebar')

@section('content')
    <h4 class="fw-bold text-navy text-center mb-1">Buat Akun Traventure</h4>
    <p class="text-muted text-center mb-4">Daftar sekali, sewa kendaraan kapan saja</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">NIK (16 digit)</label>
                <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric"
                       class="form-control @error('nik') is-invalid @enderror" required>
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                       class="form-control @error('no_hp') is-invalid @enderror" required>
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="2"
                          class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat') }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-orange w-100 py-2 mt-4">Daftar</button>
    </form>

    <p class="text-center mt-4 mb-0 small">
        Sudah punya akun? <a href="{{ route('login') }}" class="link-orange fw-semibold">Masuk di sini</a>
    </p>
@endsection

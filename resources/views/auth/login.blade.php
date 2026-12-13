@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
    <h4 class="fw-bold text-navy text-center mb-1">Selamat Datang Kembali</h4>
    <p class="text-muted text-center mb-4">Masuk untuk melanjutkan petualanganmu</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-orange w-100 py-2">Masuk</button>
    </form>

    <p class="text-center mt-4 mb-0 small">
        Belum punya akun? <a href="{{ route('register') }}" class="link-orange fw-semibold">Daftar sekarang</a>
    </p>
@endsection

@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
    {{-- Versi sementara. Halaman depan lengkap dibuat di Tahap 8 --}}
    <section class="hero py-5">
        <div class="container py-5 text-center">
            <h1 class="fw-bold display-5">Jelajahi Setiap Sudut Kota<br>
                <span class="text-orange">Tanpa Batas</span></h1>
            <p class="lead text-white-50 mt-3">Sewa mobil dan motor wisata dengan mudah bersama Traventure.</p>
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-orange btn-lg px-5 mt-3">
                Mulai Sekarang
            </a>
        </div>
    </section>
@endsection

@extends('layouts.app')
@section('title', 'Dashboard Saya')

@section('content')
<div class="container py-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h3 class="fw-bold text-navy mb-0">Halo, {{ auth()->user()->name }}! 👋</h3>
        <a href="{{ route('pelanggan.sewa.create') }}" class="btn btn-orange px-4">
            <i class="bi bi-plus-lg me-1"></i> Sewa Kendaraan
        </a>
    </div>

    @php
        $syarat = \App\Models\Pelanggan::SYARAT_MEMBER;
        $diskon = \App\Models\Pelanggan::PERSEN_DISKON;
        $selesai = $pelanggan ? $pelanggan->jumlahSewaSelesai() : 0;
        $persen = min(100, $selesai / $syarat * 100);
    @endphp

    {{-- Kartu progres program member --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-semibold mb-0">Program Member Traventure</h5>
                @if ($selesai >= $syarat)
                    <span class="badge badge-member px-3 py-2"><i class="bi bi-star-fill me-1"></i>Member</span>
                @endif
            </div>
            @if ($selesai >= $syarat)
                <p class="text-muted mb-3">Selamat! Setiap penyewaan Anda mendapat diskon {{ $diskon }}%.</p>
            @else
                <p class="text-muted mb-3">
                    Selesaikan {{ $syarat - $selesai }} sewa lagi untuk mendapat diskon {{ $diskon }}% di setiap penyewaan.
                </p>
            @endif
            <div class="progress" style="height: 12px;">
                <div class="progress-bar" style="width: {{ $persen }}%"></div>
            </div>
            <div class="small text-muted mt-2">{{ min($selesai, $syarat) }} / {{ $syarat }} sewa selesai</div>
        </div>
    </div>

    {{-- Riwayat transaksi terakhir --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">Riwayat Sewa Terakhir</h5>
                <a href="{{ route('pelanggan.sewa.index') }}" class="link-orange small fw-semibold">Lihat semua</a>
            </div>
            @if ($riwayat->isEmpty())
                <p class="text-muted mb-0">Belum ada transaksi. Yuk, mulai petualangan pertamamu!</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Kode</th><th>Kendaraan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($riwayat as $t)
                            <tr>
                                <td>{{ $t->kode }}</td>
                                <td>{{ $t->kendaraan->nama }}</td>
                                <td>{{ $t->waktu_mulai->format('d/m/Y') }}</td>
                                <td>Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $warna = ['menunggu' => 'warning', 'disewa' => 'primary', 'selesai' => 'success', 'batal' => 'secondary'][$t->status];
                                    @endphp
                                    <span class="badge text-bg-{{ $warna }}">{{ ucfirst($t->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

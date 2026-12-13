@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <div class="row g-4">
        @foreach ([
            ['Total Kendaraan', $totalKendaraan, 'bi-car-front'],
            ['Kendaraan Tersedia', $kendaraanTersedia, 'bi-check-circle'],
            ['Total Pelanggan', $totalPelanggan, 'bi-people'],
            ['Transaksi Bulan Ini', $transaksiBulanIni, 'bi-receipt'],
        ] as [$label, $nilai, $ikon])
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi {{ $ikon }}"></i></div>
                        <div>
                            <div class="small text-muted">{{ $label }}</div>
                            <div class="fs-3 fw-bold text-navy">{{ $nilai }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-bar-chart-line fs-1 text-orange"></i>
            <p class="mb-0 mt-2">Grafik pendapatan dan kendaraan terlaris akan tampil di sini (Tahap 7).</p>
        </div>
    </div>
@endsection

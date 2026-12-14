@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Kartu ringkasan --}}
<div class="row g-4">
    @foreach ([
        ['Pendapatan Bulan Ini', 'Rp' . number_format($pendapatanBulanIni, 0, ',', '.'), 'bi-cash-coin'],
        ['Transaksi Bulan Ini', $transaksiBulanIni, 'bi-receipt'],
        ['Kendaraan Tersedia', $kendaraanTersedia . ' / ' . $totalKendaraan, 'bi-car-front'],
        ['Sedang Disewa', $jumlahDisewa, 'bi-key'],
    ] as [$label, $nilai, $ikon])
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi {{ $ikon }}"></i></div>
                    <div>
                        <div class="small text-muted">{{ $label }}</div>
                        <div class="fs-4 fw-bold text-navy">{{ $nilai }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Peringatan keterlambatan --}}
@if ($terlambat->isNotEmpty())
    <div class="card border-0 shadow-sm mt-4 border-start border-4 border-danger">
        <div class="card-body p-4">
            <h6 class="fw-semibold text-danger mb-3">
                <i class="bi bi-exclamation-triangle me-1"></i> Perlu Perhatian: {{ $terlambat->count() }} kendaraan terlambat
            </h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Terlambat</th><th>Denda Berjalan</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($terlambat as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item['transaksi']->kode }}</td>
                            <td>{{ $item['transaksi']->pelanggan->nama }}</td>
                            <td>{{ $item['transaksi']->kendaraan->nama }}</td>
                            <td><span class="badge text-bg-danger">{{ $item['telat']['jam_terlambat'] }} jam</span></td>
                            <td class="text-danger">Rp{{ number_format($item['telat']['denda'], 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.pengembalian.create', $item['transaksi']) }}" class="btn btn-sm btn-orange">Proses</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

{{-- Grafik --}}
<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="fw-semibold text-navy mb-0"><i class="bi bi-bar-chart-line me-1"></i> Pendapatan per Bulan</h6>
                    <span class="small text-muted">12 bulan: <strong>Rp{{ number_format($pendapatan12Bulan, 0, ',', '.') }}</strong></span>
                </div>
                <div style="position: relative; height: 320px;">
                    <canvas id="grafikPendapatan"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-navy mb-3"><i class="bi bi-trophy me-1"></i> Kendaraan Terlaris</h6>
                @if (count($grafikTerlaris['labels']) === 0)
                    <p class="text-muted mb-0">Belum ada transaksi yang selesai.</p>
                @else
                    <div style="position: relative; height: 320px;">
                        <canvas id="grafikTerlaris"></canvas>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const bulanan = @json($grafikBulanan);
    const terlaris = @json($grafikTerlaris);
    const warna = { biru: '#13467A', navy: '#0B2545', oranye: '#F7941D' };
    const rp = n => 'Rp' + Number(n).toLocaleString('id-ID');

    Chart.defaults.font.family = "'Poppins', system-ui, sans-serif";

    // Grafik 1: pendapatan per bulan (sewa + denda ditumpuk)
    new Chart(document.getElementById('grafikPendapatan'), {
        type: 'bar',
        data: {
            labels: bulanan.labels,
            datasets: [
                { label: 'Pendapatan Sewa', data: bulanan.sewa, backgroundColor: warna.biru, borderRadius: 6, stack: 'pendapatan' },
                { label: 'Denda', data: bulanan.denda, backgroundColor: warna.oranye, borderRadius: 6, stack: 'pendapatan' },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: { callback: v => v === 0 ? '0' : (v >= 1000000 ? (v / 1000000) + ' jt' : (v / 1000) + ' rb') },
                },
            },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: c => c.dataset.label + ': ' + rp(c.parsed.y),
                        footer: items => 'Total: ' + rp(items.reduce((a, i) => a + i.parsed.y, 0)),
                    },
                },
            },
        },
    });

    // Grafik 2: kendaraan terlaris disewa
    if (terlaris.labels.length) {
        new Chart(document.getElementById('grafikTerlaris'), {
            type: 'bar',
            data: {
                labels: terlaris.labels,
                datasets: [{ label: 'Jumlah sewa selesai', data: terlaris.jumlah, backgroundColor: warna.oranye, borderRadius: 6 }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 } },
                    y: { grid: { display: false } },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: c => c.parsed.x + ' kali disewa' } },
                },
            },
        });
    }
</script>
@endpush

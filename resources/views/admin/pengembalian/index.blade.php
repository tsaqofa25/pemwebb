@extends('layouts.admin')
@section('title', 'Pengembalian Kendaraan')

@section('content')
{{-- Sedang disewa --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h6 class="fw-semibold text-navy mb-3"><i class="bi bi-key me-1"></i> Sedang Disewa ({{ $aktif->count() }})</h6>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Batas Kembali</th><th>Keterangan</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                @forelse ($aktif as $item)
                    @php $t = $item['transaksi']; $telat = $item['telat']; @endphp
                    <tr>
                        <td class="fw-semibold">{{ $t->kode }}</td>
                        <td>{{ $t->pelanggan->nama }}</td>
                        <td>{{ $t->kendaraan->nama }}<div class="small text-muted">{{ $t->kendaraan->plat_nomor }}</div></td>
                        <td class="text-nowrap">{{ $t->waktu_selesai->format('d/m/Y H:i') }}</td>
                        <td>
                            @if ($telat['jam_terlambat'] > 0)
                                <span class="badge text-bg-danger">Terlambat {{ $telat['jam_terlambat'] }} jam</span>
                                <div class="small text-danger">Denda Rp{{ number_format($telat['denda'], 0, ',', '.') }}</div>
                            @else
                                <span class="badge text-bg-success">Belum jatuh tempo</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.pengembalian.create', $t) }}" class="btn btn-sm btn-orange">
                                Proses Pengembalian
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada kendaraan yang sedang disewa.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Riwayat --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="GET" class="d-flex gap-2 mb-3">
            <input type="text" name="cari" value="{{ request('cari') }}" class="form-control w-auto"
                   placeholder="Cari kode / pelanggan..." style="min-width: 240px">
            <button class="btn btn-navy"><i class="bi bi-search"></i></button>
            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-light">Reset</a>
        </form>

        <h6 class="fw-semibold text-navy mb-3"><i class="bi bi-clock-history me-1"></i> Riwayat Pengembalian</h6>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Kendaraan</th><th>Dikembalikan</th><th>Terlambat</th><th>Denda</th><th>Kondisi</th><th class="text-end">Nota</th></tr></thead>
                <tbody>
                @forelse ($riwayat as $r)
                    <tr>
                        <td class="fw-semibold">{{ $r->transaksi->kode }}</td>
                        <td>{{ $r->transaksi->pelanggan->nama }}</td>
                        <td>{{ $r->transaksi->kendaraan->nama }}</td>
                        <td class="text-nowrap">{{ $r->waktu_kembali->format('d/m/Y H:i') }}</td>
                        <td>{{ $r->jam_terlambat > 0 ? $r->jam_terlambat . ' jam' : '-' }}</td>
                        <td class="text-nowrap {{ $r->denda > 0 ? 'text-danger fw-semibold' : '' }}">
                            Rp{{ number_format($r->denda, 0, ',', '.') }}
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($r->catatan_kondisi ?: '-', 30) }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.transaksi.nota', $r->transaksi) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pengembalian.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $riwayat->links() }}
    </div>
</div>
@endsection

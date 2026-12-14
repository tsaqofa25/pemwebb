{{-- Detail transaksi bersama (admin & pelanggan). Tombol aksi diisi lewat @yield('aksi') dari halaman pemanggil. --}}
@php $p = $transaksi->pengembalian; @endphp
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small">Kode Transaksi</div>
                        <h4 class="fw-bold text-navy mb-0">{{ $transaksi->kode }}</h4>
                    </div>
                    <span class="badge text-bg-{{ $transaksi->warnaStatus() }} fs-6 px-3 py-2">
                        {{ ucfirst($transaksi->status) }}
                    </span>
                </div>

                <table class="table table-borderless mb-0">
                    <tr><td class="text-muted" style="width:40%">Pelanggan</td>
                        <td class="fw-semibold">{{ $transaksi->pelanggan->nama }}
                            <div class="small text-muted fw-normal">{{ $transaksi->pelanggan->no_hp }}</div></td></tr>
                    <tr><td class="text-muted">Kendaraan</td>
                        <td class="fw-semibold">{{ $transaksi->kendaraan->nama }}
                            <div class="small text-muted fw-normal">{{ $transaksi->kendaraan->plat_nomor }}</div></td></tr>
                    <tr><td class="text-muted">Mulai Sewa</td>
                        <td>{{ $transaksi->waktu_mulai->translatedFormat('l, d F Y H:i') }}</td></tr>
                    <tr><td class="text-muted">Batas Kembali</td>
                        <td>{{ $transaksi->waktu_selesai->translatedFormat('l, d F Y H:i') }}</td></tr>
                    <tr><td class="text-muted">Lama Sewa</td>
                        <td>{{ $transaksi->jumlah_hari }} hari</td></tr>
                    @if ($p)
                        <tr><td class="text-muted">Dikembalikan</td>
                            <td>{{ $p->waktu_kembali->translatedFormat('l, d F Y H:i') }}
                                @if ($p->jam_terlambat > 0)
                                    <span class="badge text-bg-danger ms-1">Terlambat {{ $p->jam_terlambat }} jam</span>
                                @else
                                    <span class="badge text-bg-success ms-1">Tepat waktu</span>
                                @endif
                            </td></tr>
                        <tr><td class="text-muted">Kondisi Kendaraan</td>
                            <td>{{ $p->catatan_kondisi ?: '-' }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-navy mb-3">Rincian Biaya</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span><span>Rp{{ number_format($transaksi->subtotal, 0, ',', '.') }}</span>
                </div>
                @if ($transaksi->diskon > 0)
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Diskon member</span><span>- Rp{{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                    </div>
                @endif
                <hr>

                @if ($p)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Sewa</span><span>Rp{{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </div>
                    @if ($p->denda > 0)
                        <div class="d-flex justify-content-between mb-2 text-danger">
                            <span>Denda keterlambatan ({{ $p->jam_terlambat }} jam)</span>
                            <span>Rp{{ number_format($p->denda, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 text-navy mb-4">
                        <span>Total Bayar</span><span>Rp{{ number_format($transaksi->total + $p->denda, 0, ',', '.') }}</span>
                    </div>
                @else
                    <div class="d-flex justify-content-between fw-bold fs-5 text-navy mb-3">
                        <span>Total</span><span>Rp{{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </div>

                    @if (($dendaBerjalan['jam_terlambat'] ?? 0) > 0)
                        <div class="alert alert-danger small">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Terlambat <strong>{{ $dendaBerjalan['jam_terlambat'] }} jam</strong>.
                            Denda berjalan saat ini:
                            <strong>Rp{{ number_format($dendaBerjalan['denda'], 0, ',', '.') }}</strong>
                        </div>
                    @endif
                @endif

                @yield('aksi')
            </div>
        </div>
    </div>
</div>

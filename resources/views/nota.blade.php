<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $transaksi->kode }} - Traventure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/traventure.css') }}" rel="stylesheet">
    <style>
        .nota { max-width: 780px; margin: 0 auto; background: #fff; padding: 2.5rem; border-radius: 1rem; }
        .nota-logo { max-width: 200px; }
        .garis-ttd { border-bottom: 1px solid #333; height: 70px; margin-bottom: .4rem; }
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .nota { box-shadow: none !important; padding: 0; max-width: 100%; }
        }
    </style>
</head>
@php $p = $transaksi->pengembalian; @endphp
<body>
<div class="container py-4">
    <div class="no-print d-flex gap-2 justify-content-center mb-3">
        <button onclick="window.print()" class="btn btn-orange px-4"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
        <a href="{{ $kembali }}" class="btn btn-light">Kembali</a>
    </div>

    <div class="nota shadow-sm">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <img src="{{ asset('images/logo-traventure.png') }}" alt="Traventure" class="nota-logo">
            <div class="text-end">
                <h5 class="fw-bold text-navy mb-0">NOTA PENYEWAAN</h5>
                <div class="fw-semibold">{{ $transaksi->kode }}</div>
                <div class="small text-muted">Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <div class="text-muted small">Pelanggan</div>
                <div class="fw-semibold">{{ $transaksi->pelanggan->nama }}</div>
                <div class="small">{{ $transaksi->pelanggan->no_hp }}</div>
                <div class="small">{{ $transaksi->pelanggan->alamat }}</div>
            </div>
            <div class="col-6">
                <div class="text-muted small">Kendaraan</div>
                <div class="fw-semibold">{{ $transaksi->kendaraan->nama }}</div>
                <div class="small">{{ $transaksi->kendaraan->plat_nomor }} &bull; {{ ucfirst($transaksi->kendaraan->jenis) }}</div>
            </div>
        </div>

        <table class="table table-sm mb-4">
            <tbody>
                <tr><td class="text-muted" style="width:35%">Mulai Sewa</td><td>{{ $transaksi->waktu_mulai->translatedFormat('l, d F Y H:i') }}</td></tr>
                <tr><td class="text-muted">Batas Kembali</td><td>{{ $transaksi->waktu_selesai->translatedFormat('l, d F Y H:i') }}</td></tr>
                <tr><td class="text-muted">Dikembalikan</td><td>{{ $p->waktu_kembali->translatedFormat('l, d F Y H:i') }}</td></tr>
                <tr><td class="text-muted">Lama Sewa</td><td>{{ $transaksi->jumlah_hari }} hari</td></tr>
                <tr><td class="text-muted">Kondisi Kendaraan</td><td>{{ $p->catatan_kondisi ?: '-' }}</td></tr>
            </tbody>
        </table>

        <table class="table mb-4">
            <tbody>
                <tr><td>Subtotal sewa</td><td class="text-end">Rp{{ number_format($transaksi->subtotal, 0, ',', '.') }}</td></tr>
                @if ($transaksi->diskon > 0)
                    <tr class="text-success"><td>Diskon member</td><td class="text-end">- Rp{{ number_format($transaksi->diskon, 0, ',', '.') }}</td></tr>
                @endif
                <tr><td>Total sewa</td><td class="text-end">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</td></tr>
                @if ($p->denda > 0)
                    <tr class="text-danger"><td>Denda keterlambatan ({{ $p->jam_terlambat }} jam)</td>
                        <td class="text-end">Rp{{ number_format($p->denda, 0, ',', '.') }}</td></tr>
                @endif
                <tr class="fw-bold fs-5"><td>TOTAL BAYAR</td>
                    <td class="text-end">Rp{{ number_format($transaksi->total + $p->denda, 0, ',', '.') }}</td></tr>
            </tbody>
        </table>

        <div class="row text-center mt-5">
            <div class="col-6"><div class="garis-ttd"></div><div class="small">Petugas Traventure</div></div>
            <div class="col-6"><div class="garis-ttd"></div><div class="small">{{ $transaksi->pelanggan->nama }}</div></div>
        </div>

        <p class="text-center text-muted small mt-4 mb-0">Terima kasih telah menyewa di Traventure &mdash; Travel Beyond Limits.</p>
    </div>
</div>
</body>
</html>

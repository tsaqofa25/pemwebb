@extends('layouts.admin')
@section('title', 'Proses Pengembalian')

@section('content')
<a href="{{ route('admin.pengembalian.index') }}" class="btn btn-light btn-sm mb-3">
    <i class="bi bi-arrow-left"></i> Kembali
</a>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <table class="table table-borderless small mb-4">
                    <tr><td class="text-muted" style="width:35%">Kode</td><td class="fw-semibold">{{ $transaksi->kode }}</td></tr>
                    <tr><td class="text-muted">Pelanggan</td><td>{{ $transaksi->pelanggan->nama }}</td></tr>
                    <tr><td class="text-muted">Kendaraan</td><td>{{ $transaksi->kendaraan->nama }} ({{ $transaksi->kendaraan->plat_nomor }})</td></tr>
                    <tr><td class="text-muted">Mulai Sewa</td><td>{{ $transaksi->waktu_mulai->translatedFormat('d F Y H:i') }}</td></tr>
                    <tr><td class="text-muted">Batas Kembali</td><td class="fw-semibold text-danger">{{ $transaksi->waktu_selesai->translatedFormat('l, d F Y H:i') }}</td></tr>
                </table>

                <form id="formKembali" action="{{ route('admin.pengembalian.store', $transaksi) }}" method="POST"
                      data-estimasi-url="{{ route('admin.pengembalian.estimasi', $transaksi) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Waktu Kendaraan Dikembalikan</label>
                        <input type="datetime-local" name="waktu_kembali"
                               value="{{ old('waktu_kembali', now()->format('Y-m-d\TH:i')) }}"
                               class="form-control @error('waktu_kembali') is-invalid @enderror" required>
                        @error('waktu_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Kondisi Kendaraan <span class="text-muted small">(opsional)</span></label>
                        <textarea name="catatan_kondisi" rows="3" maxlength="500"
                                  class="form-control @error('catatan_kondisi') is-invalid @enderror"
                                  placeholder="Contoh: Kondisi baik, bensin penuh. / Lecet di bumper belakang.">{{ old('catatan_kondisi') }}</textarea>
                        @error('catatan_kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="perlu_servis" value="1" id="perluServis"
                               @checked(old('perlu_servis'))>
                        <label class="form-check-label" for="perluServis">
                            Kendaraan perlu servis (status kendaraan menjadi "servis", bukan "tersedia")
                        </label>
                    </div>
                    <button type="submit" class="btn btn-orange px-4">Selesaikan Pengembalian</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm" style="position: sticky; top: 1rem;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-navy mb-3"><i class="bi bi-calculator me-1"></i> Estimasi Pembayaran</h6>
                <div id="ringkasan"><p class="text-muted mb-0">Menghitung...</p></div>
                <div class="small text-muted mt-3">
                    Denda = jam terlambat &times; {{ \App\Services\TransaksiService::PERSEN_DENDA }}% &times;
                    Rp{{ number_format($transaksi->kendaraan->harga_harian, 0, ',', '.') }} (harga harian).
                    Keterlambatan dibulatkan ke atas per jam.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('formKembali');
    const box = document.getElementById('ringkasan');
    const rp = n => 'Rp' + Number(n).toLocaleString('id-ID');
    const baris = (label, nilai, kelas = '') =>
        '<div class="d-flex justify-content-between ' + kelas + '"><span>' + label + '</span><span>' + nilai + '</span></div>';
    let timer = null;

    async function hitung() {
        const waktu = form.elements['waktu_kembali'].value;
        if (!waktu) { box.innerHTML = '<p class="text-muted mb-0">Isi waktu pengembalian.</p>'; return; }
        try {
            const res = await fetch(form.dataset.estimasiUrl + '?waktu_kembali=' + encodeURIComponent(waktu),
                                    { headers: { 'Accept': 'application/json' } });
            const d = await res.json();
            if (!d.valid) { box.innerHTML = '<p class="text-muted mb-0">Waktu tidak valid.</p>'; return; }

            let h = d.jam_terlambat > 0
                ? '<div class="alert alert-danger py-2 small">Terlambat <strong>' + d.jam_terlambat + ' jam</strong></div>'
                : '<div class="alert alert-success py-2 small">Dikembalikan tepat waktu</div>';
            h += baris('Total sewa', rp(d.total_sewa), 'mb-2');
            h += baris('Denda keterlambatan', rp(d.denda), 'mb-2 ' + (d.denda > 0 ? 'text-danger' : ''));
            h += '<hr class="my-2">';
            h += baris('Total bayar', rp(d.total_bayar), 'fw-bold fs-5 text-navy');
            box.innerHTML = h;
        } catch (e) {
            box.innerHTML = '<p class="text-danger mb-0">Gagal memuat estimasi.</p>';
        }
    }

    form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(hitung, 250); });
    hitung();
</script>
@endpush

{{-- Form sewa bersama (admin & pelanggan). Estimasi biaya dihitung langsung oleh JavaScript. --}}
@php $dipilih = old('kendaraan_id', request('kendaraan')); @endphp

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form id="formSewa" action="{{ $aksi }}" method="POST" data-hitung-url="{{ route('hitung-sewa') }}">
                    @csrf
                    <div class="row g-3">
                        @isset($daftarPelanggan)
                            <div class="col-12">
                                <label class="form-label">Pelanggan</label>
                                <select name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih pelanggan --</option>
                                    @foreach ($daftarPelanggan as $p)
                                        <option value="{{ $p->id }}" @selected(old('pelanggan_id') == $p->id)>
                                            {{ $p->nama }} ({{ $p->nik }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @endisset

                        <div class="col-12">
                            <label class="form-label">Kendaraan</label>
                            <select name="kendaraan_id" class="form-select @error('kendaraan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih kendaraan --</option>
                                @foreach ($daftarKendaraan as $k)
                                    <option value="{{ $k->id }}" @selected($dipilih == $k->id)>
                                        {{ $k->nama }} &bull; {{ $k->plat_nomor }} &bull;
                                        Rp{{ number_format($k->harga_harian, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                            @error('kendaraan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal" min="{{ now()->toDateString() }}"
                                   value="{{ old('tanggal', now()->toDateString()) }}"
                                   class="form-control @error('tanggal') is-invalid @enderror" required>
                            @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam" value="{{ old('jam', '09:00') }}"
                                   class="form-control @error('jam') is-invalid @enderror" required>
                            @error('jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Lama (hari)</label>
                            <input type="number" name="hari" min="1" max="30" value="{{ old('hari', 1) }}"
                                   class="form-control @error('hari') is-invalid @enderror" required>
                            @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" id="btnSimpan" class="btn btn-orange px-4">{{ $tombol ?? 'Buat Transaksi' }}</button>
                        <a href="{{ $kembali }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Ringkasan biaya --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm" style="position: sticky; top: 1rem;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-navy mb-3"><i class="bi bi-calculator me-1"></i> Estimasi Biaya</h6>
                <div id="ringkasan"><p class="text-muted mb-0">Pilih kendaraan untuk melihat estimasi biaya.</p></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const form = document.getElementById('formSewa');
    const box = document.getElementById('ringkasan');
    const tombol = document.getElementById('btnSimpan');
    const url = form.dataset.hitungUrl;
    const kolom = ['pelanggan_id', 'kendaraan_id', 'tanggal', 'jam', 'hari'];
    let timer = null;

    // Cegah XSS: semua teks dari server di-escape sebelum ditampilkan
    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const rp = n => 'Rp' + Number(n).toLocaleString('id-ID');
    const baris = (label, nilai, kelas = '') =>
        '<div class="d-flex justify-content-between ' + kelas + '"><span>' + esc(label) + '</span><span>' + nilai + '</span></div>';

    function tampilkan(d) {
        let h = '';
        if (d.servis) h += '<div class="alert alert-warning py-2 small">Kendaraan sedang dalam servis.</div>';
        if (d.bentrok) h += '<div class="alert alert-danger py-2 small">Kendaraan sudah dipesan pada rentang waktu ini. Pilih tanggal lain.</div>';
        h += '<div class="small text-muted mb-2">Batas pengembalian:<br><strong class="text-dark">' + esc(d.selesai) + '</strong></div>';
        h += '<div style="max-height:220px;overflow:auto" class="mb-3"><table class="table table-sm small mb-0"><tbody>';
        d.rincian.forEach(r => {
            h += '<tr><td>' + esc(r.tanggal) + '<div class="text-muted">' + esc(r.tarif) + '</div></td>' +
                 '<td class="text-end align-middle">' + rp(r.harga) + '</td></tr>';
        });
        h += '</tbody></table></div>';
        h += baris('Subtotal', rp(d.subtotal));
        if (d.diskon > 0) {
            h += baris('Diskon member ' + d.persen_diskon + '%', '- ' + rp(d.diskon), 'text-success');
        }
        h += '<hr class="my-2">';
        h += baris('Total', rp(d.total), 'fw-bold fs-5 text-navy');
        box.innerHTML = h;
        tombol.disabled = d.bentrok || d.servis;
    }

    async function hitung() {
        if (!form.elements['kendaraan_id'].value) {
            box.innerHTML = '<p class="text-muted mb-0">Pilih kendaraan untuk melihat estimasi biaya.</p>';
            tombol.disabled = false;
            return;
        }
        const params = new URLSearchParams();
        kolom.forEach(k => { if (form.elements[k]) params.append(k, form.elements[k].value); });
        try {
            const res = await fetch(url + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
            const d = await res.json();
            if (!d.valid) {
                box.innerHTML = '<p class="text-muted mb-0">Lengkapi tanggal, jam, dan lama sewa.</p>';
                return;
            }
            tampilkan(d);
        } catch (e) {
            box.innerHTML = '<p class="text-danger mb-0">Gagal memuat estimasi biaya.</p>';
        }
    }

    form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(hitung, 250); });
    form.addEventListener('change', hitung);
    hitung();
</script>
@endpush

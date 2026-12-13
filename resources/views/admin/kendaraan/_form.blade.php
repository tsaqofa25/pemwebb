{{-- Form bersama untuk tambah & edit kendaraan --}}
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Kendaraan</label>
        <input type="text" name="nama" value="{{ old('nama', $kendaraan->nama) }}"
               class="form-control @error('nama') is-invalid @enderror" placeholder="Toyota Avanza" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
            <option value="mobil" @selected(old('jenis', $kendaraan->jenis) === 'mobil')>Mobil</option>
            <option value="motor" @selected(old('jenis', $kendaraan->jenis) === 'motor')>Motor</option>
        </select>
        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Merk</label>
        <input type="text" name="merk" value="{{ old('merk', $kendaraan->merk) }}"
               class="form-control @error('merk') is-invalid @enderror" required>
        @error('merk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Plat Nomor</label>
        <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $kendaraan->plat_nomor) }}"
               class="form-control text-uppercase @error('plat_nomor') is-invalid @enderror" placeholder="BP 1234 AA" required>
        @error('plat_nomor') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kapasitas (orang)</label>
        <input type="number" name="kapasitas" min="1" value="{{ old('kapasitas', $kendaraan->kapasitas) }}"
               class="form-control @error('kapasitas') is-invalid @enderror" required>
        @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        @if ($kendaraan->status === 'disewa')
            <input type="text" class="form-control" value="Sedang disewa (diatur otomatis)" disabled>
        @else
            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="tersedia" @selected(old('status', $kendaraan->status) === 'tersedia')>Tersedia</option>
                <option value="servis" @selected(old('status', $kendaraan->status) === 'servis')>Servis</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @endif
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga Harian (Senin–Jumat)</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="harga_harian" min="0" value="{{ old('harga_harian', $kendaraan->harga_harian) }}"
                   class="form-control @error('harga_harian') is-invalid @enderror" required>
            @error('harga_harian') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga Weekend & Hari Libur</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="harga_weekend" min="0" value="{{ old('harga_weekend', $kendaraan->harga_weekend) }}"
                   class="form-control @error('harga_weekend') is-invalid @enderror" required>
            @error('harga_weekend') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Foto Kendaraan <span class="text-muted small">(jpg/png/webp, maks. 2 MB)</span></label>
        <input type="file" name="foto" accept="image/*" id="inputFoto"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <img id="previewFoto" class="foto-preview mt-3 {{ $kendaraan->foto ? '' : 'd-none' }}"
             src="{{ $kendaraan->foto ? asset('storage/' . $kendaraan->foto) : '' }}" alt="Pratinjau foto">
    </div>
</div>

@push('scripts')
<script>
    // Tampilkan pratinjau foto sebelum disimpan
    document.getElementById('inputFoto').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('previewFoto');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });
</script>
@endpush

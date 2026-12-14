{{-- Form bersama untuk tambah & edit pelanggan --}}
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}"
               class="form-control @error('nama') is-invalid @enderror" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">NIK (16 digit)</label>
        <input type="text" name="nik" value="{{ old('nik', $pelanggan->nik) }}" maxlength="16" inputmode="numeric"
               class="form-control @error('nik') is-invalid @enderror" required>
        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Nomor HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}"
               class="form-control @error('no_hp') is-invalid @enderror" required>
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" rows="3"
                  class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

@extends('layouts.admin')
@section('title', 'Detail Pelanggan')

@section('content')
@php
    $syarat = \App\Models\Pelanggan::SYARAT_MEMBER;
    $selesai = $pelanggan->jumlahSewaSelesai();
@endphp
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold text-navy mb-1">{{ $pelanggan->nama }}</h5>
                @if ($selesai >= $syarat)
                    <span class="badge badge-member mb-3"><i class="bi bi-star-fill"></i> Member — diskon {{ \App\Models\Pelanggan::PERSEN_DISKON }}%</span>
                @else
                    <span class="badge text-bg-light mb-3">{{ $selesai }}/{{ $syarat }} sewa menuju member</span>
                @endif
                <dl class="mb-0 small">
                    <dt>NIK</dt><dd>{{ $pelanggan->nik }}</dd>
                    <dt>No. HP</dt><dd>{{ $pelanggan->no_hp }}</dd>
                    <dt>Alamat</dt><dd>{{ $pelanggan->alamat }}</dd>
                    <dt>Akun Login</dt><dd>{{ $pelanggan->user?->email ?? 'Tidak punya akun (datang langsung)' }}</dd>
                </dl>
                <a href="{{ route('admin.pelanggan.edit', $pelanggan) }}" class="btn btn-navy btn-sm mt-3">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-semibold mb-3">Riwayat Sewa</h5>
                @if ($riwayat->isEmpty())
                    <p class="text-muted mb-0">Pelanggan ini belum pernah menyewa.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Kode</th><th>Kendaraan</th><th>Mulai</th><th>Total</th><th>Status</th></tr></thead>
                            <tbody>
                            @foreach ($riwayat as $t)
                                @php $warna = ['menunggu' => 'warning', 'disewa' => 'primary', 'selesai' => 'success', 'batal' => 'secondary'][$t->status]; @endphp
                                <tr>
                                    <td>{{ $t->kode }}</td>
                                    <td>{{ $t->kendaraan->nama }}</td>
                                    <td>{{ $t->waktu_mulai->format('d/m/Y H:i') }}</td>
                                    <td>Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                                    <td><span class="badge text-bg-{{ $warna }}">{{ ucfirst($t->status) }}</span></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $riwayat->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
<a href="{{ route('admin.pelanggan.index') }}" class="btn btn-light mt-4"><i class="bi bi-arrow-left"></i> Kembali</a>
@endsection

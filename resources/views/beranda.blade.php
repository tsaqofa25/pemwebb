@extends('layouts.app')
@section('title', 'Sewa Mobil & Motor Wisata')

@section('nav_links')
    <li class="nav-item"><a class="nav-link" href="#kendaraan">Kendaraan</a></li>
    <li class="nav-item"><a class="nav-link" href="#tarif">Tarif</a></li>
    <li class="nav-item"><a class="nav-link" href="#member">Member</a></li>
    <li class="nav-item"><a class="nav-link" href="#cara-sewa">Cara Sewa</a></li>
    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
@endsection

@php
    // Tombol "Sewa": admin ke form transaksi admin, pengunjung/pelanggan ke form sewa pelanggan
    // (pengunjung yang belum login otomatis diarahkan ke halaman masuk, lalu kembali ke form ini)
    $urlSewa = fn ($id) => auth()->check() && auth()->user()->isAdmin()
        ? route('admin.transaksi.create', ['kendaraan' => $id])
        : route('pelanggan.sewa.create', ['kendaraan' => $id]);

    $persenDiskon = \App\Models\Pelanggan::PERSEN_DISKON;
    $syaratMember = \App\Models\Pelanggan::SYARAT_MEMBER;
    $persenDenda = \App\Services\TransaksiService::PERSEN_DENDA;
    $wa = config('traventure.whatsapp');
    $pesanWa = rawurlencode('Halo Traventure, saya ingin bertanya tentang sewa kendaraan.');
@endphp

@section('content')
{{-- ================= HERO ================= --}}
<section class="hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge badge-member px-3 py-2 mb-3"><i class="bi bi-stars me-1"></i> Travel Beyond Limits</span>
                <h1 class="fw-bold display-4 mb-3">Jelajahi Setiap Sudut Kota,<br><span class="text-orange">Tanpa Batas.</span></h1>
                <p class="lead text-white-50 mb-4">
                    Sewa mobil dan motor wisata dengan harga transparan, estimasi biaya langsung,
                    dan diskon untuk pelanggan setia.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-5">
                    <a href="#kendaraan" class="btn btn-orange btn-lg px-4">Lihat Kendaraan</a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">Daftar Gratis</a>
                    @endguest
                </div>
                <div class="d-flex flex-wrap gap-4">
                    <div class="hero-stat"><strong>{{ $totalKendaraan }}</strong><span>Unit Kendaraan</span></div>
                    <div class="hero-stat"><strong>{{ $totalSelesai }}</strong><span>Perjalanan Selesai</span></div>
                    <div class="hero-stat"><strong>{{ $persenDiskon }}%</strong><span>Diskon Member</span></div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-card text-center">
                    <img src="{{ asset('images/logo-traventure.png') }}" alt="Traventure" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= KEUNGGULAN ================= --}}
<section class="py-5">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="section-title">Mengapa <span>Traventure?</span></h2>
            <p class="section-sub mt-2">Sewa kendaraan tanpa biaya tersembunyi dan tanpa ribet.</p>
        </div>
        <div class="row g-4">
            @foreach ([
                ['bi-calculator', 'Estimasi Biaya Langsung', 'Lihat rincian tarif tiap hari sebelum memesan. Tidak ada kejutan di akhir.'],
                ['bi-calendar-event', 'Tarif Weekend & Libur Jelas', 'Harga Sabtu, Minggu, dan hari libur nasional dihitung otomatis dan transparan.'],
                ['bi-star', 'Diskon Member ' . $persenDiskon . '%', 'Pelanggan setia otomatis mendapat potongan harga di setiap sewa berikutnya.'],
                ['bi-receipt', 'Nota Digital', 'Setiap sewa selesai dilengkapi nota yang bisa dicetak atau disimpan sebagai PDF.'],
            ] as [$ikon, $judul, $isi])
                <div class="col-md-6 col-lg-3">
                    <div class="card fitur-card shadow-sm">
                        <div class="card-body p-4">
                            <div class="fitur-icon"><i class="bi {{ $ikon }}"></i></div>
                            <h6 class="fw-semibold text-navy">{{ $judul }}</h6>
                            <p class="text-muted small mb-0">{{ $isi }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= KENDARAAN ================= --}}
<section id="kendaraan" class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-4">
            <h2 class="section-title">Pilih <span>Kendaraanmu</span></h2>
            <p class="section-sub mt-2">Dari mobil keluarga hingga motor lincah untuk menjelajah kota.</p>
        </div>

        <div class="d-flex justify-content-center gap-2 mb-4">
            <button class="filter-btn active" data-filter="semua">Semua</button>
            <button class="filter-btn" data-filter="mobil"><i class="bi bi-car-front me-1"></i> Mobil</button>
            <button class="filter-btn" data-filter="motor"><i class="bi bi-scooter me-1"></i> Motor</button>
        </div>

        <div class="row g-4">
            @forelse ($kendaraan as $k)
                <div class="col-sm-6 col-lg-4 col-xl-3 item-kendaraan" data-jenis="{{ $k->jenis }}">
                    <div class="card vehicle-card shadow-sm">
                        @if ($k->foto)
                            <img src="{{ asset('storage/' . $k->foto) }}" alt="{{ $k->nama }}" class="vehicle-img">
                        @else
                            <div class="vehicle-ph">
                                <i class="bi {{ $k->jenis === 'mobil' ? 'bi-car-front-fill' : 'bi-scooter' }}"></i>
                            </div>
                        @endif
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="fw-bold text-navy mb-0">{{ $k->nama }}</h6>
                                <span class="badge text-bg-{{ $k->status === 'tersedia' ? 'success' : 'warning' }}">
                                    {{ $k->status === 'tersedia' ? 'Tersedia' : 'Sedang disewa' }}
                                </span>
                            </div>
                            <div class="small text-muted mb-3">
                                {{ $k->merk }} &bull; <i class="bi bi-people"></i> {{ $k->kapasitas }} orang
                            </div>
                            <div class="harga">Rp{{ number_format($k->harga_harian, 0, ',', '.') }}
                                <small class="text-muted fw-normal fs-6">/hari</small></div>
                            <div class="small text-muted mb-3">
                                Weekend & libur: Rp{{ number_format($k->harga_weekend, 0, ',', '.') }}
                            </div>
                            <a href="{{ $urlSewa($k->id) }}" class="btn btn-orange w-100 mt-auto">Sewa Sekarang</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Belum ada kendaraan tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ================= TARIF ================= --}}
<section id="tarif" class="py-5">
    <div class="container py-3">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Tarif yang <span>Transparan</span></h2>
                <p class="text-muted mt-3">
                    Setiap kendaraan punya dua tarif: <strong>harga harian</strong> untuk Senin&ndash;Jumat dan
                    <strong>harga weekend</strong> untuk Sabtu, Minggu, serta hari libur nasional.
                    Sistem menghitung tarif tiap hari sewa secara otomatis.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <div class="kontak-ikon"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <div class="fw-semibold text-navy">Denda keterlambatan</div>
                        <div class="small text-muted">
                            {{ $persenDenda }}% dari harga harian untuk setiap jam keterlambatan
                            pengembalian (dibulatkan ke atas per jam).
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold text-navy mb-3"><i class="bi bi-calendar-heart me-1"></i> Hari libur mendatang (tarif weekend berlaku)</h6>
                        @forelse ($hariLibur as $h)
                            <div class="libur-item mb-2 d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">{{ $h->keterangan }}</span>
                                <span class="small text-muted">{{ $h->tanggal->translatedFormat('l, d F Y') }}</span>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada hari libur terdaftar.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MEMBER ================= --}}
<section id="member" class="py-5">
    <div class="container">
        <div class="member-box p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge badge-member px-3 py-2 mb-3"><i class="bi bi-star-fill me-1"></i> Program Member</span>
                    <h2 class="fw-bold">Makin Sering Sewa, <span class="text-orange">Makin Hemat</span></h2>
                    <p class="text-white-50 mb-2">
                        Selesaikan <strong class="text-white">{{ $syaratMember }} kali sewa</strong> dan nikmati
                        <strong class="text-white">diskon {{ $persenDiskon }}%</strong> di setiap penyewaan berikutnya.
                        Otomatis, tanpa kode promo dan tanpa daftar tambahan.
                    </p>
                    <p class="small text-white-50 mb-0">
                        Contoh: sewa senilai Rp1.000.000 cukup membayar Rp{{ number_format(1000000 - 1000000 * $persenDiskon / 100, 0, ',', '.') }}.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-orange btn-lg px-4">Daftar &amp; Mulai Kumpulkan Sewa</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-orange btn-lg px-4">Lihat Progres Saya</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= CARA SEWA ================= --}}
<section id="cara-sewa" class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="section-title">Cara <span>Menyewa</span></h2>
            <p class="section-sub mt-2">Empat langkah mudah dari pesan sampai pulang.</p>
        </div>
        <div class="row g-4 text-center">
            @foreach ([
                ['Daftar Akun', 'Buat akun gratis dengan NIK dan nomor HP Anda.'],
                ['Pilih & Pesan', 'Pilih kendaraan, tanggal, dan lama sewa. Biaya langsung terlihat.'],
                ['Ambil Kendaraan', 'Datang ke kantor kami pada jadwal yang dipilih untuk serah terima.'],
                ['Kembalikan & Nota', 'Kembalikan tepat waktu dan terima nota digital Anda.'],
            ] as $i => [$judul, $isi])
                <div class="col-sm-6 col-lg-3">
                    <div class="step-num">{{ $i + 1 }}</div>
                    <h6 class="fw-semibold text-navy">{{ $judul }}</h6>
                    <p class="text-muted small mb-0">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= KONTAK ================= --}}
<section id="kontak" class="py-5">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="section-title">Hubungi <span>Kami</span></h2>
            <p class="section-sub mt-2">Ada pertanyaan sebelum menyewa? Kami siap membantu.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach ([
                ['bi-geo-alt', 'Alamat', config('traventure.alamat')],
                ['bi-telephone', 'Telepon / WhatsApp', config('traventure.telepon')],
                ['bi-envelope', 'Email', config('traventure.email')],
                ['bi-clock', 'Jam Operasional', config('traventure.jam_buka')],
            ] as [$ikon, $judul, $isi])
                <div class="col-sm-6 col-lg-3">
                    <div class="d-flex gap-3">
                        <div class="kontak-ikon"><i class="bi {{ $ikon }}"></i></div>
                        <div>
                            <div class="fw-semibold text-navy">{{ $judul }}</div>
                            <div class="small text-muted">{{ $isi }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Tombol WhatsApp melayang --}}
<a href="https://wa.me/{{ $wa }}?text={{ $pesanWa }}" target="_blank" rel="noopener" class="wa-float" title="Chat via WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
@endsection

@push('scripts')
<script>
    // Filter kendaraan (Semua / Mobil / Motor)
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const jenis = btn.dataset.filter;
            document.querySelectorAll('.item-kendaraan').forEach(item => {
                item.classList.toggle('d-none', jenis !== 'semua' && item.dataset.jenis !== jenis);
            });
        });
    });
</script>
@endpush

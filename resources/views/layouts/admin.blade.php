<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Admin Traventure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/traventure.css') }}" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    {{-- Sidebar: tampil tetap di layar lebar, jadi menu geser di HP --}}
    <aside class="sidebar offcanvas-md offcanvas-start p-3" id="sidebarAdmin">
        <div class="d-flex justify-content-between align-items-center mb-4 px-2">
            <a href="{{ route('admin.dashboard') }}" class="brand fs-4">TR<span class="text-orange">A</span>VENTURE</a>
            <button type="button" class="btn-close btn-close-white d-md-none"
                    data-bs-dismiss="offcanvas" data-bs-target="#sidebarAdmin"></button>
        </div>

        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            {{-- Menu berikut diaktifkan pada tahap selanjutnya --}}
            <a href="{{ route('admin.kendaraan.index') }}"
               class="nav-link {{ request()->routeIs('admin.kendaraan.*') ? 'active' : '' }}">
                <i class="bi bi-car-front me-2"></i> Kendaraan
            </a>
            <a href="{{ route('admin.pelanggan.index') }}"
               class="nav-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Pelanggan
            </a>
            <a href="{{ route('admin.hari-libur.index') }}"
               class="nav-link {{ request()->routeIs('admin.hari-libur.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event me-2"></i> Hari Libur
            </a>
            <a href="{{ route('admin.transaksi.index') }}"
               class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                <i class="bi bi-receipt me-2"></i> Transaksi
            </a>
            <a href="{{ route('admin.pengembalian.index') }}"
               class="nav-link {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-return-left me-2"></i> Pengembalian
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 px-2">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </aside>

    <main class="flex-grow-1 min-vh-100">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-navy d-md-none" data-bs-toggle="offcanvas" data-bs-target="#sidebarAdmin">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-semibold text-navy">@yield('title')</h5>
            </div>
            <span class="small text-muted"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
        </header>

        <div class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

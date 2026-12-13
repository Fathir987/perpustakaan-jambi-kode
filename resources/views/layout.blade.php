<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Web Perpustakaan Jambi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    @auth
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="menu">
        <div class="p-3 w-100">
            <h5 class="angka mb-4"><i class="bi bi-book-half"></i> Web Perpustakaan Jambi</h5>
            <nav class="nav flex-column gap-1">
                @php
                    $menu = [
                        ['/', 'Dashboard', 'grid'], ['buku', 'Data Buku', 'book'], ['kategori', 'Data Kategori', 'tags'],
                        ['anggota', 'Data Anggota', 'people'], ['peminjaman', 'Data Peminjaman', 'journal-arrow-up'],
                        ['pengembalian', 'Data Pengembalian', 'journal-check'], ['laporan', 'Laporan', 'printer'],
                        ['profil', 'Profil', 'person'],
                    ];
                    if (auth()->user()->role === 'admin') $menu[] = ['pengguna', 'Pengguna', 'person-gear'];
                @endphp
                @foreach ($menu as [$url, $label, $ikon])
                    <a class="nav-link {{ request()->is($url, "$url/*") ? 'active' : '' }}" href="{{ url($url) }}"><i class="bi bi-{{ $ikon }} me-2"></i>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </aside>
    @endauth
    <div class="flex-grow-1" style="min-width:0">
        @auth
        <header class="topbar d-flex align-items-center gap-2 p-3">
            <button class="btn btn-sm btn-light d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <span class="me-auto">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
            <form method="post" action="{{ route('logout') }}">@csrf <button class="btn btn-sm btn-light">Keluar</button></form>
        </header>
        @endauth
        <main class="p-3 p-md-4">
            @if (session('sukses')) <div class="alert alert-success">{{ session('sukses') }}</div> @endif
            @if (session('gagal')) <div class="alert alert-danger">{{ session('gagal') }}</div> @endif
            @if ($errors->any())
                <div class="alert alert-danger">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif
            @yield('isi')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('script')
</body>
</html>

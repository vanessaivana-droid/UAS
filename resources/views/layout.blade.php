<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD') | ITBSS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark institutional-navbar sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex flex-column fw-bold" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
                <span class="brand-title">SIAKAD ITBSS</span>
                <small class="brand-subtitle">Sistem Informasi Akademik</small>
            </a>

            <button class="navbar-toggler menu-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
                Menu
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                @auth
                    <ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                Beranda
                            </a>
                        </li>

                        @if (auth()->user()->role === 'dosen')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}" href="{{ route('dosen.index') }}">
                                    Dosen
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                                    Mahasiswa
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('jurusan.*', 'matakuliah.*', 'kelas.*', 'krs.*') ? 'active' : '' }}"
                                    href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Akademik
                                </a>
                                <ul class="dropdown-menu shadow-sm border-0">
                                    <li><a class="dropdown-item" href="{{ route('jurusan.index') }}">Jurusan</a></li>
                                    <li><a class="dropdown-item" href="{{ route('matakuliah.index') }}">Mata Kuliah</a></li>
                                    <li><a class="dropdown-item" href="{{ route('kelas.index') }}">Kelas</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('krs.index') }}">KRS</a></li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('krs.mine*') ? 'active' : '' }}" href="{{ route('krs.mine') }}">
                                    KRS Saya
                                </a>
                            </li>
                        @endif
                    </ul>

                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li>
                                <span class="dropdown-item-text small text-muted text-capitalize">
                                    Role: {{ auth()->user()->role }}
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <div class="ms-auto d-flex gap-2">
                        <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-sm btn-light text-primary" href="{{ route('register') }}">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-4 py-lg-5">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success auto-dismiss-alert shadow-sm" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger auto-dismiss-alert shadow-sm" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger auto-dismiss-alert shadow-sm" role="alert">
                    <div class="fw-semibold mb-1">Periksa kembali data berikut:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="border-top bg-white py-4 mt-auto">
        <div class="container text-center text-muted small">
            Sistem Informasi Akademik ITBSS &copy; {{ date('Y') }}
        </div>
    </footer>
</body>
</html>

@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Portal Akademik</span>
            <h1 class="h3 mb-2">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="text-muted mb-0">
                @if (auth()->user()->role === 'dosen')
                    Ringkasan data akademik dan pengajuan KRS terbaru.
                @else
                    Ringkasan personal KRS dan beban studi Anda.
                @endif
            </p>
        </div>
        <span class="badge role-badge text-capitalize">{{ auth()->user()->role }}</span>
    </div>

    @if (auth()->user()->role === 'mahasiswa' && ! $mahasiswaProfile)
        <div class="alert alert-info auto-dismiss-alert border-0 shadow-sm mb-4">
            Profil mahasiswa belum tertaut. Pastikan nama akun sama dengan nama lengkap pada data mahasiswa
            agar statistik personal dan KRS dapat ditampilkan.
        </div>
    @endif

    <div class="card dashboard-overview shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="h5 mb-1">Ringkasan</h2>
                    <p class="text-muted small mb-0">
                        Informasi utama yang paling sering dibutuhkan pada portal akademik.
                    </p>
                </div>
                <div class="dashboard-actions">
                    @if (auth()->user()->role === 'dosen')
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('krs.index') }}">Kelola KRS</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('kelas.index') }}">Kelola Kelas</a>
                    @else
                        <a class="btn btn-primary btn-sm" href="{{ route('krs.mine') }}">Lihat KRS Saya</a>
                    @endif
                </div>
            </div>

            <div class="dashboard-metrics">
                @foreach ($stats as $stat)
                    <div class="metric-item">
                        <span class="metric-label">{{ $stat['label'] }}</span>
                        <strong class="metric-value">{{ $stat['value'] }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 py-3">
            <div>
                <h2 class="h5 mb-1">Aktivitas KRS Terbaru</h2>
                <p class="text-muted small mb-0">Ringkasan pengajuan KRS terbaru.</p>
            </div>
            <a class="btn btn-sm btn-outline-primary"
                href="{{ auth()->user()->role === 'dosen' ? route('krs.index') : route('krs.mine') }}">
                Lihat KRS
            </a>
        </div>
        <div class="card-body p-0">
            @if ($recentKrs->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                @if (auth()->user()->role === 'dosen')
                                    <th>Mahasiswa</th>
                                @endif
                                <th>Periode</th>
                                <th>Total SKS</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentKrs as $item)
                                <tr>
                                    @if (auth()->user()->role === 'dosen')
                                        <td>{{ $item->mahasiswa?->Fullname ?? '-' }}</td>
                                    @endif
                                    <td>{{ $item->tahun_ajaran }} - {{ ucfirst($item->semester) }}</td>
                                    <td>{{ $item->total_sks }} SKS</td>
                                    <td><span class="badge status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

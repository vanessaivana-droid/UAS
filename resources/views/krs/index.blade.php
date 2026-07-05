@extends('layout')

@section('title', auth()->user()->role === 'dosen' ? 'KRS' : 'KRS Saya')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Akademik</span>
            <h1 class="h3 mb-1">{{ auth()->user()->role === 'dosen' ? 'Kartu Rencana Studi' : 'KRS Saya' }}</h1>
            <p class="text-muted mb-0">
                {{ auth()->user()->role === 'dosen'
                    ? 'Kelola pengajuan mata kuliah dan status persetujuan mahasiswa.'
                    : 'Pantau mata kuliah dan status persetujuan rencana studi Anda.' }}
            </p>
        </div>
        @if (auth()->user()->role === 'dosen')
            <a class="btn btn-primary" href="{{ route('krs.create') }}">Buat KRS</a>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($krs->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Periode</th>
                                <th>Kelas</th>
                                <th>Total SKS</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($krs as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->mahasiswa?->Fullname ?? '-' }}</div>
                                        <small class="text-muted">{{ $item->mahasiswa?->NIM ?? '-' }}</small>
                                    </td>
                                    <td>{{ $item->tahun_ajaran }}<br><small class="text-muted">{{ ucfirst($item->semester) }}</small></td>
                                    <td>{{ $item->details_count }}</td>
                                    <td>{{ $item->total_sks }} SKS</td>
                                    <td><span class="badge status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a class="btn btn-sm btn-outline-primary"
                                                href="{{ auth()->user()->role === 'dosen'
                                                    ? route('krs.show', $item)
                                                    : route('krs.mine.show', $item) }}">
                                                Detail
                                            </a>
                                            @if (auth()->user()->role === 'dosen')
                                                <form action="{{ route('krs.destroy', $item) }}" method="POST"
                                                    data-confirm="Hapus KRS ini dan seluruh detailnya?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

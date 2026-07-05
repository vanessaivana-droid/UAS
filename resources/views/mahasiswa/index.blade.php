@extends('layout')

@section('title', 'Mahasiswa')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Data Master</span>
            <h1 class="h3 mb-1">Mahasiswa</h1>
            <p class="text-muted mb-0">Kelola identitas mahasiswa yang terdaftar.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($mahasiswa->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIM / NISN</th>
                                <th>Tempat, Tanggal Lahir</th>
                                <th>Alamat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mahasiswa as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $item->Fullname }}</td>
                                    <td>{{ $item->NIM }}<br><small class="text-muted">{{ $item->NIDN }}</small></td>
                                    <td>{{ $item->Tempat_Lahir }}, {{ $item->Tanggal_Lahir?->format('d M Y') ?? '-' }}</td>
                                    <td>{{ Str::limit($item->Alamat, 55) }}</td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('mahasiswa.edit', $item) }}">Edit</a>
                                            <form action="{{ route('mahasiswa.destroy', $item) }}" method="POST"
                                                data-confirm="Hapus data mahasiswa ini beserta KRS terkait?">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                            </form>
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

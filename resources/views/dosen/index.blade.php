@extends('layout')

@section('title', 'Dosen')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Data Master</span>
            <h1 class="h3 mb-1">Dosen</h1>
            <p class="text-muted mb-0">Kelola data tenaga pengajar dan jurusan utama.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('dosen.create') }}">Tambah Dosen</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($dosen->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIP / NIDN</th>
                                <th>Pendidikan</th>
                                <th>Jurusan</th>
                                <th>Tempat, Tanggal Lahir</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dosen as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->Fullname }}</div>
                                        <small class="text-muted">{{ Str::limit($item->Alamat, 45) }}</small>
                                    </td>
                                    <td>{{ $item->NIP }}<br><small class="text-muted">{{ $item->NIDN }}</small></td>
                                    <td>{{ $item->Pendidikan_Terakhir }}</td>
                                    <td>{{ $item->jurusan?->Nama_Jurusan ?? $item->Jurusan_id }}</td>
                                    <td>
                                        {{ $item->Tempat_Lahir }},
                                        {{ $item->Tanggal_Lahir?->format('d M Y') ?? '-' }}
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('dosen.edit', $item) }}">Edit</a>
                                            <form action="{{ route('dosen.destroy', $item) }}" method="POST"
                                                data-confirm="Hapus data dosen ini?">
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

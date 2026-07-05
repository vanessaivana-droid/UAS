@extends('layout')

@section('title', 'Mata Kuliah')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Akademik</span>
            <h1 class="h3 mb-1">Mata Kuliah</h1>
            <p class="text-muted mb-0">Kelola mata kuliah, bobot SKS, dan dosen pengampu.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('matakuliah.create') }}">Tambah Mata Kuliah</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($matakuliah->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th>Jurusan</th>
                                <th>SKS</th>
                                <th>Dosen Pengampu</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($matakuliah as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge text-bg-primary">{{ $item->Kode_Mata_Kuliah }}</span></td>
                                    <td class="fw-semibold">{{ $item->Nama_Mata_Kuliah }}</td>
                                    <td>{{ $item->jurusan?->Nama_Jurusan ?? '-' }}</td>
                                    <td>{{ $item->SKS }}</td>
                                    <td>{{ $item->dosen?->Fullname ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('matakuliah.edit', $item) }}">Edit</a>
                                            <form action="{{ route('matakuliah.destroy', $item) }}" method="POST"
                                                data-confirm="Hapus mata kuliah ini?">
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

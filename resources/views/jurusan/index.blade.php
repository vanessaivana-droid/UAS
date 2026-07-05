@extends('layout')

@section('title', 'Jurusan')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Data Master</span>
            <h1 class="h3 mb-1">Jurusan</h1>
            <p class="text-muted mb-0">Kelola program studi dan kode jurusan.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('jurusan.create') }}">Tambah Jurusan</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($jurusan->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Jurusan</th>
                                <th>Nama Jurusan</th>
                                <th>Dibuat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jurusan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge text-bg-primary">{{ $item->Kode_Jurusan }}</span></td>
                                    <td class="fw-semibold">{{ $item->Nama_Jurusan }}</td>
                                    <td>{{ $item->created_at?->format('d M Y') }}</td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('jurusan.edit', $item) }}">Edit</a>
                                            <form action="{{ route('jurusan.destroy', $item) }}" method="POST"
                                                data-confirm="Hapus jurusan ini?">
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

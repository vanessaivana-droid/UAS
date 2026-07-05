@extends('layout')

@section('title', 'Edit Jurusan')

@section('content')
    <div class="form-page">
        <div class="page-header mb-4">
            <div>
                <span class="eyebrow">Data Master</span>
                <h1 class="h3 mb-1">Edit Jurusan</h1>
                <p class="text-muted mb-0">Perbarui kode atau nama jurusan.</p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('jurusan.update', $jurusan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="Kode_Jurusan">Kode Jurusan</label>
                        <input class="form-control" id="Kode_Jurusan" name="Kode_Jurusan"
                            value="{{ old('Kode_Jurusan', $jurusan->Kode_Jurusan) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="Nama_Jurusan">Nama Jurusan</label>
                        <input class="form-control" id="Nama_Jurusan" name="Nama_Jurusan"
                            value="{{ old('Nama_Jurusan', $jurusan->Nama_Jurusan) }}" required>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                        <a class="btn btn-secondary" href="{{ route('jurusan.index') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

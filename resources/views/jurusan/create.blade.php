@extends('layout')

@section('title', 'Tambah Jurusan')

@section('content')
    <div class="form-page">
        <div class="page-header mb-4">
            <div>
                <span class="eyebrow">Data Master</span>
                <h1 class="h3 mb-1">Tambah Jurusan</h1>
                <p class="text-muted mb-0">Tambahkan program studi ke dalam sistem.</p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('jurusan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="Kode_Jurusan">Kode Jurusan</label>
                        <input class="form-control" id="Kode_Jurusan" name="Kode_Jurusan"
                            value="{{ old('Kode_Jurusan') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="Nama_Jurusan">Nama Jurusan</label>
                        <input class="form-control" id="Nama_Jurusan" name="Nama_Jurusan"
                            value="{{ old('Nama_Jurusan') }}" required>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                        <a class="btn btn-secondary" href="{{ route('jurusan.index') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

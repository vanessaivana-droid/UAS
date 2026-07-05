@extends('layout')

@section('title', 'Edit Mata Kuliah')

@section('content')
    <div class="form-page">
        <div class="page-header mb-4">
            <div>
                <span class="eyebrow">Akademik</span>
                <h1 class="h3 mb-1">Edit Mata Kuliah</h1>
                <p class="text-muted mb-0">Perbarui data {{ $matakuliah->Nama_Mata_Kuliah }}.</p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('matakuliah.update', $matakuliah) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="Jurusan_Id">Jurusan</label>
                            <select class="form-select" id="Jurusan_Id" name="Jurusan_Id" required>
                                <option value="">Pilih jurusan</option>
                                @foreach ($jurusan as $item)
                                    <option value="{{ $item->id }}"
                                        @selected(old('Jurusan_Id', $matakuliah->Jurusan_Id) == $item->id)>
                                        {{ $item->Kode_Jurusan }} - {{ $item->Nama_Jurusan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Dosen_Id">Dosen Pengampu</label>
                            <select class="form-select" id="Dosen_Id" name="Dosen_Id" required>
                                <option value="">Pilih dosen</option>
                                @foreach ($dosen as $item)
                                    <option value="{{ $item->id }}"
                                        @selected(old('Dosen_Id', $matakuliah->Dosen_Id) == $item->id)>
                                        {{ $item->Fullname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="Kode_Mata_Kuliah">Kode Mata Kuliah</label>
                            <input class="form-control" id="Kode_Mata_Kuliah" name="Kode_Mata_Kuliah"
                                value="{{ old('Kode_Mata_Kuliah', $matakuliah->Kode_Mata_Kuliah) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Nama_Mata_Kuliah">Nama Mata Kuliah</label>
                            <input class="form-control" id="Nama_Mata_Kuliah" name="Nama_Mata_Kuliah"
                                value="{{ old('Nama_Mata_Kuliah', $matakuliah->Nama_Mata_Kuliah) }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" for="SKS">SKS</label>
                            <input class="form-control" id="SKS" type="number" name="SKS"
                                value="{{ old('SKS', $matakuliah->SKS) }}" min="1" max="12" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                        <a class="btn btn-secondary" href="{{ route('matakuliah.index') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

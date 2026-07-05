@extends('layout')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="form-page">
        <div class="page-header mb-4">
            <div>
                <span class="eyebrow">Data Master</span>
                <h1 class="h3 mb-1">Edit Mahasiswa</h1>
                <p class="text-muted mb-0">Perbarui data {{ $mahasiswa->Fullname }}.</p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="Fullname">Nama Lengkap</label>
                            <input class="form-control" id="Fullname" name="Fullname"
                                value="{{ old('Fullname', $mahasiswa->Fullname) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="NIM">NIM</label>
                            <input class="form-control" id="NIM" name="NIM"
                                value="{{ old('NIM', $mahasiswa->NIM) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="NIDN">NISN</label>
                            <input class="form-control" id="NIDN" name="NIDN"
                                value="{{ old('NIDN', $mahasiswa->NIDN) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Tempat_Lahir">Tempat Lahir</label>
                            <input class="form-control" id="Tempat_Lahir" name="Tempat_Lahir"
                                value="{{ old('Tempat_Lahir', $mahasiswa->Tempat_Lahir) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Tanggal_Lahir">Tanggal Lahir</label>
                            <input class="form-control" id="Tanggal_Lahir" type="date" name="Tanggal_Lahir"
                                value="{{ old('Tanggal_Lahir', $mahasiswa->Tanggal_Lahir?->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="Alamat">Alamat</label>
                            <textarea class="form-control" id="Alamat" name="Alamat" rows="3" required>{{ old('Alamat', $mahasiswa->Alamat) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                        <a class="btn btn-secondary" href="{{ route('mahasiswa.index') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

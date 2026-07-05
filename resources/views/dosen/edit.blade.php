@extends('layout')

@section('title', 'Edit Dosen')

@section('content')
    <div class="form-page">
        <div class="page-header mb-4">
            <div>
                <span class="eyebrow">Data Master</span>
                <h1 class="h3 mb-1">Edit Dosen</h1>
                <p class="text-muted mb-0">Perbarui data {{ $dosen->Fullname }}.</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('dosen.update', $dosen) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="Fullname">Nama Lengkap</label>
                            <input class="form-control" id="Fullname" name="Fullname"
                                value="{{ old('Fullname', $dosen->Fullname) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="NIP">NIP</label>
                            <input class="form-control" id="NIP" name="NIP" value="{{ old('NIP', $dosen->NIP) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="NIDN">NIDN</label>
                            <input class="form-control" id="NIDN" name="NIDN" value="{{ old('NIDN', $dosen->NIDN) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Pendidikan_Terakhir">Pendidikan Terakhir</label>
                            <input class="form-control" id="Pendidikan_Terakhir" name="Pendidikan_Terakhir"
                                value="{{ old('Pendidikan_Terakhir', $dosen->Pendidikan_Terakhir) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Jurusan_id">Jurusan Utama</label>
                            <select class="form-select" id="Jurusan_id" name="Jurusan_id" required>
                                <option value="">Pilih jurusan</option>
                                @foreach ($jurusan as $item)
                                    <option value="{{ $item->id }}"
                                        @selected(old('Jurusan_id', $dosen->Jurusan_id) == $item->id)>
                                        {{ $item->Kode_Jurusan }} - {{ $item->Nama_Jurusan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Tempat_Lahir">Tempat Lahir</label>
                            <input class="form-control" id="Tempat_Lahir" name="Tempat_Lahir"
                                value="{{ old('Tempat_Lahir', $dosen->Tempat_Lahir) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Tanggal_Lahir">Tanggal Lahir</label>
                            <input class="form-control" id="Tanggal_Lahir" type="date" name="Tanggal_Lahir"
                                value="{{ old('Tanggal_Lahir', $dosen->Tanggal_Lahir?->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="Alamat">Alamat</label>
                            <textarea class="form-control" id="Alamat" name="Alamat" rows="3" required>{{ old('Alamat', $dosen->Alamat) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                        <a class="btn btn-secondary" href="{{ route('dosen.index') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

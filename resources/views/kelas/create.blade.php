@extends('layout')

@section('title', 'Tambah Kelas')

@section('content')
    <div class="form-page">
        <div class="page-header mb-4">
            <div>
                <span class="eyebrow">Akademik</span>
                <h1 class="h3 mb-1">Tambah Kelas</h1>
                <p class="text-muted mb-0">Atur mata kuliah, dosen, jadwal, dan kapasitas kelas.</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('kelas.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="kode_kelas">Kode Kelas</label>
                            <input class="form-control" id="kode_kelas" name="kode_kelas"
                                value="{{ old('kode_kelas') }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="kode_mata_kuliah">Mata Kuliah</label>
                            <select class="form-select" id="kode_mata_kuliah" name="kode_mata_kuliah" required>
                                <option value="">Pilih mata kuliah</option>
                                @foreach ($mataKuliah as $item)
                                    <option value="{{ $item->id }}" @selected(old('kode_mata_kuliah') == $item->id)>
                                        {{ $item->Kode_Mata_Kuliah }} - {{ $item->Nama_Mata_Kuliah }} ({{ $item->SKS }} SKS)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="kode_dosen">Dosen Pengajar</label>
                            <select class="form-select" id="kode_dosen" name="kode_dosen" required>
                                <option value="">Pilih dosen</option>
                                @foreach ($dosen as $item)
                                    <option value="{{ $item->id }}" @selected(old('kode_dosen') == $item->id)>
                                        {{ $item->Fullname }} - {{ $item->NIDN }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="hari">Hari</label>
                            <select class="form-select" id="hari" name="hari" required>
                                <option value="">Pilih hari</option>
                                @foreach ($hari as $value => $label)
                                    <option value="{{ $value }}" @selected(old('hari') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="jam">Jam</label>
                            <select class="form-select" id="jam" name="jam" required>
                                <option value="">Pilih jam</option>
                                @foreach ($jam as $item)
                                    <option value="{{ $item }}" @selected(old('jam') === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="tahun_ajaran">Tahun Ajaran</label>
                            <input class="form-control" id="tahun_ajaran" name="tahun_ajaran"
                                value="{{ old('tahun_ajaran') }}" placeholder="2026/2027" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="ruang_kelas">Ruang Kelas</label>
                            <input class="form-control" id="ruang_kelas" name="ruang_kelas"
                                value="{{ old('ruang_kelas') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="jumlah_max">Kapasitas Maksimum</label>
                            <input class="form-control" id="jumlah_max" type="number" name="jumlah_max"
                                value="{{ old('jumlah_max') }}" min="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label d-block">Semester</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" id="semester_ganjil" type="radio" name="semester"
                                        value="ganjil" @checked(old('semester', 'ganjil') === 'ganjil') required>
                                    <label class="form-check-label" for="semester_ganjil">Ganjil</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" id="semester_genap" type="radio" name="semester"
                                        value="genap" @checked(old('semester') === 'genap') required>
                                    <label class="form-check-label" for="semester_genap">Genap</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                        <a class="btn btn-secondary" href="{{ route('kelas.index') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

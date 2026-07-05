@extends('layout')

@section('title', 'Buat KRS')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Akademik</span>
            <h1 class="h3 mb-1">Buat Kartu Rencana Studi</h1>
            <p class="text-muted mb-0">Pilih mahasiswa, periode, dan kelas yang akan diambil.</p>
        </div>
    </div>

    <form action="{{ route('krs.store') }}" method="POST">
        @csrf
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-lg-6">
                        <label class="form-label" for="kode_mahasiswa">Mahasiswa</label>
                        <select class="form-select" id="kode_mahasiswa" name="kode_mahasiswa" required>
                            <option value="">Pilih mahasiswa</option>
                            @foreach ($mahasiswa as $item)
                                <option value="{{ $item->id }}" @selected(old('kode_mahasiswa') == $item->id)>
                                    {{ $item->NIM }} - {{ $item->Fullname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label" for="tahun_ajaran">Tahun Ajaran</label>
                        <input class="form-control" id="tahun_ajaran" name="tahun_ajaran"
                            value="{{ old('tahun_ajaran') }}" placeholder="2026/2027" required>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label" for="semester">Semester</label>
                        <select class="form-select" id="semester" name="semester" required>
                            <option value="">Pilih semester</option>
                            <option value="ganjil" @selected(old('semester') === 'ganjil')>Ganjil</option>
                            <option value="genap" @selected(old('semester') === 'genap')>Genap</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <h2 class="h5 mb-1">Pilih Kelas</h2>
                    <p class="text-muted small mb-0">Pastikan periode kelas sesuai dengan periode KRS.</p>
                </div>
                <span class="badge text-bg-primary fs-6">Total: <span id="selected-sks">0</span> SKS</span>
            </div>
            <div class="card-body p-0">
                @if ($kelas->isEmpty())
                    <div class="empty-state">Data belum tersedia</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">Pilih</th>
                                    <th>Kelas</th>
                                    <th>Mata Kuliah</th>
                                    <th>Dosen</th>
                                    <th>Jadwal</th>
                                    <th>Periode</th>
                                    <th>Kapasitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kelas as $item)
                                    <tr>
                                        <td class="text-center">
                                            <input class="form-check-input krs-class-checkbox" type="checkbox"
                                                name="kelas_ids[]" value="{{ $item->id }}"
                                                data-sks="{{ $item->mataKuliah?->SKS ?? 0 }}"
                                                @checked(in_array($item->id, old('kelas_ids', [])))>
                                        </td>
                                        <td><span class="badge text-bg-primary">{{ $item->kode_kelas }}</span></td>
                                        <td>
                                            <div class="fw-semibold">{{ $item->mataKuliah?->Nama_Mata_Kuliah ?? '-' }}</div>
                                            <small class="text-muted">{{ $item->mataKuliah?->SKS ?? 0 }} SKS</small>
                                        </td>
                                        <td>{{ $item->dosen?->Fullname ?? '-' }}</td>
                                        <td>{{ ucfirst($item->hari) }}, {{ $item->jam }}<br><small class="text-muted">{{ $item->ruang_kelas }}</small></td>
                                        <td>{{ $item->tahun_ajaran }} · {{ ucfirst($item->semester) }}</td>
                                        <td>{{ $item->jumlah_mahasiswa }}/{{ $item->jumlah_max }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <div class="card-footer bg-white d-flex gap-2 py-3">
                <button class="btn btn-primary" type="submit" @disabled($kelas->isEmpty() || $mahasiswa->isEmpty())>
                    Simpan KRS
                </button>
                <a class="btn btn-secondary" href="{{ route('krs.index') }}">Batal</a>
            </div>
        </div>
    </form>
@endsection

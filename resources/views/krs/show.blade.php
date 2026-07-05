@extends('layout')

@section('title', 'Detail KRS')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Kartu Rencana Studi</span>
            <h1 class="h3 mb-1">Detail KRS</h1>
            <p class="text-muted mb-0">{{ $krs->tahun_ajaran }} · Semester {{ ucfirst($krs->semester) }}</p>
        </div>
        <a class="btn btn-secondary"
            href="{{ auth()->user()->role === 'dosen' ? route('krs.index') : route('krs.mine') }}">
            Kembali
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="detail-label">Nama Mahasiswa</div>
                            <div class="fw-semibold">{{ $krs->mahasiswa?->Fullname ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">NIM</div>
                            <div class="fw-semibold">{{ $krs->mahasiswa?->NIM ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Tahun Ajaran</div>
                            <div class="fw-semibold">{{ $krs->tahun_ajaran }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Semester</div>
                            <div class="fw-semibold">{{ ucfirst($krs->semester) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100 summary-card">
                <div class="card-body p-4">
                    <div class="detail-label">Total Beban Studi</div>
                    <div class="display-6 fw-bold text-primary">{{ $krs->total_sks }} <small class="fs-6">SKS</small></div>
                    <div class="mt-3">
                        <span class="badge status-{{ $krs->status }}">{{ ucfirst($krs->status) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-1">Mata Kuliah Dipilih</h2>
            <p class="text-muted small mb-0">
                @if (auth()->user()->role === 'dosen')
                    Perbarui status tiap mata kuliah untuk menentukan status KRS secara otomatis.
                @else
                    Status persetujuan setiap mata kuliah pada KRS Anda.
                @endif
            </p>
        </div>
        <div class="card-body p-0">
            @if ($krs->details->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Jadwal</th>
                                <th>Ruangan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($krs->details as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $detail->kelas?->mataKuliah?->Kode_Mata_Kuliah ?? '-' }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $detail->kelas?->mataKuliah?->Nama_Mata_Kuliah ?? '-' }}</div>
                                        <small class="text-muted">{{ $detail->kelas?->mataKuliah?->SKS ?? 0 }} SKS</small>
                                    </td>
                                    <td>{{ $detail->kelas?->dosen?->Fullname ?? '-' }}</td>
                                    <td>{{ ucfirst($detail->kelas?->hari ?? '-') }}, {{ $detail->kelas?->jam ?? '-' }}</td>
                                    <td>{{ $detail->kelas?->ruang_kelas ?? '-' }}</td>
                                    <td>
                                        @if (auth()->user()->role === 'dosen')
                                            <form class="d-flex gap-2" action="{{ route('krs.detail.update', [$krs, $detail]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select class="form-select form-select-sm" name="status" aria-label="Status detail KRS">
                                                    <option value="pending" @selected($detail->status === 'pending')>Pending</option>
                                                    <option value="approved" @selected($detail->status === 'approved')>Approved</option>
                                                    <option value="declined" @selected($detail->status === 'declined')>Declined</option>
                                                </select>
                                                <button class="btn btn-sm btn-primary" type="submit">Simpan</button>
                                            </form>
                                        @else
                                            <span class="badge status-{{ $detail->status }}">{{ ucfirst($detail->status) }}</span>
                                        @endif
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

@extends('layout')

@section('title', 'Kelas')

@section('content')
    <div class="page-header mb-4">
        <div>
            <span class="eyebrow">Akademik</span>
            <h1 class="h3 mb-1">Kelas</h1>
            <p class="text-muted mb-0">Kelola jadwal, ruangan, dan kapasitas kelas perkuliahan.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('kelas.create') }}">Tambah Kelas</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($kelas->isEmpty())
                <div class="empty-state">Data belum tersedia</div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Kelas</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Jadwal</th>
                                <th>Ruangan</th>
                                <th>Kapasitas</th>
                                <th>Periode</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kelas as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge text-bg-primary">{{ $item->kode_kelas }}</span></td>
                                    <td>{{ $item->mataKuliah?->Nama_Mata_Kuliah ?? '-' }}</td>
                                    <td>{{ $item->dosen?->Fullname ?? '-' }}</td>
                                    <td>{{ ucfirst($item->hari) }}<br><small class="text-muted">{{ $item->jam }}</small></td>
                                    <td>{{ $item->ruang_kelas }}</td>
                                    <td>
                                        {{ $item->jumlah_mahasiswa }}/{{ $item->jumlah_max }}
                                        <div class="progress mt-1" role="progressbar" aria-label="Kapasitas kelas"
                                            aria-valuenow="{{ $item->jumlah_mahasiswa }}" aria-valuemin="0"
                                            aria-valuemax="{{ $item->jumlah_max }}">
                                            <div class="progress-bar"
                                                style="width: {{ $item->jumlah_max > 0 ? min(100, ($item->jumlah_mahasiswa / $item->jumlah_max) * 100) : 0 }}%">
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->tahun_ajaran }}<br><small class="text-muted">{{ ucfirst($item->semester) }}</small></td>
                                    <td class="text-end">
                                        <form class="d-inline" action="{{ route('kelas.destroy', $item) }}" method="POST"
                                            data-confirm="Hapus kelas ini? Data detail KRS terkait juga akan terhapus.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                        </form>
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

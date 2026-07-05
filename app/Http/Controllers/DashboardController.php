<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\KRS;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'dosen') {
            return view('dashboard', [
                'stats' => [
                    ['label' => 'Dosen', 'value' => Dosen::count()],
                    ['label' => 'Mahasiswa', 'value' => Mahasiswa::count()],
                    ['label' => 'Jurusan', 'value' => Jurusan::count()],
                    ['label' => 'Mata Kuliah', 'value' => MataKuliah::count()],
                    ['label' => 'Kelas Aktif', 'value' => Kelas::count()],
                    ['label' => 'KRS Perlu Ditinjau', 'value' => KRS::whereIn('status', ['pending', 'partial'])->count()],
                ],
                'secondaryStats' => [],
                'recentKrs' => KRS::with('mahasiswa')->latest()->limit(5)->get(),
                'mahasiswaProfile' => null,
            ]);
        }

        $mahasiswaProfile = Mahasiswa::where('Fullname', $user->name)->first();
        $krsQuery = $mahasiswaProfile
            ? $mahasiswaProfile->krs()
            : KRS::query()->whereRaw('1 = 0');

        return view('dashboard', [
            'stats' => [
                ['label' => 'Riwayat KRS', 'value' => (clone $krsQuery)->count()],
                ['label' => 'KRS Disetujui', 'value' => (clone $krsQuery)->where('status', 'approved')->count()],
                ['label' => 'Total SKS Disetujui', 'value' => (clone $krsQuery)->where('status', 'approved')->sum('total_sks')],
                [
                    'label' => 'Kelas Tersedia',
                    'value' => Kelas::whereColumn('jumlah_mahasiswa', '<', 'jumlah_max')->count(),
                ],
            ],
            'secondaryStats' => [],
            'recentKrs' => (clone $krsQuery)->latest()->limit(5)->get(),
            'mahasiswaProfile' => $mahasiswaProfile,
        ]);
    }
}

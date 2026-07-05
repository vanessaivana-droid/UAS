<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\KRS;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('kelas.index', [
            'kelas' => Kelas::with(['dosen', 'mataKuliah'])->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelas.create', [
            'dosen' => Dosen::orderBy('Fullname')->get(),
            'mataKuliah' => MataKuliah::orderBy('Nama_Mata_Kuliah')->get(),
            'hari' => Kelas::ListHari(),
            'jam' => Kelas::ListJam(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_kelas' => 'required|string|max:50',
            'kode_mata_kuliah' => 'required|exists:table_mata_kuliah,id',
            'kode_dosen' => 'required|exists:table_dosen,id',
            'hari' => ['required', Rule::in(array_keys(Kelas::ListHari()))],
            'jam' => ['required', Rule::in(Kelas::ListJam())],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'ruang_kelas' => 'required|string|max:100',
            'jumlah_max' => 'required|integer|min:1|max:500',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $dosenConflict = Kelas::where('kode_dosen', $data['kode_dosen'])
            ->where('hari', $data['hari'])
            ->where('jam', $data['jam'])
            ->where('tahun_ajaran', $data['tahun_ajaran'])
            ->where('semester', $data['semester'])
            ->exists();

        $roomConflict = Kelas::where('ruang_kelas', $data['ruang_kelas'])
            ->where('hari', $data['hari'])
            ->where('jam', $data['jam'])
            ->where('tahun_ajaran', $data['tahun_ajaran'])
            ->where('semester', $data['semester'])
            ->exists();

        if ($dosenConflict || $roomConflict) {
            throw ValidationException::withMessages([
                $dosenConflict ? 'kode_dosen' : 'ruang_kelas' => $dosenConflict
                    ? 'Dosen sudah memiliki kelas pada jadwal tersebut.'
                    : 'Ruangan sudah digunakan pada jadwal tersebut.',
            ]);
        }

        Kelas::create($data);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kelas $kelas)
    {
        DB::transaction(function () use ($kelas) {
            $affectedKrsIds = $kelas->krsDetails()->pluck('krs_id')->unique();
            $kelas->delete();

            foreach (KRS::whereIn('id', $affectedKrsIds)->get() as $krs) {
                $details = $krs->details()
                    ->with('kelas.mataKuliah')
                    ->get();

                if ($details->isEmpty()) {
                    $krs->delete();

                    continue;
                }

                $statuses = $details->pluck('status');
                $status = match (true) {
                    $statuses->every(fn (string $item) => $item === 'approved') => 'approved',
                    $statuses->every(fn (string $item) => $item === 'declined') => 'declined',
                    $statuses->every(fn (string $item) => $item === 'pending') => 'pending',
                    default => 'partial',
                };

                $krs->update([
                    'total_sks' => $details->sum(
                        fn ($detail) => $detail->kelas?->mataKuliah?->SKS ?? 0,
                    ),
                    'status' => $status,
                ]);
            }
        });

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}

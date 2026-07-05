<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\KRS;
use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KRSController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = KRS::with('mahasiswa')->withCount('details')->latest();

        if (auth()->user()->role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('Fullname', auth()->user()->name)->first();
            $query->when(
                $mahasiswa,
                fn (Builder $builder) => $builder->where('kode_mahasiswa', $mahasiswa->id),
                fn (Builder $builder) => $builder->whereRaw('1 = 0'),
            );
        }

        return view('krs.index', [
            'krs' => $query->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('krs.create', [
            'mahasiswa' => Mahasiswa::orderBy('Fullname')->get(),
            'kelas' => Kelas::with(['mataKuliah', 'dosen'])
                ->whereColumn('jumlah_mahasiswa', '<', 'jumlah_max')
                ->orderBy('tahun_ajaran', 'desc')
                ->orderBy('kode_kelas')
                ->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_mahasiswa' => 'required|exists:table_mahasiswa,id',
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => 'required|in:ganjil,genap',
            'kelas_ids' => 'required|array|min:1',
            'kelas_ids.*' => 'integer|distinct|exists:table_kelas,id',
        ]);

        $duplicate = KRS::where('kode_mahasiswa', $data['kode_mahasiswa'])
            ->where('tahun_ajaran', $data['tahun_ajaran'])
            ->where('semester', $data['semester'])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'kode_mahasiswa' => 'Mahasiswa sudah memiliki KRS pada periode tersebut.',
            ]);
        }

        DB::transaction(function () use ($data) {
            $kelas = Kelas::with('mataKuliah')
                ->whereIn('id', $data['kelas_ids'])
                ->lockForUpdate()
                ->get();

            $kelasPenuh = $kelas->first(
                fn (Kelas $item) => $item->jumlah_mahasiswa >= $item->jumlah_max,
            );

            if ($kelasPenuh) {
                throw ValidationException::withMessages([
                    'kelas_ids' => "Kelas {$kelasPenuh->kode_kelas} sudah penuh.",
                ]);
            }

            if ($kelas->contains(fn (Kelas $item) => ! $item->mataKuliah)) {
                throw ValidationException::withMessages([
                    'kelas_ids' => 'Terdapat kelas tanpa mata kuliah yang valid.',
                ]);
            }

            $periodMismatch = $kelas->first(
                fn (Kelas $item) => $item->tahun_ajaran !== $data['tahun_ajaran']
                    || $item->semester !== $data['semester'],
            );

            if ($periodMismatch) {
                throw ValidationException::withMessages([
                    'kelas_ids' => "Kelas {$periodMismatch->kode_kelas} tidak sesuai dengan periode KRS.",
                ]);
            }

            $krs = KRS::create([
                'kode_mahasiswa' => $data['kode_mahasiswa'],
                'tahun_ajaran' => $data['tahun_ajaran'],
                'semester' => $data['semester'],
                'status' => 'pending',
                'total_sks' => $kelas->sum(fn (Kelas $item) => $item->mataKuliah->SKS),
            ]);

            $krs->details()->createMany(
                $kelas->map(fn (Kelas $item) => [
                    'kelas_id' => $item->id,
                    'status' => 'pending',
                ])->all(),
            );

            foreach ($kelas as $item) {
                $item->increment('jumlah_mahasiswa');
            }
        });

        return redirect()->route('krs.index')->with('success', 'KRS berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(KRS $krs)
    {
        $this->ensureStudentMayAccess($krs);

        return view('krs.show', [
            'krs' => $krs->load([
                'mahasiswa',
                'details.kelas',
                'details.kelas.dosen',
                'details.kelas.mataKuliah',
            ]),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function destroy(KRS $krs)
    {
        DB::transaction(function () use ($krs) {
            $details = $krs->details()->lockForUpdate()->get();
            $activeClassIds = $details->where('status', '!=', 'declined')->pluck('kelas_id');

            Kelas::whereIn('id', $activeClassIds)
                ->where('jumlah_mahasiswa', '>', 0)
                ->decrement('jumlah_mahasiswa');

            $krs->delete();
        });

        return redirect()->route('krs.index')->with('success', 'KRS berhasil dihapus.');
    }

    private function ensureStudentMayAccess(KRS $krs): void
    {
        if (auth()->user()->role !== 'mahasiswa') {
            return;
        }

        $mahasiswa = Mahasiswa::where('Fullname', auth()->user()->name)->first();

        abort_unless($mahasiswa && $krs->kode_mahasiswa === $mahasiswa->id, 403);
    }
}

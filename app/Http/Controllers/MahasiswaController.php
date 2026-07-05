<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('mahasiswa.index', [
            'mahasiswa' => Mahasiswa::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Mahasiswa::create($this->validateData($request));

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', [
            'mahasiswa' => $mahasiswa,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->update($this->validateData($request, $mahasiswa));

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        DB::transaction(function () use ($mahasiswa) {
            $activeClassIds = $mahasiswa->krs()
                ->with('details')
                ->get()
                ->flatMap(fn ($krs) => $krs->details->where('status', '!=', 'declined')->pluck('kelas_id'));

            foreach ($activeClassIds->countBy() as $kelasId => $count) {
                $kelas = Kelas::lockForUpdate()->find($kelasId);

                if ($kelas) {
                    $kelas->update([
                        'jumlah_mahasiswa' => max(0, $kelas->jumlah_mahasiswa - $count),
                    ]);
                }
            }

            $mahasiswa->delete();
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function validateData(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        return $request->validate([
            'Fullname' => 'required|string|max:255',
            'NIM' => ['required', 'string', 'max:50', Rule::unique('table_mahasiswa', 'NIM')->ignore($mahasiswa)],
            'NIDN' => ['required', 'string', 'max:50', Rule::unique('table_mahasiswa', 'NIDN')->ignore($mahasiswa)],
            'Tempat_Lahir' => 'required|string|max:100',
            'Tanggal_Lahir' => 'required|date|before:today',
            'Alamat' => 'required|string|max:1000',
        ]);
    }
}

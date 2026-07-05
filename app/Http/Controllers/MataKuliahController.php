<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('matakuliah.index', [
            'matakuliah' => MataKuliah::with(['jurusan', 'dosen'])->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matakuliah.create', $this->formOptions());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        MataKuliah::create($this->validateData($request));

        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MataKuliah $matakuliah)
    {
        return view('matakuliah.edit', array_merge(
            $this->formOptions(),
            ['matakuliah' => $matakuliah],
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MataKuliah $matakuliah)
    {
        $matakuliah->update($this->validateData($request, $matakuliah));

        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MataKuliah $matakuliah)
    {
        if ($matakuliah->kelas()->exists()) {
            return back()->with('error', 'Mata kuliah masih digunakan oleh kelas aktif.');
        }

        $matakuliah->delete();

        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }

    private function formOptions(): array
    {
        return [
            'jurusan' => Jurusan::orderBy('Nama_Jurusan')->get(),
            'dosen' => Dosen::orderBy('Fullname')->get(),
        ];
    }

    private function validateData(Request $request, ?MataKuliah $matakuliah = null): array
    {
        return $request->validate([
            'Jurusan_Id' => 'required|exists:table_jurusan,id',
            'Kode_Mata_Kuliah' => [
                'required',
                'string',
                'max:30',
                Rule::unique('table_mata_kuliah', 'Kode_Mata_Kuliah')->ignore($matakuliah),
            ],
            'Nama_Mata_Kuliah' => 'required|string|max:255',
            'SKS' => 'required|integer|min:1|max:12',
            'Dosen_Id' => 'required|exists:table_dosen,id',
        ]);
    }
}

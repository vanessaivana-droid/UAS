<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('jurusan.index', [
            'jurusan' => Jurusan::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Jurusan::create($this->validateData($request));

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', [
            'jurusan' => $jurusan,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurusan $jurusan)
    {
        $jurusan->update($this->validateData($request, $jurusan));

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurusan $jurusan)
    {
        if ($jurusan->dosen()->exists() || $jurusan->mataKuliah()->exists()) {
            return back()->with('error', 'Jurusan masih digunakan oleh dosen atau mata kuliah.');
        }

        $jurusan->delete();

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil dihapus.');
    }

    private function validateData(Request $request, ?Jurusan $jurusan = null): array
    {
        return $request->validate([
            'Kode_Jurusan' => [
                'required',
                'string',
                'max:30',
                Rule::unique('table_jurusan', 'Kode_Jurusan')->ignore($jurusan),
            ],
            'Nama_Jurusan' => 'required|string|max:255',
        ]);
    }
}

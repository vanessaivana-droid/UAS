<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dosen.index', [
            'dosen' => Dosen::with('jurusan')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dosen.create', [
            'jurusan' => Jurusan::orderBy('Nama_Jurusan')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Dosen::create($this->validateData($request));

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', [
            'dosen' => $dosen,
            'jurusan' => Jurusan::orderBy('Nama_Jurusan')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $dosen->update($this->validateData($request, $dosen));

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        if ($dosen->kelas()->exists()) {
            return back()->with('error', 'Dosen masih terhubung dengan kelas aktif.');
        }

        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }

    private function validateData(Request $request, ?Dosen $dosen = null): array
    {
        return $request->validate([
            'Fullname' => 'required|string|max:255',
            'NIP' => ['required', 'string', 'max:50', Rule::unique('table_dosen', 'NIP')->ignore($dosen)],
            'NIDN' => ['required', 'string', 'max:50', Rule::unique('table_dosen', 'NIDN')->ignore($dosen)],
            'Pendidikan_Terakhir' => 'required|string|max:100',
            'Jurusan_id' => 'required|exists:table_jurusan,id',
            'Tempat_Lahir' => 'required|string|max:100',
            'Tanggal_Lahir' => 'required|date|before:today',
            'Alamat' => 'required|string|max:1000',
        ]);
    }
}

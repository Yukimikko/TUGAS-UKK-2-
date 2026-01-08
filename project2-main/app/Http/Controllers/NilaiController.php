<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Ekskul;
use App\Models\Siswa;

class NilaiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isSiswa()) {
            $siswa = $user->siswa;
            $nilai = $siswa ? $siswa->nilai()->with('ekskul')->get() : collect();
        } else {
            $nilai = Nilai::with(['siswa', 'ekskul'])->get();
        }
        
        return view('nilai.index', compact('nilai'));
    }

    public function create()
    {
        $ekskul = Ekskul::orderBy('nama')->get();
        $siswa = Siswa::orderBy('nama')->get();
        return view('nilai.create', compact('ekskul', 'siswa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'ekskul_id' => 'required|exists:ekskul,id',
            'nilai' => 'nullable|numeric|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        Nilai::create($validated);

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    public function show(Nilai $nilai)
    {
        $nilai->load(['siswa', 'ekskul']);
        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $ekskul = Ekskul::orderBy('nama')->get();
        $siswa = Siswa::orderBy('nama')->get();
        return view('nilai.edit', compact('nilai', 'ekskul', 'siswa'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'ekskul_id' => 'required|exists:ekskul,id',
            'nilai' => 'nullable|numeric|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $nilai->update($validated);

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil diupdate');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil dihapus');
    }
}

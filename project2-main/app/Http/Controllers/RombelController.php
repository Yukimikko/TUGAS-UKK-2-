<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rombel;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Guru;

class RombelController extends Controller
{
    public function index()
    {
        $rombel = Rombel::with(['kelas', 'jurusan', 'guru'])->orderBy('nama')->get();
        return view('rombel.index', compact('rombel'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();
        $jurusan = Jurusan::orderBy('nama')->get();
        $guru = Guru::orderBy('nama')->get();
        return view('rombel.create', compact('kelas', 'jurusan', 'guru'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusan,id',
            'guru_id' => 'nullable|exists:guru,id',
        ]);
        Rombel::create($validated);
        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil ditambahkan');
    }

    public function show(Rombel $rombel)
    {
        $rombel->load(['kelas', 'jurusan', 'guru', 'siswa']);
        return view('rombel.show', compact('rombel'));
    }

    public function edit(Rombel $rombel)
    {
        $kelas = Kelas::orderBy('nama')->get();
        $jurusan = Jurusan::orderBy('nama')->get();
        $guru = Guru::orderBy('nama')->get();
        return view('rombel.edit', compact('rombel', 'kelas', 'jurusan', 'guru'));
    }

    public function update(Request $request, Rombel $rombel)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusan,id',
            'guru_id' => 'nullable|exists:guru,id',
        ]);
        $rombel->update($validated);
        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil diupdate');
    }

    public function destroy(Rombel $rombel)
    {
        $rombel->delete();
        return redirect()->route('rombel.index')->with('success', 'Rombel berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\User;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('rombel')->orderBy('nama')->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $rombel = Rombel::with(['kelas', 'jurusan'])->orderBy('nama')->get();
        return view('siswa.create', compact('rombel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:siswa,nis',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:siswa,email|unique:users,email',
            'rombel_id' => 'required|exists:rombel,id',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'siswa',
        ]);

        Siswa::create([
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'rombel_id' => $validated['rombel_id'],
            'user_id' => $user->id,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('rombel');
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $rombel = Rombel::with(['kelas', 'jurusan'])->orderBy('nama')->get();
        return view('siswa.edit', compact('siswa', 'rombel'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:siswa,nis,' . $siswa->id,
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:siswa,email,' . $siswa->id . '|unique:users,email,' . $siswa->user_id,
            'rombel_id' => 'required|exists:rombel,id',
        ]);

        $siswa->update($validated);
        if ($siswa->user) {
            $siswa->user->update([
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ]);
        }

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->user) {
            $siswa->user->delete();
        }
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus');
    }
}

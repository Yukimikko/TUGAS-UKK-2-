<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ekskul;
use App\Models\Guru;
use App\Models\JadwalEkskul;

class EkskulController extends Controller
{
    public function index()
    {
        $ekskul = Ekskul::with(['guru', 'jadwalEkskul'])->orderBy('nama')->get();
        return view('ekskul.index', compact('ekskul'));
    }

    public function create()
    {
        $guru = Guru::orderBy('nama')->get();
        return view('ekskul.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nama_instruktur' => 'required|string|max:255',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|array',
            'hari.*' => 'in:Senin,Selasa,Rabu,Kamis,Jumat',
        ]);

        // Validasi manual: jam selesai harus setelah jam mulai
        if (strtotime($validated['jam_selesai']) <= strtotime($validated['jam_mulai'])) {
            return back()->withErrors(['jam_selesai' => 'Jam selesai harus setelah jam mulai'])->withInput();
        }

        $ekskul = Ekskul::create([
            'nama' => $validated['nama'],
            'nama_instruktur' => $validated['nama_instruktur'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'guru_id' => $validated['guru_id'],
        ]);

        foreach ($validated['hari'] as $hari) {
            JadwalEkskul::create([
                'ekskul_id' => $ekskul->id,
                'hari' => $hari,
            ]);
        }

        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil ditambahkan');
    }

    public function show(Ekskul $ekskul)
    {
        $ekskul->load(['guru', 'jadwalEkskul', 'pilihEkskul.siswa', 'absensi.siswa']);
        return view('ekskul.show', compact('ekskul'));
    }

    public function edit(Ekskul $ekskul)
    {
        $guru = Guru::orderBy('nama')->get();
        $ekskul->load('jadwalEkskul');
        return view('ekskul.edit', compact('ekskul', 'guru'));
    }

    public function update(Request $request, Ekskul $ekskul)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nama_instruktur' => 'required|string|max:255',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|array',
            'hari.*' => 'in:Senin,Selasa,Rabu,Kamis,Jumat',
        ]);

        // Validasi manual: jam selesai harus setelah jam mulai
        if (strtotime($validated['jam_selesai']) <= strtotime($validated['jam_mulai'])) {
            return back()->withErrors(['jam_selesai' => 'Jam selesai harus setelah jam mulai'])->withInput();
        }

        $ekskul->update([
            'nama' => $validated['nama'],
            'nama_instruktur' => $validated['nama_instruktur'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'guru_id' => $validated['guru_id'],
        ]);

        $ekskul->jadwalEkskul()->delete();
        foreach ($validated['hari'] as $hari) {
            JadwalEkskul::create([
                'ekskul_id' => $ekskul->id,
                'hari' => $hari,
            ]);
        }

        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil diupdate');
    }

    public function destroy(Ekskul $ekskul)
    {
        $ekskul->delete();
        return redirect()->route('ekskul.index')->with('success', 'Ekskul berhasil dihapus');
    }
}

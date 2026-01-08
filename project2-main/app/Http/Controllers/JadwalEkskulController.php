<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalEkskul;
use App\Models\Ekskul;

class JadwalEkskulController extends Controller
{
    public function index()
    {
        $jadwal = JadwalEkskul::with('ekskul')->get();
        return view('jadwal-ekskul.index', compact('jadwal'));
    }

    public function create()
    {
        $ekskul = Ekskul::all();
        return view('jadwal-ekskul.create', compact('ekskul'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
        ]);
        JadwalEkskul::create($validated);
        return redirect()->route('jadwal-ekskul.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function show(JadwalEkskul $jadwalEkskul)
    {
        $jadwalEkskul->load('ekskul');
        return view('jadwal-ekskul.show', compact('jadwalEkskul'));
    }

    public function edit(JadwalEkskul $jadwalEkskul)
    {
        $ekskul = Ekskul::all();
        return view('jadwal-ekskul.edit', compact('jadwalEkskul', 'ekskul'));
    }

    public function update(Request $request, JadwalEkskul $jadwalEkskul)
    {
        $validated = $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
        ]);
        $jadwalEkskul->update($validated);
        return redirect()->route('jadwal-ekskul.index')->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy(JadwalEkskul $jadwalEkskul)
    {
        $jadwalEkskul->delete();
        return redirect()->route('jadwal-ekskul.index')->with('success', 'Jadwal berhasil dihapus');
    }
}

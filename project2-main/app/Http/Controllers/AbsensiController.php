<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Ekskul;
use App\Models\Siswa;

class AbsensiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isInstruktur() || $user->isAdmin()) {
            $absensi = Absensi::with(['siswa', 'ekskul'])->latest()->get();
        } else {
            $siswa = $user->siswa;
            $absensi = $siswa ? $siswa->absensi()->with('ekskul')->latest()->get() : collect();
        }
        
        return view('absensi.index', compact('absensi'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->isInstruktur()) {
            $guru = $user->guru;
            $ekskul = $guru ? $guru->ekskul : collect();
            $siswa = $guru ? Siswa::whereHas('pilihEkskul', function($q) use ($guru) {
                $q->whereHas('ekskul', function($q2) use ($guru) {
                    $q2->where('guru_id', $guru->id);
                })->where('status', 'disetujui');
            })->get() : collect();
        } else {
            $ekskul = Ekskul::orderBy('nama')->get();
            $siswa = Siswa::orderBy('nama')->get();
        }
        return view('absensi.create', compact('ekskul', 'siswa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|in:hadir,izin,sakit,alpha',
        ]);

        Absensi::create($validated);

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil ditambahkan');
    }

    public function show(Absensi $absensi)
    {
        $absensi->load(['siswa', 'ekskul']);
        return view('absensi.show', compact('absensi'));
    }

    public function edit(Absensi $absensi)
    {
        $user = auth()->user();
        if ($user->isInstruktur()) {
            $guru = $user->guru;
            $ekskul = $guru ? $guru->ekskul : collect();
            $siswa = $guru ? Siswa::whereHas('pilihEkskul', function($q) use ($guru) {
                $q->whereHas('ekskul', function($q2) use ($guru) {
                    $q2->where('guru_id', $guru->id);
                })->where('status', 'disetujui');
            })->get() : collect();
        } else {
            $ekskul = Ekskul::orderBy('nama')->get();
            $siswa = Siswa::orderBy('nama')->get();
        }
        return view('absensi.edit', compact('absensi', 'ekskul', 'siswa'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $validated = $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|in:hadir,izin,sakit,alpha',
        ]);

        $absensi->update($validated);

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diupdate');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PilihEkskul;
use App\Models\Ekskul;
use App\Models\Siswa;

class PilihEkskulController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isSiswa()) {
            $siswa = $user->siswa;
            $pilihEkskul = $siswa ? $siswa->pilihEkskul()->with(['ekskul.guru', 'ekskul.jadwalEkskul'])->get() : collect();
            $ekskulTersedia = Ekskul::with(['guru', 'jadwalEkskul'])
                ->whereDoesntHave('pilihEkskul', function($q) use ($siswa) {
                    if ($siswa) {
                        $q->where('siswa_id', $siswa->id);
                    }
                })->get();
            return view('pilih-ekskul.index', compact('pilihEkskul', 'ekskulTersedia'));
        } else {
            $pilihEkskul = PilihEkskul::with(['siswa', 'ekskul.guru', 'ekskul.jadwalEkskul'])->get();
            return view('pilih-ekskul.index', compact('pilihEkskul'));
        }
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $siswa = $user->siswa;
        
        if (!$siswa) {
            return back()->withErrors(['error' => 'Data siswa tidak ditemukan']);
        }

        $validated = $request->validate([
            'ekskul_id' => 'required|exists:ekskul,id',
        ]);

        // Check max 4 ekskul
        $jumlahEkskul = $siswa->pilihEkskul()->where('status', '!=', 'ditolak')->count();
        if ($jumlahEkskul >= 4) {
            return back()->withErrors(['error' => 'Maksimal 4 ekskul yang bisa dipilih']);
        }

        // Check if already registered
        $sudahDaftar = $siswa->pilihEkskul()->where('ekskul_id', $validated['ekskul_id'])->exists();
        if ($sudahDaftar) {
            return back()->withErrors(['error' => 'Anda sudah mendaftar ekskul ini']);
        }

        PilihEkskul::create([
            'siswa_id' => $siswa->id,
            'ekskul_id' => $validated['ekskul_id'],
            'status' => 'pending',
        ]);

        return redirect()->route('pilih-ekskul.index')->with('success', 'Pendaftaran ekskul berhasil');
    }

    public function approve(PilihEkskul $pilihEkskul)
    {
        $pilihEkskul->update(['status' => 'disetujui']);
        return back()->with('success', 'Pendaftaran disetujui');
    }

    public function reject(PilihEkskul $pilihEkskul)
    {
        $pilihEkskul->update(['status' => 'ditolak']);
        return back()->with('success', 'Pendaftaran ditolak');
    }

    public function destroy(PilihEkskul $pilihEkskul)
    {
        $pilihEkskul->delete();
        return back()->with('success', 'Pendaftaran dibatalkan');
    }
}

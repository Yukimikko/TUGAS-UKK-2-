<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ekskul;
use App\Models\Absensi;
use App\Models\PilihEkskul;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Guru;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            $data = [
                'total_ekskul' => Ekskul::count(),
                'total_siswa' => Siswa::count(),
                'total_guru' => Guru::count(),
                'total_pendaftaran' => PilihEkskul::count(),
            ];
        } elseif ($user->isSiswa()) {
            $siswa = $user->siswa;
            $data = [
                'ekskul_dipilih' => $siswa ? $siswa->pilihEkskul()->with(['ekskul.guru', 'ekskul.jadwalEkskul'])->get() : collect(),
                'absensi' => $siswa ? $siswa->absensi()->with('ekskul')->latest()->limit(10)->get() : collect(),
                'nilai' => $siswa ? $siswa->nilai()->with('ekskul')->get() : collect(),
            ];
        } elseif ($user->isInstruktur()) {
            $guru = $user->guru;
            $data = [
                'ekskul_saya' => $guru ? $guru->ekskul()->with('jadwalEkskul')->get() : collect(),
                'pendaftaran_pending' => $guru ? PilihEkskul::whereHas('ekskul', function($q) use ($guru) {
                    $q->where('guru_id', $guru->id);
                })->where('status', 'pending')->with(['siswa', 'ekskul'])->get() : collect(),
            ];
        } elseif ($user->isGuru()) {
            $guru = $user->guru;
            $rombel = $guru ? $guru->rombel : collect();
            $data = [
                'rombel_saya' => $rombel,
                'siswa_rombel' => $rombel ? $rombel->flatMap->siswa : collect(),
            ];
        }

        return view('dashboard', compact('data'));
    }
}

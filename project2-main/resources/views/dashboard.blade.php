@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
                <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}!</p>

                @if(auth()->user()->isAdmin())
                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="bg-blue-50 overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Ekskul</dt>
                                        <dd class="text-lg font-medium text-gray-900">{{ $data['total_ekskul'] ?? 0 }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-50 overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Siswa</dt>
                                        <dd class="text-lg font-medium text-gray-900">{{ $data['total_siswa'] ?? 0 }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-50 overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Guru</dt>
                                        <dd class="text-lg font-medium text-gray-900">{{ $data['total_guru'] ?? 0 }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-purple-50 overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Pendaftaran</dt>
                                        <dd class="text-lg font-medium text-gray-900">{{ $data['total_pendaftaran'] ?? 0 }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @elseif(auth()->user()->isSiswa())
                <div class="mt-6 space-y-6">
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Ekskul Saya</h2>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @forelse($data['ekskul_dipilih'] ?? [] as $pilih)
                            <div class="bg-white border border-gray-200 rounded-lg p-5 hover:shadow-md transition-shadow">
                                <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $pilih->ekskul->nama }}</h3>
                                <div class="space-y-1 mb-3">
                                    <p class="text-sm text-gray-600">Instruktur: {{ $pilih->ekskul->nama_instruktur }}</p>
                                    <p class="text-sm text-gray-600">Jam: {{ $pilih->ekskul->jam_mulai }} - {{ $pilih->ekskul->jam_selesai }}</p>
                                </div>
                                <div>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        @if($pilih->status == 'disetujui') bg-green-100 text-green-800
                                        @elseif($pilih->status == 'ditolak') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        @if($pilih->status == 'disetujui') ✓ Disetujui
                                        @elseif($pilih->status == 'ditolak') ✗ Ditolak
                                        @else ⏳ Pending
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @empty
                            <div class="col-span-full text-center py-8">
                                <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-gray-500">Belum ada ekskul yang dipilih</p>
                                <a href="{{ route('pilih-ekskul.index') }}" class="mt-2 inline-block text-blue-600 hover:text-blue-800">Daftar ekskul sekarang</a>
                            </div>
                            @endforelse
                        </div>
                    </div>
                    
                    @if(isset($data['absensi']) && $data['absensi']->count() > 0)
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Riwayat Absensi Terbaru</h2>
                        <div class="bg-white border rounded-lg overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ekskul</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($data['absensi'] as $absen)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $absen->ekskul->nama }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ \Carbon\Carbon::parse($absen->tanggal)->format('d/m/Y') }}</td>
                                            <td class="px-4 py-2 text-sm">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                    @if($absen->keterangan == 'hadir') bg-green-100 text-green-800
                                                    @elseif($absen->keterangan == 'izin') bg-yellow-100 text-yellow-800
                                                    @elseif($absen->keterangan == 'sakit') bg-blue-100 text-blue-800
                                                    @else bg-red-100 text-red-800
                                                    @endif">
                                                    {{ ucfirst($absen->keterangan) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @elseif(auth()->user()->isInstruktur())
                <div class="mt-6 space-y-6">
                    @if(isset($data['ekskul_saya']) && $data['ekskul_saya']->count() > 0)
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Ekskul Saya</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($data['ekskul_saya'] as $ekskul)
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <h3 class="font-bold text-gray-900 mb-2">{{ $ekskul->nama }}</h3>
                                <p class="text-sm text-gray-600 mb-1">Instruktur: {{ $ekskul->nama_instruktur }}</p>
                                <p class="text-sm text-gray-600">Jam: {{ $ekskul->jam_mulai }} - {{ $ekskul->jam_selesai }}</p>
                                <div class="mt-2">
                                    @foreach($ekskul->jadwalEkskul as $jadwal)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded mr-1">{{ $jadwal->hari }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Pendaftaran Pending</h2>
                        <div class="bg-white shadow overflow-hidden sm:rounded-md">
                            <ul class="divide-y divide-gray-200">
                                @forelse($data['pendaftaran_pending'] ?? [] as $pilih)
                                <li class="p-4 hover:bg-gray-50">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $pilih->siswa->nama }}</p>
                                            <p class="text-sm text-gray-500">{{ $pilih->siswa->nis }} - {{ $pilih->ekskul->nama }}</p>
                                        </div>
                                        <div class="flex space-x-2">
                                            <form action="{{ route('pilih-ekskul.approve', $pilih) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white text-sm font-bold py-2 px-4 rounded transition-colors">✓ Setujui</button>
                                            </form>
                                            <form action="{{ route('pilih-ekskul.reject', $pilih) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white text-sm font-bold py-2 px-4 rounded transition-colors">✗ Tolak</button>
                                            </form>
                                        </div>
                                    </div>
                                </li>
                                @empty
                                <li class="p-8 text-center text-gray-500">
                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p>Tidak ada pendaftaran pending</p>
                                </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

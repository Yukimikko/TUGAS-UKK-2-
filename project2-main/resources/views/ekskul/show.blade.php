@extends('layouts.app')

@section('title', 'Detail Ekskul')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-2xl font-bold">Detail Ekskul</h1>
                    <a href="{{ route('ekskul.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Kembali</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informasi Ekskul</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nama Ekskul</dt>
                                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $ekskul->nama }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nama Instruktur</dt>
                                <dd class="mt-1 text-base text-gray-900">{{ $ekskul->nama_instruktur }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Guru Pembimbing</dt>
                                <dd class="mt-1 text-base text-gray-900">
                                    @if($ekskul->guru)
                                        {{ $ekskul->guru->nama }} <span class="text-sm text-gray-500">({{ $ekskul->guru->nip }})</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Jam Pelaksanaan</dt>
                                <dd class="mt-1 text-base text-gray-900">{{ $ekskul->jam_mulai }} - {{ $ekskul->jam_selesai }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-2">Hari Pelaksanaan</dt>
                                <dd class="mt-1">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($ekskul->jadwalEkskul as $jadwal)
                                        <span class="inline-block bg-blue-500 text-white text-sm px-3 py-1 rounded font-medium">{{ $jadwal->hari }}</span>
                                        @endforeach
                                    </div>
                                </dd>
                            </div>
                        </dl>
                    </div>
                    
                    @if($ekskul->pilihEkskul->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Siswa Terdaftar</h3>
                        <div class="bg-white border rounded-lg overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($ekskul->pilihEkskul as $pilih)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $pilih->siswa->nama }}</td>
                                            <td class="px-4 py-2 text-sm">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                    @if($pilih->status == 'disetujui') bg-green-100 text-green-800
                                                    @elseif($pilih->status == 'ditolak') bg-red-100 text-red-800
                                                    @else bg-yellow-100 text-yellow-800
                                                    @endif">
                                                    {{ ucfirst($pilih->status) }}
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
            </div>
        </div>
    </div>
</div>
@endsection

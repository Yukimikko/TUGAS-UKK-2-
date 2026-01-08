@extends('layouts.app')

@section('title', 'Pilih Ekskul')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(auth()->user()->isSiswa())
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-xl font-bold mb-4">Daftar Ekskul Tersedia</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($ekskulTersedia ?? [] as $ekskul)
                    <div class="border border-gray-200 rounded-lg p-5 hover:shadow-md transition-shadow bg-white">
                        <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $ekskul->nama }}</h3>
                        <div class="space-y-1 mb-3">
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Instruktur:</span> {{ $ekskul->nama_instruktur }}
                            </p>
                            @if($ekskul->guru)
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Guru Pembimbing:</span> {{ $ekskul->guru->nama }}
                            </p>
                            @endif
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Jam:</span> {{ $ekskul->jam_mulai }} - {{ $ekskul->jam_selesai }}
                            </p>
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">Hari:</span>
                                @foreach($ekskul->jadwalEkskul as $jadwal)
                                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded mr-1">{{ $jadwal->hari }}</span>
                                @endforeach
                            </p>
                        </div>
                        <form action="{{ route('pilih-ekskul.store') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="ekskul_id" value="{{ $ekskul->id }}">
                            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded transition-colors">Daftar Sekarang</button>
                        </form>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-8">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-gray-500">Tidak ada ekskul tersedia untuk didaftarkan</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Ekskul Saya</h1>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ekskul</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                @if(auth()->user()->isSiswa())
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($pilihEkskul ?? [] as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->ekskul->nama }}</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Instruktur: {{ $item->ekskul->nama_instruktur }} | 
                                        Jam: {{ $item->ekskul->jam_mulai }} - {{ $item->ekskul->jam_selesai }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        @if($item->status == 'disetujui') bg-green-100 text-green-800
                                        @elseif($item->status == 'ditolak') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        @if($item->status == 'disetujui') ✓ Disetujui
                                        @elseif($item->status == 'ditolak') ✗ Ditolak
                                        @else ⏳ Pending
                                        @endif
                                    </span>
                                </td>
                                @if(auth()->user()->isSiswa())
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($item->status == 'pending')
                                    <form action="{{ route('pilih-ekskul.destroy', $item) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium" onclick="return confirm('Yakin ingin membatalkan pendaftaran?')">Batalkan</button>
                                    </form>
                                    @else
                                    <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isSiswa() ? '3' : '2' }}" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p>Belum ada ekskul yang dipilih</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

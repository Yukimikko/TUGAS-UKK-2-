@extends('layouts.app')

@section('title', 'Detail Rombel')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-2xl font-bold">Detail Rombel: {{ $rombel->nama }}</h1>
                    <a href="{{ route('rombel.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Kembali</a>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Informasi Rombel</h3>
                    <dl class="grid grid-cols-2 gap-4">
                        <dt class="font-medium">Kelas:</dt>
                        <dd class="text-gray-600">{{ $rombel->kelas->nama }}</dd>
                        <dt class="font-medium">Jurusan:</dt>
                        <dd class="text-gray-600">{{ $rombel->jurusan->nama }}</dd>
                        <dt class="font-medium">Guru/Walikelas:</dt>
                        <dd class="text-gray-600">{{ $rombel->guru ? $rombel->guru->nama : '-' }}</dd>
                    </dl>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-2">Daftar Siswa</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($rombel->siswa as $siswa)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $siswa->nis }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $siswa->nama }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $siswa->email }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-gray-500">Tidak ada siswa</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

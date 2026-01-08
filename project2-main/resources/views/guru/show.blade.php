@extends('layouts.app')

@section('title', 'Detail Guru')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-2xl font-bold">Detail Guru</h1>
                    <a href="{{ route('guru.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-colors">Kembali</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informasi Guru</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">NIP</dt>
                                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $guru->nip }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nama</dt>
                                <dd class="mt-1 text-base text-gray-900">{{ $guru->nama }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-base text-gray-900">{{ $guru->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Jabatan</dt>
                                <dd class="mt-1">
                                    @if($guru->user)
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full 
                                        @if($guru->user->role == 'instruktur') bg-blue-100 text-blue-800
                                        @else bg-green-100 text-green-800
                                        @endif">
                                        {{ $guru->user->role == 'instruktur' ? 'Instruktur' : 'Guru/Walikelas' }}
                                    </span>
                                    @else
                                    <span class="text-gray-400">-</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>

                    @if($guru->ekskul->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Ekskul yang Diampu</h3>
                        <div class="bg-white border rounded-lg overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Ekskul</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jam</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($guru->ekskul as $ekskul)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $ekskul->nama }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ $ekskul->jam_mulai }} - {{ $ekskul->jam_selesai }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($guru->rombel->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Rombel yang Diampu</h3>
                        <div class="bg-white border rounded-lg overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Rombel</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($guru->rombel as $rombel)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $rombel->nama }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <a href="{{ route('guru.edit', $guru) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

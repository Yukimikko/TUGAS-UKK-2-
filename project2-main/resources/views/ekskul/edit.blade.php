@extends('layouts.app')

@section('title', 'Edit Ekskul')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Edit Ekskul</h1>

                <form action="{{ route('ekskul.update', $ekskul) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Ekskul <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="nama" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nama', $ekskul->nama) }}" placeholder="Contoh: Pramuka, Paskibra, Futsal">
                            <p class="mt-1 text-sm text-gray-500">Masukkan nama ekstrakurikuler</p>
                        </div>

                        <div>
                            <label for="nama_instruktur" class="block text-sm font-medium text-gray-700">Nama Instruktur <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_instruktur" id="nama_instruktur" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nama_instruktur', $ekskul->nama_instruktur) }}" placeholder="Masukkan nama instruktur">
                            <p class="mt-1 text-sm text-gray-500">Nama instruktur yang akan mengajar ekskul ini</p>
                        </div>

                        <div>
                            <label for="guru_id" class="block text-sm font-medium text-gray-700">Guru <span class="text-red-500">*</span></label>
                            <select name="guru_id" id="guru_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Guru --</option>
                                @forelse($guru as $g)
                                <option value="{{ $g->id }}" {{ old('guru_id', $ekskul->guru_id) == $g->id ? 'selected' : '' }}>
                                    {{ $g->nip }} - {{ $g->nama }}
                                </option>
                                @empty
                                <option value="" disabled>Tidak ada data guru. Silakan buat guru terlebih dahulu.</option>
                                @endforelse
                            </select>
                            <p class="mt-1 text-sm text-gray-500">Pilih guru yang akan menjadi pembimbing ekskul</p>
                            @if($guru->isEmpty())
                            <p class="mt-2 text-sm text-orange-600 font-medium">
                                <a href="{{ route('guru.create') }}" class="underline">Buat guru baru</a>
                            </p>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="jam_mulai" class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                                <input type="time" name="jam_mulai" id="jam_mulai" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('jam_mulai', $ekskul->jam_mulai) }}">
                            </div>

                            <div>
                                <label for="jam_selesai" class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('jam_selesai', $ekskul->jam_selesai) }}">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hari <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-5 gap-2">
                                @php
                                    $hariTerpilih = $ekskul->jadwalEkskul->pluck('hari')->toArray();
                                @endphp
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari)
                                <label class="flex items-center p-2 border rounded-md hover:bg-gray-50 cursor-pointer">
                                    <input type="checkbox" name="hari[]" value="{{ $hari }}" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500" {{ in_array($hari, old('hari', $hariTerpilih)) ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-700 font-medium">{{ $hari }}</span>
                                </label>
                                @endforeach
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Pilih hari pelaksanaan ekskul (bisa lebih dari satu)</p>
                        </div>

                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('ekskul.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

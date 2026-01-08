@extends('layouts.app')

@section('title', 'Edit Rombel')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Edit Rombel</h1>
                <form action="{{ route('rombel.update', $rombel) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Rombel</label>
                            <input type="text" name="nama" id="nama" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nama', $rombel->nama) }}">
                        </div>
                        <div>
                            <label for="kelas_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                            <select name="kelas_id" id="kelas_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id', $rombel->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="jurusan_id" class="block text-sm font-medium text-gray-700">Jurusan</label>
                            <select name="jurusan_id" id="jurusan_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Jurusan</option>
                                @foreach($jurusan as $j)
                                <option value="{{ $j->id }}" {{ old('jurusan_id', $rombel->jurusan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="guru_id" class="block text-sm font-medium text-gray-700">Guru/Walikelas</label>
                            <select name="guru_id" id="guru_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Guru (Opsional) --</option>
                                @forelse($guru as $g)
                                <option value="{{ $g->id }}" {{ old('guru_id', $rombel->guru_id) == $g->id ? 'selected' : '' }}>
                                    {{ $g->nip }} - {{ $g->nama }}
                                </option>
                                @empty
                                <option value="" disabled>Tidak ada data guru</option>
                                @endforelse
                            </select>
                            <p class="mt-1 text-sm text-gray-500">Pilih guru yang akan menjadi walikelas rombel ini</p>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('rombel.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

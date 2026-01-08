@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Edit Nilai</h1>
                <form action="{{ route('nilai.update', $nilai) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="ekskul_id" class="block text-sm font-medium text-gray-700">Ekskul</label>
                            <select name="ekskul_id" id="ekskul_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Ekskul</option>
                                @foreach($ekskul as $e)
                                <option value="{{ $e->id }}" {{ old('ekskul_id', $nilai->ekskul_id) == $e->id ? 'selected' : '' }}>{{ $e->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="siswa_id" class="block text-sm font-medium text-gray-700">Nama Siswa <span class="text-red-500">*</span></label>
                            <select name="siswa_id" id="siswa_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Siswa --</option>
                                @forelse($siswa as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id', $nilai->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nis }} - {{ $s->nama }}</option>
                                @empty
                                <option value="" disabled>Tidak ada data siswa</option>
                                @endforelse
                            </select>
                        </div>
                        <div>
                            <label for="nilai" class="block text-sm font-medium text-gray-700">Nilai</label>
                            <input type="number" name="nilai" id="nilai" min="0" max="100" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nilai', $nilai->nilai) }}">
                        </div>
                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('keterangan', $nilai->keterangan) }}</textarea>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('nilai.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

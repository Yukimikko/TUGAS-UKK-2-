@extends('layouts.app')

@section('title', 'Tambah Absensi')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Tambah Absensi</h1>

                <form action="{{ route('absensi.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="ekskul_id" class="block text-sm font-medium text-gray-700">Ekskul <span class="text-red-500">*</span></label>
                            <select name="ekskul_id" id="ekskul_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Ekskul --</option>
                                @forelse($ekskul as $e)
                                <option value="{{ $e->id }}" {{ old('ekskul_id') == $e->id ? 'selected' : '' }}>{{ $e->nama }}</option>
                                @empty
                                <option value="" disabled>Tidak ada data ekskul</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label for="siswa_id" class="block text-sm font-medium text-gray-700">Nama Siswa <span class="text-red-500">*</span></label>
                            <select name="siswa_id" id="siswa_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Siswa --</option>
                                @forelse($siswa as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nis }} - {{ $s->nama }}</option>
                                @empty
                                <option value="" disabled>Tidak ada data siswa</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('tanggal', date('Y-m-d')) }}">
                        </div>

                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan <span class="text-red-500">*</span></label>
                            <select name="keterangan" id="keterangan" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Keterangan --</option>
                                <option value="hadir" {{ old('keterangan') == 'hadir' ? 'selected' : '' }}>✓ Hadir</option>
                                <option value="izin" {{ old('keterangan') == 'izin' ? 'selected' : '' }}>⚠ Izin</option>
                                <option value="sakit" {{ old('keterangan') == 'sakit' ? 'selected' : '' }}>🏥 Sakit</option>
                                <option value="alpha" {{ old('keterangan') == 'alpha' ? 'selected' : '' }}>✗ Alpha</option>
                            </select>
                        </div>

                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('absensi.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

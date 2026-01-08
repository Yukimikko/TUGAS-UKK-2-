@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Tambah Guru</h1>
                <form action="{{ route('guru.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="nip" class="block text-sm font-medium text-gray-700">NIP <span class="text-red-500">*</span></label>
                            <input type="text" name="nip" id="nip" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nip') }}" placeholder="Masukkan NIP">
                            <p class="mt-1 text-sm text-gray-500">Nomor Induk Pegawai</p>
                        </div>
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="nama" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap">
                            <p class="mt-1 text-sm text-gray-500">Nama lengkap guru</p>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('email') }}" placeholder="contoh@email.com">
                            <p class="mt-1 text-sm text-gray-500">Email yang akan digunakan untuk login</p>
                        </div>
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Jabatan <span class="text-red-500">*</span></label>
                            <select name="role" id="role" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="instruktur" {{ old('role') == 'instruktur' ? 'selected' : '' }}>Instruktur (Mengajar Ekskul)</option>
                                <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru/Walikelas</option>
                            </select>
                            <p class="mt-1 text-sm text-gray-500">Pilih jabatan guru. Instruktur dapat mengajar ekskul, Guru/Walikelas mengelola kelas.</p>
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Minimal 8 karakter">
                            <p class="mt-1 text-sm text-gray-500">Password minimal 8 karakter</p>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('guru.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

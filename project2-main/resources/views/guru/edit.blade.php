@extends('layouts.app')

@section('title', 'Edit Guru')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Edit Guru</h1>
                <form action="{{ route('guru.update', $guru) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="nip" class="block text-sm font-medium text-gray-700">NIP <span class="text-red-500">*</span></label>
                            <input type="text" name="nip" id="nip" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nip', $guru->nip) }}" placeholder="Masukkan NIP">
                            <p class="mt-1 text-sm text-gray-500">Nomor Induk Pegawai</p>
                        </div>
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="nama" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('nama', $guru->nama) }}" placeholder="Masukkan nama lengkap">
                            <p class="mt-1 text-sm text-gray-500">Nama lengkap guru</p>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" value="{{ old('email', $guru->email) }}" placeholder="contoh@email.com">
                            <p class="mt-1 text-sm text-gray-500">Email yang akan digunakan untuk login</p>
                        </div>
                        @if($guru->user)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                            <div class="mt-1 p-3 bg-gray-50 rounded-md">
                                <span class="px-3 py-1 text-sm font-semibold rounded-full 
                                    @if($guru->user->role == 'instruktur') bg-blue-100 text-blue-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    {{ $guru->user->role == 'instruktur' ? 'Instruktur' : 'Guru/Walikelas' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Jabatan tidak dapat diubah melalui form ini</p>
                        </div>
                        @endif
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('guru.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-colors">Batal</a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

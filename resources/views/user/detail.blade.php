@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('home') }}" class="inline-flex items-center text-green-600 hover:text-green-800 mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Hewan
        </a>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2">
                    <img 
                        src="{{ $hewan->foto ? asset('storage/' . $hewan->foto) : 'https://placehold.co/600x400?text=' . urlencode($hewan->nama) }}" 
                        alt="{{ $hewan->nama }}" 
                        class="w-full h-80 md:h-full object-cover"
                    >
                </div>
                <div class="md:w-1/2 p-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $hewan->nama }}</h1>
                    <div class="flex items-center mb-4">
                        <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full font-medium">
                            {{ $hewan->jenis }} • {{ $hewan->ras }}
                        </span>
                    </div>
                    <p class="text-gray-700 mb-6 text-lg">{{ $hewan->deskripsi }}</p>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div>
                            <p class="text-sm text-gray-500">Usia</p>
                            <p class="font-medium">{{ $hewan->umur }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <p class="font-medium text-green-600">Siap Diadopsi</p>
                        </div>
                    </div>

                   <form action="{{ route('hewan.ajukan', $hewan->id) }}" method="POST">
    @csrf
    <input type="hidden" name="hewan_nama" value="{{ $hewan->nama }}">

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
        <input type="text" name="nama" value="{{ old('nama', auth()->user()->name ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
        <input type="text" name="nik" value="{{ old('nik', auth()->user()->nik ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
        <textarea name="alamat" required class="w-full px-3 py-2 border border-gray-300 rounded-md">{{ old('alamat', auth()->user()->alamat ?? '') }}</textarea>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
        <input type="text" name="telepon" value="{{ old('telepon', auth()->user()->telepon ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
    </div>

    <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold py-3 px-4 rounded-lg shadow hover:shadow-md">
        Ajukan Adopsi Sekarang
    </button>
</form>

                    @if(session('success'))
                        <div class="mt-4 p-3 bg-green-100 text-green-700 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
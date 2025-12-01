@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-3xl">
    <h2 class="text-2xl font-bold mb-6">Edit Artikel Blog</h2>

    <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 mb-2 font-medium">Judul</label>
            <input 
                type="text" 
                name="judul" 
                value="{{ old('judul', $blog->judul) }}" 
                required 
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            @error('judul')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 mb-2 font-medium">Isi Artikel</label>
            <textarea 
                name="isi" 
                rows="12" 
                required 
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >{{ old('isi', $blog->isi) }}</textarea>
            @error('isi')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 mb-2 font-medium">Gambar (opsional)</label>
            <input 
                type="file" 
                name="gambar" 
                accept="image/*" 
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >      
            @error('gambar')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror   
        </div>

        <div class="flex space-x-3">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg font-medium shadow hover:shadow-md transition">
                Perbarui Artikel
            </button>
            <a href="{{ route('admin.blog.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2.5 rounded-lg font-medium transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
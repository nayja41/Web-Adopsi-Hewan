@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-3xl">
    <h2 class="text-2xl font-bold mb-6">Tambah Artikel Blog</h2>

<form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Judul</label>
            <input type="text" name="judul" required class="w-full px-3 py-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Isi Artikel</label>
            <textarea name="isi" rows="10" required class="w-full px-3 py-2 border rounded"></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Gambar (opsional)</label>
            <input type="file" name="gambar" accept="image/*" class="w-full px-3 py-2 border rounded">      
        </div>
        <div class="flex space-x-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.blog.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Tambah Data Hewan</h2>

    <form action="{{ route('admin.hewan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Hewan</label>
            <input type="text" name="nama" required class="w-full px-3 py-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Jenis</label>
            <select name="jenis" required class="w-full px-3 py-2 border rounded">
                <option value="">Pilih Jenis</option>
                <option value="Kucing">Kucing</option>
                <option value="Anjing">Anjing</option>
                <option value="Kelinci">Kelinci</option>
                <option value="Hamster">Hamster</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Gender</label>      
            <select name="gender" required class="w-full px-3 py-2 border rounded">
                <option value="">Pilih Gender</option>
                <option value="Jantan">Jantan</option>      
                <option value="Betina">Betina</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Ras</label>
            <input type="text" name="ras" required class="w-full px-3 py-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Umur</label>
            <input type="text" name="umur" required class="w-full px-3 py-2 border rounded" placeholder="Contoh: 3 bulan">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Status</label>
            <select name="status" required class="w-full px-3 py-2 border rounded">
                <option value="">Pilih Status</option>
                <option value="tersedia">Tersedia</option>
                <option value="sudah diadopsi">Sudah Diadopsi</option>
            </select>
        <div class="mb-6">
            <label class="block text-gray-700 mb-2">Deskripsi</label>
            <textarea name="deskripsi" rows="4" required class="w-full px-3 py-2 border rounded"></textarea>
        </div>
        
        <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Foto Hewan</label>
        <input type="file" name="foto" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG</p>
    </div>

        <div class="flex space-x-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.hewan.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
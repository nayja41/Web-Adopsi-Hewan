@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h2 class="text-xl font-medium text-gray-800 mb-6">Tambah Pengguna Baru</h2>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">NIK</label>
                <input type="text" name="nik" value="{{ old('nik') }}" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">
                @error('nik')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
    <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
    <input type="text" name="telepon" value="{{ old('telepon') }}" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">
    @error('telepon')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
</div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
                @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat <span class="text-red-500">*</span></label>
                <textarea name="alamat" rows="3" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>{{ old('alamat') }}</textarea>
                @error('alamat')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
    <label class="block text-sm font-medium text-gray-700">Role <span class ="text-red-500">*</span></label>
    <select name="role" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
    </select> 
    @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror   
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
        </div>
    </form>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Edit Pengguna: {{ $user->name }}</h2>

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
       <div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
        @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
        @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">NIK</label>
        <input type="text" name="nik" value="{{ old('nik', $user->nik ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">
    </div>

  

    <div>
        <label class="block text-sm font-medium text-gray-700">Alamat <span class="text-red-500">*</span></label>
        <textarea name="alamat" rows="3" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>{{ old('alamat', $user->alamat ?? '') }}</textarea>
        @error('alamat')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Role <span class ="text-red-500">*</span></label>
        <select name="role" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" required>
            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        
</div>
        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</a>
            <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">Perbarui</button>
        </div>
    </form>
</div>
@endsection
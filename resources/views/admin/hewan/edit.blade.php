@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Edit Data Hewan</h2>
        <a href="{{ route('admin.hewan.index') }}" class="text-gray-600 hover:text-gray-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-3 bg-green-50 text-green-700 rounded-lg border border-green-200 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.hewan.update', $hewan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Foto Preview -->
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">Foto Saat Ini</label>
            <div class="flex items-center gap-4">
                @if($hewan->foto)
                    <img src="{{ asset('storage/' . $hewan->foto) }}" 
                         alt="{{ $hewan->nama }}" 
                         class="w-24 h-24 object-cover rounded-lg border border-gray-200 shadow-sm">
                @else
                    <div class="w-24 h-24 rounded-lg bg-gray-100 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
                <div class="text-sm text-gray-600">
                    @if($hewan->foto)
                        <p>Foto tersedia</p>
                        <button type="button" 
                                onclick="document.getElementById('hapus_foto').value = 1; document.querySelector('#foto_preview').classList.add('hidden')"
                                class="mt-2 text-red-600 hover:text-red-800 text-sm font-medium">
                            Hapus Foto
                        </button>
                        <input type="hidden" name="hapus_foto" id="hapus_foto" value="0">
                    @else
                        <p>Belum ada foto</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Upload Foto Baru -->
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">Ganti Foto (Opsional)</label>
            <input 
                type="file" 
                name="foto" 
                accept="image/*"
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
            >
            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG (maks. 2MB)</p>
            @error('foto')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nama -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Nama Hewan</label>
            <input 
                type="text" 
                name="nama" 
                value="{{ old('nama', $hewan->nama) }}" 
                required 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
            >
            @error('nama')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Jenis -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Jenis</label>
            <select 
                name="jenis" 
                required 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
            >
                <option value="">Pilih Jenis</option>
                <option value="Kucing" {{ old('jenis', $hewan->jenis) == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                <option value="Anjing" {{ old('jenis', $hewan->jenis) == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                <option value="Kelinci" {{ old('jenis', $hewan->jenis) == 'Kelinci' ? 'selected' : '' }}>Kelinci</option>
                <option value="Hamster" {{ old('jenis', $hewan->jenis) == 'Hamster' ? 'selected' : '' }}>Hamster</option>
            </select>
            @error('jenis')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Gender</label>      
            <select           
                name="gender                    
                " required 
                class="w-full px-4 py-2.5 border border-gray-300
                rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                <option value="">Pilih Gender</option>          
                <option value="Jantan" {{ old('gender', $hewan->gender) == 'Jantan' ? 'selected' : '' }}>Jantan</option>      
                    <option value="Betina" {{ old   ('gender', $hewan->gender) == 'Betina' ? 'selected' : '' }}>Betina</option>
            </select>
            @error('gender')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>         
            @enderror
        </div>

        <!-- Ras -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Ras</label>
            <input 
                type="text" 
                name="ras" 
                value="{{ old('ras', $hewan->ras) }}" 
                required 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
            >
            @error('ras')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Umur -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Usia</label>
            <input 
                type="text" 
                name="umur" 
                value="{{ old('umur', $hewan->umur) }}" 
                placeholder="Contoh: 3 bulan" 
                required 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
            >
            @error('umur')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">Deskripsi</label>
            <textarea 
                name="deskripsi" 
                rows="4" 
                required 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
            >{{ old('deskripsi', $hewan->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 px-6 rounded-lg transition-colors shadow-sm hover:shadow">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.hewan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2.5 px-6 rounded-lg transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
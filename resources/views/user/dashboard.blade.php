@extends('layouts.app')

@section('content')
<section class="py-10 bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Header -->
        <div class="text-center sm:text-left">
            <h1 class="text-3xl font-bold text-gray-900">Halo, {{ auth()->user()->name }}!</h1>
            <p class="mt-2 text-gray-600">Kelola akun dan pantau riwayat pengajuan adopsi Anda.</p>
        </div>

        <!-- Profil Singkat -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            @if(session('success'))
                <div class="mb-5 p-3 bg-green-50 text-green-700 rounded-lg border border-green-200 text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Profil Saya</h2>
                @if(! request()->has('edit'))
                    <button type="button" onclick="toggleEditMode(true)" class="text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Profil
                    </button>
                @endif
            </div>

            @if(! request()->has('edit'))
                {{-- TAMPILAN PROFIL --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Nama</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->name }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Email</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.467-.881-6.08-2.33" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">NIK</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->nik }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 5 16.284 5 10.5V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Telepon</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->telepon ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Alamat</p>
                                <p class="font-medium text-gray-800 mt-1">{{ auth()->user()->alamat ?? 'Belum diisi' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- FORM EDIT --}}
                <form action="{{ route('user.dashboard.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-5">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" 
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" 
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            <div>
                                <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                                <input type="text" id="nik" name="nik" value="{{ old('nik', auth()->user()->nik) }}" 
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            <div>
                                <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', auth()->user()->telepon) }}" 
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="Opsional">
                            </div>
                        </div>
                        <div class="space-y-5">
                            <div>
                                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="4" 
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" 
                                    placeholder="Alamat lengkap">{{ old('alamat', auth()->user()->alamat) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-sm transition">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="toggleEditMode(false)" class="px-5 py-2.5 bg-white text-gray-700 font-medium rounded-lg border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition">
                            Batal
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <!-- Riwayat Adopsi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Riwayat Pengajuan Adopsi</h2>
            </div>

            @if($riwayatAdopsi->isEmpty())
                <div class="text-center py-10">
                    <div class="inline-block p-4 bg-gray-50 rounded-full mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.467-.881-6.08-2.33" />
                        </svg>
                    </div>
                    <p class="text-gray-600">Anda belum pernah mengajukan adopsi.</p>
                </div>
            @else
                <div class="space-y-5">
                    @foreach($riwayatAdopsi as $adopsi)
                        <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-shadow duration-200">
                            <div class="flex flex-col sm:flex-row gap-5">
                                <!-- Gambar Hewan -->
                                <div class="flex-shrink-0">
                                    @if($adopsi->hewan?->foto)
                                        <img 
                                            src="{{ asset('storage/' . $adopsi->hewan->foto) }}" 
                                            alt="{{ $adopsi->hewan->nama }}" 
                                            class="w-20 h-20 object-cover rounded-lg border border-gray-200 shadow-sm">
                                    @else
                                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Info Hewan & Status -->
                                <div class="flex-grow">
                                    <h3 class="font-semibold text-lg text-gray-800">
                                        {{ $adopsi->hewan_nama ?? $adopsi->hewan?->nama ?? 'Hewan' }}
                                    </h3>
                                    <div class="mt-2 text-sm text-gray-600 space-y-1">
                                        @if($adopsi->hewan?->ras)
                                            <div><span class="font-medium">Ras:</span> {{ $adopsi->hewan->ras }}</div>
                                        @endif
                                        @if($adopsi->hewan?->gender)
                                            <div><span class="font-medium">Jenis Kelamin:</span> {{ ucfirst($adopsi->hewan->gender) }}</div>
                                        @endif
                                        @if($adopsi->hewan?->umur)
                                            <div><span class="font-medium">Usia:</span> {{ $adopsi->hewan->umur }} tahun</div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Status & Tanggal -->
                                <div class="flex flex-col items-end justify-start sm:justify-center sm:items-end text-right min-w-[120px]">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                        @if($adopsi->status === 'menunggu') bg-yellow-100 text-yellow-800
                                        @elseif($adopsi->status === 'disetujui') bg-green-100 text-green-800
                                        @elseif($adopsi->status === 'ditolak') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($adopsi->status) }}
                                    </span>
                                    <span class="text-sm text-gray-500 mt-2 whitespace-nowrap">
                                        {{ $adopsi->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

<script>
    function toggleEditMode(edit) {
        const url = new URL(window.location);
        if (edit) {
            url.searchParams.set('edit', '1');
        } else {
            url.searchParams.delete('edit');
        }
        window.location.href = url.toString();
    }
</script>
@endsection
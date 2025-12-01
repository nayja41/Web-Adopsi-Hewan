@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Pengaturan Sistem</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola informasi dasar dan kontak situs</p>
            </div>
            <div class="inline-flex items-center text-sm text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
                Perubahan disimpan sementara (session)
            </div>
        </div>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-lg border border-green-200 flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Form Pengaturan -->
    <form action="{{ route('admin.setting.update') }}" method="POST" class="space-y-8">
        @csrf

        <!-- Identitas Situs -->
        <section class="border-b border-gray-100 pb-7">
            <div class="flex items-center gap-3 mb-5">
                <div class="bg-blue-100 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Identitas Situs</h3>
            </div>

            <div class="space-y-5">
                <div>
                    <label for="site_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Situs</label>
                    <input 
                        id="site_name"
                        type="text" 
                        name="site_name" 
                        value="{{ old('site_name', session('site_name', config('app.name', 'AdopsiHewan.ID'))) }}" 
                        required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="Contoh: Adopsi Hewan Jakarta"
                    >
                </div>
            </div>
        </section>

        <!-- Kontak & Alamat -->
        <section class="border-b border-gray-100 pb-7">
            <div class="flex items-center gap-3 mb-5">
                <div class="bg-green-100 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Kontak & Alamat</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-2">Email Kontak</label>
                    <input 
                        id="contact_email"
                        type="email" 
                        name="contact_email" 
                        value="{{ old('contact_email', session('contact_email', 'info@adopsihewan.id')) }}" 
                        required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                        placeholder="info@contoh.com"
                    >
                </div>

                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                    <input 
                        id="contact_phone"
                        type="text" 
                        name="contact_phone" 
                        value="{{ old('contact_phone', session('contact_phone', '(021) 1234-5678')) }}" 
                        required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                        placeholder="0812-3456-7890"
                    >
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                <textarea 
                    id="address"
                    name="address" 
                    rows="3" 
                    required 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                    placeholder="Jl. Contoh No. 123, Kota, Provinsi"
                >{{ old('address', session('address', 'Jl. Hewan Bahagia No. 123, Jakarta')) }}</textarea>
            </div>
        </section>

        <!-- Tombol Simpan -->
        <div class="pt-2 flex justify-end">
            <button 
                type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 flex items-center gap-2"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
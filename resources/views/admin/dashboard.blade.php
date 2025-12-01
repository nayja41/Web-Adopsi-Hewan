@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-green-600 to-emerald-700 rounded-2xl shadow-lg p-6 text-white">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold">Halo, Admin! 👋</h1>
                <p class="opacity-90 mt-1">Kelola adopsi hewan dan bantu mereka temukan rumah baru.</p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center bg-green-800/30 px-4 py-2 rounded-full">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span class="font-medium">Sistem Aktif • {{ $totalHewan }} Hewan Tersedia</span>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Hewan Tersedia -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Hewan Tersedia</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalHewan }}</p>
                </div>
            </div>
        </div>

        <!-- Pengajuan Menunggu -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-yellow-500 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Menunggu Verifikasi</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pengajuanMenunggu }}</p>
                </div>
            </div>
        </div>

        <!-- Adopsi Disetujui -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Adopsi Berhasil</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $adopsiDisetujui }}</p>
                </div>
            </div>
        </div>

        <!-- Total Blog -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Artikel Blog</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalBlog }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Aksi Cepat</h2>
                <div class="space-y-3">
                    <a href="{{ route('admin.hewan.create') }}" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                        <svg class="h-5 w-5 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        <span class="font-medium text-gray-800">Tambah Hewan Baru</span>
                    </a>
                    <a href="{{ route('admin.blog.create') }}" class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors">
                        <svg class="h-5 w-5 text-green-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span class="font-medium text-gray-800">Buat Artikel Blog</span>
                    </a>
                    <a href="{{ route('admin.setting.index') }}" class="flex items-center p-3 bg-amber-50 hover:bg-amber-100 rounded-lg transition-colors">
                        <svg class="h-5 w-5 text-amber-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="font-medium text-gray-800">Pengaturan Sistem</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">Aktivitas Terbaru</h2>
                    <a href="{{ route('admin.adopsi.index') }}" class="text-sm text-green-600 hover:text-green-800 font-medium">
                        Lihat Semua
                    </a>
                </div>
                <div class="space-y-4">
                    @foreach($recentAdopsi as $adopsi)
                    <div class="flex items-start pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="p-2 bg-green-100 rounded-lg mr-3">
                            <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $adopsi->nama }}</p>
                            <p class="text-sm text-gray-600">
                                Mengajukan adopsi untuk <span class="font-medium">{{ $adopsi->hewan_nama }}</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">{{ $adopsi->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    @endforeach

                    @if($recentAdopsi->isEmpty())
                    <div class="text-center py-6 text-gray-500">
                        <svg class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p>Belum ada aktivitas adopsi terbaru</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-5 border border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800">Sistem Adopsi Hewan v1.0</h3>
                <p class="text-sm text-gray-600 mt-1">Laporan Praktik Kerja Lapangan - Laravel Framework</p>
            </div>
            <div class="mt-3 md:mt-0 flex space-x-4 text-sm text-gray-600">
                <span>PHP {{ phpversion() }}</span>
                <span>Laravel {{ app()->version() }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Detail Pengajuan Adopsi</h1>
                    <span class="inline-block mt-2 px-3 py-1 text-sm font-medium
                        @if($adopsi->status === 'menunggu') bg-yellow-100 text-yellow-800
                        @elseif($adopsi->status === 'disetujui') bg-green-100 text-green-800
                        @elseif($adopsi->status === 'ditolak') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($adopsi->status) }}
                    </span>
                </div>

                <!-- Data Hewan -->
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <h2 class="text-lg font-semibold text-blue-800 mb-3">Informasi Hewan</h2>
                    <div class="space-y-2">
                        <p><strong>Nama:</strong> {{ $adopsi->hewan_nama ?? $adopsi->hewan?->nama ?? '-' }}</p>
                        @if($adopsi->hewan)
                            <p><strong>Jenis:</strong> {{ $adopsi->hewan->jenis ?? '-' }}</p>
                            <p><strong>Ras:</strong> {{ $adopsi->hewan->ras ?? '-' }}</p>
                            <p><strong>Usia:</strong> {{ $adopsi->hewan->umur ?? '-' }}</p>
                            <p><strong>Gender:</strong> {{ $adopsi->hewan->gender ?? '-' }}</p>
                        @endif
                    </div>
                </div>

                <!-- Data Pengguna -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Data Pengaju</h2>
                    <div class="space-y-2">
                        <p><strong>Nama:</strong> {{ $adopsi->nama ?? $adopsi->user?->name ?? '-' }}</p>
                        <p><strong>Email:</strong> {{ $adopsi->email ?? $adopsi->user?->email ?? '-' }}</p>
                        <p><strong>Telepon:</strong> {{ $adopsi->telepon ?? $adopsi->user?->telepon ?? '-' }}</p>
                        <p><strong>Alamat:</strong> {{ $adopsi->alamat ?? $adopsi->user?->alamat ?? '-' }}</p>
                    </div>
                </div>

                <!-- Waktu Pengajuan -->
                <div class="text-sm text-gray-500 text-center">
                    <p>Diajukan pada: {{ $adopsi->created_at->format('d M Y H:i') }}</p>
                    @if($adopsi->updated_at != $adopsi->created_at)
                        <p>Diperbarui: {{ $adopsi->updated_at->format('d M Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@extends('layouts.app') {{-- Sesuaikan dengan layout user-mu --}}

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Semua Hewan Tersedia</h1>
            <p class="text-gray-600 mt-2">Temukan hewan yang cocok untukmu</p>
        </div>

        <!-- Form Pencarian -->
        <div class="max-w-2xl mx-auto mb-8">
            <form method="GET" action="{{ route('hewan.semua') }}" class="relative">
                <input 
                    type="text" 
                    name="q" 
                    value="{{ request('q') }}" 
                    placeholder="Cari hewan berdasarkan nama, jenis, atau ras..." 
                    class="w-full px-5 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent shadow-sm"
                >
                <button type="submit" class="absolute right-3 top-3 text-gray-500 hover:text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>
        </div>

        <!-- Daftar Hewan -->
        @if($hewan->isEmpty())
            <div class="text-center py-16">
                <p class="text-gray-600 text-lg">Tidak ada hewan yang ditemukan.</p>
                <a href="{{ route('hewan.semua') }}" class="mt-4 inline-block text-green-600 hover:text-green-800 font-medium">Lihat Semua Hewan</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($hewan as $item)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-52 overflow-hidden">
                        <img 
                            src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://placehold.co/600x400?text=No+Image' }}" 
                            alt="{{ $item->nama }}" 
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-gray-800">{{ $item->nama }}</h3>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                {{ $item->jenis }}
                            </span>
                           
                        </div>
                        <p class="text-sm text-gray-600 mb-1"><strong>Ras:</strong> {{ $item->ras }}</p>
                        <p class="text-sm text-gray-600 mb-3"><strong>Usia:</strong> {{ $item->umur }}</p>
                        <p class="text-sm text-gray-600 mb-3"><strong>Status:</strong> {{ $item->status ?? '-' }}</p>
                        <P class="text-sm text-gray-600 mb-3"><strong>Gender:</strong> {{ $item->gender ?? '-'}}</p>
                        <p class="text-gray-700 text-sm mb-4">{{ Str::limit($item->deskripsi, 80) }}</p>

                       @if($item->status == 'sudah diadopsi')
    <button 
        disabled 
        class="w-full bg-gray-400 text-gray-200 font-medium py-2.5 px-4 rounded-lg text-center block cursor-not-allowed opacity-70"
    >
        Sudah Diadopsi
    </button>
@else
    <a href="{{ route('hewan.detail', $item->id) }}" 
       class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white font-medium py-2.5 px-4 rounded-lg text-center block shadow hover:shadow-md transition-all">
        Ajukan Adopsi
    </a>
@endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $hewan->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-800">Blog Adopsi Hewan</h1>
            <p class="text-gray-600 mt-2">Tips, edukasi, dan kisah inspiratif seputar adopsi hewan.</p>
        </div>

        <div class="max-w-2xl mx-auto mb-8">
            <form method="GET" action="{{ route('hewan.semua') }}" class="relative">
                <input 
                    type="text" 
                    name="q" 
                    value="{{ request('q') }}" 
                    placeholder="Cari..." 
                    class="w-full px-5 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent shadow-sm"
                >
                <button type="submit" class="absolute right-3 top-3 text-gray-500 hover:text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>
        </div>

        @php
            $blogs = \App\Models\Blog::latest()->get();
        @endphp

        @if($blogs->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-600">Belum ada artikel blog.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($blogs as $blog)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    {{-- ✅ Tambahkan gambar di sini --}}
                    @if($blog->gambar)
                        <img 
                            src="{{ asset('storage/' . $blog->gambar) }}" 
                            alt="{{ $blog->judul }}" 
                            class="w-full h-56 object-cover">
                    @else
                        {{-- jika tidak ada gambar, tampilkan placeholder --}}
                        <img 
                            src="https://via.placeholder.com/600x400?text=Tidak+Ada+Gambar" 
                            alt="Tidak ada gambar" 
                            class="w-full h-56 object-cover">
                    @endif

                    <div class="p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $blog->judul }}</h2>
                        <p class="text-sm text-gray-500 mb-4">{{ $blog->created_at->format('d M Y') }}</p>
                        <p class="text-gray-700 mb-4">
                            {{ Str::limit(strip_tags($blog->isi), 120) }}
                        </p>
                        <a href="{{ route('blog.show', $blog->slug) }}" class="text-blue-600 hover:underline font-medium">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

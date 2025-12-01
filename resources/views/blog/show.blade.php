@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center text-blue-600 mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali ke Blog
        </a>

        <article class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $blog->judul }}</h1>
            <p class="text-gray-600 mb-6">Dipublikasikan pada {{ $blog->created_at->format('d M Y') }}</p>

            {{-- ✅ Tampilkan gambar jika ada --}}
            @if($blog->gambar)
                <img 
                    src="{{ asset('storage/' . $blog->gambar) }}" 
                    alt="{{ $blog->judul }}" 
                    class="w-full h-96 object-cover rounded-xl mb-8 shadow-md"
                >
            @else
                <img 
                    src="https://via.placeholder.com/800x500?text=Tidak+Ada+Gambar" 
                    alt="Tidak ada gambar" 
                    class="w-full h-96 object-cover rounded-xl mb-8 shadow-md"
                >
            @endif

            <div class="prose prose-lg max-w-none text-gray-700">
                {!! nl2br(e($blog->isi)) !!}
            </div>
        </article>
    </div>
</div>
@endsection

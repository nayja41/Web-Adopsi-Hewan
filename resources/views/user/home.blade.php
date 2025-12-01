@extends('layouts.app')

@section('content')

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
    }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
</style>

<!-- Hero Section -->
<section id="home" class="py-20 md:py-28 bg-gradient-to-br from-emerald-50 to-teal-100">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-800 mb-6 animate-fade-in-up">
            Temukan Sahabat Barumu
        </h1>
        <p class="text-lg md:text-xl text-gray-700 max-w-3xl mx-auto mb-8 animate-fade-in-up delay-1">
            Adopsi hewan bukan hanya menyelamatkan nyawa — tapi juga mendapatkan cinta tanpa syarat.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4 animate-fade-in-up delay-2">
            <a href="#adopsi" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
                Lihat Hewan Tersedia
            </a>
            <a href="#about" class="bg-white text-green-700 border-2 border-green-600 font-bold py-3 px-8 rounded-full hover:bg-green-50 transition-colors">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</section>

<!-- Tentang Kami - Versi Diperbarui -->
<section id="about" class="py-20 bg-gradient-to-br from-emerald-50 to-teal-50">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="inline-block px-4 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium mb-4">
                Siapa Kami?
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">Tentang AdopsiHewan.ID</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-green-500 to-emerald-600 mx-auto rounded-full"></div>
        </div>

        <div class="flex flex-col md:flex-row gap-10 items-center">
            <!-- Gambar Ilustrasi (Placeholder) -->
            <div class="md:w-1/2 flex justify-center">
                <div class="relative">
                    <div class="w-64 h-64 md:w-80 md:h-80 rounded-2xl overflow-hidden shadow-xl border-4 border-white">
                        <img 
                            src="https://media.istockphoto.com/id/1172155138/id/foto/tempat-penampungan-hewan.jpg?s=612x612&w=0&k=20&c=Sb8MLqE0hm-npyQNhhkR0NmBxCYuUSCqDH9jxsvOleY=" 
                            alt="Tim Adopsi Hewan" 
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <div class="absolute -bottom-4 -right-4 bg-white px-5 py-2 rounded-full shadow-lg border border-green-200">
                        <span class="font-bold text-green-700">❤️ Sejak 2025</span>
                    </div>
                </div>
            </div>

            <!-- Konten Teks -->
            <div class="md:w-1/2 animate-fade-in-up delay-1">
                <div class="bg-white p-8 rounded-2xl shadow-lg border border-emerald-100">
                    <p class="text-gray-700 text-lg leading-relaxed mb-5">
                        <span class="font-bold text-green-700">AdopsiHewan.ID</span> adalah platform nirlaba yang hadir untuk menjembatani hewan telantar dengan keluarga yang penuh kasih sayang.
                    </p>
                    <p class="text-gray-700 text-lg leading-relaxed mb-6">
                        Kami percaya setiap hewan berhak atas kehidupan yang layak: rumah hangat, makanan bergizi, dan pemilik yang mencintai tanpa syarat.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-gray-100">
                        <div class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-gray-700">Hewan Sudah Divaksin</span>
                        </div>
                        <div class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 mr-2 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <span class="text-gray-700">Adopsi Gratis</span>
                        </div>
                    </div>

                    <p class="mt-8 text-sm text-gray-600 italic bg-green-50 p-3 rounded-lg">
                        Platform ini dikembangkan sebagai bagian dari <strong>Laporan Praktik Kerja Lapangan (PKL)</strong> menggunakan framework Laravel.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@if (!isset($page) || $page === 'home')
<section id="adopsi" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">Hewan yang Siap Diadopsi</h2>
        <p class="text-center text-gray-600 mb-10">Klik tombol "Ajukan Adopsi" untuk memulai proses adopsi.</p>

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
                    <p class="text-sm text-gray-600 mb-3"><strong>Gender:</strong> {{ $item->gender ?? '-' }}</p>
                    <p class="text-gray-700 text-sm mb-4">{{ $item->deskripsi }}</p>
                  @if($item->status == 'sudah diadopsi')
               <button disabled class="w-full bg-gray-400 text-gray-200 font-medium py-2.5 px-4 rounded-lg text-center block cursor-not-allowed opacity-70">
        Sudah Diadopsi</button>
           @else
                <a href="{{ route('hewan.detail', $item->id) }}"  class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white font-medium py-2.5 px-4 rounded-lg text-center block shadow hover:shadow-md transition-all">
        Ajukan Adopsi
    </a>
          @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Tombol Lihat Semua Hewan -->
        <div class="text-center mt-10">
            <a href="{{ route('hewan.semua') }}" 
               class="inline-block bg-white border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-50 shadow-sm transition">
                🐾 Lihat Semua Hewan yang Tersedia
            </a>
        </div>
    </div>
</section>
@endif

<!-- Galeri Hewan Bahagia -->
<section id="gallery" class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="inline-block px-4 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium mb-4">
                Momen Bahagia
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">Galeri Hewan Bahagia</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Mereka kini punya rumah hangat, keluarga yang mencintai, dan masa depan cerah.
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-green-500 to-emerald-600 mx-auto rounded-full mt-4"></div>
        </div>

        <!-- Grid Galeri -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 max-w-7xl mx-auto">
            @php
                $gallery = [
                    ['img' => 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=600&q=80', 'nama' => 'Milo'],
                    ['img' => 'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=600&q=80', 'nama' => 'Bella'],
                    ['img' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=600&q=80', 'nama' => 'Nemo'],
                    ['img' => 'https://images.unsplash.com/photo-1517331156700-3c241d2b4d83?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=600&q=80', 'nama' => 'Lily'],
                   
                ];
            @endphp

            @foreach($gallery as $item)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 animate-fade-in-up {{ $loop->index >= 4 ? 'delay-2' : '' }}">
                <div class="aspect-square overflow-hidden">
                    <img 
                        src="{{ $item['img'] }}" 
                        alt="{{ $item['nama'] }}" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    >
                </div>
                <div class="p-3 text-center bg-white">
                    <p class="font-medium text-gray-800">{{ $item['nama'] }}</p>
                    <p class="text-xs text-gray-500">Diadopsi 🏡</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12 animate-fade-in-up delay-3">
            <p class="text-gray-600 mb-4">Ingin melihat lebih banyak kisah bahagia?</p>
            <a href="#adopsi" class="inline-block bg-white text-green-700 border-2 border-green-600 font-medium py-2 px-6 rounded-full hover:bg-green-50 transition-colors">
                Lihat Hewan Tersedia
            </a>
        </div>
    </div>
</section>

<!-- Testimoni Pelanggan -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-emerald-50">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="inline-block px-4 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium mb-4">
                Ulasan dari Keluarga Adopsi
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">Kisah Bahagia Setelah Adopsi</h2>
            <p class="text-gray-600 max-w-2xl mx-auto mb-6">
                Dengarkan pengalaman nyata dari mereka yang telah menemukan sahabat berbulu melalui platform kami.
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-green-500 to-emerald-600 mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($testimonials as $index => $testimonial)
        <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100 animate-fade-in-up delay-{{ $index + 1 }}">
            <div class="text-green-500 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.5a2.5 2.5 0 110 5H9v-5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 10h1.5a2.5 2.5 0 100-5H19v5z" />
                </svg>
            </div>
            <p class="text-gray-700 italic text-lg mb-5">
                “{{ $testimonial->content }}”
            </p>
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold mr-3">
                    {{ $testimonial->initials }}
                </div>
                <div>
                    <p class="font-bold text-gray-800">{{ $testimonial->name }}</p>
                    <p class="text-sm text-gray-600">{{ $testimonial->city }}</p>
                </div>
            </div>
        </div>
    @empty
        <p class="col-span-full text-center text-gray-500">Belum ada testimoni.</p>
    @endforelse
</div>
    </div>
</section>
<!-- Statistik Singkat -->
<section class="py-16 bg-gradient-to-r from-green-600 to-emerald-700 text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Dampak yang Telah Kami Buat</h2>
            <p class="max-w-2xl mx-auto opacity-90">Bersama Anda, kami terus menyelamatkan lebih banyak nyawa</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center p-4">
                <div class="text-4xl md:text-5xl font-bold mb-2">128</div>
                <p class="text-green-100">Hewan Diadopsi</p>
            </div>
            <div class="text-center p-4">
                <div class="text-4xl md:text-5xl font-bold mb-2">112</div>
                <p class="text-green-100">Keluarga Bahagia</p>
            </div>
            <div class="text-center p-4">
                <div class="text-4xl md:text-5xl font-bold mb-2">200+</div>
                <p class="text-green-100">Hewan Terselamatkan</p>
            </div>
            <div class="text-center p-4">
                <div class="text-4xl md:text-5xl font-bold mb-2">5</div>
                <p class="text-green-100">Kota Terlayani</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Dinamis -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="inline-block px-4 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium mb-4">
                Butuh Bantuan?
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">Pertanyaan Umum</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Temukan jawaban atas pertanyaan yang sering diajukan seputar proses adopsi.
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-green-500 to-emerald-600 mx-auto rounded-full mt-4"></div>
        </div>

        <div class="space-y-4">
            @forelse($faqs as $index => $faq)
                <div x-data="{ open: false }" class="border border-gray-200 rounded-xl overflow-hidden animate-fade-in-up delay-{{ $index + 1 }}">
                    <button 
                        @click="open = !open"
                        class="flex justify-between items-center w-full p-6 text-left font-bold text-gray-800 hover:bg-gray-50 focus:outline-none"
                    >
                        <span>{{ $faq->question }}</span>
                        <svg 
                            xmlns="http://www.w3.org/2000/svg" 
                            class="h-5 w-5 text-green-600 transition-transform duration-300" 
                            :class="{ 'rotate-180': open }"
                            fill="none" 
                            viewBox="0 0 24 24" 
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="px-6 pb-6 text-gray-600">
                        <div>{!! nl2br(e($faq->answer)) !!}</div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">Belum ada pertanyaan umum.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Blog Terbaru -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Edukasi & Tips
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">Artikel Terbaru</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Tips merawat hewan, kisah inspiratif, dan informasi penting seputar adopsi.
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-blue-600 mx-auto rounded-full mt-4"></div>
        </div>

        @php
            use App\Models\Blog;
            $blogPosts = Blog::latest()->take(3)->get();
        @endphp

        @if($blogPosts->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-600">Belum ada artikel.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($blogPosts as $post)
                <div class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
                    <!-- Gambar Blog -->
                    @if($post->gambar)
                        <img src="{{ asset('storage/' . $post->gambar) }}" 
                             alt="{{ $post->judul }}" 
                             class="w-full h-56 object-cover">
                    @else
                        <div class="w-full h-56 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500">Tidak ada gambar</span>
                        </div>
                    @endif

                    <!-- Konten Blog -->
                    <div class="p-6">
                        <p class="text-gray-500 text-sm mb-2">{{ $post->created_at->format('d M Y') }}</p>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">{{ $post->judul }}</h3>
                        <p class="text-gray-700 text-sm mb-4 line-clamp-3">
                            {{ Str::limit(strip_tags($post->isi), 100) }}
                        </p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 hover:underline font-medium">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('blog.index') }}" class="inline-block bg-white border border-blue-600 text-blue-600 px-6 py-2 rounded-full font-medium hover:bg-blue-50 transition">
                    Lihat Semua Artikel
                </a>
            </div>
        @endif
    </div>
</section>





@endsection
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Adopsi Hewan Online">
    <title>Sistem Adopsi Hewan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="text-xl font-bold text-green-700 hover:text-green-600">
                    AdopsiHewan.ID
                </a>

                <!-- Tombol Hamburger (Mobile) -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Menu Desktop -->
<div class="hidden md:flex space-x-6 items-center">
    <a href="{{ url('/') }}#home" class="text-gray-700 hover:text-green-600 font-medium">Home</a>
    <a href="{{ url('/') }}#about" class="text-gray-700 hover:text-green-600 font-medium">About Us</a>
    <a href="{{ url('/') }}#gallery" class="text-gray-700 hover:text-green-600 font-medium">Gallery</a>
    <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Blog</a>
    <a href="{{ route('home') }}#adopsi" class="text-gray-700 hover:text-green-600 font-medium">Adopt</a>

    @guest
        <!-- Jika belum login -->
        <a href="{{ route('login') }}" class="text-gray-700 hover:text-green-600 font-medium">Login</a>
        <a href="{{ route('register') }}" class="text-gray-700 hover:text-green-600 font-medium">Register</a>
    @else
        <!-- Jika sudah login -->
        <a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-green-600 font-medium">Akun</a>
     <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="text-red-600 hover:underline">Logout</button>
</form>

    @endguest
</div>

            </div>

            <!-- Menu Mobile (Hidden by default) -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 space-y-2">
                <a href="{{ url('/') }}#home" class="block px-4 py-2 text-gray-700 hover:text-green-600 font-medium">Home</a>
                <a href="{{ url('/') }}#about" class="block px-4 py-2 text-gray-700 hover:text-green-600 font-medium">About Us</a>
                <a href="{{ url('/') }}#gallery" class="block px-4 py-2 text-gray-700 hover:text-green-600 font-medium">Gallery</a>
                <a href="{{ route('blog.index') }}" class="block px-4 py-2 text-gray-700 hover:text-green-600 font-medium">Blog</a>
                <a href="{{ route('home') }}#adopsi" class="block px-4 py-2 text-gray-700 hover:text-green-600 font-medium">Adopt</a>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 to-black text-gray-300 pt-12 pb-8 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-10">
                <!-- Kolom 1: Tentang -->
                <div>
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        AdopsiHewan.ID
                    </h3>
                    <p class="text-sm leading-relaxed">
                        Platform adopsi hewan online untuk menyelamatkan nyawa dan menyebarkan cinta.
                    </p>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#home" class="hover:text-green-400 transition-colors">Beranda</a></li>
                        <li><a href="#about" class="hover:text-green-400 transition-colors">Tentang Kami</a></li>
                        <li><a href="#adopsi" class="hover:text-green-400 transition-colors">Adopsi Hewan</a></li>
                        <li><a href="#gallery" class="hover:text-green-400 transition-colors">Galeri</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak -->
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 mt-0.5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            info@adopsihewan.id
                        </li>
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 mt-0.5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.74 21 5 16.26 5 10.5V5z" />
                            </svg>
                            (021) 1234-5678
                        </li>
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 mt-0.5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Jakarta, Indonesia
                        </li>
                    </ul>
                </div>

                <!-- Kolom 4: Sosial -->
                <div>
                    <h4 class="text-lg font-semibold text-white mb-4">Ikuti Kami</h4>
                    <p class="text-sm mb-4">Dapatkan update adopsi terbaru:</p>
                    <div class="flex space-x-3">
                        <a href="#" class="bg-gray-800 hover:bg-green-600 w-10 h-10 rounded-full flex items-center justify-center transition-colors" aria-label="Facebook">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.988h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.129 22 16.99 22 12z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" class="bg-gray-800 hover:bg-green-600 w-10 h-10 rounded-full flex items-center justify-center transition-colors" aria-label="Instagram">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.728.054-.972.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.885-.344 1.857-.043.943-.054 1.271-.054 3.728v.468c0 2.456.011 2.784.054 3.728.045.972.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.885.3 1.857.344.943.043 1.271.054 3.728.054h.468c2.456 0 2.784-.011 3.728-.054.972-.045 1.504-.207 1.857-.344.466-.182.8-.399 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.885.344-1.857.043-.943.054-1.271.054-3.728v-.468c0-2.456-.011-2.784-.054-3.728-.045-.972-.207-1.504-.344-1.857-.182-.466-.399-.8-.748-1.15-.35-.35-.683-.566-1.15-.748-.353-.137-.885-.3-1.857-.344-.943-.043-1.271-.054-3.728-.054z" clip-rule="evenodd" />
                                <path fill-rule="evenodd" d="M12 9a3 3 0 100 6 3 3 0 000-6z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-6 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} Sistem Adopsi Hewan Online. Dibuat untuk Laporan Praktik Kerja Lapangan (PKL) menggunakan Laravel.</p>
            </div>
        </div>
    </footer>

    <!-- Script untuk toggle menu mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            mobileMenuButton.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        });
    </script>
</body>
</html>
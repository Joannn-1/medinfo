<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MedInfo - Platform Informasi Kesehatan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .gradient-header {
            background: linear-gradient(135deg, #ffffff 0%, #f0f7ff 100%);
        }
        .gradient-blue {
            background: linear-gradient(135deg, #4ba3ff 0%, #2d6da3 100%);
        }
        .gradient-light-blue {
            background: linear-gradient(135deg, #a8d5ff 0%, #4ba3ff 100%);
        }
    </style>
</head>
<body class="bg-white">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3" aria-label="Medinfo home">
                        <img src="/images/logo.jpeg" alt="Medinfo logo" class="h-12 w-12 object-contain">
                        <span class="text-3xl font-bold" style="color: #43302EEB;">Medinfo</span>
                    </a>
                </div>

                <!-- Menu Links -->
                <div class="hidden md:flex items-center space-x-12">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm uppercase tracking-wide">
                        Beranda
                    </a>
                    <a href="{{ route('public.doctors') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm uppercase tracking-wide">
                        Dokter
                    </a>
                    <a href="{{ route('public.rooms') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm uppercase tracking-wide">
                        Ruangan
                    </a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm uppercase tracking-wide">
                        Tentang Kami
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="px-6 py-2.5 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition font-medium text-sm">
                            Login
                        </a>
                    @else
                        <a href="{{ route('admin.doctors.index') }}" class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium text-sm">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 border rounded text-sm text-white gradient-blue">Logout</button>
                        </form>
                    @endguest
                    <a href="{{ route('appointment.create') }}" class="px-6 py-2.5 gradient-blue text-white rounded-lg hover:shadow-lg transition font-medium text-sm">
                        Daftar
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-700 hover:text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4">
                <a href="{{ route('home') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                    Beranda
                </a>
                <a href="{{ route('public.doctors') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                    Dokter
                </a>
                <a href="{{ route('public.rooms') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                    Ruangan
                </a>
                <a href="{{ route('about') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                    Tentang Kami
                </a>
                <a href="{{ route('login') }}" class="block px-4 py-2 text-blue-600 font-medium hover:bg-blue-50">
                    Login
                </a>
                <a href="{{ route('appointment.create') }}" class="block px-4 py-2 text-blue-600 font-medium hover:bg-blue-50">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @if(!Route::is('about'))
    <footer class="text-white mt-20 pt-16 pb-8" style="background-color: #43302EEB;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <!-- Portal Kesehatan -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-white">Portal Kesehatan</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Layanan Kesehatan</a></li>
                        <li><a href="{{ route('public.doctors') }}" class="hover:text-white transition">Daftar Dokter</a></li>
                        <li><a href="{{ route('public.rooms') }}" class="hover:text-white transition">Fasilitas Ruangan</a></li>
                        <li><a href="#" class="hover:text-white transition">Panduan Pengguna</a></li>
                    </ul>
                </div>

                <!-- Layanan -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-white">Layanan</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">Konsultasi Online</a></li>
                        <li><a href="#" class="hover:text-white transition">Janji Temu</a></li>
                        <li><a href="#" class="hover:text-white transition">Medical Check-up</a></li>
                        <li><a href="#" class="hover:text-white transition">Rekam Medis Elektronik</a></li>
                    </ul>
                </div>

                <!-- Informasi -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-white">Informasi</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-white">Kontak</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li>📍 Jalan Kesehatan No. 123</li>
                        <li>📞 (021) 1234-5678</li>
                        <li>✉️ info@medinfo.com</li>
                        <li>⏰ 24 Jam Siaga</li>
                    </ul>
                </div>
            </div>

            <hr class="mb-6" style="border-color: rgba(255, 255, 255, 0.1);">

            <!-- Copyright -->
            <div class="text-center text-gray-500 text-sm">
                <p>&copy; 2026 MedInfo - Platform Informasi Kesehatan. All rights reserved.</p>
            </div>
        </div>
    </footer>
    @endif

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>

   @if(Route::is('about'))
    <div id="teamModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex justify-center items-center z-[100]">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-sm text-center relative animate-fade-in mx-4">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="mb-4 inline-flex p-3 rounded-full bg-blue-50 text-blue-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            
            <h3 id="modalName" class="text-2xl font-bold text-gray-900 mb-1"></h3>
            <p id="modalRole" class="text-blue-600 font-semibold text-lg mb-6"></p>
            
            <button onclick="closeModal()" class="w-full py-3 gradient-blue text-white rounded-xl font-bold shadow-md hover:shadow-lg transition">
                Tutup
            </button>
        </div>
    </div>
    <script>
    @endif
        function openModal(name, role) {
            document.getElementById('modalName').innerText = name;
            document.getElementById('modalRole').innerText = role;
            document.getElementById('teamModal').classList.remove('hidden');
            // Mencegah scroll pada body saat modal buka
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('teamModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal jika klik area luar kotak
        window.onclick = function(event) {
            const modal = document.getElementById('teamModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out forwards;
        }
    </style>
</body>
</html>

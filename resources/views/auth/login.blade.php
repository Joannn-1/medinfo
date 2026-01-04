<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MedInfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-bg {
            background: linear-gradient(135deg, rgba(75, 163, 255, 0.1) 0%, rgba(45, 109, 163, 0.1) 100%);
        }
        .medical-image {
            background: linear-gradient(135deg, #87CEEB 0%, #4ba3ff 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Background Image Section -->
    <section class="fixed inset-0 min-h-screen bg-cover bg-center -z-10" style="background-image: url('/images/hero-background.jpg');">
        <div class="absolute inset-0 overflow-hidden">
            <img src="/images/tosdokter.jpg" alt="Overlay" class="absolute inset-0 w-full h-full object-cover opacity-20 pointer-events-none right-0 left-auto object-right">
        </div>
    </section>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="text-3xl font-bold text-gray-900">
                    Medinfo
                </a>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600"></span>
                    <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Container -->
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-5xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Side - Welcome Text -->
                <div class="hidden lg:block">
                    <h1 class="text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        SELAMAT<br>DATANG!
                    </h1>
                    <p class="text-lg text-gray-700 mb-8">
                        Akses panel administrasi MedInfo untuk mengelola data dokter, ruangan, dan appointment pasien dengan mudah dan efisien.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">👨‍⚕️</span>
                            <div>
                                <p class="font-semibold text-gray-900">Kelola Data Dokter</p>
                                <p class="text-gray-600 text-sm">Tambah, edit, atau hapus informasi dokter</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">🏥</span>
                            <div>
                                <p class="font-semibold text-gray-900">Kelola Ruangan</p>
                                <p class="text-gray-600 text-sm">Atur ketersediaan dan status ruangan</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">📅</span>
                            <div>
                                <p class="font-semibold text-gray-900">Monitor Appointment</p>
                                <p class="text-gray-600 text-sm">Pantau dan kelola jadwal appointment pasien</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Login Form -->
                <div class="bg-blue-50 rounded-2xl p-8 md:p-12 shadow-lg">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">MASUK</h2>

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800 font-semibold mb-2">⚠️ Login Gagal</p>
                            <ul class="text-red-700 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">
                                EMAIL
                            </label>
                            <input 
                                type="email" 
                                id="email"
                                name="email" 
                                value="{{ old('email') }}"
                                placeholder="Masukkan email Anda"
                                class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                required>
                            @error('email')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-900 mb-2">
                                PASSWORD
                            </label>
                            <input 
                                type="password" 
                                id="password"
                                name="password" 
                                placeholder="Masukkan password Anda"
                                class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                required>
                            @error('password')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipe Akun (Informasi) -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                TIPE AKUN
                            </label>
                            <select name="account_type" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                                <option value="">Pilih Tipe Akun</option>
                                <option value="admin">Super Admin</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="w-full py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition shadow-md">
                            SUBMIT
                        </button>

                        <!-- Divider -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-blue-50 text-gray-600">atau</span>
                            </div>
                        </div>

                        <!-- Back Link -->
                        <div class="text-center">
                            <p class="text-gray-700">
                                Belum punya akun? <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Kembali ke beranda</a>
                            </p>
                        </div>
                    </form>

                    <!-- Demo Credentials Info -->
                    <div class="mt-8 p-4 bg-blue-100 rounded-lg border border-blue-300">
                        <p class="text-sm text-gray-900 font-semibold mb-2">📝 Demo Credentials:</p>
                        <p class="text-xs text-gray-800 mb-1"><strong>Super Admin:</strong> admin@medinfo.com / password123</p>
                        <p class="text-xs text-gray-800"><strong>Staff:</strong> staff@medinfo.com / password123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }
    </script>
</body>
</html>
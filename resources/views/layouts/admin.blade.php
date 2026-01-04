<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - MedInfo Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="hidden md:flex md:shrink-0">
            <div class="flex flex-col w-64 bg-gray-800 bg-brown" style="background-color: #43302E !important;">
                <div class="flex items-center justify-center h-16 bg-brown" style="background-color: #362321 !important;">
                    <span class="text-white text-2xl font-bold">MedInfo Admin</span>
                </div>
                <nav class="flex-1 px-2 py-4 space-y-1">
                    <a href="{{ route('admin.doctors.index') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-gray-700">
                        📋 Dokter
                    </a>
                    <a href="{{ route('admin.rooms.index') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-gray-700">
                        🏥 Ruangan
                    </a>
                    <a href="{{ route('admin.appointments.index') }}" class="block px-4 py-2 rounded-md text-gray-300 hover:bg-gray-700">
                        📅 Pendaftaran
                    </a>
                    <hr class="my-4 border-gray-700">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-2 rounded-md text-gray-300 hover:bg-gray-700">
                            🚪 Logout
                        </button>
                    </form>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <div class="bg-white shadow">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                    <!-- ganti bagian yang menampilkan judul halaman -->
                    <h1 class="text-xl font-semibold text-gray-900">
                        <span style="color: #694a47;">@yield('title')</span>
                    </h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                        <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                            Lihat Website
                        </a>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto">
                <div class="py-6 px-4 sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
                            <p class="text-green-800">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                            <p class="text-red-800">{{ session('error') }}</p>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>

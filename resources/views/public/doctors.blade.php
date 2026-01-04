@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <section class="bg-gradient-blue py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-5xl font-bold mb-4" style="color: #43302EEB;">Daftar Dokter Kami</h1>
            <p class="text-xl" style="color: #43302EEB;">Tenaga medis profesional berpengalaman siap memberikan pelayanan terbaik</p>
        </div>
    </section>

    <!-- Doctors Listing -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($doctors->count() > 0)
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($doctors as $doctor)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                    @if($doctor->foto)
                        <img src="{{ asset('storage/' . $doctor->foto) }}" alt="{{ $doctor->nama }}" class="w-full h-80 object-cover">
                    @else
                        <div class="w-full h-64 gradient-blue flex items-center justify-center">
                            <span class="text-white text-6xl">👨‍⚕️</span>
                        </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $doctor->nama }}</h3>
                        <p class="text-blue-500 font-semibold mb-4 text-lg">{{ $doctor->spesialis }}</p>
                        
                        @if($doctor->phone)
                            <p class="text-gray-600 text-sm mb-2">
                                <strong>📞 Telepon:</strong> {{ $doctor->phone }}
                            </p>
                        @endif

                        @if($doctor->bio)
                            <p class="text-gray-600 text-sm mb-4 italic border-l-4 border-blue-400 pl-3">
                                "{{ $doctor->bio }}"
                            </p>
                        @endif

                        <div class="flex items-center gap-2 mb-4 p-3 bg-green-50 rounded-lg">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold text-green-800 bg-green-100 rounded-full">
                                ✓ Praktik Buka
                            </span>
                        </div>
                        
                        <a href="{{ route('appointment.create') }}" class="block w-full text-center px-4 py-3 gradient-blue text-white rounded-lg hover:shadow-lg transition font-semibold">
                            📅 Buat Janji Temu
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-16">
                <div class="text-6xl mb-4">👨‍⚕️</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak ada dokter tersedia</h3>
                <p class="text-gray-600 mb-6">Silakan cek kembali nanti untuk dokter yang tersedia</p>
                <a href="{{ route('home') }}" class="inline-block px-8 py-3 gradient-blue text-white rounded-lg hover:shadow-lg transition font-semibold">
                    Kembali ke Beranda
                </a>
            </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="gradient-blue py-12 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-4">Siap untuk Konsultasi?</h2>
            <p class="text-lg text-blue-100 mb-6">
                Pilih dokter yang tepat dan buat janji temu sekarang
            </p>
            <a href="{{ route('appointment.create') }}" class="inline-block px-10 py-3 bg-white text-blue-600 font-bold rounded-lg hover:shadow-lg transition hover:bg-gray-100">
                Buat Janji Sekarang
            </a>
        </div>
    </section>
</div>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}
</script>
@endsection

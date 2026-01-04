@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="min-h-screen bg-cover bg-center relative" style="background-image: url('/images/hero-background.jpg');">
    <div class="absolute inset-0 overflow-hidden">
        <img src="/images/tosdokter.jpg" alt="Overlay" class="absolute inset-0 w-full h-full object-cover opacity-80 pointer-events-none right-0 left-auto object-right">
    </div>
    <div class="min-h-screen bg-white/70 flex items-center relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left Side - Text Content -->
            <div>
                <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 ml-10 leading-tight"style="color: #43302EEB;">
                    Medicine Information
                </h1>
                <p class="text-lg text-gray-700 mb-8 ml-10 leading-relaxed">
                    Informasi kesehatan akurat, mudah dipahami, dan terpercaya untuk mendukung kesadaran dan peningkatan kualitas hidup Anda dalam setiap aspek kesehatan.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 ml-10">
                    <a href="{{ route('appointment.create') }}" class="inline-block px-8 py-4 gradient-blue text-white font-semibold rounded-lg hover:shadow-lg transition text-center">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('public.doctors') }}" class="inline-block px-8 py-4 border-2 border-blue-400 text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition text-center">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="gradient-light-blue p-8 rounded-xl text-white shadow-lg hover:shadow-xl transition">
                <div class="text-4xl mb-4">👨‍⚕️</div>
                <h3 class="text-2xl font-bold mb-3">Dokter Berpengalaman</h3>
                <p class="text-blue-100">
                    Tim dokter profesional dengan pengalaman puluhan tahun siap memberikan pelayanan terbaik untuk kesehatan Anda.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="gradient-light-blue p-8 rounded-xl text-white shadow-lg hover:shadow-xl transition">
                <div class="text-4xl mb-4">🏥</div>
                <h3 class="text-2xl font-bold mb-3">Fasilitas Modern</h3>
                <p class="text-blue-100">
                    Dilengkapi dengan peralatan medis terkini dan ruang rawat yang nyaman untuk kenyamanan pasien.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="gradient-light-blue p-8 rounded-xl text-white shadow-lg hover:shadow-xl transition">
                <div class="text-4xl mb-4">⏰</div>
                <h3 class="text-2xl font-bold mb-3">Layanan 24/7</h3>
                <p class="text-blue-100">
                    Layanan kesehatan tersedia 24 jam sehari, 7 hari seminggu untuk memenuhi kebutuhan darurat Anda.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Doctors Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Dokter Kami</h2>
            <p class="text-lg text-gray-600">Profesional kesehatan terbaik siap melayani kebutuhan medis Anda</p>
        </div>

        @if($doctors->count() > 0)
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach($doctors->take(3) as $doctor)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                @if($doctor->foto)
                    <img src="{{ asset('storage/' . $doctor->foto) }}" alt="{{ $doctor->nama }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 gradient-blue flex items-center justify-center">
                        <span class="text-white text-6xl">👨‍⚕️</span>
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $doctor->nama }}</h3>
                    <p class="text-blue-500 font-semibold mb-3">{{ $doctor->spesialis }}</p>
                    
                    @if($doctor->phone)
                        <p class="text-gray-600 text-sm mb-2">
                            <strong>📞</strong> {{ $doctor->phone }}
                        </p>
                    @endif

                    @if($doctor->bio)
                        <p class="text-gray-600 text-sm mb-4 italic">
                            "{{ Str::limit($doctor->bio, 100) }}"
                        </p>
                    @endif
                    
                    <a href="{{ route('appointment.create') }}" class="block w-full text-center px-4 py-3 gradient-blue text-white rounded-lg hover:shadow-lg transition font-semibold">
                        📅 Buat Janji Temu
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('public.doctors') }}" class="inline-block px-8 py-3 border-2 border-blue-500 text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition">
                Lihat Semua Dokter →
            </a>
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">Tidak ada dokter tersedia saat ini</p>
        </div>
        @endif
    </div>
</section>

<!-- Rooms Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Fasilitas Ruangan</h2>
            <p class="text-lg text-gray-600">Ruang rawat dengan standar internasional untuk kenyamanan Anda</p>
        </div>

        @if($rooms->count() > 0)
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach($rooms->take(3) as $room)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                @if($room->foto_ruangan)
                    <img src="{{ asset('storage/' . $room->foto_ruangan) }}" alt="{{ $room->nomor_kamar }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 gradient-light-blue flex items-center justify-center">
                        <span class="text-white text-5xl">🏥</span>
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Kamar {{ $room->nomor_kamar }}</h3>
                    <p class="text-blue-500 font-semibold mb-3 text-lg">{{ $room->tipe_kamar }}</p>
                    
                    <div class="space-y-2 text-gray-600 text-sm mb-4">
                        <p><strong>Kapasitas:</strong> {{ $room->kapasitas }} Orang</p>
                        <p><strong>Status:</strong> <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $room->status === 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($room->status) }}
                        </span></p>
                    </div>

                    @if($room->deskripsi)
                        <p class="text-gray-600 text-sm mb-4">
                            {{ Str::limit($room->deskripsi, 100) }}
                        </p>
                    @endif
                    
                    @if(strtolower($room->status) === 'tersedia')
                        <a href="{{ route('appointment.create') }}" class="block w-full text-center px-4 py-3 gradient-blue text-white rounded-lg hover:shadow-lg transition font-semibold">
                            📅 Pesan Ruangan
                        </a>
                    @else
                        <div class="block w-full text-center px-4 py-3 bg-gray-300 text-gray-700 rounded-lg cursor-not-allowed font-semibold">
                            ✗ Ruangan Penuh
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('public.rooms') }}" class="inline-block px-8 py-3 gradient-blue text-white font-semibold rounded-lg hover:shadow-lg transition">
                Lihat Semua Ruangan →
            </a>
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">Tidak ada ruangan tersedia saat ini</p>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="gradient-blue py-16 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold mb-6">Siap untuk Konsultasi?</h2>
        <p class="text-xl text-blue-100 mb-8">
            Jadwalkan janji temu dengan dokter profesional kami sekarang dan dapatkan pelayanan kesehatan terbaik.
        </p>
        <a href="{{ route('appointment.create') }}" class="inline-block px-10 py-4 bg-white text-blue-600 font-bold rounded-lg hover:shadow-lg transition hover:bg-gray-100">
            Buat Janji Sekarang
        </a>
    </div>
</section>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}
</script>
@endsection
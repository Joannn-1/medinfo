@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <section class="bg-gradient-blue py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-5xl font-bold mb-4" style="color: #43302EEB;">Fasilitas Ruangan Kami</h1>
            <p class="text-xl" style="color: #43302EEB;">Ruang rawat modern dengan standar internasional untuk kenyamanan Anda</p>
        </div>
    </section>

    <!-- Rooms Listing -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($rooms->count() > 0)
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($rooms as $room)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                    @if($room->foto_ruangan)
                        <img src="{{ asset('storage/' . $room->foto_ruangan) }}" alt="{{ $room->nomor_kamar }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 gradient-light-blue flex items-center justify-center">
                            <span class="text-white text-5xl">🏥</span>
                        </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">
                            Kamar {{ $room->nomor_kamar }}
                        </h3>
                        <p class="text-blue-500 font-semibold mb-4 text-lg">{{ $room->tipe_kamar }}</p>
                        
                        <div class="space-y-2 text-gray-600 text-sm mb-4">
                            <p><strong>👥 Kapasitas:</strong> {{ $room->kapasitas }} Orang</p>
                            <p>
                                <strong>📊 Status:</strong> 
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ strtolower($room->status) === 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ strtolower($room->status) === 'tersedia' ? '✓ Tersedia' : '✗ Penuh' }}
                                </span>
                            </p>
                        </div>

                        @if($room->deskripsi)
                            <p class="text-gray-600 text-sm mb-4 p-3 bg-gray-50 rounded-lg border-l-4 border-blue-400">
                                "{{ $room->deskripsi }}"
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
            @else
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🏥</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak ada ruangan tersedia</h3>
                <p class="text-gray-600 mb-6">Silakan cek kembali nanti untuk ruangan yang tersedia</p>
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
            <h2 class="text-3xl font-bold mb-4">Ingin Menggunakan Fasilitas Kami?</h2>
            <p class="text-lg text-blue-100 mb-6">
                Hubungi kami untuk informasi lebih lanjut tentang ketersediaan ruangan
            </p>
            <a href="{{ route('appointment.create') }}" class="inline-block px-10 py-3 bg-white text-blue-600 font-bold rounded-lg hover:shadow-lg transition hover:bg-gray-100">
                Daftar Sekarang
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

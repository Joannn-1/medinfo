@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Formulir Pendaftaran Pasien</h1>
            <p class="text-lg text-gray-600">Isi formulir berikut untuk membuat janji temu dengan dokter kami</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                    <p class="text-red-800 font-semibold mb-2">⚠️ Terjadi kesalahan:</p>
                    <ul class="text-red-700 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg">
                    <p class="text-green-800 font-semibold">✓ {{ session('success') }}</p>
                </div>
            @endif

            <form action="{{ route('appointment.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nama Pasien -->
                <div>
                    <label for="nama_pasien" class="block text-sm font-semibold text-gray-900 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_pasien" name="nama_pasien" 
                        value="{{ old('nama_pasien') }}" 
                        placeholder="Masukkan nama lengkap Anda"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        required>
                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label for="no_hp" class="block text-sm font-semibold text-gray-900 mb-2">
                        Nomor Telepon <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" id="no_hp" name="no_hp" 
                        value="{{ old('no_hp') }}"
                        placeholder="Contoh: 082123456789"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        required>
                </div>

                <!-- Keluhan -->
                <div>
                    <label for="keluhan" class="block text-sm font-semibold text-gray-900 mb-2">
                        Keluhan / Alasan Kunjungan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="keluhan" name="keluhan" rows="4"
                        placeholder="Jelaskan keluhan atau alasan Anda mengunjungi..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none"
                        required>{{ old('keluhan') }}</textarea>
                </div>

                <!-- Pilih Dokter -->
                <div>
                    <label for="doctor_id" class="block text-sm font-semibold text-gray-900 mb-2">
                        Pilih Dokter <span class="text-red-500">*</span>
                    </label>
                    <select id="doctor_id" name="doctor_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        required>
                        <option value="">-- Pilih Dokter --</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->nama }} - {{ $doctor->spesialis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Pilih Ruangan (Optional) -->
                <div>
                    <label for="room_id" class="block text-sm font-semibold text-gray-900 mb-2">
                        Pilih Ruangan (Opsional)
                    </label>
                    <select id="room_id" name="room_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach($rooms as $room)
                            @if($room->status === 'tersedia')
                                <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    Kamar {{ $room->nomor_kamar }} - {{ $room->tipe_kamar }} (Kapasitas: {{ $room->kapasitas }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- Form Actions -->
                <div class="flex gap-4 pt-6">
                    <a href="{{ route('home') }}" 
                        class="flex-1 text-center px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold">
                        ← Kembali
                    </a>
                    <button type="submit" 
                        class="flex-1 px-6 py-3 gradient-blue text-white rounded-lg hover:shadow-lg transition font-semibold">
                        ✓ Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-8 p-6 bg-blue-50 rounded-lg border border-blue-200">
            <h3 class="font-semibold text-blue-900 mb-2">💡 Informasi Penting</h3>
            <p class="text-blue-800 text-sm">
                Pastikan data yang Anda masukkan benar. Tim kami akan menghubungi Anda untuk konfirmasi jadwal kunjungan dalam waktu 24 jam.
            </p>
        </div>
    </div>
</div>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}
</script>
@endsection

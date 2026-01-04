@extends('layouts.admin')

@section('title', 'Edit Dokter')

@section('content')
<div class="max-w-2xl bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Dokter</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
            <p class="text-red-800 font-semibold mb-2">Terjadi kesalahan:</p>
            <ul class="text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Dokter</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $doctor->nama) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div>
            <label for="spesialis" class="block text-sm font-medium text-gray-700">Spesialis</label>
            <input type="text" id="spesialis" name="spesialis" value="{{ old('spesialis', $doctor->spesialis) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone', $doctor->phone) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label for="bio" class="block text-sm font-medium text-gray-700">Biografi</label>
            <textarea id="bio" name="bio" rows="4" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('bio', $doctor->bio) }}</textarea>
        </div>

        <div>
            <label for="foto" class="block text-sm font-medium text-gray-700">Foto Profil</label>
            @if($doctor->foto)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $doctor->foto) }}" alt="{{ $doctor->nama }}" class="h-32 rounded-lg">
                </div>
            @endif
            <input type="file" id="foto" name="foto" accept="image/*" class="mt-1 block w-full">
            <p class="mt-1 text-sm text-gray-500">Format: JPEG, PNG, JPG, GIF (Max 2MB)</p>
        </div>

        <div>
            <label for="status_jadwal" class="block text-sm font-medium text-gray-700">Status Jadwal Praktik</label>
            <select id="status_jadwal" name="status_jadwal" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                <option value="on" {{ old('status_jadwal', $doctor->status_jadwal) == 'on' ? 'selected' : '' }}>Praktik Buka</option>
                <option value="off" {{ old('status_jadwal', $doctor->status_jadwal) == 'off' ? 'selected' : '' }}>Praktik Tutup</option>
            </select>
        </div>

        <div class="flex gap-4 pt-4">
            <a href="{{ route('admin.doctors.index') }}" class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

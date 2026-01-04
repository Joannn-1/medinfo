@extends('layouts.admin')

@section('title', 'Edit Ruangan')

@section('content')
<div class="max-w-2xl bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Ruangan</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
            <ul class="text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="nomor_kamar" class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
            <input type="text" id="nomor_kamar" name="nomor_kamar" value="{{ old('nomor_kamar', $room->nomor_kamar) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div>
            <label for="tipe_kamar" class="block text-sm font-medium text-gray-700">Tipe Kamar</label>
            <select id="tipe_kamar" name="tipe_kamar" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                <option value="">-- Pilih Tipe --</option>
                <option value="ICU" {{ old('tipe_kamar', $room->tipe_kamar) == 'ICU' ? 'selected' : '' }}>ICU</option>
                <option value="VIP" {{ old('tipe_kamar', $room->tipe_kamar) == 'VIP' ? 'selected' : '' }}>VIP</option>
                <option value="Standar" {{ old('tipe_kamar', $room->tipe_kamar) == 'Standar' ? 'selected' : '' }}>Standar</option>
                <option value="IGD" {{ old('tipe_kamar', $room->tipe_kamar) == 'IGD' ? 'selected' : '' }}>IGD</option>
            </select>
        </div>

        <div>
            <label for="kapasitas" class="block text-sm font-medium text-gray-700">Kapasitas</label>
            <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $room->kapasitas) }}" min="1" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                <option value="Tersedia" {{ old('status', $room->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Penuh" {{ old('status', $room->status) == 'Penuh' ? 'selected' : '' }}>Penuh</option>
            </select>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $room->deskripsi) }}</textarea>
        </div>

        <div>
            <label for="foto_ruangan" class="block text-sm font-medium text-gray-700">Foto Ruangan</label>
            @if($room->foto_ruangan)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $room->foto_ruangan) }}" alt="{{ $room->nomor_kamar }}" class="h-32 rounded-lg">
                </div>
            @endif
            <input type="file" id="foto_ruangan" name="foto_ruangan" accept="image/*" class="mt-1 block w-full">
            <p class="mt-1 text-sm text-gray-500">Format: JPEG, PNG, JPG, GIF (Max 2MB)</p>
        </div>

        <div class="flex gap-4 pt-4">
            <a href="{{ route('admin.rooms.index') }}" class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

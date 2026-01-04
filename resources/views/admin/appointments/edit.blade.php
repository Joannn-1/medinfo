@extends('layouts.admin')

@section('title', 'Edit Pendaftaran')

@section('content')
<div class="max-w-2xl bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Pendaftaran</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
            <ul class="text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_pasien" class="block text-sm font-medium text-gray-700">Nama Pasien</label>
            <input type="text" id="nama_pasien" name="nama_pasien" value="{{ old('nama_pasien', $appointment->nama_pasien) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div>
            <label for="no_hp" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
            <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $appointment->no_hp) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div>
            <label for="keluhan" class="block text-sm font-medium text-gray-700">Keluhan</label>
            <textarea id="keluhan" name="keluhan" rows="4" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>{{ old('keluhan', $appointment->keluhan) }}</textarea>
        </div>

        <div>
            <label for="doctor_id" class="block text-sm font-medium text-gray-700">Dokter</label>
            <select id="doctor_id" name="doctor_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                        {{ $doctor->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="room_id" class="block text-sm font-medium text-gray-700">Ruangan (Opsional)</label>
            <select id="room_id" name="room_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Tidak ada ruangan --</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ old('room_id', $appointment->room_id) == $room->id ? 'selected' : '' }}>
                        Kamar {{ $room->nomor_kamar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="tanggal_kunjung" class="block text-sm font-medium text-gray-700">Tanggal Kunjung</label>
            <input type="datetime-local" id="tanggal_kunjung" name="tanggal_kunjung" value="{{ old('tanggal_kunjung', $appointment->tanggal_kunjung ? \Carbon\Carbon::parse($appointment->tanggal_kunjung)->format('Y-m-d\\TH:i') : '') }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                <option value="pending" {{ old('status', $appointment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ old('status', $appointment->status) == 'confirmed' ? 'selected' : '' }}>Terkonfirmasi</option>
                <option value="selesai" {{ old('status', $appointment->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="batal" {{ old('status', $appointment->status) == 'batal' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div>
            <label for="catatan" class="block text-sm font-medium text-gray-700">Catatan</label>
            <textarea id="catatan" name="catatan" rows="4" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('catatan', $appointment->catatan) }}</textarea>
        </div>

        <div class="flex gap-4 pt-4">
            <a href="{{ route('admin.appointments.index') }}" class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

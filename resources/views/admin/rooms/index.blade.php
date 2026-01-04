@extends('layouts.admin')

@section('title', 'Manajemen Ruangan')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Daftar Ruangan</h2>
        @can('create-room')
            <a href="{{ route('admin.rooms.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Tambah Ruangan
            </a>
        @endcan
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nomor Kamar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kapasitas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($rooms as $room)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $room->nomor_kamar }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $room->tipe_kamar }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $room->kapasitas }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $room->status === 'Tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                @if($room->status === 'Tersedia')
                                    ✓ Tersedia
                                @else
                                    ✗ Penuh
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            @can('update-room')
                                <a href="{{ route('admin.rooms.edit', $room) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                            @endcan
                            @can('toggle-room-status')
                                <form action="{{ route('admin.rooms.toggle-status', $room) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin mengubah status?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-800">
                                        {{ $room->status === 'Tersedia' ? 'Penuh' : 'Tersedia' }}
                                    </button>
                                </form>
                            @endcan
                            @can('delete-room')
                                <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-600">
                            Tidak ada ruangan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Pilih Ruangan</label>
    <select name="room_id" class="mt-1 block w-full rounded-md border-gray-300">
        <option value="">-- Pilih Ruangan --</option>
        @foreach($rooms as $room)
            <option value="{{ $room->id }}"
                {{ (old('room_id', $selectedRoom->id ?? '') == $room->id) ? 'selected' : '' }}>
                {{ $room->number }} {{ $room->name ? '- ' . $room->name : '' }}
            </option>
        @endforeach
    </select>
</div>
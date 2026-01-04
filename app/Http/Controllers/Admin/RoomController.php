<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoomController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('read-room');
        $rooms = Room::all();
        return view('admin.rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create-room');
        return view('admin.rooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create-room');
        
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:255|unique:rooms',
            'foto_ruangan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tipe_kamar' => 'required|in:ICU,VIP,Standar',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:Tersedia,Penuh',
            'deskripsi' => 'nullable|string'
        ]);

        if ($request->hasFile('foto_ruangan')) {
            $validated['foto_ruangan'] = $request->file('foto_ruangan')->store('rooms', 'public');
        }

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        $this->authorize('read-room');
        return view('admin.rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        $this->authorize('update-room');
        return view('admin.rooms.edit', compact('room'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $this->authorize('update-room');
        
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:255|unique:rooms,nomor_kamar,' . $room->id,
            'foto_ruangan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tipe_kamar' => 'required|in:ICU,VIP,Standar',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:Tersedia,Penuh',
            'deskripsi' => 'nullable|string'
        ]);

        if ($request->hasFile('foto_ruangan')) {
            if ($room->foto_ruangan) {
                Storage::disk('public')->delete($room->foto_ruangan);
            }
            $validated['foto_ruangan'] = $request->file('foto_ruangan')->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        $this->authorize('delete-room');
        
        if ($room->foto_ruangan) {
            Storage::disk('public')->delete($room->foto_ruangan);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus');
    }

    /**
     * Toggle room status
     */
    public function toggleStatus(Room $room)
    {
        $this->authorize('toggle-room-status');
        
        $room->update([
            'status' => $room->status === 'Tersedia' ? 'Penuh' : 'Tersedia'
        ]);

        return back()->with('success', 'Status ruangan berhasil diubah');
    }
}

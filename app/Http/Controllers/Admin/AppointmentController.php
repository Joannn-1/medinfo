<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AppointmentController extends Controller
{
    use AuthorizesRequests;


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('read-appointment');
        $appointments = Appointment::with('doctor', 'room')->latest()->get();
        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create-appointment');
        $doctors = Doctor::all();
        $rooms = Room::all();
        return view('admin.appointments.create', compact('doctors', 'rooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create-appointment');
        
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'keluhan' => 'required|string',
            'doctor_id' => 'required|exists:doctors,id',
            'room_id' => 'nullable|exists:rooms,id',
            'tanggal_kunjung' => 'nullable|date',
            'status' => 'required|in:pending,confirmed,selesai,batal',
            'catatan' => 'nullable|string'
        ]);

        Appointment::create($validated);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Pendaftaran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        $this->authorize('read-appointment');
        return view('admin.appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        $this->authorize('update-appointment');
        $doctors = Doctor::all();
        $rooms = Room::all();
        return view('admin.appointments.edit', compact('appointment', 'doctors', 'rooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $this->authorize('update-appointment');
        
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'keluhan' => 'required|string',
            'doctor_id' => 'required|exists:doctors,id',
            'room_id' => 'nullable|exists:rooms,id',
            'tanggal_kunjung' => 'nullable|date',
            'status' => 'required|in:pending,confirmed,selesai,batal',
            'catatan' => 'nullable|string'
        ]);

        $appointment->update($validated);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Pendaftaran berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $this->authorize('delete-appointment');
        
        $appointment->delete();

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Pendaftaran berhasil dihapus');
    }
}

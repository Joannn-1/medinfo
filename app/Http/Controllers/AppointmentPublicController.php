<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Room;
use Illuminate\Http\Request;

class AppointmentPublicController extends Controller
{
    /**
     * Show booking form
     */
    public function create()
    {
        $doctors = Doctor::where('status_jadwal', 'on')->get();
        $rooms = Room::where('status', 'tersedia')->get();
        return view('public.appointment-form', compact('doctors', 'rooms'));
    }

    /**
     * Store appointment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'keluhan' => 'required|string',
            'doctor_id' => 'required|exists:doctors,id',
        ]);

        $validated['status'] = 'pending';

        Appointment::create($validated);

        return redirect()->back()
            ->with('success', 'Pendaftaran berhasil! Tim kami akan segera menghubungi Anda.');
    }

    /**
     * Show appointment list (for admin to confirm)
     */
    public function list()
    {
        // This will be restricted to admin/staff only
        $appointments = Appointment::with('doctor')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.appointments.index', compact('appointments'));
    }
}

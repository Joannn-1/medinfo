<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the public home page
     */
    public function index()
    {
        $doctors = Doctor::where('status_jadwal', 'on')->get();
        $rooms = Room::all();
        
        return view('public.index', compact('doctors', 'rooms'));
    }

    /**
     * Show doctors list
     */
    public function doctors()
    {
        $doctors = Doctor::where('status_jadwal', 'on')->get();
        return view('public.doctors', compact('doctors'));
    }

    /**
     * Show rooms list
     */
    public function rooms()
    {
        $rooms = Room::all();
        return view('public.rooms', compact('rooms'));
    }
}

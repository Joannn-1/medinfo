<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'nama_pasien',
        'no_hp',
        'keluhan',
        'doctor_id',
        'room_id',
        'tanggal_kunjung',
        'status',
        'catatan'
    ];

    protected $dates = [
        'tanggal_kunjung'
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function room()
    {
        return $this->belongsTo(\App\Models\Room::class);
    }
}

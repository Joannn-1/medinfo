<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Room extends Model
{
    use HasRoles;

    protected $fillable = [
        'nomor_kamar',
        'foto_ruangan',
        'tipe_kamar',
        'status',
        'kapasitas',
        'deskripsi'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}

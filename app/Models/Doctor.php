<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Doctor extends Model
{
    use HasRoles;

    protected $fillable = [
        'nama',
        'spesialis',
        'foto',
        'status_jadwal',
        'bio',
        'phone'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}

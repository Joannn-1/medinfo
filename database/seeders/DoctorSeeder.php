<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            [
                'nama' => 'Dr. Budi Santoso',
                'spesialis' => 'Dokter Umum',
                'bio' => 'Dokter berpengalaman dengan 15 tahun praktik di bidang kesehatan umum.',
                'phone' => '08123456789',
                'status_jadwal' => 'on'
            ],
            [
                'nama' => 'Dr. Siti Nurhaliza',
                'spesialis' => 'Dokter Gigi',
                'bio' => 'Spesialis kesehatan gigi dan mulut dengan sertifikasi internasional.',
                'phone' => '08234567890',
                'status_jadwal' => 'on'
            ],
            [
                'nama' => 'Dr. Ahmad Wijaya',
                'spesialis' => 'Dokter Mata',
                'bio' => 'Ahli mata dengan fokus pada operasi katarak dan lasik.',
                'phone' => '08345678901',
                'status_jadwal' => 'on'
            ],
            [
                'nama' => 'Dr. Dewi Kusuma',
                'spesialis' => 'Dokter Kandungan',
                'bio' => 'Spesialis kandungan dengan pengalaman melahirkan ribuan bayi sehat.',
                'phone' => '08456789012',
                'status_jadwal' => 'on'
            ],
            [
                'nama' => 'Dr. Hendra Wijaya',
                'spesialis' => 'Dokter Bedah',
                'bio' => 'Dokter bedah umum dengan keahlian operasi darurat.',
                'phone' => '08567890123',
                'status_jadwal' => 'on'
            ],
            [
                'nama' => 'Dr. Lisa Margot',
                'spesialis' => 'Dokter Anak',
                'bio' => 'Spesialis anak dengan fokus pada vaksinasi dan pertumbuhan anak.',
                'phone' => '08678901234',
                'status_jadwal' => 'off'
            ]
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}

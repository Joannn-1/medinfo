<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'nomor_kamar' => '101',
                'tipe_kamar' => 'Standar',
                'kapasitas' => 1,
                'status' => 'Tersedia',
                'deskripsi' => 'Ruangan standar dengan fasilitas dasar lengkap'
            ],
            [
                'nomor_kamar' => '102',
                'tipe_kamar' => 'Standar',
                'kapasitas' => 1,
                'status' => 'Tersedia',
                'deskripsi' => 'Ruangan standar dengan fasilitas dasar lengkap'
            ],
            [
                'nomor_kamar' => '201',
                'tipe_kamar' => 'VIP',
                'kapasitas' => 2,
                'status' => 'Tersedia',
                'deskripsi' => 'Ruangan VIP dengan AC, TV, dan kamar mandi pribadi'
            ],
            [
                'nomor_kamar' => '202',
                'tipe_kamar' => 'VIP',
                'kapasitas' => 2,
                'status' => 'Penuh',
                'deskripsi' => 'Ruangan VIP dengan AC, TV, dan kamar mandi pribadi'
            ],
            [
                'nomor_kamar' => '301',
                'tipe_kamar' => 'ICU',
                'kapasitas' => 1,
                'status' => 'Tersedia',
                'deskripsi' => 'Unit perawatan intensif dengan monitoring 24 jam'
            ],
            [
                'nomor_kamar' => '302',
                'tipe_kamar' => 'ICU',
                'kapasitas' => 1,
                'status' => 'Tersedia',
                'deskripsi' => 'Unit perawatan intensif dengan monitoring 24 jam'
            ]
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}

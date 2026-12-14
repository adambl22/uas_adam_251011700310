<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin123')]
        );

        $data = [
            [
                'id_alat' => 'LAB-001',
                'gambar' => null,
                'nama_alat' => 'Mikroskop Binokuler',
                'jenis' => 'Optik',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Biologi',
            ],
            [
                'id_alat' => 'LAB-002',
                'gambar' => null,
                'nama_alat' => 'Oscilloscope Digital',
                'jenis' => 'Elektronik',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Elektronika',
            ],
            [
                'id_alat' => 'LAB-003',
                'gambar' => null,
                'nama_alat' => 'Sentrifuge',
                'jenis' => 'Kimia',
                'kondisi' => 'Rusak Ringan',
                'lokasi' => 'Lab Kimia',
            ],
        ];

        foreach ($data as $item) {
            Alat::updateOrCreate(
                ['id_alat' => $item['id_alat']],
                $item
            );
        }
    }
}
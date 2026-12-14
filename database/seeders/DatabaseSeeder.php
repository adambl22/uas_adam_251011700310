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
                'nama_alat' => 'Mikroskop Binokuler',
                'jenis' => 'Optik',
                'kondisi' => 'Baik',
                'lokasi' => 'Gudang Pusat',
                'harga' => 4500000,
                'stok' => 12,
                'deskripsi' => 'Mikroskop binokuler profesional dengan perbesaran 40x-1000x, cocok untuk laboratorium biologi sekolah hingga kampus.',
            ],
            [
                'id_alat' => 'LAB-002',
                'nama_alat' => 'Oscilloscope Digital 100MHz',
                'jenis' => 'Elektronik',
                'kondisi' => 'Baik',
                'lokasi' => 'Gudang Pusat',
                'harga' => 7850000,
                'stok' => 5,
                'deskripsi' => 'Oscilloscope digital 2 channel 100MHz dengan layar TFT 7 inci, cocok untuk lab elektronika dan teknik.',
            ],
            [
                'id_alat' => 'LAB-003',
                'nama_alat' => 'Sentrifuge Laboratorium',
                'jenis' => 'Kimia',
                'kondisi' => 'Baik',
                'lokasi' => 'Gudang Pusat',
                'harga' => 5200000,
                'stok' => 8,
                'deskripsi' => 'Sentrifuge digital 4000 rpm dengan kapasitas 12 tabung, dilengkapi timer otomatis.',
            ],
            [
                'id_alat' => 'LAB-004',
                'nama_alat' => 'Tabung Reaksi 18x150mm (100 pcs)',
                'jenis' => 'Glassware',
                'kondisi' => 'Baik',
                'lokasi' => 'Gudang Pusat',
                'harga' => 320000,
                'stok' => 50,
                'deskripsi' => 'Tabung reaksi kaca borosilikat, tahan panas, isi 100 pcs per pack.',
            ],
            [
                'id_alat' => 'LAB-005',
                'nama_alat' => 'Hot Plate Magnetic Stirrer',
                'jenis' => 'Kimia',
                'kondisi' => 'Baik',
                'lokasi' => 'Gudang Pusat',
                'harga' => 3450000,
                'stok' => 10,
                'deskripsi' => 'Hot plate magnetic stirrer dengan suhu hingga 340°C dan pengaduk magnetik.',
            ],
            [
                'id_alat' => 'LAB-006',
                'nama_alat' => 'Timbangan Analitik 0.0001g',
                'jenis' => 'Pengukuran',
                'kondisi' => 'Baik',
                'lokasi' => 'Gudang Pusat',
                'harga' => 8900000,
                'stok' => 6,
                'deskripsi' => 'Timbangan analitik presisi tinggi dengan kapasitas 220g, akurasi 0.0001g.',
            ],
        ];

        foreach ($data as $item) {
            Alat::updateOrCreate(['id_alat' => $item['id_alat']], $item);
        }
    }
}
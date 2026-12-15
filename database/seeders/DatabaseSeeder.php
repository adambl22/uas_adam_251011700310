<?php

namespace Database\Seeders;

use App\Models\Alat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil AdminSeeder agar akun admin dibuat
        $this->call(AdminSeeder::class);

        // Pastikan symlink public/storage sudah dibuat
        if (!file_exists(public_path('storage'))) {
            try {
                Artisan::call('storage:link');
            } catch (\Throwable $e) {
                // Jika gagal karena permission, jalankan manual: php artisan storage:link
            }
        }

        // Pastikan folder gambar di storage/app/public/gambar ada
        Storage::disk('public')->makeDirectory('gambar');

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
                'gambar' => 'gambar/lab-001.jpg',
                'gambar_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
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
                'gambar' => 'gambar/lab-002.jpg',
                'gambar_url' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80',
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
                'gambar' => 'gambar/lab-003.jpg',
                'gambar_url' => 'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=800&q=80',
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
                'gambar' => 'gambar/lab-004.jpg',
                'gambar_url' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=800&q=80',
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
                'gambar' => 'gambar/lab-005.jpg',
                'gambar_url' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=800&q=80',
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
                'gambar' => 'gambar/lab-006.jpg',
                'gambar_url' => 'https://images.unsplash.com/photo-1581093458791-9f3c3900df4b?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        foreach ($data as $item) {
            // Siapkan file gambar di storage/app/public/gambar/
            $this->siapkanGambar($item);

            // Hapus gambar_url sebelum masuk database (kolom tidak ada di tabel alats)
            unset($item['gambar_url']);

            Alat::updateOrCreate(['id_alat' => $item['id_alat']], $item);
        }
    }

    /**
     * Menyiapkan file gambar di storage/app/public/gambar
     */
    private function siapkanGambar(array $item): void
    {
        $storagePath = $item['gambar']; // contoh: gambar/lab-001.jpg
        $filename    = basename($storagePath);

        // 1. Jika sudah ada di storage, skip
        if (Storage::disk('public')->exists($storagePath)) {
            return;
        }

        // 2. Jika user menaruh file manual di public/images/{filename}, salin ke storage
        $localPath = public_path('images/' . $filename);
        if (file_exists($localPath)) {
            Storage::disk('public')->put($storagePath, file_get_contents($localPath));
            return;
        }

        // 3. Coba unduh dari URL gambar
        try {
            $response = Http::timeout(8)->get($item['gambar_url']);
            if ($response->successful() && strlen($response->body()) > 1000) {
                Storage::disk('public')->put($storagePath, $response->body());
                return;
            }
        } catch (\Throwable $e) {
            // lanjut ke fallback
        }

        // 4. Fallback offline: buat gambar JPEG bertema LabMart via GD
        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(800, 600);

            // Warna background gradient-like solid #0f766e (LabMart teal)
            $bg = imagecolorallocate($img, 15, 118, 110);
            $accent = imagecolorallocate($img, 14, 165, 233);
            $white = imagecolorallocate($img, 255, 255, 255);

            imagefill($img, 0, 0, $bg);
            imagefilledrectangle($img, 0, 0, 800, 90, $accent);

            imagestring($img, 5, 30, 30, 'LabMart - Toko Peralatan Laboratorium', $white);
            imagestring($img, 5, 30, 280, $item['id_alat'], $white);
            imagestring($img, 5, 30, 310, $item['nama_alat'], $white);
            imagestring($img, 4, 30, 340, 'Jenis: ' . $item['jenis'], $white);

            ob_start();
            imagejpeg($img, null, 85);
            $content = ob_get_clean();
            imagedestroy($img);

            Storage::disk('public')->put($storagePath, $content);
            return;
        }

        // 5. Fallback terakhir jika GD tidak tersedia: JPEG 1x1 valid
        $fallbackJpeg = base64_decode(
            '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA='
        );
        Storage::disk('public')->put($storagePath, $fallbackJpeg);
    }
}
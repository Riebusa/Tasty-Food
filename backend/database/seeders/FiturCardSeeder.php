<?php

namespace Database\Seeders;

use App\Models\FiturCard;
use Database\Seeders\Concerns\SalinGambar;
use Illuminate\Database\Seeder;

class FiturCardSeeder extends Seeder
{
    use SalinGambar;

    public function run(): void
    {
        $menu = [
            ['Batagor', 'Tahu dan bakso ikan goreng yang renyah di luar, disiram bumbu kacang gurih dengan rasa manis dan sedikit pedas.'],
            ['Siomay', 'Adonan ikan tenggiri yang dikukus bersama kentang, kol, dan tahu, dinikmati dengan saus kacang dan perasan jeruk.'],
            ['Mi Kocok', 'Mi kuning dengan tauge, kikil empuk, dan kuah kaldu sapi yang hangat, pas dinikmati saat udara Bandung sedang sejuk.'],
            ['Seblak', 'Kerupuk basah berbumbu kencur dan cabai yang pedas gurih, dengan tingkat kepedasan yang bisa disesuaikan selera.'],
            ['Surabi', 'Kue tungku dari tepung beras dan santan, tersedia dengan kuah kinca gula merah atau taburan oncom.'],
            ['Colenak', 'Peuyeum bakar yang dicocol gula merah dan kelapa parut, camilan manis hangat yang bikin ketagihan.'],
        ];

        FiturCard::truncate();

        foreach ($menu as $i => [$judul, $deskripsi]) {
            $nomor = $i + 1;

            // Pakai fitur-{nomor}.png jika ada, jika tidak gunakan foto 1-4 secara bergantian
            $file = is_file(database_path("seeders/images/fitur-{$nomor}.png"))
                ? "fitur-{$nomor}.png"
                : 'fitur-'.((($nomor - 1) % 4) + 1).'.png';

            FiturCard::create([
                'judul' => $judul,
                'deskripsi' => $deskripsi,
                'gambar' => $this->salin($file, 'fitur'),
                'urutan' => $nomor,
            ]);
        }
    }
}
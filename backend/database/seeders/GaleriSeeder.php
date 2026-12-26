<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Database\Seeders\Concerns\SalinGambar;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    use SalinGambar;

    public function run(): void
    {
        $judul = [
            'Batagor',
            'Siomay Bandung',
            'Mi Kocok',
            'Seblak',
            'Surabi Kinca',
            'Colenak',
            'Nasi Timbel',
            'Cireng',
            'Cilok',
            'Karedok',
            'Peuyeum',
            'Kopi Priangan',
        ];

        Galeri::truncate();

        foreach ($judul as $i => $nama) {
            $nomor = $i + 1;

            Galeri::create([
                'judul' => $nama,
                'gambar' => $this->salin("galeri-{$nomor}.jpg", 'galeri'),
                'urutan' => $nomor,
                'is_slider' => $nomor <= 5,
                'is_home' => $nomor <= 6,
            ]);
        }
    }
}
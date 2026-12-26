<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Database\Seeders\Concerns\SalinGambar;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    use SalinGambar;

    public function run(): void
    {
        // Teks: selalu diperbarui
        $teks = [
            // Home
            'home_hero_judul_kecil' => 'Cita Rasa',
            'home_hero_judul_besar' => 'Kuliner Bandung',
            'home_hero_teks' => 'Dari batagor yang renyah, mi kocok berkuah hangat, hingga surabi dengan kuah kinca, Tasty Food mengajak Anda menikmati kekayaan rasa kuliner Bandung dalam satu meja.',
            'home_tentang_teks' => 'Tasty Food adalah rumah makan yang mengangkat masakan khas Bandung dan tanah Sunda. Kami memilih bahan segar, memasak dengan resep yang dijaga kekhasannya, dan menyajikannya hangat agar setiap suapan terasa seperti pulang ke Bandung.',

            // Halaman Tentang
            'tentang_judul' => 'Tasty Food',
            'tentang_teks_tebal' => 'Tasty Food menghadirkan kuliner khas Bandung dengan cara yang sederhana: bahan segar, bumbu yang jujur, dan sajian yang hangat.',
            'tentang_teks' => 'Menu kami berangkat dari jajanan dan masakan rumahan yang sudah lama akrab di lidah warga Bandung, seperti batagor, siomay, mi kocok, seblak, dan surabi. Setiap resep kami jaga kekhasannya, lalu kami sajikan dalam suasana yang nyaman untuk keluarga, teman, maupun wisatawan yang ingin mengenal Bandung lewat rasa.',
            'tentang_visi' => 'Menjadi rumah makan pilihan untuk menikmati kuliner khas Bandung yang autentik, berkualitas, dan ramah bagi semua kalangan. Kami ingin setiap pengunjung, baik warga lokal maupun wisatawan, mengenal kekayaan rasa Bandung dan tanah Sunda lewat hidangan yang disajikan sepenuh hati, sekaligus ikut menjaga agar resep-resep tradisional tetap hidup dan dicintai generasi berikutnya.',
            'tentang_misi' => 'Pertama, menyajikan hidangan khas Bandung dengan bahan segar pilihan dan resep yang menjaga rasa aslinya. Kedua, menjaga kebersihan, kualitas, dan kecepatan pelayanan agar setiap tamu merasa nyaman. Ketiga, bekerja sama dengan pemasok dan pelaku usaha kuliner lokal agar manfaatnya dirasakan masyarakat sekitar. Keempat, memperkenalkan cerita di balik setiap hidangan melalui berita dan galeri kami.',

            // Footer
            'footer_deskripsi' => 'Tasty Food menyajikan kuliner khas Bandung dengan bahan segar dan resep yang dijaga kekhasannya. Datang, duduk, dan nikmati rasa Bandung.',
        ];

        foreach ($teks as $key => $value) {
            Pengaturan::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Kontak, sosmed, dan peta
        $bawaan = [
            'kontak_email' => 'tastyfood@gmail.com',
            'kontak_telepon' => '+62 812 3456 7890',
            'kontak_alamat' => 'Kota Bandung, Jawa Barat',
            'sosmed_facebook' => '#',
            'sosmed_twitter' => '#',
            'kontak_maps_embed' => '',
        ];

        foreach ($bawaan as $key => $value) {
            Pengaturan::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        // Gambar
        $gambar = [
            'home_hero_gambar' => ['home-hero.png', 'pengaturan'],
            'tentang_gambar_1' => ['tentang-1.jpg', 'pengaturan'],
            'tentang_gambar_2' => ['tentang-2.jpg', 'pengaturan'],
            'tentang_visi_gambar_1' => ['tentang-3.jpg', 'pengaturan'],
            'tentang_visi_gambar_2' => ['tentang-4.jpg', 'pengaturan'],
            'tentang_misi_gambar' => ['tentang-5.jpg', 'pengaturan'],
        ];

        foreach ($gambar as $key => [$file, $folder]) {
            if (! Pengaturan::where('key', $key)->exists()) {
                Pengaturan::create(['key' => $key, 'value' => $this->salin($file, $folder)]);
            }
        }
    }
}
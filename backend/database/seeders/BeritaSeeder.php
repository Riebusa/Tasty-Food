<?php

namespace Database\Seeders;

use App\Models\Berita;
use Database\Seeders\Concerns\SalinGambar;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    use SalinGambar;

    public function run(): void
    {
        Berita::where('slug', 'like', 'lorem-ipsum-%')
            ->orWhere('slug', 'apa-saja-makanan-khas-nusantara')
            ->delete();

        $daftar = [
            // Berita utama (headline)
            [
                'slug' => 'kuliner-khas-bandung-yang-wajib-dicoba',
                'judul' => 'Kuliner Khas Bandung yang Wajib Dicoba',
                'ringkasan' => 'Dari batagor, mi kocok, hingga surabi, inilah deretan hidangan khas Bandung yang membuat kota ini selalu jadi tujuan wisata kuliner.',
                'isi' => [
                    'Bandung dikenal sebagai kota yang tidak pernah kehabisan ide soal makanan. Udara yang sejuk membuat hidangan hangat seperti mi kocok dan seblak terasa pas, sementara jajanan gurih seperti batagor dan cireng cocok menemani perjalanan keliling kota.',
                    'Bagi yang baru pertama kali berkunjung, mulailah dari yang klasik: batagor dan siomay dengan bumbu kacangnya, mi kocok dengan kuah kaldu hangat, lalu tutup dengan surabi atau colenak yang manis. Di Tasty Food, semua hidangan itu kami siapkan agar Anda bisa mencicipinya dalam satu kesempatan.',
                ],
                'foto' => 'berita-utama.jpg',
                'utama' => true,
            ],
            [
                'slug' => 'batagor-dan-siomay-dua-jagoan-bumbu-kacang',
                'judul' => 'Batagor dan Siomay: Dua Jagoan Bumbu Kacang',
                'ringkasan' => 'Sama-sama berbahan olahan ikan, batagor dan siomay punya karakter berbeda: yang satu digoreng renyah, yang lain dikukus lembut.',
                'isi' => [
                    'Batagor adalah singkatan dari baso tahu goreng. Tahu dan adonan ikan digoreng hingga renyah, lalu disajikan dengan bumbu kacang yang gurih, manis, dan sedikit pedas. Siomay Bandung memakai adonan ikan yang dikukus, biasanya bersama kentang, kol, tahu, dan telur.',
                    'Kunci kelezatannya ada pada bumbu kacang: kacang yang disangrai pas, cabai, bawang putih, dan gula merah menghasilkan saus kental yang harum. Tambahkan perasan jeruk dan sedikit kecap untuk rasa yang lebih segar.',
                ],
                'utama' => false,
            ],
            [
                'slug' => 'mi-kocok-bandung-kuah-hangat-untuk-udara-sejuk',
                'judul' => 'Mi Kocok Bandung: Kuah Hangat untuk Udara Sejuk',
                'ringkasan' => 'Mi kuning, tauge, dan kikil dalam kuah kaldu sapi yang gurih, mi kocok jadi pilihan favorit saat Bandung diguyur hujan.',
                'isi' => [
                    'Nama mi kocok berasal dari cara memasaknya: mi kuning dikocok-kocok dalam saringan di air mendidih agar matang merata. Mi lalu disajikan bersama tauge, potongan kikil yang empuk, dan kuah kaldu sapi yang gurih.',
                    'Taburan daun bawang, bawang goreng, dan sambal membuat rasanya semakin segar. Sebagian orang menambahkan perasan jeruk atau kecap sesuai selera. Semangkuk mi kocok terasa paling nikmat saat cuaca dingin atau hujan.',
                ],
                'utama' => false,
            ],
            [
                'slug' => 'seblak-dari-kerupuk-basah-jadi-primadona-pedas',
                'judul' => 'Seblak: Dari Kerupuk Basah Jadi Primadona Pedas',
                'ringkasan' => 'Berbumbu kencur dan cabai, seblak menawarkan sensasi pedas gurih yang kini digemari dari anak sekolah sampai wisatawan.',
                'isi' => [
                    'Seblak dibuat dari kerupuk basah yang dimasak dengan bumbu kencur, bawang, dan cabai hingga kuahnya pekat dan pedas. Ke dalamnya biasa ditambahkan telur, sayuran, bakso, ceker, atau makaroni sesuai selera.',
                    'Aroma kencur adalah ciri khas yang membedakan seblak dari masakan pedas lainnya. Bagi pemula, pilih tingkat pedas yang sedang terlebih dahulu dan siapkan minuman dingin di meja.',
                ],
                'utama' => false,
            ],
            [
                'slug' => 'surabi-jajanan-tungku-dengan-kuah-kinca-dan-oncom',
                'judul' => 'Surabi: Jajanan Tungku dengan Kuah Kinca dan Oncom',
                'ringkasan' => 'Dimasak di atas tungku tanah liat, surabi Bandung hadir dalam rasa manis dengan kuah kinca maupun gurih dengan oncom.',
                'isi' => [
                    'Surabi dibuat dari adonan tepung beras dan santan yang dituang ke cetakan kecil di atas tungku tanah liat. Hasilnya tebal di tengah, tipis dan renyah di pinggir, dengan aroma bakar yang khas.',
                    'Versi manisnya disiram kuah kinca, yaitu saus santan dengan gula merah. Versi gurihnya diberi taburan oncom. Keduanya paling enak disantap selagi hangat, ditemani teh atau kopi di pagi hari.',
                ],
                'utama' => false,
            ],
            [
                'slug' => 'colenak-dan-peuyeum-manis-legit-dari-tape-singkong',
                'judul' => 'Colenak dan Peuyeum: Manis Legit dari Tape Singkong',
                'ringkasan' => 'Peuyeum atau tape singkong diolah menjadi colenak, camilan bakar yang dicocol gula merah dan kelapa parut.',
                'isi' => [
                    'Peuyeum adalah tape singkong khas tanah Sunda dengan rasa manis dan sedikit asam hasil fermentasi. Biasanya peuyeum dinikmati langsung sebagai camilan.',
                    'Jika dibakar lalu dicocol ke campuran gula merah cair dan kelapa parut, peuyeum berubah menjadi colenak. Nama itu singkatan dari dicocol enak, yang menggambarkan cara menyantapnya.',
                ],
                'utama' => false,
            ],
            [
                'slug' => 'nasi-timbel-kelezatan-sederhana-ala-meja-sunda',
                'judul' => 'Nasi Timbel: Kelezatan Sederhana ala Meja Sunda',
                'ringkasan' => 'Nasi hangat berbungkus daun pisang, ayam goreng, tahu, tempe, lalapan, dan sambal: paket lengkap makan siang khas Sunda.',
                'isi' => [
                    'Timbel berarti nasi yang dibungkus daun pisang. Daun pisang memberi aroma harum pada nasi yang masih hangat, lalu nasi disantap bersama ayam goreng, tahu, tempe, ikan asin, lalapan, dan sambal.',
                    'Sambal dadak yang diulek langsung dan lalapan segar seperti timun, kemangi, dan leunca menjadi pelengkap yang membuat piring terasa seimbang. Menu ini cocok untuk makan bersama keluarga.',
                ],
                'utama' => false,
            ],
            [
                'slug' => 'ngopi-di-bandung-menyesap-kopi-tanah-priangan',
                'judul' => 'Ngopi di Bandung: Menyesap Kopi Tanah Priangan',
                'ringkasan' => 'Dataran tinggi Jawa Barat dikenal sebagai penghasil kopi, dan Bandung menjadi tempat menikmatinya di berbagai kedai.',
                'isi' => [
                    'Pegunungan di sekitar Bandung sejak lama dikenal sebagai daerah penghasil kopi. Kini kota ini dipenuhi kedai yang menyajikan kopi lokal dengan beragam cara seduh, dari tubruk sederhana hingga seduhan manual.',
                    'Kopi menjadi teman yang pas untuk jajanan Bandung. Pahit segar kopi hitam menyeimbangkan manisnya surabi dan colenak, sedangkan kopi susu cocok mendampingi batagor dan cireng.',
                ],
                'utama' => false,
            ],
            [
                'slug' => 'tips-berburu-kuliner-bandung-di-akhir-pekan',
                'judul' => 'Tips Berburu Kuliner Bandung di Akhir Pekan',
                'ringkasan' => 'Akhir pekan identik dengan antrean panjang. Beberapa tips sederhana ini membantu wisata kuliner Anda lebih nyaman.',
                'isi' => [
                    'Datanglah di luar jam makan siang dan makan malam untuk menghindari antrean, dan periksa jam buka lebih dulu karena banyak penjual yang tutup lebih awal saat dagangannya habis. Bawa jaket karena udara Bandung bisa sejuk, terutama di sore dan malam hari.',
                    'Pesan porsi kecil atau berbagi dengan teman agar bisa mencicipi lebih banyak hidangan. Mulai dari yang gurih, lanjutkan dengan yang berkuah, dan tutup dengan yang manis supaya perut tidak cepat penuh.',
                ],
                'utama' => false,
            ],
        ];

        foreach ($daftar as $i => $berita) {
            if (! empty($berita['utama'])) {
                $file = 'berita-utama.jpg';
            } else {
                $file = is_file(database_path("seeders/images/berita-{$i}.jpg"))
                    ? "berita-{$i}.jpg"
                    : 'berita-'.((($i - 1) % 4) + 1).'.jpg';
            }

            Berita::updateOrCreate(
                ['slug' => $berita['slug']],
                [
                    'judul' => $berita['judul'],
                    'gambar' => $this->salin($file, 'berita'),
                    'ringkasan' => $berita['ringkasan'],
                    'isi' => implode("\n\n", $berita['isi']),
                    'is_utama' => $berita['utama'],
                    'is_terbit' => true,
                    'diterbitkan_pada' => now()->subDays($i),
                ]
            );
        }
    }
}
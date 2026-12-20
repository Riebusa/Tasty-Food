<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class InfoController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $daftar = [
            ['GET', '/api/v1/home', 'Ringkasan data halaman Home'],
            ['GET', '/api/v1/pengaturan', 'Teks, kontak, dan gambar pengaturan website'],
            ['GET', '/api/v1/fitur', 'Kartu fitur di Home'],
            ['GET', '/api/v1/berita', 'Daftar berita terbit (q, utama, per_page, page)'],
            ['GET', '/api/v1/berita/{slug}', 'Detail satu berita'],
            ['GET', '/api/v1/galeri', 'Daftar foto galeri (slider, home, per_page, page)'],
            ['POST', '/api/v1/kontak', 'Kirim pesan kontak (subject, nama, email, pesan)'],
        ];

        return response()->json([
            'nama' => config('app.name'),
            'versi' => 'v1',
            'endpoint' => collect($daftar)->map(fn (array $e) => [
                'method' => $e[0],
                'url' => url($e[1]),
                'keterangan' => $e[2],
            ])->all(),
        ]);
    }
}
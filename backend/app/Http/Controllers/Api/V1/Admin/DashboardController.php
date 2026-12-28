<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\PesanAdminResource;
use App\Models\Berita;
use App\Models\FiturCard;
use App\Models\Galeri;
use App\Models\Pesan;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $perHari = Pesan::jumlahPerHari(14);
        $headline = Berita::where('is_utama', true)->first(['id', 'judul']);

        return response()->json([
            'data' => [
                'berita' => [
                    'total' => Berita::count(),
                    'terbit' => Berita::terbit()->count(),
                    'terjadwal' => Berita::where('is_terbit', true)->where('diterbitkan_pada', '>', now())->count(),
                    'draf' => Berita::where('is_terbit', false)->count(),
                    'headline' => $headline ? ['id' => $headline->id, 'judul' => $headline->judul] : null,
                ],
                'galeri' => [
                    'total' => Galeri::count(),
                    'di_home' => Galeri::where('is_home', true)->count(),
                ],
                'menu' => [
                    'total' => FiturCard::count(),
                ],
                'pesan' => [
                    'total' => Pesan::count(),
                    'belum_dibaca' => Pesan::where('sudah_dibaca', false)->count(),
                    'tujuh_hari' => $perHari->take(-7)->sum(),
                    'per_hari' => $perHari
                        ->map(fn (int $total, string $tanggal) => ['tanggal' => $tanggal, 'total' => $total])
                        ->values(),
                    'terbaru' => PesanAdminResource::collection(Pesan::latest()->latest('id')->take(5)->get())->resolve(),
                ],
            ],
        ]);
    }
}
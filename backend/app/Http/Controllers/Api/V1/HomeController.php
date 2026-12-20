<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BeritaResource;
use App\Http\Resources\FiturCardResource;
use App\Http\Resources\GaleriResource;
use App\Models\Berita;
use App\Models\FiturCard;
use App\Models\Galeri;
use App\Models\Pengaturan;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $utama = Berita::terbit()->where('is_utama', true)->latest('diterbitkan_pada')->first()
            ?? Berita::terbit()->latest('diterbitkan_pada')->first();

        $terbaru = Berita::terbit()
            ->when($utama, fn ($q) => $q->whereKeyNot($utama->id))
            ->latest('diterbitkan_pada')
            ->take(4)
            ->get();

        return response()->json([
            'data' => [
                'pengaturan' => Pengaturan::semuaPublik(),
                'fitur' => FiturCardResource::collection(FiturCard::orderBy('urutan')->orderBy('id')->get())->resolve(),
                'berita_utama' => $utama ? (new BeritaResource($utama))->resolve() : null,
                'berita_terbaru' => BeritaResource::collection($terbaru)->resolve(),
                'galeri' => GaleriResource::collection(
                    Galeri::where('is_home', true)->orderBy('urutan')->take(6)->get()
                )->resolve(),
            ],
        ]);
    }
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BeritaDetailResource;
use App\Http\Resources\BeritaResource;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BeritaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'utama' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:24'],
        ]);

        $berita = Berita::terbit()
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = '%'.addcslashes((string) $request->input('q'), '%_\\').'%';

                $query->where(fn ($w) => $w->where('judul', 'like', $kata)->orWhere('ringkasan', 'like', $kata));
            })
            ->when($request->has('utama'), fn ($query) => $query->where('is_utama', $request->boolean('utama')))
            ->latest('diterbitkan_pada')
            ->latest('id')
            ->paginate($request->integer('per_page', 8))
            ->withQueryString();

        return BeritaResource::collection($berita);
    }

    public function show(string $slug): BeritaDetailResource
    {
        $berita = Berita::terbit()->where('slug', $slug)->firstOrFail();

        return new BeritaDetailResource($berita);
    }
}
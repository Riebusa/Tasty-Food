<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GaleriResource;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GaleriController extends Controller
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'slider' => ['nullable', 'boolean'],
            'home' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:48'],
        ]);

        $galeri = Galeri::query()
            ->when($request->has('slider'), fn ($q) => $q->where('is_slider', $request->boolean('slider')))
            ->when($request->has('home'), fn ($q) => $q->where('is_home', $request->boolean('home')))
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate($request->integer('per_page', 12))
            ->withQueryString();

        return GaleriResource::collection($galeri);
    }
}
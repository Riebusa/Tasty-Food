<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BeritaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'ringkasan' => $this->ringkasan,
            'gambar' => $this->gambar_url,
            'utama' => $this->is_utama,
            'diterbitkan_pada' => $this->diterbitkan_pada?->toIso8601String(),
            'url' => route('berita.show', $this->slug),
        ];
    }
}
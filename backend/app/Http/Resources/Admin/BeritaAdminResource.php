<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class BeritaAdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'slug' => $this->slug,
            'gambar' => $this->gambar ? $this->gambar_url : null,
            'cuplikan' => Str::limit((string) $this->ringkasan, 140),
            'status' => $this->status,
            'headline' => $this->is_utama,
            'diterbitkan_pada' => $this->diterbitkan_pada?->toIso8601String(),
            'diubah_pada' => $this->updated_at?->toIso8601String(),
        ];
    }
}
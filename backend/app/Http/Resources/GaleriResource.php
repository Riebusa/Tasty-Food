<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GaleriResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'gambar' => $this->gambar_url,
            'urutan' => $this->urutan,
            'slider' => $this->is_slider,
            'home' => $this->is_home,
        ];
    }
}
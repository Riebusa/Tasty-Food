<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class BeritaDetailResource extends BeritaResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'isi' => $this->isi,
        ]);
    }
}
<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class BeritaAdminDetailResource extends BeritaAdminResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'ringkasan' => $this->ringkasan,
            'isi' => $this->isi,
            'is_terbit' => $this->is_terbit,
            'lengkap' => $this->sudahLengkap(),
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ]);
    }
}
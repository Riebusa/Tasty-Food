<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class PesanAdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'nama' => $this->nama,
            'email' => $this->email,
            'cuplikan' => Str::limit((string) $this->pesan, 120),
            'sudah_dibaca' => $this->sudah_dibaca,
            'dikirim_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
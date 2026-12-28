<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class PesanAdminDetailResource extends PesanAdminResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'pesan' => $this->pesan,
        ]);
    }
}
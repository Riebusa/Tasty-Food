<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\KontakRequest;
use App\Models\Pesan;
use Illuminate\Http\JsonResponse;

class KontakController extends Controller
{
    public function store(KontakRequest $request): JsonResponse
    {
        $pesan = Pesan::create($request->validated());

        return response()->json([
            'message' => 'Terima kasih, pesan Anda sudah terkirim.',
            'data' => ['id' => $pesan->id],
        ], 201);
    }
}
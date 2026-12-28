<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\PesanAdminDetailResource;
use App\Http\Resources\Admin\PesanAdminResource;
use App\Models\Pesan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class PesanController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['nullable', Rule::in(['semua', 'belum_dibaca', 'sudah_dibaca'])],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $pesan = Pesan::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = '%'.addcslashes((string) $request->input('q'), '%_\\').'%';

                $query->where(fn ($w) => $w
                    ->where('subject', 'like', $kata)
                    ->orWhere('nama', 'like', $kata)
                    ->orWhere('email', 'like', $kata));
            })
            ->when($request->input('status') === 'belum_dibaca', fn ($query) => $query->where('sudah_dibaca', false))
            ->when($request->input('status') === 'sudah_dibaca', fn ($query) => $query->where('sudah_dibaca', true))
            ->latest()
            ->latest('id')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return PesanAdminResource::collection($pesan)->additional([
            'counts' => [
                'semua' => Pesan::count(),
                'belum_dibaca' => Pesan::where('sudah_dibaca', false)->count(),
                'sudah_dibaca' => Pesan::where('sudah_dibaca', true)->count(),
            ],
        ]);
    }

    /** Membuka detail pesan otomatis menandainya sudah dibaca. */
    public function show(Pesan $pesan): PesanAdminDetailResource
    {
        if (! $pesan->sudah_dibaca) {
            $pesan->update(['sudah_dibaca' => true]);
        }

        return new PesanAdminDetailResource($pesan);
    }

    public function update(Request $request, Pesan $pesan): PesanAdminDetailResource
    {
        $data = $request->validate([
            'sudah_dibaca' => ['required', 'boolean'],
        ]);

        $pesan->update(['sudah_dibaca' => $data['sudah_dibaca']]);

        return new PesanAdminDetailResource($pesan);
    }

    public function destroy(Pesan $pesan): JsonResponse
    {
        $pesan->delete();

        return response()->json(['message' => 'Pesan dihapus.']);
    }

    public function tandaiSemuaDibaca(): JsonResponse
    {
        $jumlah = Pesan::where('sudah_dibaca', false)->update(['sudah_dibaca' => true]);

        return response()->json([
            'message' => "{$jumlah} pesan ditandai sudah dibaca.",
            'data' => ['jumlah' => $jumlah],
        ]);
    }
}
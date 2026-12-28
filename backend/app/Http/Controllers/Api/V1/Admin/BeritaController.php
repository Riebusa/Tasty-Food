<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BeritaRequest;
use App\Http\Resources\Admin\BeritaAdminDetailResource;
use App\Http\Resources\Admin\BeritaAdminResource;
use App\Models\Berita;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BeritaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['nullable', Rule::in(['semua', 'headline', 'terbit', 'terjadwal', 'draf'])],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $berita = Berita::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = '%'.addcslashes((string) $request->input('q'), '%_\\').'%';

                $query->where('judul', 'like', $kata);
            })
            ->when($request->input('status'), fn ($query, string $status) => match ($status) {
                'headline' => $query->where('is_utama', true),
                'terbit' => $query->terbit(),
                'terjadwal' => $query->where('is_terbit', true)->where('diterbitkan_pada', '>', now()),
                'draf' => $query->where('is_terbit', false),
                default => $query,
            })
            ->orderByDesc('is_utama')
            ->orderByDesc('diterbitkan_pada')
            ->orderByDesc('id')
            ->paginate($request->integer('per_page', 12))
            ->withQueryString();

        return BeritaAdminResource::collection($berita)->additional(['counts' => $this->hitung()]);
    }

    public function show(Berita $berita): BeritaAdminDetailResource
    {
        return new BeritaAdminDetailResource($berita);
    }

    public function store(BeritaRequest $request): JsonResponse
    {
        $berita = $this->simpan(new Berita, $request);

        return (new BeritaAdminDetailResource($berita))->response()->setStatusCode(201);
    }

    public function update(BeritaRequest $request, Berita $berita): BeritaAdminDetailResource
    {
        return new BeritaAdminDetailResource($this->simpan($berita, $request));
    }

    public function destroy(Berita $berita): JsonResponse
    {
        $this->hapus($berita);

        return response()->json(['message' => 'Berita dihapus.']);
    }

    public function terbitkan(Berita $berita): BeritaAdminDetailResource
    {
        if (! $berita->terbitkan()) {
            throw $this->galatBelumLengkap($berita);
        }

        return new BeritaAdminDetailResource($berita->refresh());
    }

    public function draf(Berita $berita): BeritaAdminDetailResource
    {
        $berita->jadikanDraf();

        return new BeritaAdminDetailResource($berita->refresh());
    }

    public function jadikanHeadline(Berita $berita): BeritaAdminDetailResource
    {
        if (! $berita->jadikanHeadline()) {
            throw $this->galatBelumLengkap($berita);
        }

        return new BeritaAdminDetailResource($berita->refresh());
    }

    public function lepasHeadline(Berita $berita): BeritaAdminDetailResource
    {
        $berita->lepasHeadline();

        return new BeritaAdminDetailResource($berita->refresh());
    }

    public function aksiMassal(Request $request): JsonResponse
    {
        $data = $request->validate([
            'aksi' => ['required', Rule::in(['terbitkan', 'draf', 'hapus'])],
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer'],
        ]);

        $berhasil = 0;
        $dilewati = 0;

        Berita::whereIn('id', $data['ids'])->get()->each(function (Berita $berita) use ($data, &$berhasil, &$dilewati) {
            $ok = match ($data['aksi']) {
                'terbitkan' => $berita->terbitkan(),
                'draf' => $berita->jadikanDraf(),
                'hapus' => $this->hapus($berita),
            };

            $ok ? $berhasil++ : $dilewati++;
        });

        return response()->json([
            'message' => "{$berhasil} berita diproses, {$dilewati} dilewati.",
            'data' => ['berhasil' => $berhasil, 'dilewati' => $dilewati],
        ]);
    }

    /** Simpan data berita dari form, sambil menjaga aturan bisnis yang sama dengan panel admin web. */
    private function simpan(Berita $berita, BeritaRequest $request): Berita
    {
        $data = $request->safe()->only([
            'judul', 'slug', 'ringkasan', 'isi', 'is_terbit', 'is_utama', 'diterbitkan_pada',
        ]);

        // Berita baru dari API berstatus draf kecuali diminta lain
        if (! $berita->exists) {
            $data += ['is_terbit' => false, 'is_utama' => false];
        }

        // Tanggal dari aplikasi (ISO 8601 dengan zona waktu) diubah ke zona waktu aplikasi
        if (filled($data['diterbitkan_pada'] ?? null)) {
            $data['diterbitkan_pada'] = Carbon::parse($data['diterbitkan_pada'])->timezone(config('app.timezone'));
        }

        $berita->fill($data);

        if ($berita->is_utama && ! $berita->is_terbit) {
            throw ValidationException::withMessages([
                'is_utama' => ['Headline harus berstatus terbit.'],
            ]);
        }

        if ($berita->is_terbit && ! $berita->sudahLengkap()) {
            throw $this->galatBelumLengkap($berita);
        }

        $gambarLama = $berita->gambar;

        if ($request->hasFile('gambar')) {
            $berita->gambar = $request->file('gambar')->store('berita', 'public');
        } elseif ($request->boolean('hapus_gambar')) {
            $berita->gambar = null;
        }

        $berita->save();

        if ($gambarLama && $gambarLama !== $berita->gambar) {
            $berita->hapusFileJikaTidakDipakai($gambarLama);
        }

        return $berita->refresh();
    }

    private function hapus(Berita $berita): bool
    {
        $gambar = $berita->gambar;

        $berita->delete();
        $berita->hapusFileJikaTidakDipakai($gambar);

        return true;
    }

    private function galatBelumLengkap(Berita $berita): ValidationException
    {
        $pesan = [];

        if (blank($berita->ringkasan)) {
            $pesan['ringkasan'] = ['Ringkasan wajib diisi sebelum berita diterbitkan.'];
        }

        if (blank($berita->isi)) {
            $pesan['isi'] = ['Isi berita wajib diisi sebelum berita diterbitkan.'];
        }

        return ValidationException::withMessages($pesan);
    }

    private function hitung(): array
    {
        return [
            'semua' => Berita::count(),
            'headline' => Berita::where('is_utama', true)->count(),
            'terbit' => Berita::terbit()->count(),
            'terjadwal' => Berita::where('is_terbit', true)->where('diterbitkan_pada', '>', now())->count(),
            'draf' => Berita::where('is_terbit', false)->count(),
        ];
    }
}
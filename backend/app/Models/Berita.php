<?php

namespace App\Models;

use App\Models\Concerns\HasGambarUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasGambarUrl;

    protected $fillable = [
        'judul', 'slug', 'gambar', 'ringkasan', 'isi',
        'is_utama', 'is_terbit', 'diterbitkan_pada',
    ];

    /** Nilai awal: draf boleh dibuat tanpa ringkasan dan isi. */
    protected $attributes = [
        'ringkasan' => '',
        'isi' => '',
    ];

    protected $casts = [
        'is_utama' => 'boolean',
        'is_terbit' => 'boolean',
        'diterbitkan_pada' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Buat slug otomatis dari judul jika kosong, dan pastikan unik
        static::saving(function (Berita $berita) {
            if (blank($berita->slug)) {
                $dasar = Str::slug($berita->judul);
                $slug = $dasar;
                $i = 2;

                while (static::where('slug', $slug)->where('id', '!=', $berita->id ?? 0)->exists()) {
                    $slug = $dasar.'-'.$i++;
                }

                $berita->slug = $slug;
            }
        });

        // Hanya satu headline: jika berita ini dijadikan headline, lepas headline lainnya
        static::saved(function (Berita $berita) {
            if ($berita->is_utama) {
                static::where('is_utama', true)
                    ->whereKeyNot($berita->getKey())
                    ->update(['is_utama' => false]);
            }
        });
    }

    /** Form admin mengirim null untuk kolom kosong; simpan sebagai teks kosong. */
    protected function ringkasan(): Attribute
    {
        return Attribute::make(set: fn (?string $value) => $value ?? '');
    }

    protected function isi(): Attribute
    {
        return Attribute::make(set: fn (?string $value) => $value ?? '');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeTerbit($query)
    {
        return $query->where('is_terbit', true)
            ->where(fn ($q) => $q->whereNull('diterbitkan_pada')->orWhere('diterbitkan_pada', '<=', now()));
    }
}
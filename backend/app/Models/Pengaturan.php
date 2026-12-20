<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $fillable = ['key', 'value'];

    /** Kunci yang nilainya berupa path gambar. */
    public const KUNCI_GAMBAR = [
        'home_hero_gambar',
        'tentang_gambar_1',
        'tentang_gambar_2',
        'tentang_visi_gambar_1',
        'tentang_visi_gambar_2',
        'tentang_misi_gambar',
        'hero_bg',
    ];

    /** Hanya kunci berawalan ini yang boleh keluar lewat API publik. */
    public const AWALAN_PUBLIK = ['home_', 'tentang_', 'footer_', 'kontak_', 'sosmed_', 'hero_'];

    private static ?array $cache = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::$cache = null);
        static::deleted(fn () => self::$cache = null);
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        self::$cache ??= static::pluck('value', 'key')->all();

        return self::$cache[$key] ?? $default;
    }

    /** URL gambar dari pengaturan (nilai disimpan sebagai path di disk public). */
    public static function gambar(string $key): string
    {
        $path = static::get($key);

        return $path ? asset('storage/'.$path) : asset('images/placeholder.svg');
    }

    /** Foto latar header. Kalau admin belum mengunggah, pakai file bawaan di public. */
    public static function heroBg(): string
    {
        $path = static::get('hero_bg');

        return $path
            ? asset('storage/'.$path)
            : asset('images/hero/hero-bg.jpg');
    }

    /** Semua pengaturan publik untuk API, dengan path gambar sudah diubah menjadi URL. */
    public static function semuaPublik(): array
    {
        self::$cache ??= static::pluck('value', 'key')->all();

        $hasil = [];

        foreach (self::$cache as $key => $value) {
            $boleh = collect(self::AWALAN_PUBLIK)->contains(fn (string $awalan) => str_starts_with($key, $awalan));

            if (! $boleh) {
                continue;
            }

            $hasil[$key] = in_array($key, self::KUNCI_GAMBAR, true) ? null : $value;
        }

        foreach (self::KUNCI_GAMBAR as $key) {
            $hasil[$key] = $key === 'hero_bg' ? static::heroBg() : static::gambar($key);
        }

        ksort($hasil);

        return $hasil;
    }
}
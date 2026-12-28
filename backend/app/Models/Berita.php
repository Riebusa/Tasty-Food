<?php

namespace App\Models;

use App\Models\Concerns\HasGambarUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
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
        static::saving(function (Berita $berita) {
            // Buat slug otomatis dari judul jika kosong, dan pastikan unik
            if (blank($berita->slug)) {
                $dasar = Str::slug($berita->judul);
                $slug = $dasar;
                $i = 2;

                while (static::where('slug', $slug)->where('id', '!=', $berita->id ?? 0)->exists()) {
                    $slug = $dasar.'-'.$i++;
                }

                $berita->slug = $slug;
            }

            // Draf tidak boleh menjadi headline
            if ($berita->is_terbit === false) {
                $berita->is_utama = false;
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

    /** Status berita: draf, terjadwal, atau terbit. */
    protected function status(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->is_terbit) {
                return 'draf';
            }

            if ($this->diterbitkan_pada && $this->diterbitkan_pada->isFuture()) {
                return 'terjadwal';
            }

            return 'terbit';
        });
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

    /** Berita siap terbit jika ringkasan dan isi sudah terisi. */
    public function sudahLengkap(): bool
    {
        return filled($this->ringkasan) && filled($this->isi);
    }

    /** Terbitkan berita. Mengembalikan false (tanpa mengubah apa pun) jika belum lengkap. */
    public function terbitkan(): bool
    {
        if (! $this->sudahLengkap()) {
            return false;
        }

        $this->update(['is_terbit' => true]);

        return true;
    }

    /** Jadikan draf (sekaligus melepas headline). */
    public function jadikanDraf(): bool
    {
        $this->update(['is_terbit' => false, 'is_utama' => false]);

        return true;
    }

    /** Jadikan headline (otomatis terbit). Mengembalikan false jika belum lengkap. */
    public function jadikanHeadline(): bool
    {
        if (! $this->sudahLengkap()) {
            return false;
        }

        $this->update(['is_utama' => true, 'is_terbit' => true]);

        return true;
    }

    public function lepasHeadline(): bool
    {
        $this->update(['is_utama' => false]);

        return true;
    }

    /** Hapus file gambar dari penyimpanan jika tidak ada berita lain yang memakainya. */
    public function hapusFileJikaTidakDipakai(?string $path): void
    {
        if (blank($path) || static::where('gambar', $path)->exists()) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
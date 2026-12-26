<?php

namespace Tests\Feature;

use App\Models\Berita;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaHeadlineTest extends TestCase
{
    use RefreshDatabase;

    private function buat(string $judul, bool $utama): Berita
    {
        return Berita::create([
            'judul' => $judul,
            'ringkasan' => 'Ringkasan',
            'isi' => 'Isi',
            'is_utama' => $utama,
        ]);
    }

    public function test_hanya_satu_headline_pada_satu_waktu(): void
    {
        $a = $this->buat('Berita A', true);
        $b = $this->buat('Berita B', true);

        $this->assertFalse($a->fresh()->is_utama);
        $this->assertTrue($b->fresh()->is_utama);
        $this->assertSame(1, Berita::where('is_utama', true)->count());
    }

    public function test_menyimpan_berita_biasa_tidak_melepas_headline(): void
    {
        $headline = $this->buat('Headline', true);
        $this->buat('Biasa', false);

        $this->assertTrue($headline->fresh()->is_utama);
    }
}
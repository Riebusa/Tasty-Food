<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Pengaturan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    private function berita(array $ubah = []): Berita
    {
        return Berita::create(array_merge([
            'judul' => 'Berita Uji',
            'ringkasan' => 'Ringkasan uji',
            'isi' => 'Isi lengkap berita',
            'is_terbit' => true,
            'diterbitkan_pada' => now()->subDay(),
        ], $ubah));
    }

    public function test_info_api_menampilkan_versi(): void
    {
        $this->getJson('/api/v1')->assertOk()->assertJsonPath('versi', 'v1');
    }

    public function test_home_bisa_dibuka_walau_data_kosong(): void
    {
        $this->getJson('/api/v1/home')
            ->assertOk()
            ->assertJsonStructure(['data' => ['pengaturan', 'fitur', 'berita_utama', 'berita_terbaru', 'galeri']]);
    }

    public function test_daftar_berita_hanya_menampilkan_yang_terbit(): void
    {
        $this->berita(['judul' => 'Sudah Terbit']);
        $this->berita(['judul' => 'Masih Draf', 'is_terbit' => false]);

        $this->getJson('/api/v1/berita')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.judul', 'Sudah Terbit');
    }

    public function test_pencarian_berita(): void
    {
        $this->berita(['judul' => 'Nasi Liwet']);
        $this->berita(['judul' => 'Soto Bandung']);

        $this->getJson('/api/v1/berita?q=liwet')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.judul', 'Nasi Liwet');
    }

    public function test_detail_berita_memuat_isi(): void
    {
        $berita = $this->berita();

        $this->getJson('/api/v1/berita/'.$berita->slug)
            ->assertOk()
            ->assertJsonPath('data.isi', 'Isi lengkap berita');
    }

    public function test_detail_berita_draf_menghasilkan_404_json(): void
    {
        $berita = $this->berita(['is_terbit' => false]);

        $this->getJson('/api/v1/berita/'.$berita->slug)
            ->assertNotFound()
            ->assertJsonPath('message', 'Data tidak ditemukan.');
    }

    public function test_per_page_berlebihan_ditolak(): void
    {
        $this->getJson('/api/v1/berita?per_page=500')->assertStatus(422);
    }

    public function test_pengaturan_hanya_mengeluarkan_kunci_publik(): void
    {
        Pengaturan::create(['key' => 'home_hero_judul_besar', 'value' => 'Tasty Food']);
        Pengaturan::create(['key' => 'rahasia_token', 'value' => 'jangan-bocor']);

        $this->getJson('/api/v1/pengaturan')
            ->assertOk()
            ->assertJsonPath('data.home_hero_judul_besar', 'Tasty Food')
            ->assertJsonMissingPath('data.rahasia_token');
    }

    public function test_kirim_pesan_kontak_tersimpan(): void
    {
        $this->postJson('/api/v1/kontak', [
            'subject' => 'Tanya menu',
            'nama' => 'Budi',
            'email' => 'budi@example.com',
            'pesan' => 'Apakah ada menu vegetarian?',
        ])->assertCreated();

        $this->assertDatabaseHas('pesans', ['email' => 'budi@example.com', 'sudah_dibaca' => false]);
    }

    public function test_pesan_kontak_tidak_valid_ditolak(): void
    {
        $this->postJson('/api/v1/kontak', ['email' => 'bukan-email'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['subject', 'nama', 'email', 'pesan']);
    }

    public function test_kirim_pesan_dibatasi_per_menit(): void
    {
        $data = ['subject' => 'x', 'nama' => 'Budi', 'email' => 'budi@example.com', 'pesan' => 'Halo'];

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/kontak', $data)->assertCreated();
        }

        $this->postJson('/api/v1/kontak', $data)->assertStatus(429);
    }
}
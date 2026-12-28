<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Pesan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/api/v1/admin';

    private function masuk(bool $admin = true): User
    {
        $user = User::factory()->create(['is_admin' => $admin]);
        Sanctum::actingAs($user, ['admin']);

        return $user;
    }

    private function berita(array $ubah = []): Berita
    {
        return Berita::create(array_merge([
            'judul' => 'Berita Uji',
            'ringkasan' => 'Ringkasan uji',
            'isi' => 'Isi lengkap',
            'is_terbit' => true,
            'diterbitkan_pada' => now()->subDay(),
        ], $ubah));
    }

    // ===== Autentikasi =====

    public function test_login_berhasil_mengembalikan_token(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        $this->postJson(self::URL.'/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'tes',
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'expires_at', 'user' => ['id', 'name', 'email']]);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        $this->postJson(self::URL.'/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_akun_non_admin_tidak_bisa_login(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->postJson(self::URL.'/login', ['email' => $user->email, 'password' => 'password'])
            ->assertStatus(422);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_dibatasi_per_menit(): void
    {
        $data = ['email' => 'siapa@example.com', 'password' => 'salah'];

        for ($i = 0; $i < 5; $i++) {
            $this->postJson(self::URL.'/login', $data)->assertStatus(422);
        }

        $this->postJson(self::URL.'/login', $data)->assertStatus(429);
    }

    public function test_logout_mencabut_token(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        $token = $this->postJson(self::URL.'/login', ['email' => $user->email, 'password' => 'password'])
            ->json('token');

        $this->withToken($token)->postJson(self::URL.'/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_tanpa_token_ditolak_401(): void
    {
        $this->getJson(self::URL.'/dashboard')->assertStatus(401);
    }

    public function test_pengguna_non_admin_ditolak_403(): void
    {
        $this->masuk(admin: false);

        $this->getJson(self::URL.'/dashboard')->assertStatus(403);
    }

    // ===== Dashboard =====

    public function test_dashboard_menampilkan_ringkasan(): void
    {
        $this->masuk();
        $this->berita();
        Pesan::create(['subject' => 'Tanya', 'nama' => 'Budi', 'email' => 'budi@example.com', 'pesan' => 'Halo']);

        $this->getJson(self::URL.'/dashboard')
            ->assertOk()
            ->assertJsonPath('data.berita.terbit', 1)
            ->assertJsonPath('data.pesan.belum_dibaca', 1)
            ->assertJsonCount(14, 'data.pesan.per_hari');
    }

    // ===== Berita =====

    public function test_buat_draf_hanya_dengan_judul(): void
    {
        $this->masuk();

        $this->postJson(self::URL.'/berita', ['judul' => 'Draf Awal'])
            ->assertCreated()
            ->assertJsonPath('data.status', 'draf')
            ->assertJsonPath('data.headline', false);
    }

    public function test_menerbitkan_tanpa_isi_ditolak(): void
    {
        $this->masuk();

        $this->postJson(self::URL.'/berita', ['judul' => 'Belum Lengkap', 'is_terbit' => true])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ringkasan', 'isi']);

        $this->assertDatabaseCount('beritas', 0);
    }

    public function test_buat_berita_terbit_lengkap_tampil_di_api_publik(): void
    {
        $this->masuk();

        $this->postJson(self::URL.'/berita', [
            'judul' => 'Batagor Bandung',
            'ringkasan' => 'Ringkasan',
            'isi' => 'Isi berita',
            'is_terbit' => true,
        ])->assertCreated()->assertJsonPath('data.status', 'terbit');

        $this->getJson('/api/v1/berita')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_headline_harus_terbit(): void
    {
        $this->masuk();

        $this->postJson(self::URL.'/berita', ['judul' => 'X', 'is_utama' => true, 'is_terbit' => false])
            ->assertStatus(422)
            ->assertJsonValidationErrors('is_utama');
    }

    public function test_hanya_satu_headline_dan_draf_melepas_headline(): void
    {
        $this->masuk();
        $a = $this->berita(['judul' => 'A']);
        $b = $this->berita(['judul' => 'B']);

        $this->postJson(self::URL."/berita/{$a->id}/headline")->assertOk();
        $this->postJson(self::URL."/berita/{$b->id}/headline")->assertOk();

        $this->assertFalse($a->fresh()->is_utama);
        $this->assertTrue($b->fresh()->is_utama);

        $this->postJson(self::URL."/berita/{$b->id}/draf")
            ->assertOk()
            ->assertJsonPath('data.status', 'draf')
            ->assertJsonPath('data.headline', false);
    }

    public function test_terbitkan_draf_kosong_ditolak_dan_draf_lengkap_berhasil(): void
    {
        $this->masuk();

        $kosong = Berita::create(['judul' => 'Kosong', 'is_terbit' => false]);
        $this->postJson(self::URL."/berita/{$kosong->id}/terbitkan")->assertStatus(422);

        $lengkap = $this->berita(['is_terbit' => false]);
        $this->postJson(self::URL."/berita/{$lengkap->id}/terbitkan")
            ->assertOk()
            ->assertJsonPath('data.status', 'terbit');
    }

    public function test_daftar_berita_menyaring_status_dan_memuat_jumlah(): void
    {
        $this->masuk();
        $this->berita(['judul' => 'Terbit']);
        $this->berita(['judul' => 'Draf', 'is_terbit' => false]);
        $this->berita(['judul' => 'Jadwal', 'diterbitkan_pada' => now()->addDay()]);

        $this->getJson(self::URL.'/berita?status=draf')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.judul', 'Draf')
            ->assertJsonPath('counts.semua', 3)
            ->assertJsonPath('counts.terjadwal', 1);

        $this->getJson(self::URL.'/berita?status=terjadwal')->assertJsonCount(1, 'data');
        $this->getJson(self::URL.'/berita?q=Terb')->assertJsonCount(1, 'data');
    }

    public function test_ubah_berita(): void
    {
        $this->masuk();
        $berita = $this->berita();

        $this->putJson(self::URL."/berita/{$berita->id}", ['judul' => 'Judul Baru'])
            ->assertOk()
            ->assertJsonPath('data.judul', 'Judul Baru');

        // Slug tidak berubah, dan slug sendiri tidak dianggap bentrok
        $this->putJson(self::URL."/berita/{$berita->id}", ['slug' => $berita->slug])->assertOk();
    }

    public function test_unggah_ganti_dan_hapus_gambar(): void
    {
        Storage::fake('public');
        $this->masuk();

        $respons = $this->post(self::URL.'/berita', [
            'judul' => 'Dengan Gambar',
            'gambar' => UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg'),
        ], ['Accept' => 'application/json'])->assertCreated();

        $berita = Berita::findOrFail($respons->json('data.id'));
        $pathLama = $berita->gambar;
        Storage::disk('public')->assertExists($pathLama);

        $this->post(self::URL."/berita/{$berita->id}", [
            'gambar' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg'),
        ], ['Accept' => 'application/json'])->assertOk();

        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($berita->fresh()->gambar);

        $pathBaru = $berita->fresh()->gambar;
        $this->deleteJson(self::URL."/berita/{$berita->id}")->assertOk();
        Storage::disk('public')->assertMissing($pathBaru);
    }

    public function test_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');
        $this->masuk();

        $this->post(self::URL.'/berita', [
            'judul' => 'Salah File',
            'gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('gambar');
    }

    public function test_aksi_massal(): void
    {
        $this->masuk();
        $lengkap = $this->berita(['is_terbit' => false]);
        $kosong = Berita::create(['judul' => 'Kosong', 'is_terbit' => false]);

        $this->postJson(self::URL.'/berita/aksi-massal', ['aksi' => 'terbitkan', 'ids' => [$lengkap->id, $kosong->id]])
            ->assertOk()
            ->assertJsonPath('data.berhasil', 1)
            ->assertJsonPath('data.dilewati', 1);

        $this->postJson(self::URL.'/berita/aksi-massal', ['aksi' => 'hapus', 'ids' => [$lengkap->id, $kosong->id]])
            ->assertOk()
            ->assertJsonPath('data.berhasil', 2);

        $this->assertDatabaseCount('beritas', 0);
    }

    // ===== Pesan =====

    private function pesan(array $ubah = []): Pesan
    {
        return Pesan::create(array_merge([
            'subject' => 'Tanya menu',
            'nama' => 'Budi',
            'email' => 'budi@example.com',
            'pesan' => 'Apakah ada menu vegetarian?',
        ], $ubah));
    }

    public function test_daftar_pesan_dengan_filter_dan_jumlah(): void
    {
        $this->masuk();
        $this->pesan();
        $this->pesan(['subject' => 'Sudah', 'sudah_dibaca' => true]);

        $this->getJson(self::URL.'/pesan?status=belum_dibaca')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('counts.semua', 2)
            ->assertJsonPath('counts.belum_dibaca', 1);
    }

    public function test_membuka_pesan_menandainya_sudah_dibaca(): void
    {
        $this->masuk();
        $pesan = $this->pesan();

        $this->getJson(self::URL."/pesan/{$pesan->id}")
            ->assertOk()
            ->assertJsonPath('data.pesan', 'Apakah ada menu vegetarian?');

        $this->assertTrue($pesan->fresh()->sudah_dibaca);
    }

    public function test_ubah_status_hapus_dan_tandai_semua_pesan(): void
    {
        $this->masuk();
        $a = $this->pesan();
        $this->pesan();

        $this->patchJson(self::URL."/pesan/{$a->id}", ['sudah_dibaca' => true])
            ->assertOk()
            ->assertJsonPath('data.sudah_dibaca', true);

        $this->postJson(self::URL.'/pesan/tandai-semua-dibaca')->assertOk()->assertJsonPath('data.jumlah', 1);

        $this->deleteJson(self::URL."/pesan/{$a->id}")->assertOk();
        $this->assertDatabaseCount('pesans', 1);
    }
}
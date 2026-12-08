<?php

namespace Tests\Feature;

use App\Models\Edukasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EdukasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_hanya_menampilkan_materi_yang_terbit(): void
    {
        Edukasi::create([
            'judul' => 'Materi Terbit',
            'slug' => 'materi-terbit',
            'kategori' => 'umum',
            'isi' => 'Isi materi.',
            'is_published' => true,
            'urutan' => 1,
        ]);

        Edukasi::create([
            'judul' => 'Materi Draf',
            'slug' => 'materi-draf',
            'kategori' => 'umum',
            'isi' => 'Isi draf.',
            'is_published' => false,
            'urutan' => 2,
        ]);

        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Materi Terbit')
            ->assertDontSee('Materi Draf');
    }

    public function test_materi_draf_tidak_bisa_dibuka_publik(): void
    {
        $edukasi = Edukasi::create([
            'judul' => 'Materi Draf',
            'slug' => 'materi-draf',
            'kategori' => 'umum',
            'isi' => 'Isi draf.',
            'is_published' => false,
        ]);

        $this->get(route('edukasi.show', $edukasi))
            ->assertNotFound();
    }

    public function test_slug_otomatis_unik_untuk_judul_yang_sama(): void
    {
        $petugas = User::factory()->petugas()->create();

        $payload = [
            'judul' => 'Materi Uji',
            'kategori' => 'umum',
            'isi' => 'Isi materi uji.',
            'is_published' => '1',
        ];

        $this->actingAs($petugas)
            ->post(route('admin.edukasi.store'), $payload)
            ->assertRedirect(route('admin.edukasi.index'));

        $this->actingAs($petugas)
            ->post(route('admin.edukasi.store'), $payload)
            ->assertRedirect(route('admin.edukasi.index'));

        $this->assertDatabaseHas('edukasi', ['slug' => 'materi-uji']);
        $this->assertDatabaseHas('edukasi', ['slug' => 'materi-uji-2']);
    }

    public function test_slug_kustom_tidak_berubah_saat_judul_diperbarui(): void
    {
        $petugas = User::factory()->petugas()->create();

        $edukasi = Edukasi::create([
            'judul' => 'Judul Lama',
            'slug' => 'slug-kustom',
            'kategori' => 'umum',
            'isi' => 'Isi.',
            'is_published' => true,
        ]);

        $this->actingAs($petugas)
            ->put(route('admin.edukasi.update', $edukasi), [
                'judul' => 'Judul Baru',
                'kategori' => 'umum',
                'isi' => 'Isi baru.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.edukasi.index'));

        $this->assertSame('slug-kustom', $edukasi->fresh()->slug);
    }

    public function test_materi_edukasi_bisa_diupload_dengan_gambar(): void
    {
        Storage::fake('public');
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->post(route('admin.edukasi.store'), [
                'judul' => 'Materi Bergambar',
                'kategori' => 'umum',
                'isi' => 'Isi materi.',
                'is_published' => '1',
                'gambar' => UploadedFile::fake()->image('materi.jpg'),
            ])
            ->assertRedirect(route('admin.edukasi.index'));

        $edukasi = Edukasi::where('judul', 'Materi Bergambar')->firstOrFail();

        $this->assertNotNull($edukasi->gambar);
        Storage::disk('public')->assertExists($edukasi->gambar);
    }

    public function test_ganti_gambar_menghapus_file_lama(): void
    {
        Storage::fake('public');
        $petugas = User::factory()->petugas()->create();

        $edukasi = Edukasi::create([
            'judul' => 'Materi Bergambar',
            'slug' => 'materi-bergambar',
            'kategori' => 'umum',
            'isi' => 'Isi.',
            'is_published' => true,
            'gambar' => 'edukasi/lama.jpg',
        ]);

        Storage::disk('public')->put('edukasi/lama.jpg', 'lama');

        $this->actingAs($petugas)
            ->put(route('admin.edukasi.update', $edukasi), [
                'judul' => 'Materi Bergambar',
                'kategori' => 'umum',
                'isi' => 'Isi baru.',
                'is_published' => '1',
                'gambar' => UploadedFile::fake()->image('baru.jpg'),
            ])
            ->assertRedirect(route('admin.edukasi.index'));

        $edukasi->refresh();

        Storage::disk('public')->assertMissing('edukasi/lama.jpg');
        Storage::disk('public')->assertExists($edukasi->gambar);
    }

    public function test_hapus_materi_menghapus_gambar(): void
    {
        Storage::fake('public');
        $petugas = User::factory()->petugas()->create();

        $edukasi = Edukasi::create([
            'judul' => 'Materi Bergambar',
            'slug' => 'materi-bergambar',
            'kategori' => 'umum',
            'isi' => 'Isi.',
            'is_published' => true,
            'gambar' => 'edukasi/hapus.jpg',
        ]);

        Storage::disk('public')->put('edukasi/hapus.jpg', 'isi');

        $this->actingAs($petugas)
            ->delete(route('admin.edukasi.destroy', $edukasi))
            ->assertRedirect(route('admin.edukasi.index'));

        Storage::disk('public')->assertMissing('edukasi/hapus.jpg');
        $this->assertDatabaseMissing('edukasi', ['id' => $edukasi->id]);
    }
}

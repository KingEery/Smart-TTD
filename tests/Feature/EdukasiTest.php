<?php

namespace Tests\Feature;

use App\Models\Edukasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PengurusApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menyetujui_pengurus_sebelum_siswa_memakai_token_sekolah(): void
    {
        Notification::fake();
        $admin = User::factory()->petugas()->create();

        $this->post(route('register.store'), [
            'account_type' => 'pengurus',
            'name' => 'Budi Pengurus',
            'email' => 'budi@example.test',
            'no_hp' => '081234567890',
            'school_name' => 'SMA Negeri 1',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('verification.notice'));

        $pengurus = User::where('email', 'budi@example.test')->firstOrFail();
        $this->assertSame('pengurus', $pengurus->role);
        $this->assertNull($pengurus->school_id);
        $this->assertDatabaseCount('schools', 0);

        $this->get(URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $pengurus->id,
            'hash' => sha1($pengurus->email),
        ]))->assertRedirect(route('pengurus.pending'));

        $this->get(route('dashboard.pengurus'))->assertRedirect(route('pengurus.pending'));
        $this->post(route('admin.sekolah.store'))->assertRedirect(route('pengurus.pending'));
        $this->post(route('admin.pengurus.approve', $pengurus))->assertRedirect(route('pengurus.pending'));

        $this->actingAs($admin)->get(route('dashboard.admin'))->assertOk()->assertSee('Approval Pengurus Sekolah');
        $this->get(route('admin.pengurus.index'))->assertOk()->assertSee($pengurus->email);
        $this->post(route('admin.pengurus.approve', $pengurus))->assertRedirect(route('admin.pengurus.index'));

        $pengurus->refresh();
        $school = $pengurus->school;
        $this->assertSame('disetujui', $pengurus->pengurus_status);
        $this->assertSame($admin->id, $pengurus->pengurus_approved_by);
        $this->assertSame(8, strlen($school->kode_unik));
        $this->post(route('admin.pengurus.approve', $pengurus))->assertNotFound();
        $this->assertDatabaseCount('schools', 1);

        $this->actingAs($pengurus)->get(route('dashboard.pengurus'))->assertOk()->assertSee($school->kode_unik);
        $this->get(route('dashboard.admin'))->assertForbidden();
        $this->post(route('logout'));

        $student = [
            'name' => 'Siti Siswa',
            'email' => 'siti@example.test',
            'kelas' => 'XI IPA 2',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ];

        $this->post(route('register.store'), $student)->assertInvalid(['school_code']);
        $this->post(route('register.store'), $student + ['school_code' => $school->kode_unik])
            ->assertRedirect(route('verification.notice'));
        $this->assertDatabaseHas('users', [
            'email' => $student['email'],
            'school_id' => $school->id,
            'school_status' => 'menunggu',
        ]);
    }
}

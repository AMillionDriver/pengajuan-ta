<?php

namespace Tests\Feature;

use App\Models\PengajuanTa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_view_empty_dashboard(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($mahasiswa)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Mahasiswa');
        $response->assertSee('Belum ada pengajuan judul TA');
    }

    public function test_mahasiswa_can_submit_pengajuan_ta(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($mahasiswa)->post(route('pengajuan.store'), [
            'judul' => 'Sistem Informasi Pengajuan Judul TA Berbasis Web',
            'deskripsi' => 'Aplikasi untuk mengelola pengajuan judul tugas akhir mahasiswa.',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan_tas', [
            'user_id' => $mahasiswa->id,
            'judul' => 'Sistem Informasi Pengajuan Judul TA Berbasis Web',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
        ]);
    }

    public function test_pengajuan_judul_validation_fails_when_too_short(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($mahasiswa)
            ->from(route('dashboard'))
            ->post(route('pengajuan.store'), [
                'judul' => 'Pendek',
            ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHasErrors('judul');
        $this->assertDatabaseCount('pengajuan_tas', 0);
    }

    public function test_mahasiswa_can_delete_pengajuan_within_5_minutes(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
        $pengajuan = $mahasiswa->pengajuanTas()->create([
            'judul' => 'Rancang Bangun Aplikasi Monitoring Skripsi',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now()->subMinutes(2),
        ]);

        $response = $this->actingAs($mahasiswa)->delete(route('pengajuan.destroy', $pengajuan));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('pengajuan_tas', ['id' => $pengajuan->id]);
    }

    public function test_mahasiswa_cannot_delete_pengajuan_after_5_minutes(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
        $pengajuan = $mahasiswa->pengajuanTas()->create([
            'judul' => 'Pengajuan Yang Sudah Lewat Batas Waktu',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now()->subMinutes(6),
        ]);

        $response = $this->actingAs($mahasiswa)->delete(route('pengajuan.destroy', $pengajuan));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('pengajuan_tas', ['id' => $pengajuan->id]);
    }

    public function test_mahasiswa_cannot_delete_another_students_pengajuan(): void
    {
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $other = User::factory()->create(['role' => 'mahasiswa']);
        $pengajuan = $owner->pengajuanTas()->create([
            'judul' => 'Judul Milik Mahasiswa Lain Yang Dilindungi',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($other)->delete(route('pengajuan.destroy', $pengajuan));

        $response->assertForbidden();
        $this->assertDatabaseHas('pengajuan_tas', ['id' => $pengajuan->id]);
    }

    public function test_dosen_cannot_create_pengajuan_ta(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);

        $response = $this->actingAs($dosen)->post(route('pengajuan.store'), [
            'judul' => 'Dosen Tidak Seharusnya Mengajukan Judul TA',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('pengajuan_tas', 0);
    }

    public function test_logout_redirects_to_login_with_status_message(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($mahasiswa)
            ->followingRedirects()
            ->post(route('logout'));

        $this->assertGuest();
        $response->assertOk();
        $response->assertSee('Anda telah berhasil keluar.');
    }
}

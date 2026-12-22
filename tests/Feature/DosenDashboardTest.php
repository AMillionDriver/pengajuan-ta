<?php

namespace Tests\Feature;

use App\Models\PengajuanTa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_can_see_pengajuan_from_all_students(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mhs1 = User::factory()->create(['name' => 'Andi Wijaya', 'role' => 'mahasiswa']);
        $mhs2 = User::factory()->create(['name' => 'Citra Dewi', 'role' => 'mahasiswa']);

        $mhs1->pengajuanTas()->create([
            'judul' => 'Implementasi Machine Learning untuk Klasifikasi',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now(),
        ]);

        $mhs2->pengajuanTas()->create([
            'judul' => 'Sistem Monitoring Suhu Ruangan Berbasis IoT',
            'status' => PengajuanTa::STATUS_DISETUJUI,
            'is_read' => true,
            'read_at' => now(),
            'submitted_at' => now()->subMinute(),
        ]);

        $response = $this->actingAs($dosen)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Dosen');
        $response->assertSee('Andi Wijaya');
        $response->assertSee('Implementasi Machine Learning untuk Klasifikasi');
        $response->assertSee('Citra Dewi');
        $response->assertSee('Sistem Monitoring Suhu Ruangan Berbasis IoT');
    }

    public function test_dosen_can_filter_belum_dibaca_pengajuan(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mhs = User::factory()->create(['role' => 'mahasiswa']);

        $mhs->pengajuanTas()->create([
            'judul' => 'Judul Belum Dibaca Dosen Sama Sekali',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now(),
        ]);

        $mhs->pengajuanTas()->create([
            'judul' => 'Judul Sudah Dibaca Oleh Dosen Sebelumnya',
            'status' => PengajuanTa::STATUS_DISETUJUI,
            'is_read' => true,
            'read_at' => now(),
            'submitted_at' => now()->subMinute(),
        ]);

        $response = $this->actingAs($dosen)->get(route('dashboard', ['filter' => 'belum_dibaca']));

        $response->assertOk();
        $response->assertSee('Judul Belum Dibaca Dosen Sama Sekali');
        $response->assertDontSee('Judul Sudah Dibaca Oleh Dosen Sebelumnya');
    }

    public function test_opening_detail_marks_pengajuan_as_read_and_reflects_on_mahasiswa_dashboard(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $pengajuan = $mahasiswa->pengajuanTas()->create([
            'judul' => 'Pengembangan Sistem Antrian Online Puskesmas',
            'deskripsi' => 'Mengurangi waktu tunggu pasien dengan antrian digital.',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now(),
        ]);

        // Dosen membuka detail
        $dosenResponse = $this->actingAs($dosen)->get(route('dosen.pengajuan.show', $pengajuan));

        $dosenResponse->assertOk();
        $dosenResponse->assertSee('Pengembangan Sistem Antrian Online Puskesmas');
        $dosenResponse->assertSee('otomatis ditandai');

        $pengajuan->refresh();
        $this->assertTrue($pengajuan->is_read);
        $this->assertNotNull($pengajuan->read_at);

        // Mahasiswa melihat status sudah dibaca di dashboardnya
        $mhsResponse = $this->actingAs($mahasiswa)->get(route('dashboard'));
        $mhsResponse->assertOk();
        $mhsResponse->assertSee('Sudah dibaca');
    }

    public function test_dosen_can_update_status_and_note_and_mahasiswa_sees_it(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $pengajuan = $mahasiswa->pengajuanTas()->create([
            'judul' => 'Analisis Sentimen Ulasan Produk E-Commerce',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($dosen)->patch(route('dosen.pengajuan.update', $pengajuan), [
            'status' => PengajuanTa::STATUS_REVISI,
            'catatan_dosen' => 'Mohon perjelas dataset dan metode klasifikasi yang digunakan.',
        ]);

        $response->assertRedirect(route('dosen.pengajuan.show', $pengajuan));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan_tas', [
            'id' => $pengajuan->id,
            'status' => PengajuanTa::STATUS_REVISI,
            'is_read' => true,
            'catatan_dosen' => 'Mohon perjelas dataset dan metode klasifikasi yang digunakan.',
        ]);

        // Mahasiswa langsung melihat perubahan status dan catatan dosen
        $mhsResponse = $this->actingAs($mahasiswa)->get(route('dashboard'));
        $mhsResponse->assertOk();
        $mhsResponse->assertSee('Revisi');
        $mhsResponse->assertSee('Mohon perjelas dataset dan metode klasifikasi yang digunakan.');
        $mhsResponse->assertSee('Sudah dibaca');
    }

    public function test_mahasiswa_cannot_access_dosen_detail_or_update_routes(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
        $pengajuan = $mahasiswa->pengajuanTas()->create([
            'judul' => 'Judul Tidak Boleh Diubah Oleh Mahasiswa',
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
            'submitted_at' => now(),
        ]);

        $this->actingAs($mahasiswa)
            ->get(route('dosen.pengajuan.show', $pengajuan))
            ->assertForbidden();

        $this->actingAs($mahasiswa)
            ->patch(route('dosen.pengajuan.update', $pengajuan), [
                'status' => PengajuanTa::STATUS_DISETUJUI,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('pengajuan_tas', [
            'id' => $pengajuan->id,
            'status' => PengajuanTa::STATUS_MENUNGGU,
            'is_read' => false,
        ]);
    }
}

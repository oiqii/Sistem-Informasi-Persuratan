<?php

namespace Tests\Feature;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisposisiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_create_disposisi_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('disposisi.create'));

        $response->assertOk()
            ->assertViewIs('disposisi.create');
    }

    public function test_only_the_assigned_staff_member_can_update_disposisi_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $suratMasuk = SuratMasuk::create([
            'nomor_agenda' => 'AG-001',
            'nomor_surat' => 'SM-001',
            'tanggal_surat' => '2026-03-01',
            'tanggal_diterima' => '2026-03-02',
            'pengirim' => 'Dinas Contoh',
            'perihal' => 'Undangan rapat',
            'user_id' => $admin->id,
        ]);
        $disposisi = Disposisi::create([
            'surat_masuk_id' => $suratMasuk->id,
            'dari_user_id' => $admin->id,
            'kepada_user_id' => $staff->id,
            'instruksi' => 'Tindak lanjuti surat',
            'batas_waktu' => '2026-03-10',
        ]);

        $this->actingAs($admin)
            ->patch(route('disposisi.update-status', $disposisi), ['status_tindak_lanjut' => 'proses'])
            ->assertForbidden();

        $this->actingAs($staff)
            ->patch(route('disposisi.update-status', $disposisi), ['status_tindak_lanjut' => 'proses'])
            ->assertRedirect();

        $this->assertDatabaseHas('disposisis', [
            'id' => $disposisi->id,
            'status_tindak_lanjut' => 'proses',
        ]);
    }
}

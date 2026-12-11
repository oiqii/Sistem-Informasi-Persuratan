<?php

namespace Tests\Feature;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuratSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_incoming_letters_can_be_searched_by_sender(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        SuratMasuk::create([
            'nomor_agenda' => 'AG-001',
            'nomor_surat' => 'SM-001',
            'tanggal_surat' => '2026-03-01',
            'tanggal_diterima' => '2026-03-02',
            'pengirim' => 'Dinas Contoh',
            'perihal' => 'Undangan rapat',
            'user_id' => $user->id,
        ]);
        SuratMasuk::create([
            'nomor_agenda' => 'AG-002',
            'nomor_surat' => 'SM-002',
            'tanggal_surat' => '2026-03-03',
            'tanggal_diterima' => '2026-03-04',
            'pengirim' => 'Bagian Umum',
            'perihal' => 'Pemberitahuan',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('surat-masuk.index', ['q' => 'Dinas Contoh']))
            ->assertOk()
            ->assertSeeText('SM-001')
            ->assertDontSeeText('SM-002');
    }

    public function test_outgoing_letters_can_be_searched_by_recipient(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        SuratKeluar::create([
            'nomor_agenda' => 'AG-K-001',
            'nomor_surat' => 'SK-001',
            'tanggal_surat' => '2026-03-01',
            'tujuan' => 'Kantor Kecamatan',
            'perihal' => 'Permohonan data',
            'user_id' => $user->id,
        ]);
        SuratKeluar::create([
            'nomor_agenda' => 'AG-K-002',
            'nomor_surat' => 'SK-002',
            'tanggal_surat' => '2026-03-03',
            'tujuan' => 'Dinas Pendidikan',
            'perihal' => 'Laporan kegiatan',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('surat-keluar.index', ['q' => 'Kantor Kecamatan']))
            ->assertOk()
            ->assertSeeText('SK-001')
            ->assertDontSeeText('SK-002');
    }
}

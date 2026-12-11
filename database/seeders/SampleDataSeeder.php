<?php

namespace Database\Seeders;

use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    private const MAX_RECORDS = 5;

    public function run(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $staff = User::where('email', 'staff@gmail.com')->firstOrFail();

        $incomingLetters = [
            [
                'nomor_agenda' => 'SM-2026-001',
                'nomor_surat' => '005/DISDIK/XII/2026',
                'tanggal_surat' => '2026-12-01',
                'tanggal_diterima' => '2026-12-02',
                'pengirim' => 'Dinas Pendidikan Kota',
                'perihal' => 'Permohonan data persuratan sekolah',
            ],
            [
                'nomor_agenda' => 'SM-2026-002',
                'nomor_surat' => '014/UNIV/XII/2026',
                'tanggal_surat' => '2026-12-03',
                'tanggal_diterima' => '2026-12-04',
                'pengirim' => 'Universitas Nusantara',
                'perihal' => 'Undangan koordinasi kerja sama',
            ],
            [
                'nomor_agenda' => 'SM-2026-003',
                'nomor_surat' => '027/ORG/XII/2026',
                'tanggal_surat' => '2026-12-05',
                'tanggal_diterima' => '2026-12-06',
                'pengirim' => 'Biro Organisasi',
                'perihal' => 'Pembaruan data administrasi',
            ],
            [
                'nomor_agenda' => 'SM-2026-004',
                'nomor_surat' => '031/ARS/XII/2026',
                'tanggal_surat' => '2026-12-07',
                'tanggal_diterima' => '2026-12-08',
                'pengirim' => 'Dinas Kearsipan',
                'perihal' => 'Jadwal pembinaan pengelolaan arsip',
            ],
            [
                'nomor_agenda' => 'SM-2026-005',
                'nomor_surat' => '042/KEU/XII/2026',
                'tanggal_surat' => '2026-12-09',
                'tanggal_diterima' => '2026-12-10',
                'pengirim' => 'Bagian Keuangan',
                'perihal' => 'Penyampaian laporan administrasi bulanan',
            ],
        ];

        foreach ($incomingLetters as $letter) {
            if (SuratMasuk::count() >= self::MAX_RECORDS) {
                break;
            }

            SuratMasuk::firstOrCreate(
                ['nomor_agenda' => $letter['nomor_agenda']],
                $letter + ['user_id' => $admin->id],
            );
        }

        $outgoingLetters = [
            [
                'nomor_agenda' => 'SK-2026-001',
                'nomor_surat' => '001/SIP/XII/2026',
                'tanggal_surat' => '2026-12-03',
                'tujuan' => 'Dinas Pendidikan Kota',
                'perihal' => 'Tanggapan permohonan data persuratan',
            ],
            [
                'nomor_agenda' => 'SK-2026-002',
                'nomor_surat' => '002/SIP/XII/2026',
                'tanggal_surat' => '2026-12-05',
                'tujuan' => 'Universitas Nusantara',
                'perihal' => 'Konfirmasi undangan koordinasi',
            ],
            [
                'nomor_agenda' => 'SK-2026-003',
                'nomor_surat' => '003/SIP/XII/2026',
                'tanggal_surat' => '2026-12-07',
                'tujuan' => 'Biro Organisasi',
                'perihal' => 'Penyampaian pembaruan administrasi',
            ],
            [
                'nomor_agenda' => 'SK-2026-004',
                'nomor_surat' => '004/SIP/XII/2026',
                'tanggal_surat' => '2026-12-09',
                'tujuan' => 'Dinas Kearsipan',
                'perihal' => 'Konfirmasi jadwal pembinaan arsip',
            ],
            [
                'nomor_agenda' => 'SK-2026-005',
                'nomor_surat' => '005/SIP/XII/2026',
                'tanggal_surat' => '2026-12-10',
                'tujuan' => 'Seluruh unit kerja',
                'perihal' => 'Pemberitahuan alur disposisi surat',
            ],
        ];

        foreach ($outgoingLetters as $letter) {
            if (SuratKeluar::count() >= self::MAX_RECORDS) {
                break;
            }

            SuratKeluar::firstOrCreate(
                ['nomor_agenda' => $letter['nomor_agenda']],
                $letter + ['user_id' => $admin->id],
            );
        }

        $instructions = [
            'Verifikasi isi surat dan siapkan tindak lanjut.',
            'Koordinasikan jadwal dengan unit terkait.',
            'Periksa kelengkapan dokumen pendukung.',
            'Siapkan bahan untuk laporan pimpinan.',
            'Arsipkan surat setelah tindak lanjut selesai.',
        ];
        $statuses = ['pending', 'proses', 'selesai', 'pending', 'proses'];
        $dispositionIndex = 0;

        foreach (SuratMasuk::query()->orderBy('id')->get() as $letter) {
            if (Disposisi::count() >= self::MAX_RECORDS) {
                break;
            }

            if (Disposisi::where('surat_masuk_id', $letter->id)->exists()) {
                continue;
            }

            Disposisi::create([
                'surat_masuk_id' => $letter->id,
                'dari_user_id' => $admin->id,
                'kepada_user_id' => $staff->id,
                'instruksi' => $instructions[$dispositionIndex],
                'batas_waktu' => now()->addDays($dispositionIndex + 3)->toDateString(),
                'status_tindak_lanjut' => $statuses[$dispositionIndex],
            ]);

            $letter->update(['status' => 'sudah_didisposisi']);
            $dispositionIndex++;
        }
    }
}

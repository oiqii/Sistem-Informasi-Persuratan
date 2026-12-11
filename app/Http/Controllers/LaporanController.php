<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        [$tanggalAwal, $tanggalAkhir] = $this->dateRange($request);

        return view('laporan.index', [
            'filters' => $this->formatDateRange($tanggalAwal, $tanggalAkhir),
            'summary' => $this->buildSummary($tanggalAwal, $tanggalAkhir),
        ]);
    }

    public function cetak(Request $request): View
    {
        [$tanggalAwal, $tanggalAkhir] = $this->dateRange($request);

        return view('laporan.print', [
            'filters' => $this->formatDateRange($tanggalAwal, $tanggalAkhir),
            'summary' => $this->buildSummary($tanggalAwal, $tanggalAkhir),
        ]);
    }

    /**
     * @return array{CarbonImmutable, CarbonImmutable}
     */
    private function dateRange(Request $request): array
    {
        $validated = $request->validate([
            'tanggal_awal' => [
                'nullable',
                'required_with:tanggal_akhir',
                'date_format:Y-m-d',
            ],
            'tanggal_akhir' => [
                'nullable',
                'required_with:tanggal_awal',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_awal',
            ],
        ]);

        $today = CarbonImmutable::today();
        $tanggalAwal = CarbonImmutable::parse(
            $validated['tanggal_awal'] ?? $today->startOfMonth()->toDateString()
        )->startOfDay();
        $tanggalAkhir = CarbonImmutable::parse(
            $validated['tanggal_akhir'] ?? $today->toDateString()
        )->endOfDay();

        return [$tanggalAwal, $tanggalAkhir];
    }

    /**
     * @return array{tanggal_awal: string, tanggal_akhir: string}
     */
    private function formatDateRange(
        CarbonImmutable $tanggalAwal,
        CarbonImmutable $tanggalAkhir
    ): array {
        return [
            'tanggal_awal' => $tanggalAwal->toDateString(),
            'tanggal_akhir' => $tanggalAkhir->toDateString(),
        ];
    }

    /**
     * @return array{
     *     surat_masuk: array{total: int, belum_didisposisi: int, sudah_didisposisi: int},
     *     surat_keluar: array{total: int},
     *     disposisi: array{total: int, pending: int, proses: int, selesai: int}
     * }
     */
    private function buildSummary(
        CarbonImmutable $tanggalAwal,
        CarbonImmutable $tanggalAkhir
    ): array {
        $suratMasuk = SuratMasuk::query()
            ->whereBetween('tanggal_diterima', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString(),
            ]);
        $suratMasukTotal = (clone $suratMasuk)->count();
        $suratMasukPerStatus = (clone $suratMasuk)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $suratKeluarTotal = SuratKeluar::query()
            ->whereBetween('tanggal_surat', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString(),
            ])
            ->count();

        $disposisi = Disposisi::query()
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]);
        $disposisiPerStatus = (clone $disposisi)
            ->selectRaw('status_tindak_lanjut, COUNT(*) as total')
            ->groupBy('status_tindak_lanjut')
            ->pluck('total', 'status_tindak_lanjut');

        return [
            'surat_masuk' => [
                'total' => $suratMasukTotal,
                'belum_didisposisi' => (int) ($suratMasukPerStatus['belum_didisposisi'] ?? 0),
                'sudah_didisposisi' => (int) ($suratMasukPerStatus['sudah_didisposisi'] ?? 0),
            ],
            'surat_keluar' => [
                'total' => $suratKeluarTotal,
            ],
            'disposisi' => [
                'total' => array_sum($disposisiPerStatus->all()),
                'pending' => (int) ($disposisiPerStatus['pending'] ?? 0),
                'proses' => (int) ($disposisiPerStatus['proses'] ?? 0),
                'selesai' => (int) ($disposisiPerStatus['selesai'] ?? 0),
            ],
        ];
    }
}
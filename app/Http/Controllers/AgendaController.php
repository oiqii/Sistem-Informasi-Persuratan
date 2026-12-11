<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'integer', 'between:1900,2100'],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
        ]);

        $suratMasuk = DB::table('surat_masuks')
            ->select('id', 'nomor_agenda', 'nomor_surat')
            ->selectRaw('tanggal_diterima as tanggal_agenda')
            ->selectRaw('pengirim as pihak')
            ->addSelect(DB::raw("'surat_masuk' as jenis"))
            ->addSelect('perihal');

        $suratKeluar = DB::table('surat_keluars')
            ->select('id', 'nomor_agenda', 'nomor_surat')
            ->selectRaw('tanggal_surat as tanggal_agenda')
            ->selectRaw('tujuan as pihak')
            ->addSelect(DB::raw("'surat_keluar' as jenis"))
            ->addSelect('perihal');

        $this->applyFilters($suratMasuk, $filters, 'pengirim', 'tanggal_diterima');
        $this->applyFilters($suratKeluar, $filters, 'tujuan', 'tanggal_surat');

        $agenda = DB::query()
            ->fromSub($suratMasuk->unionAll($suratKeluar), 'agenda')
            ->orderByDesc('tanggal_agenda')
            ->orderByDesc('id')
            ->orderBy('jenis')
            ->paginate(15)
            ->withQueryString();

        return view('agenda.index', [
            'agenda' => $agenda,
            'filters' => [
                'q' => $filters['q'] ?? '',
                'tahun' => $filters['tahun'] ?? '',
                'bulan' => $filters['bulan'] ?? '',
            ],
        ]);
    }

    /**
     * @param  array{q?: string|null, tahun?: int|string|null, bulan?: int|string|null}  $filters
     */
    private function applyFilters(
        Builder $query,
        array $filters,
        string $partyColumn,
        string $dateColumn
    ): void {
        if (! empty($filters['q'])) {
            $keyword = '%'.$filters['q'].'%';

            $query->where(function (Builder $query) use ($keyword, $partyColumn) {
                $query->where('nomor_agenda', 'like', $keyword)
                    ->orWhere('nomor_surat', 'like', $keyword)
                    ->orWhere($partyColumn, 'like', $keyword)
                    ->orWhere('perihal', 'like', $keyword);
            });
        }

        if (! empty($filters['tahun'])) {
            $query->whereYear($dateColumn, $filters['tahun']);
        }

        if (! empty($filters['bulan'])) {
            $query->whereMonth($dateColumn, $filters['bulan']);
        }
    }
}
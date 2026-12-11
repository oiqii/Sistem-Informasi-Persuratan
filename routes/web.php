<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        $suratMasukAktivitas = DB::table('surat_masuks')
            ->select('id', 'nomor_agenda', 'nomor_surat', 'pengirim as pihak', 'perihal')
            ->selectRaw('tanggal_diterima as tanggal')
            ->selectRaw("'Surat Masuk' as jenis");

        $suratKeluarAktivitas = DB::table('surat_keluars')
            ->select('id', 'nomor_agenda', 'nomor_surat', 'tujuan as pihak', 'perihal')
            ->selectRaw('tanggal_surat as tanggal')
            ->selectRaw("'Surat Keluar' as jenis");

        return view('dashboard', [
            'summary' => [
                'suratMasuk' => SuratMasuk::count(),
                'suratKeluar' => SuratKeluar::count(),
                'disposisiMenunggu' => Disposisi::where('status_tindak_lanjut', 'pending')->count(),
                'disposisiProses' => Disposisi::where('status_tindak_lanjut', 'proses')->count(),
            ],
            'recentActivity' => DB::query()
                ->fromSub($suratMasukAktivitas->unionAll($suratKeluarAktivitas), 'aktivitas')
                ->orderByDesc('tanggal')
                ->limit(8)
                ->get(),
        ]);
    })->middleware('role:admin,pimpinan,staff')->name('dashboard');

    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('surat-masuk', SuratMasukController::class)
            ->except(['index', 'show']);
        Route::resource('surat-keluar', SuratKeluarController::class)
            ->except(['index', 'show']);
    });

    Route::middleware('role:admin,pimpinan,staff')->group(function () {
        Route::get('surat-masuk', [SuratMasukController::class, 'index'])
            ->name('surat-masuk.index');
        Route::get('surat-masuk/{surat_masuk}', [SuratMasukController::class, 'show'])
            ->name('surat-masuk.show');
        Route::get('surat-keluar', [SuratKeluarController::class, 'index'])
            ->name('surat-keluar.index');
        Route::get('surat-keluar/{surat_keluar}', [SuratKeluarController::class, 'show'])
            ->name('surat-keluar.show');

        Route::get('disposisi', [DisposisiController::class, 'index'])
            ->name('disposisi.index');
        Route::get('disposisi/{disposisi}', [DisposisiController::class, 'show'])
            ->whereNumber('disposisi')
            ->name('disposisi.show');
        Route::patch('disposisi/{disposisi}/status', [DisposisiController::class, 'updateStatus'])
            ->name('disposisi.update-status');
    });

    Route::middleware('role:admin,pimpinan')->group(function () {
        Route::resource('disposisi', DisposisiController::class)
            ->except(['index', 'show', 'destroy']);
        Route::get('agenda', [AgendaController::class, 'index'])
            ->name('agenda.index');
        Route::get('laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');
    });

    Route::delete('disposisi/{disposisi}', [DisposisiController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('disposisi.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

trait ManagesSuratFiles
{
    protected function storeSuratFile(?UploadedFile $file): ?string
    {
        if ($file === null) {
            return null;
        }

        $path = $file->store('surat', 'public');

        if ($path === false) {
            throw new RuntimeException('Berkas surat gagal disimpan.');
        }

        return $path;
    }

    protected function deleteSuratFile(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        if (! str_starts_with($path, 'surat/')) {
            throw new RuntimeException('Lokasi berkas surat tidak valid.');
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Berkas surat gagal dihapus dari penyimpanan.');
        }
    }
}

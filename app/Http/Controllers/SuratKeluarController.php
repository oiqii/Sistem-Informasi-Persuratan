<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesSuratFiles;
use App\Models\SuratKeluar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    use ManagesSuratFiles;

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($filters['q'] ?? '');

        $query = SuratKeluar::with('user')->latest();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('nomor_agenda', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('tujuan', 'like', "%{$search}%")
                    ->orWhere('perihal', 'like', "%{$search}%");
            });
        }

        return view('surat-keluar.index', [
            'suratKeluar' => $query->paginate(10)->withQueryString(),
            'filters' => ['q' => $search],
        ]);
    }

    public function create(): View
    {
        return view('surat-keluar.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_agenda' => ['required', 'string', 'max:255'],
            'nomor_surat' => ['required', 'string', 'max:255'],
            'tanggal_surat' => ['required', 'date'],
            'tujuan' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string'],
            'file_surat' => ['nullable', 'file', 'mimes:pdf,jpg,png', 'max:2048'],
        ]);

        $file = $validated['file_surat'] ?? null;
        unset($validated['file_surat']);

        $suratKeluar = new SuratKeluar($validated);
        $suratKeluar->user_id = $request->user()->id;
        $suratKeluar->file_surat = $this->storeSuratFile($file);
        $suratKeluar->save();

        return to_route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil ditambahkan.');
    }

    public function show(SuratKeluar $suratKeluar): View
    {
        return view('surat-keluar.show', [
            'suratKeluar' => $suratKeluar->load('user'),
        ]);
    }

    public function edit(SuratKeluar $suratKeluar): View
    {
        return view('surat-keluar.edit', [
            'suratKeluar' => $suratKeluar,
        ]);
    }

    public function update(Request $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_agenda' => ['sometimes', 'required', 'string', 'max:255'],
            'nomor_surat' => ['sometimes', 'required', 'string', 'max:255'],
            'tanggal_surat' => ['sometimes', 'required', 'date'],
            'tujuan' => ['sometimes', 'required', 'string', 'max:255'],
            'perihal' => ['sometimes', 'required', 'string'],
            'file_surat' => ['sometimes', 'nullable', 'file', 'mimes:pdf,jpg,png', 'max:2048'],
        ]);

        $file = $validated['file_surat'] ?? null;
        unset($validated['file_surat']);

        if ($file !== null) {
            $newPath = $this->storeSuratFile($file);
            $oldPath = $suratKeluar->file_surat;
            $validated['file_surat'] = $newPath;
        }

        $suratKeluar->update($validated);

        if ($file !== null) {
            $this->deleteSuratFile($oldPath);
        }

        return to_route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil diperbarui.');
    }

    public function destroy(SuratKeluar $suratKeluar): RedirectResponse
    {
        $filePath = $suratKeluar->file_surat;
        $suratKeluar->delete();
        $this->deleteSuratFile($filePath);

        return to_route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil dihapus.');
    }
}

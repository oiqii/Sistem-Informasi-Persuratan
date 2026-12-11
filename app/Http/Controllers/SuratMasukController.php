<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesSuratFiles;
use App\Models\SuratMasuk;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    use ManagesSuratFiles;

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($filters['q'] ?? '');

        $query = SuratMasuk::with('user')
            ->withCount('disposisi')
            ->latest();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('nomor_agenda', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('pengirim', 'like', "%{$search}%")
                    ->orWhere('perihal', 'like', "%{$search}%");
            });
        }

        return view('surat-masuk.index', [
            'suratMasuk' => $query->paginate(10)->withQueryString(),
            'filters' => ['q' => $search],
        ]);
    }

    public function create(): View
    {
        return view('surat-masuk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_agenda' => ['required', 'string', 'max:255'],
            'nomor_surat' => ['required', 'string', 'max:255'],
            'tanggal_surat' => ['required', 'date'],
            'tanggal_diterima' => ['required', 'date'],
            'pengirim' => ['required', 'string', 'max:255'],
            'perihal' => ['required', 'string'],
            'file_surat' => ['nullable', 'file', 'mimes:pdf,jpg,png', 'max:2048'],
        ]);

        $file = $validated['file_surat'] ?? null;
        unset($validated['file_surat']);

        $suratMasuk = new SuratMasuk($validated);
        $suratMasuk->user_id = $request->user()->id;
        $suratMasuk->file_surat = $this->storeSuratFile($file);
        $suratMasuk->save();

        return to_route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    public function show(SuratMasuk $suratMasuk): View
    {
        return view('surat-masuk.show', [
            'suratMasuk' => $suratMasuk->load(['user', 'disposisi.kepadaUser']),
        ]);
    }

    public function edit(SuratMasuk $suratMasuk): View
    {
        return view('surat-masuk.edit', [
            'suratMasuk' => $suratMasuk,
        ]);
    }

    public function update(Request $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_agenda' => ['sometimes', 'required', 'string', 'max:255'],
            'nomor_surat' => ['sometimes', 'required', 'string', 'max:255'],
            'tanggal_surat' => ['sometimes', 'required', 'date'],
            'tanggal_diterima' => ['sometimes', 'required', 'date'],
            'pengirim' => ['sometimes', 'required', 'string', 'max:255'],
            'perihal' => ['sometimes', 'required', 'string'],
            'file_surat' => ['sometimes', 'nullable', 'file', 'mimes:pdf,jpg,png', 'max:2048'],
        ]);

        $file = $validated['file_surat'] ?? null;
        unset($validated['file_surat']);

        if ($file !== null) {
            $newPath = $this->storeSuratFile($file);
            $oldPath = $suratMasuk->file_surat;
            $validated['file_surat'] = $newPath;
        }

        $suratMasuk->update($validated);

        if ($file !== null) {
            $this->deleteSuratFile($oldPath);
        }

        return to_route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk): RedirectResponse
    {
        abort_if(
            $suratMasuk->disposisi()->exists(),
            409,
            'Surat masuk yang sudah memiliki disposisi tidak dapat dihapus.'
        );

        $filePath = $suratMasuk->file_surat;
        $suratMasuk->delete();
        $this->deleteSuratFile($filePath);

        return to_route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DisposisiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Disposisi::with(['suratMasuk', 'dariUser', 'kepadaUser'])
            ->latest();

        $role = $request->user()->role;

        if ($role === 'staff') {
            $query->where('kepada_user_id', $request->user()->id);
        }

        return view('disposisi.index', [
            'disposisi' => $query->paginate(10)->withQueryString(),
            'role' => $role,
            'suratMasukList' => in_array($role, ['admin', 'pimpinan'], true)
                ? SuratMasuk::orderByDesc('tanggal_diterima')->get()
                : collect(),
            'staffList' => in_array($role, ['admin', 'pimpinan'], true)
                ? User::where('role', 'staff')->orderBy('name')->get(['id', 'name'])
                : collect(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeManager($request);

        return view('disposisi.create', [
            'suratMasukList' => SuratMasuk::orderBy('tanggal_diterima', 'desc')->get(),
            'staffList' => User::where('role', 'staff')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManager($request);

        $validated = $request->validate([
            'surat_masuk_id' => ['required', 'integer', 'exists:surat_masuks,id'],
            'kepada_user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(
                    fn (Builder $query) => $query->where('role', 'staff')
                ),
            ],
            'instruksi' => ['required', 'string'],
            'batas_waktu' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            Disposisi::create([
                ...$validated,
                'dari_user_id' => $request->user()->id,
            ]);

            SuratMasuk::whereKey($validated['surat_masuk_id'])
                ->update(['status' => 'sudah_didisposisi']);
        });

        return to_route('disposisi.index')
            ->with('success', 'Disposisi berhasil dibuat.');
    }

    public function show(Request $request, Disposisi $disposisi): View
    {
        $this->authorizeStaffOwnDisposisi($request, $disposisi);

        return view('disposisi.show', [
            'disposisi' => $disposisi->load(['suratMasuk', 'dariUser', 'kepadaUser']),
        ]);
    }

    public function edit(Request $request, Disposisi $disposisi): View
    {
        $this->authorizeManager($request);

        return view('disposisi.edit', [
            'disposisi' => $disposisi->load(['suratMasuk', 'kepadaUser']),
            'staffList' => User::where('role', 'staff')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Disposisi $disposisi): RedirectResponse
    {
        $this->authorizeManager($request);

        $validated = $request->validate([
            'kepada_user_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('users', 'id')->where(
                    fn (Builder $query) => $query->where('role', 'staff')
                ),
            ],
            'instruksi' => ['sometimes', 'required', 'string'],
            'batas_waktu' => ['sometimes', 'required', 'date'],
        ]);

        $disposisi->update($validated);

        return to_route('disposisi.show', $disposisi)
            ->with('success', 'Disposisi berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Disposisi $disposisi): RedirectResponse
    {
        abort_unless($request->user()->role === 'staff', 403);
        $this->authorizeStaffOwnDisposisi($request, $disposisi);

        $validated = $request->validate([
            'status_tindak_lanjut' => ['required', Rule::in(['pending', 'proses', 'selesai'])],
        ]);

        $disposisi->update($validated);

        return back()->with('success', 'Status tindak lanjut berhasil diperbarui.');
    }

    public function destroy(Request $request, Disposisi $disposisi): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        DB::transaction(function () use ($disposisi) {
            $suratMasuk = $disposisi->suratMasuk;
            $disposisi->delete();

            if (! $suratMasuk->disposisi()->exists()) {
                $suratMasuk->update(['status' => 'belum_didisposisi']);
            }
        });

        return to_route('disposisi.index')
            ->with('success', 'Disposisi berhasil dihapus.');
    }

    private function authorizeManager(Request $request): void
    {
        abort_unless(
            in_array($request->user()->role, ['admin', 'pimpinan'], true),
            403
        );
    }

    private function authorizeStaffOwnDisposisi(Request $request, Disposisi $disposisi): void
    {
        if (
            $request->user()->role === 'staff'
            && $disposisi->kepada_user_id !== $request->user()->id
        ) {
            abort(403);
        }
    }
}

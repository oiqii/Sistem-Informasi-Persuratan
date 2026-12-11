<div class="row g-3">
    @if (! $disposisi)
        <div class="col-12">
            <label class="form-label" for="surat_masuk_id">Surat masuk</label>
            <select class="form-select" id="surat_masuk_id" name="surat_masuk_id" required>
                <option value="">Pilih surat masuk</option>
                @foreach ($suratMasukList as $surat)
                    <option value="{{ $surat->id }}" @selected(old('surat_masuk_id') == $surat->id)>
                        {{ $surat->nomor_agenda }} - {{ $surat->nomor_surat }} ({{ $surat->pengirim }})
                    </option>
                @endforeach
            </select>
            @error('surat_masuk_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
    @else
        <div class="col-12">
            <label class="form-label">Surat masuk</label>
            <input class="form-control" value="{{ $disposisi->suratMasuk->nomor_agenda }} - {{ $disposisi->suratMasuk->nomor_surat }}" disabled>
        </div>
    @endif
    <div class="col-md-6">
        <label class="form-label" for="kepada_user_id">Ditujukan kepada (staff)</label>
        <select class="form-select" id="kepada_user_id" name="kepada_user_id" required>
            <option value="">Pilih staff</option>
            @foreach ($staffList as $staff)
                <option value="{{ $staff->id }}" @selected(old('kepada_user_id', $disposisi?->kepada_user_id) == $staff->id)>
                    {{ $staff->name }}
                </option>
            @endforeach
        </select>
        @error('kepada_user_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="batas_waktu">Batas waktu</label>
        <input class="form-control" id="batas_waktu" type="date" name="batas_waktu" value="{{ old('batas_waktu', $disposisi?->batas_waktu?->format('Y-m-d')) }}" required>
        @error('batas_waktu') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="instruksi">Instruksi</label>
        <textarea class="form-control" id="instruksi" name="instruksi" rows="4" required>{{ old('instruksi', $disposisi?->instruksi) }}</textarea>
        @error('instruksi') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
</div>

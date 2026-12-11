<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="nomor_agenda">Nomor agenda</label>
        <input class="form-control" id="nomor_agenda" name="nomor_agenda" value="{{ old('nomor_agenda', $suratMasuk?->nomor_agenda) }}" required maxlength="255">
        @error('nomor_agenda') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="nomor_surat">Nomor surat</label>
        <input class="form-control" id="nomor_surat" name="nomor_surat" value="{{ old('nomor_surat', $suratMasuk?->nomor_surat) }}" required maxlength="255">
        @error('nomor_surat') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="tanggal_surat">Tanggal surat</label>
        <input class="form-control" id="tanggal_surat" type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $suratMasuk?->tanggal_surat?->format('Y-m-d')) }}" required>
        @error('tanggal_surat') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="tanggal_diterima">Tanggal diterima</label>
        <input class="form-control" id="tanggal_diterima" type="date" name="tanggal_diterima" value="{{ old('tanggal_diterima', $suratMasuk?->tanggal_diterima?->format('Y-m-d')) }}" required>
        @error('tanggal_diterima') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="pengirim">Pengirim</label>
        <input class="form-control" id="pengirim" name="pengirim" value="{{ old('pengirim', $suratMasuk?->pengirim) }}" required maxlength="255">
        @error('pengirim') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="perihal">Perihal</label>
        <textarea class="form-control" id="perihal" name="perihal" rows="3" required>{{ old('perihal', $suratMasuk?->perihal) }}</textarea>
        @error('perihal') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="file_surat">Berkas surat (PDF/JPG/PNG, maksimal 2 MB)</label>
        <input class="form-control" id="file_surat" type="file" name="file_surat" accept=".pdf,.jpg,.png">
        @error('file_surat') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        @if ($suratMasuk?->file_surat)
            <div class="mt-2 small">
                Berkas saat ini:
                <a href="{{ asset('storage/'.$suratMasuk->file_surat) }}" target="_blank" rel="noopener">Preview</a>
                <span class="text-secondary">|</span>
                <a href="{{ asset('storage/'.$suratMasuk->file_surat) }}" download>Unduh</a>
            </div>
            <div class="form-text">Unggah berkas baru untuk mengganti berkas saat ini.</div>
        @endif
    </div>
</div>

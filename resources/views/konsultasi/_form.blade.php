
<div class="mb-3">
    <label class="form-label">Pemeriksaan Ibu Hamil</label>
    <select name="pemeriksaan_ibu_id" class="form-select">
        <option value="">-- Pilih pemeriksaan ibu (jika untuk ibu hamil) --</option>
        @foreach ($pemeriksaanIbu as $pemeriksaan)
            <option value="{{ $pemeriksaan->id }}"
                @selected(old('pemeriksaan_ibu_id', $konsultasi->pemeriksaan_ibu_id ?? '') == $pemeriksaan->id)>
                {{ $pemeriksaan->ibu->nama ?? 'Nama ibu tidak tersedia' }}
                (ID pemeriksaan: {{ $pemeriksaan->id }})
            </option>
        @endforeach
    </select>
    @error('pemeriksaan_ibu_id')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Pemeriksaan Balita</label>
    <select name="pemeriksaan_balita_id" class="form-select">
        <option value="">-- Pilih pemeriksaan balita (jika untuk balita) --</option>
        @foreach ($pemeriksaanBalita as $pemeriksaan)
            <option value="{{ $pemeriksaan->id }}"
                @selected(old('pemeriksaan_balita_id', $konsultasi->pemeriksaan_balita_id ?? '') == $pemeriksaan->id)>
                {{ $pemeriksaan->balita->nama ?? 'Nama balita tidak tersedia' }}
                (ID pemeriksaan: {{ $pemeriksaan->id }})
            </option>
        @endforeach
    </select>
    @error('pemeriksaan_balita_id')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    <small class="text-muted">Pilih salah satu jenis pemeriksaan saja.</small>
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Konsultasi</label>
    <input type="date" name="tanggal_konsultasi" class="form-control"
        value="{{ old('tanggal_konsultasi', isset($konsultasi) ? $konsultasi->tanggal_konsultasi->format('Y-m-d') : '') }}">
    @error('tanggal_konsultasi')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Keluhan</label>
    <textarea name="keluhan" class="form-control" rows="3">{{ old('keluhan', $konsultasi->keluhan ?? '') }}</textarea>
    @error('keluhan')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Hasil Konsultasi</label>
    <textarea name="hasil_konsultasi" class="form-control" rows="3">{{ old('hasil_konsultasi', $konsultasi->hasil_konsultasi ?? '') }}</textarea>
    @error('hasil_konsultasi')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Arahan Bidan</label>
    <textarea name="arahan" class="form-control" rows="3">{{ old('arahan', $konsultasi->arahan ?? '') }}</textarea>
    @error('arahan')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tindak Lanjut</label>
    <textarea name="tindak_lanjut" class="form-control" rows="3">{{ old('tindak_lanjut', $konsultasi->tindak_lanjut ?? '') }}</textarea>
    @error('tindak_lanjut')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

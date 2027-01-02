<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold">Tambah Pemeriksaan Ibu Hamil</h2>
    </x-slot>

    <div class="container py-4">
        @if($ibus->isEmpty())
            <div class="alert alert-warning">
                Belum ada data ibu dengan status kehamilan aktif.
                Tambahkan data ibu terlebih dahulu melalui
                <a href="{{ route('ibu.index') }}">Data Ibu</a>.
            </div>
        @endif

        @if($sesis->isEmpty())
            <div class="alert alert-warning">
                Belum ada sesi untuk pemeriksaan ibu hamil.
                <a href="{{ route('sesi-pertemuan.create') }}">Buat sesi pertemuan</a> terlebih dahulu.
            </div>
        @endif

        @if($ibus->isNotEmpty() && $sesis->isNotEmpty())
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('pemeriksaan-ibu-hamil.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Ibu Hamil</label>
                            <select name="ibu_id" class="form-select" required>
                                <option value="">Pilih Ibu</option>
                                @foreach($ibus as $ibu)
                                    <option value="{{ $ibu->id }}" @selected(old('ibu_id') == $ibu->id)>
                                        {{ $ibu->nama }} - {{ $ibu->nik }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ibu_id') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sesi Pertemuan</label>
                            <select name="sesi_pertemuan_id" class="form-select" required>
                                <option value="">Pilih Sesi</option>
                                @foreach($sesis as $sesi)
                                    <option value="{{ $sesi->id }}" @selected(old('sesi_pertemuan_id') == $sesi->id)>
                                        {{ $sesi->nama_sesi }} ({{ $sesi->tanggal_pertemuan->format('d-m-Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('sesi_pertemuan_id') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Pemeriksaan</label>
                            <input type="date" name="tanggal_pemeriksaan"
                                   class="form-control" value="{{ old('tanggal_pemeriksaan', date('Y-m-d')) }}" required>
                            @error('tanggal_pemeriksaan') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Usia Kehamilan (minggu)</label>
                            <input type="number" name="usia_kehamilan" min="1" max="45"
                                   class="form-control" value="{{ old('usia_kehamilan') }}" required>
                            @error('usia_kehamilan') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Berat Badan (kg)</label>
                            <input type="number" step="0.01" name="berat_badan"
                                   class="form-control" value="{{ old('berat_badan') }}" required>
                            @error('berat_badan') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">LiLA (cm)</label>
                            <input type="number" step="0.01" name="lila"
                                   class="form-control" value="{{ old('lila') }}" required>
                            @error('lila') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tekanan Darah (mmHg)</label>
                            <input type="text" name="tekanan_darah" placeholder="Contoh: 110/70"
                                   class="form-control" value="{{ old('tekanan_darah') }}" required>
                            @error('tekanan_darah') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hemoglobin / HB (g/dL)</label>
                            <input type="number" step="0.01" name="hb"
                                   class="form-control" value="{{ old('hb') }}" required>
                            @error('hb') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" class="form-control">{{ old('catatan') }}</textarea>
                        </div>

                        <button class="btn btn-primary"
                            {{ $ibus->isEmpty() || $sesis->isEmpty() ? 'disabled' : '' }}>
                            Simpan Pemeriksaan
                        </button>

                        <a href="{{ route('pemeriksaan-ibu-hamil.index') }}"
                           class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
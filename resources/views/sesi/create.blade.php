<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold">Tambah Sesi Pertemuan</h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('sesi-pertemuan.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Sesi</label>
                        <input type="text" name="nama_sesi" class="form-control"
                               value="{{ old('nama_sesi') }}" required>
                        @error('nama_sesi') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pertemuan</label>
                        <input type="date" name="tanggal_pertemuan" class="form-control"
                               value="{{ old('tanggal_pertemuan') }}" required>
                        @error('tanggal_pertemuan') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Pemeriksaan</label>
                        <select name="jenis_pemeriksaan" class="form-select" required>
                            <option value="">Pilih Jenis</option>
                            <option value="ibu_hamil">Ibu Hamil</option>
                            <option value="balita">Balita</option>
                            <option value="keduanya">Keduanya</option>
                        </select>
                        @error('jenis_pemeriksaan') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Sesi</label>
                        <select name="status_sesi" class="form-select" required>
                            <option value="direncanakan">Direncanakan</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
                    </div>

                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('sesi-pertemuan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
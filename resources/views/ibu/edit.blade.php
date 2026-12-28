
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-semibold text-dark mb-0">
            Edit Data Ibu
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Form Edit Data Ibu</h5>

                    <form action="{{ route('ibu.update', $ibu->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="nama" class="form-control"
                                value="{{ old('nama', $ibu->nama) }}" required>
                            @error('nama')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control"
                                maxlength="16" value="{{ old('nik', $ibu->nik) }}" required>
                            @error('nik')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $ibu->tanggal_lahir) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" required>{{ old('alamat', $ibu->alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control"
                                value="{{ old('no_hp', $ibu->no_hp) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal HPT</label>
                            <input type="date" name="tanggal_hpt" class="form-control"
                                value="{{ old('tanggal_hpt', $ibu->tanggal_hpt) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Kehamilan</label>
                            <select name="status_kehamilan" class="form-select" required>
                                <option value="1" {{ old('status_kehamilan', $ibu->status_kehamilan) == 1 ? 'selected' : '' }}>
                                    Hamil
                                </option>
                                <option value="0" {{ old('status_kehamilan', $ibu->status_kehamilan) == 0 ? 'selected' : '' }}>
                                    Tidak Hamil
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('ibu.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

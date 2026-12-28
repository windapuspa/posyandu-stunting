
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-semibold text-dark mb-0">
            Edit Data Balita
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h5 class="mb-4">Form Edit Data Balita</h5>

                    <form action="{{ url('/balita/' . $balita->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Nama Ibu -->
                        <div class="mb-3">
                            <label class="form-label">Nama Ibu</label>
                            <select name="ibu_id" class="form-select" required>
                                <option value="">Pilih Ibu</option>

                                @foreach($ibus as $ibu)
                                    <option value="{{ $ibu->id }}"
                                        {{ old('ibu_id', $balita->ibu_id) == $ibu->id ? 'selected' : '' }}>
                                        {{ $ibu->nama }}
                                    </option>
                                @endforeach
                            </select>

                            @error('ibu_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama Balita -->
                        <div class="mb-3">
                            <label class="form-label">Nama Balita</label>
                            <input type="text" name="nama"
                                class="form-control"
                                value="{{ old('nama', $balita->nama) }}"
                                required>

                            @error('nama')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- NIK -->
                        <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik"
                                class="form-control"
                                maxlength="16"
                                value="{{ old('nik', $balita->nik) }}">

                            @error('nik')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih Jenis Kelamin</option>

                                <option value="L"
                                    {{ old('jenis_kelamin', $balita->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="P"
                                    {{ old('jenis_kelamin', $balita->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>

                            @error('jenis_kelamin')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                class="form-control"
                                value="{{ old('tanggal_lahir', $balita->tanggal_lahir) }}"
                                required>

                            @error('tanggal_lahir')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="mb-4">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                class="form-control"
                                rows="3"
                                required>{{ old('alamat', $balita->alamat) }}</textarea>

                            @error('alamat')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('balita.index') }}"
                                class="btn btn-secondary">
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

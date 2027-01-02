<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold">Edit Sesi Pertemuan</h2>
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('sesi-pertemuan.update', $sesi) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Sesi</label>
                        <input type="text" name="nama_sesi" class="form-control"
                               value="{{ old('nama_sesi', $sesi->nama_sesi) }}" required>
                        @error('nama_sesi') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pertemuan</label>
                        <input type="date" name="tanggal_pertemuan" class="form-control"
                               value="{{ old('tanggal_pertemuan', $sesi->tanggal_pertemuan->format('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Pemeriksaan</label>
                        <select name="jenis_pemeriksaan" class="form-select">
                            @foreach(['ibu_hamil' => 'Ibu Hamil', 'balita' => 'Balita', 'keduanya' => 'Keduanya'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('jenis_pemeriksaan', $sesi->jenis_pemeriksaan) == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Sesi</label>
                        <select name="status_sesi" class="form-select">
                            @foreach(['direncanakan' => 'Direncanakan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status_sesi', $sesi->status_sesi) == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control">{{ old('keterangan', $sesi->keterangan) }}</textarea>
                    </div>

                    <button class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('sesi-pertemuan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

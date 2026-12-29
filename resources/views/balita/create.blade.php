
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-semibold text-dark mb-0">
            Tambah Data Balita
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="mb-4">Form Pendaftaran Balita</h5>

                    <form action="{{ route('balita.store') }}" method="POST">
                        @csrf

                        <!-- Pencarian dan Pemilihan Ibu -->
                        <div class="mb-3">
                            <label class="form-label">Nama Ibu</label>

                            <input
                                type="text"
                                id="cariIbu"
                                class="form-control"
                                placeholder="Ketik nama ibu..."
                                autocomplete="off"
                                value="{{ old('ibu_id') ? optional($ibus->firstWhere('id', old('ibu_id')))->nama : '' }}"
                                required
                            >

                            <input
                                type="hidden"
                                name="ibu_id"
                                id="ibu_id"
                                value="{{ old('ibu_id') }}"
                            >

                            <div id="hasilIbu"
                                class="list-group mt-1"
                                style="display: none; max-height: 200px; overflow-y: auto;">
                                @foreach($ibus as $ibu)
                                    <button
                                        type="button"
                                        class="list-group-item list-group-item-action pilihan-ibu"
                                        data-id="{{ $ibu->id }}"
                                        data-nama="{{ $ibu->nama }}">
                                        {{ $ibu->nama }}
                                    </button>
                                @endforeach
                            </div>

                            <small id="statusIbu" class="text-muted">
                                Ketik nama ibu, kemudian pilih dari daftar.
                            </small>

                            @error('ibu_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Balita</label>
                            <input type="text" name="nama"
                                class="form-control"
                                value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik"
                                class="form-control" maxlength="16"
                                value="{{ old('nik') }}">
                            @error('nik')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                class="form-select" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                class="form-control"
                                value="{{ old('tanggal_lahir') }}" required>
                            @error('tanggal_lahir')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                class="form-control" rows="3"
                                required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cariIbu = document.getElementById('cariIbu');
            const ibuId = document.getElementById('ibu_id');
            const hasilIbu = document.getElementById('hasilIbu');
            const statusIbu = document.getElementById('statusIbu');
            const pilihanIbu = document.querySelectorAll('.pilihan-ibu');

            cariIbu.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();

                ibuId.value = '';
                statusIbu.textContent = 'Pilih nama ibu dari daftar.';
                let jumlahHasil = 0;

                pilihanIbu.forEach(function (item) {
                    const nama = item.dataset.nama.toLowerCase();
                    const cocok = keyword !== '' && nama.includes(keyword);

                    item.style.display = cocok ? 'block' : 'none';

                    if (cocok) jumlahHasil++;
                });

                hasilIbu.style.display =
                    keyword !== '' && jumlahHasil > 0 ? 'block' : 'none';

                if (keyword !== '' && jumlahHasil === 0) {
                    statusIbu.textContent = 'Nama ibu tidak ditemukan.';
                }
            });

            pilihanIbu.forEach(function (item) {
                item.addEventListener('click', function () {
                    cariIbu.value = this.dataset.nama;
                    ibuId.value = this.dataset.id;

                    hasilIbu.style.display = 'none';
                    statusIbu.textContent = 'Ibu berhasil dipilih: ' + this.dataset.nama;
                });
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('#cariIbu') &&
                    !event.target.closest('#hasilIbu')) {
                    hasilIbu.style.display = 'none';
                }
            });
        });
    </script>
</x-app-layout>

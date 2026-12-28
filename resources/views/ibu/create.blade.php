
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Ibu
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-6">
                    Form Pendaftaran Ibu
                </h3>

                <form action="{{ route('ibu.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Nama Lengkap</label>
                        <input type="text" name="nama"
                            value="{{ old('nama') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>
                        @error('nama')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">NIK</label>
                        <input type="text" name="nik" maxlength="16"
                            value="{{ old('nik') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>
                        @error('nik')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Alamat</label>
                        <textarea name="alamat" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Nomor HP</label>
                        <input type="text" name="no_hp"
                            value="{{ old('no_hp') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>
                        @error('no_hp')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Tanggal HPL</label>
                        <input type="date" name="tanggal_hpt"
                            value="{{ old('tanggal_hpt') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('tanggal_hpt')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">Status Kehamilan</label>
                        <select name="status_kehamilan"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>
                            <option value="">Pilih Status</option>
                            <option value="1" {{ old('status_kehamilan') == '1' ? 'selected' : '' }}>
                                Hamil
                            </option>
                            <option value="0" {{ old('status_kehamilan') == '0' ? 'selected' : '' }}>
                                Tidak Hamil
                            </option>
                        </select>
                        @error('status_kehamilan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md">
                            Simpan Data
                        </button>

                        <a href="{{ route('ibu.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-md">
                            Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

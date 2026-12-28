
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-semibold text-dark mb-0">
            Data Balita
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Daftar Data Balita</h5>

                        <a href="{{ route('balita.create') }}" class="btn btn-primary btn-sm">
                            + Tambah Data Balita
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('balita.index') }}" method="GET" class="mb-3">
                        <div class="d-flex gap-2 align-items-center">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                style="width: 390px; flex: none;"
                                placeholder="Cari nama atau NIK balita..."
                                value="{{ request('search') }}"
                            >

                            <button type="submit" class="btn btn-success">
                                Cari
                            </button>

                            <a href="{{ route('balita.index') }}" class="btn btn-secondary">
                                Reset
                            </a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Balita</th>
                                    <th>NIK</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Nama Ibu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($balitas as $balita)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $balita->nama }}</td>
                                        <td>{{ $balita->nik ?? '-' }}</td>
                                        <td>
                                            {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>
                                        <td>{{ $balita->tanggal_lahir }}</td>
                                        <td>{{ $balita->ibu->nama ?? '-' }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('balita.show', $balita->id) }}"
                                                   class="btn btn-info btn-sm">
                                                    Detail
                                                </a>

                                                <a href="{{ route('balita.edit', $balita->id) }}"
                                                   class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>

                                                <form action="{{ route('balita.destroy', $balita->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Data balita tidak ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $balitas->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

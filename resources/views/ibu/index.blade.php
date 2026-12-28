
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-semibold text-dark mb-0">
            Data Ibu
        </h2>
    </x-slot>

    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-semibold mb-0">Daftar Data Ibu</h5>

                    <a href="{{ route('ibu.create') }}" class="btn btn-primary">
                        + Tambah Data Ibu
                    </a>
                </div>

                <form action="{{ route('ibu.index') }}" method="GET"
                    class="row g-2 mb-4">

                    <div class="col-md-5">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau NIK ibu..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-success">
                            Cari
                        </button>
                    </div>

                    <div class="col-auto">
                        <a href="{{ route('ibu.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Tanggal Lahir</th>
                                <th>No. HP</th>
                                <th>Status Kehamilan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($ibus as $ibu)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $ibu->nama }}</td>
                                    <td>{{ $ibu->nik }}</td>
                                    <td>{{ $ibu->tanggal_lahir }}</td>
                                    <td>{{ $ibu->no_hp }}</td>

                                    <td>
                                        @if($ibu->status_kehamilan)
                                            <span class="badge bg-success">Hamil</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Hamil</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('ibu.show', $ibu->id) }}"
                                                class="btn btn-info btn-sm text-white">
                                                Detail
                                            </a>

                                            <a href="{{ route('ibu.edit', $ibu->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('ibu.destroy', $ibu->id) }}"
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
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Data ibu tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

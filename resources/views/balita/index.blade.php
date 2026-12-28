<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Balita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Balita</h3>
        <a href="{{ route('balita.create') }}" class="btn btn-primary">
            + Tambah Balita
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('balita.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                placeholder="Cari nama atau NIK balita..."
                value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary">Cari</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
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
                            <td>{{ $balita->jenis_kelamin }}</td>
                            <td>{{ $balita->tanggal_lahir }}</td>
                            <td>{{ $balita->ibu->nama ?? '-' }}</td>
                            <td>
                                <a href="{{ route('balita.show', $balita->id) }}"
                                    class="btn btn-info btn-sm">Detail</a>

                                <a href="{{ route('balita.edit', $balita->id) }}"
                                    class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('balita.destroy', $balita->id) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data balita.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('ibu.index') }}" class="btn btn-secondary mt-3">
        Kembali ke Data Ibu
    </a>
</div>

</body>
</html>

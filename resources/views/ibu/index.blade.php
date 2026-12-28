
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ibu - Posyandu Stunting</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #198754;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .search-form {
            display: flex;
            gap: 8px;
            margin-top: 20px;
        }

        .search-form input {
            padding: 9px;
            width: 280px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .reset {
            background: #6c757d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e8f3ed;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .edit {
            background: #ffc107;
            color: black;
        }

        .delete {
            background: #dc3545;
        }

        .success {
            background: #d1e7dd;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Ibu</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('ibu.create') }}" class="btn">
        + Tambah Data Ibu
    </a>

    <form action="{{ route('ibu.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Cari nama atau NIK ibu..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn">Cari</button>

        <a href="{{ route('ibu.index') }}" class="btn reset">Reset</a>
    </form>

    <table>
        <thead>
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
                    <td>{{ $ibu->status_kehamilan ? 'Hamil' : 'Tidak Hamil' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('ibu.show', $ibu->id) }}" class="btn">
                                Detail
                            </a>

                            <a href="{{ route('ibu.edit', $ibu->id) }}" class="btn edit">
                                Edit
                            </a>

                            <form action="{{ route('ibu.destroy', $ibu->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Data ibu tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>

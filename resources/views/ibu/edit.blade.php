<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Data Ibu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Detail Data Ibu</h4>
        </div>

        <div class="card-body">
            <p><strong>Nama:</strong> {{ $ibu->nama }}</p>
            <p><strong>NIK:</strong> {{ $ibu->nik }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ $ibu->tanggal_lahir }}</p>
            <p><strong>Alamat:</strong> {{ $ibu->alamat }}</p>
            <p><strong>No. HP:</strong> {{ $ibu->no_hp }}</p>
            <p><strong>Tanggal HPT:</strong> {{ $ibu->tanggal_hpt ?? '-' }}</p>
            <p><strong>Status Kehamilan:</strong>
                {{ $ibu->status_kehamilan ? 'Hamil' : 'Tidak Hamil' }}
            </p>

            <hr>

            <h5>Data Balita</h5>

            @forelse ($ibu->balitas as $balita)
                <p>{{ $balita->nama }} - {{ $balita->tanggal_lahir }}</p>
            @empty
                <p>Belum ada data balita.</p>
            @endforelse

            <a href="{{ route('ibu.index') }}" class="btn btn-secondary mt-3">
                Kembali
            </a>
        </div>
    </div>
</div>

</body>
</html>

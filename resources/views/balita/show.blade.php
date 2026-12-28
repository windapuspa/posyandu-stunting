
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Data Balita</title>
</head>
<body>
    <h2>Detail Data Balita</h2>

    <p><strong>Nama Balita:</strong> {{ $balita->nama }}</p>
    <p><strong>NIK:</strong> {{ $balita->nik ?? '-' }}</p>
    <p><strong>Jenis Kelamin:</strong> {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
    <p><strong>Tanggal Lahir:</strong> {{ $balita->tanggal_lahir }}</p>
    <p><strong>Alamat:</strong> {{ $balita->alamat }}</p>
    <p><strong>Nama Ibu:</strong> {{ $balita->ibu->nama ?? '-' }}</p>

    <a href="{{ route('balita.index') }}">Kembali</a>
</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Ibu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background: #198754;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #6c757d;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Form Pendaftaran Ibu</h2>

    <form action="{{ route('ibu.store') }}" method="POST">
        @csrf

        <label>User ID</label>
        <input type="number" name="user_id" value="{{ old('user_id') }}" required>
        @error('user_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>
        @error('nama')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>NIK</label>
        <input type="text" name="nik" maxlength="16" value="{{ old('nik') }}" required>
        @error('nik')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
        @error('tanggal_lahir')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Alamat</label>
        <textarea name="alamat" required>{{ old('alamat') }}</textarea>
        @error('alamat')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nomor HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" required>
        @error('no_hp')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Tanggal HPL</label>
        <input type="date" name="tanggal_hpt" value="{{ old('tanggal_hpt') }}">
        @error('tanggal_hpt')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Status Kehamilan</label>
        <select name="status_kehamilan" required>
            <option value="">Pilih Status</option>
            <option value="1">Hamil</option>
            <option value="0">Tidak Hamil</option>
        </select>
        @error('status_kehamilan')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Simpan Data</button>
        <a href="{{ route('ibu.index') }}" class="back">Kembali</a>
    </form>
</div>
</body>
</html>

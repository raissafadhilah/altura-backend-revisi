<!DOCTYPE html>
<html>
<head>
    <title>Tambah Gunung</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"],
        textarea {
            width: 100%;
            max-width: 500px;
            padding: 8px;
            box-sizing: border-box;
        }
        input[type="file"] {
            margin-top: 5px;
        }
        .button-group {
            margin-top: 20px;
        }
        .button-group button,
        .button-group a button {
            padding: 10px 20px;
            font-size: 16px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <h2>Tambah Gunung</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.gunung.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Gunung:</label>
        <input type="text" name="nama_gunung" value="{{ old('nama_gunung') }}" required>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>

        <label>Tips Pendakian:</label>
        <textarea name="tips" rows="3" required>{{ old('tips') }}</textarea>

        <label>Cuaca (opsional):</label>
        <input type="text" name="cuaca" value="{{ old('cuaca') }}">

        <label>Estimasi Waktu Pendakian:</label>
        <input type="text" name="estimasi_pendakian" value="{{ old('estimasi_pendakian') }}" required>

        <label>Latitude:</label>
        <input type="text" name="latitude" value="{{ old('latitude', '-6.5908') }}">

        <label>Longitude:</label>
        <input type="text" name="longitude" value="{{ old('longitude', '107.2206') }}">

        <label>Foto Gunung:</label>
        <input type="file" name="foto">

        <label>Foto View 1:</label>
        <input type="file" name="foto_view1">

        <label>Foto View 2:</label>
        <input type="file" name="foto_view2">

        <label>Foto View 3:</label>
        <input type="file" name="foto_view3">

        <label>Foto View 4:</label>
        <input type="file" name="foto_view4">

        <label>Foto View 5:</label>
        <input type="file" name="foto_view5">

        <div class="button-group">
            <button type="submit">Simpan</button>
            <a href="{{ route('admin.gunung.index') }}"><button type="button">Kembali</button></a>
        </div>
    </form>
</body>
</html>

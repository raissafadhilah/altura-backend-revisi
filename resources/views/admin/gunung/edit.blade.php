<!DOCTYPE html>
<html>
<head>
    <title>Edit Gunung - Admin</title>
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
        input[type="text"], textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        input[type="file"] {
            margin-top: 5px;
        }
        button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #1976d2;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #125aa2;
        }
        .current-photo img {
            margin-top: 5px;
            border-radius: 6px;
        }
        .current-photo {
            margin-bottom: 10px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <h2>Edit Gunung: {{ $gunung->nama_gunung }}</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.gunung.update', $gunung->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Gunung</label>
        <input type="text" name="nama_gunung" value="{{ old('nama_gunung', $gunung->nama_gunung) }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $gunung->deskripsi) }}</textarea>

        <label>Tips</label>
        <textarea name="tips" rows="3">{{ old('tips', $gunung->tips) }}</textarea>

        <label>Latitude</label>
        <input type="text" name="latitude" value="{{ old('latitude', $gunung->latitude) }}">

        <label>Longitude</label>
        <input type="text" name="longitude" value="{{ old('longitude', $gunung->longitude) }}">

        <label>Estimasi Pendakian</label>
        <input type="text" name="estimasi_pendakian" value="{{ old('estimasi_pendakian', $gunung->estimasi_pendakian) }}">

        <!-- Foto utama -->
        <label>Foto Gunung</label>
        <input type="file" name="foto">
        @if($gunung->foto)
            <div class="current-photo">
                <p>Foto Saat Ini:</p>
                <img src="{{ asset('storage/'.$gunung->foto) }}" width="150">
            </div>
        @endif

        <!-- 5 Foto View -->
        @foreach(range(1,5) as $i)
            @php $field = "foto_view".$i; @endphp

            <label>Foto View {{ $i }}</label>
            <input type="file" name="foto_view{{ $i }}">

            @if($gunung->$field)
                <div class="current-photo">
                    <p>Foto View {{ $i }} Saat Ini:</p>
                    <img src="{{ asset('storage/'.$gunung->$field) }}" width="150">
                </div>
            @endif
        @endforeach

        <button type="submit">Update</button>
    </form>

    <p style="margin-top:20px;">
        <a href="{{ route('admin.gunung.index') }}">← Kembali ke Daftar Gunung</a>
    </p>
</body>
</html>

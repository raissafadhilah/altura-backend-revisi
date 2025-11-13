<!DOCTYPE html>
<html>
<head>
    <title>Daftar Gunung </title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .card-container { display: flex; flex-wrap: wrap; gap: 20px; }
        .card { border: 1px solid #ddd; border-radius: 8px; width: 250px; overflow: hidden; box-shadow: 2px 2px 8px rgba(0,0,0,0.1); }
        .card img { width: 100%; height: 150px; object-fit: cover; }
        .card-body { padding: 10px; }
        .card-body h3 { margin: 0 0 5px 0; font-size: 18px; }
        .card-body p { margin: 5px 0; font-size: 14px; color: #555; }
        .btn { display: inline-block; padding: 5px 10px; background: #1976d2; color: #fff; border-radius: 4px; text-decoration: none; margin-top: 5px; }
        .btn:hover { background: #125aa2; }
    </style>
</head>
<body>
    <h1>Daftar Gunung</h1>
    <div class="card-container">
        @foreach($gunungs as $gunung)
            <div class="card">
                <img src="{{ asset('storage/'.$gunung->foto) }}" alt="{{ $gunung->nama_gunung }}">
                <div class="card-body">
                    <h3>{{ $gunung->nama_gunung }}</h3>
                    <p>Estimasi Pendakian: {{ $gunung->estimasi_pendakian ?? '-' }}</p>
                    <a href="{{ route('user.gunung.show', $gunung->id) }}" class="btn">Detail</a>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>

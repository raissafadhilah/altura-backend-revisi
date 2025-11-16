<!DOCTYPE html>
<html>
<head>
    <title>{{ $gunung->nama_gunung }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            line-height: 1.6;
        }
        img { 
            max-width: 400px; 
            border-radius: 8px; 
            display: block;
            margin-bottom: 15px;
        }
        .gallery img {
            max-width: 230px;
            border-radius: 6px;
            margin-right: 10px;
            display: inline-block;
        }
        .back { 
            margin-top: 20px; 
            display: inline-block; 
            text-decoration: none; 
            color: #1976d2; 
            font-weight: bold;
        }
        .back:hover { 
            text-decoration: underline; 
        }
        .info { 
            margin-bottom: 10px; 
        }
        .label { 
            font-weight: bold; 
        }
    </style>
</head>
<body>
    <h1>{{ $gunung->nama_gunung }}</h1>

    @if($gunung->foto)
        <img src="{{ asset('storage/'.$gunung->foto) }}" alt="{{ $gunung->nama_gunung }}">
    @else
        <p>Tidak ada foto tersedia</p>
    @endif

    <h3>Foto View</h3>
    <div class="gallery">
        @foreach(range(1,5) as $i)
            @php $field = "foto_view$i"; @endphp
            @if($gunung->$field)
                <img src="{{ asset('storage/'.$gunung->$field) }}" alt="View {{ $i }}">
            @endif
        @endforeach
    </div>

    <div class="info"><span class="label">Deskripsi:</span> {{ $gunung->deskripsi ?? '-' }}</div>
    <div class="info"><span class="label">Tips:</span> {{ $gunung->tips ?? '-' }}</div>
    <div class="info"><span class="label">Cuaca:</span> {{ $cuaca ?? '-' }}</div>
    <div class="info"><span class="label">Suhu:</span> {{ $suhu ?? '-' }} °C</div>
    <div class="info"><span class="label">Latitude:</span> {{ $gunung->latitude ?? '-' }}</div>
    <div class="info"><span class="label">Longitude:</span> {{ $gunung->longitude ?? '-' }}</div>
    <div class="info"><span class="label">Estimasi Pendakian:</span> {{ $gunung->estimasi_pendakian ?? '-' }}</div>

    <a href="{{ route('user.gunung.index') }}" class="back">← Kembali ke Daftar Gunung</a>
</body>
</html>

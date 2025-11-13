<!DOCTYPE html>
<html>
<head>
    <title>Daftar Gunung - Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h2>Daftar Gunung</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @isset($weather)
        <div style="background:#e3f2fd;padding:10px;border-radius:8px;margin-bottom:15px;">
            <h3>🌤️ Cuaca Gunung Gede (Contoh)</h3>
            <p><strong>Suhu:</strong> {{ $weather['main']['temp'] ?? '-' }}°C</p>
            <p><strong>Kelembapan:</strong> {{ $weather['main']['humidity'] ?? '-' }}%</p>
            <p><strong>Kondisi:</strong> {{ $weather['weather'][0]['description'] ?? '-' }}</p>
        </div>
    @endisset

    <a href="{{ route('admin.gunung.create') }}"><button>Tambah</button></a>
    <a href="{{ route('admin.logout') }}"><button>Logout</button></a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top:15px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Gunung</th>
                <th>Foto</th>
                <th>Deskripsi</th>
                <th>Tips</th>
                <th>Estimasi Pendakian</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Cuaca</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gunungs as $index => $gunung)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $gunung->nama_gunung }}</td>
                    <td>
                        @if($gunung->foto)
                            <img src="{{ asset('storage/'.$gunung->foto) }}" width="100">
                        @else
                            Tidak ada foto
                        @endif
                    </td>
                    <td>{{ Str::limit($gunung->deskripsi, 50) }}</td>
                    <td>{{ Str::limit($gunung->tips, 50) }}</td>
                    <td>{{ $gunung->estimasi_pendakian ?? '-' }}</td>
                    <td>{{ $gunung->latitude ?? '-' }}</td>
                    <td>{{ $gunung->longitude ?? '-' }}</td>
                    <td id="cuaca-{{ $gunung->id }}">Memuat...</td>
                    <td>
                        <a href="{{ route('admin.gunung.edit', $gunung->id) }}"><button>Edit</button></a>
                        <form action="{{ route('admin.gunung.destroy', $gunung->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const gunungs = @json($gunungs);

        function renderWeatherCell(id, data) {
            const el = document.getElementById('cuaca-' + id);
            if (!el) return;
            if (data.error) {
                el.innerHTML = '<em style="color:red;">' + data.error + '</em>';
                return;
            }
            const icon = data.icon ? `<img src="https://openweathermap.org/img/wn/${data.icon}.png" alt=""> ` : '';
            el.innerHTML = `${icon}<b>${data.description ?? '-'}</b><br>
                            🌡 ${data.temp ?? '-'}°C<br>
                            💧 ${data.humidity ?? '-'}%<br>
                            💨 ${data.wind ?? '-'} m/s`;
        }

        gunungs.forEach(g => {
            const id = g.id;
            const cell = document.getElementById('cuaca-' + id);
            if (!cell) return;

            if (g.latitude && g.longitude) {
                fetch(`/admin/gunung/${id}/weather`)
                    .then(r => r.json())
                    .then(json => renderWeatherCell(id, json))
                    .catch(() => renderWeatherCell(id, { error: 'Gagal koneksi' }));
            } else {
                cell.innerHTML = '<span style="color:gray;">(Belum ada koordinat)</span>';
            }
        });
    </script>
</body>
</html>

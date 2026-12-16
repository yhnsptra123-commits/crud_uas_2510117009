<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kamar Hotel</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        h2, p { text-align: center; margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 7px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; }
        img.thumb { width: 65px; height: 45px; object-fit: cover; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA KAMAR HOTEL</h2>
    <p>UAS Rekayasa Web | Yohan Saputra (2510117009)</p>
    <hr>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Kamar</th>
                <th>Gambar</th>
                <th>Tipe Kamar</th>
                <th>Harga / Malam</th>
                <th>Fasilitas</th>
                <th>Status</th>
                <th>Kapasitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kamars as $index => $kamar)
                @php
                    $gambarPath = $kamar->gambar ? public_path('storage/' . $kamar->gambar) : null;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kamar->id_kamar }}</td>
                    <td>
                        @if($gambarPath && file_exists($gambarPath))
                            <img src="{{ $gambarPath }}" alt="{{ $kamar->tipe_kamar }}" class="thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $kamar->tipe_kamar }}</td>
                    <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                    <td>{{ $kamar->fasilitas }}</td>
                    <td>{{ $kamar->status }}</td>
                    <td>{{ $kamar->kapasitas_orang }} Orang</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data kamar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Hotel - Informasi Kamar | 2510117009</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 80px 0;
        }
        .card-kamar {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-kamar:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1) !important;
        }
        .card-kamar img {
            height: 220px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-building"></i> Grand Hotel
        </a>
        <div class="ms-auto d-flex gap-2">
            @auth
                <a href="{{ route('kamar.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-speedometer2"></i> Dashboard Admin
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-in-right"></i> Login Admin
                </a>
            @endauth
        </div>
    </div>
</nav>

<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Kenyamanan Menginap Terbaik</h1>
        <p class="lead mb-0">Temukan pilihan kamar hotel eksklusif dengan fasilitas lengkap &amp; harga terbaik.</p>
    </div>
</section>

<main class="container my-5 flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Daftar Kamar Hotel</h3>
        <span class="badge bg-primary fs-6">{{ $kamars->count() }} Kamar</span>
    </div>

    <div class="row g-4">
        @forelse($kamars as $kamar)
            <div class="col-md-4">
                <div class="card card-kamar h-100 shadow-sm border-0">
                    @php
                        $disk = \Illuminate\Support\Facades\Storage::disk('public');
                        $nama = basename(str_replace('\\', '/', trim((string) $kamar->gambar)));
                        $foto = null;
                        $contoh = false;

                        // Periksa disk Laravel langsung agar tetap berfungsi tanpa public/storage.
                        if (preg_match('/\A[\w.-]+\.(?:jpe?g|png|webp)\z/i', $nama)
                            && $disk->exists('kamar/' . $nama)) {
                            $foto = $nama;
                        } elseif (preg_match('/\Akmr-00[1-5]\z/i', (string) $kamar->id_kamar)) {
                            // Lima berkas contoh di repo memang memiliki ekstensi .jpg.jpg.
                            $namaContoh = strtolower($kamar->id_kamar) . '.jpg.jpg';
                            if ($disk->exists('kamar/' . $namaContoh)) {
                                $foto = $namaContoh;
                                $contoh = true;
                            }
                        }
                    @endphp
                    @if($foto)
                        <div class="position-relative">
                            <img src="{{ asset('storage/kamar/' . rawurlencode($foto)) }}"
                                 class="card-img-top" alt="{{ $kamar->tipe_kamar }}">
                            @if($contoh)
                                <span class="badge bg-dark position-absolute bottom-0 start-0 m-2">Foto contoh</span>
                            @endif
                        </div>
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                            <span><i class="bi bi-image fs-2"></i> Tidak Ada Gambar</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">{{ $kamar->id_kamar }}</span>
                            @if($kamar->status == 'Tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @elseif($kamar->status == 'Terisi')
                                <span class="badge bg-danger">Terisi</span>
                            @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            @endif
                        </div>

                        <h5 class="card-title fw-bold">{{ $kamar->tipe_kamar }}</h5>
                        <h6 class="text-primary fw-bold mb-3">
                            Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}
                            <small class="text-muted fw-normal">/ malam</small>
                        </h6>

                        <p class="mb-2 small">
                            <i class="bi bi-people-fill text-primary"></i>
                            <strong>Kapasitas:</strong> {{ $kamar->kapasitas_orang }} Orang
                        </p>
                        <p class="card-text small text-muted mb-0">
                            <i class="bi bi-stars text-warning"></i>
                            <strong>Fasilitas:</strong> {{ $kamar->fasilitas }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="alert alert-info mb-0">
                    Belum ada data kamar yang tersedia saat ini. Silakan login sebagai admin untuk menambah data kamar.
                </div>
            </div>
        @endforelse
    </div>
</main>

<footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>&copy; 2026 UAS Rekayasa Web - Yohan Saputra (2510117009)</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
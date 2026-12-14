<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LabInventory - Data Peralatan Laboratorium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(135deg, #0f766e 0%, #0ea5e9 100%);
            color: white;
            border-radius: 0 0 2rem 2rem;
        }
        .equipment-card {
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(15, 118, 110, .08);
            transition: .2s ease;
        }
        .equipment-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 35px rgba(15, 118, 110, .14);
        }
        .equipment-img {
            height: 190px;
            object-fit: cover;
            background: #e2e8f0;
        }
    </style>
</head>
<body class="bg-light">

<section class="hero py-5 mb-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-dark mb-3">UAS Rekayasa Web</span>
                <h1 class="fw-bold display-6 mb-3">Data Peralatan Laboratorium</h1>
                <p class="lead mb-1">
                    Aplikasi informasi inventaris peralatan lab kampus.
                </p>
                <p class="mb-0 opacity-75">
                    Adam Burhanudin Lubis — NIM 251011700310
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <a href="{{ route('login') }}" class="btn btn-light btn-lg">
                    Login Admin
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Daftar Peralatan</h4>
            <small class="text-muted">Data publik yang dapat diakses tanpa login</small>
        </div>
    </div>

    <div class="row g-4">
        @forelse($alats as $alat)
            <div class="col-md-6 col-lg-4">
                <div class="card equipment-card h-100">
                    @if($alat->gambar)
                        <img src="{{ asset('storage/' . $alat->gambar) }}"
                             class="card-img-top equipment-img" alt="{{ $alat->nama_alat }}">
                    @else
                        <img src="https://placehold.co/600x400/e2e8f0/475569?text=No+Image"
                             class="card-img-top equipment-img" alt="No Image">
                    @endif

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-dark">{{ $alat->id_alat }}</span>
                            @php
                                $badge = match($alat->kondisi) {
                                    'Baik' => 'bg-success',
                                    'Rusak Ringan' => 'bg-warning text-dark',
                                    'Rusak Berat' => 'bg-danger',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $alat->kondisi }}</span>
                        </div>

                        <h5 class="fw-bold mb-1">{{ $alat->nama_alat }}</h5>
                        <p class="text-muted small mb-3">{{ $alat->jenis }}</p>

                        <div class="small text-secondary">
                            <div><strong>Lokasi:</strong> {{ $alat->lokasi }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada data peralatan laboratorium.
                </div>
            </div>
        @endforelse
    </div>
</div>

<footer class="py-4 text-center text-muted small">
    &copy; {{ date('Y') }} LabInventory — Adam Burhanudin Lubis / 251011700310
</footer>

</body>
</html>
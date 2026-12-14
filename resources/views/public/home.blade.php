@extends('layouts.public')

@section('title', 'LabMart — Toko Peralatan Laboratorium')

@section('content')

<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="category-chip mb-3" style="background:rgba(255,255,255,.2);color:#fff;">
                    <i class="bi bi-star-fill me-1"></i> Toko Terpercaya
                </span>
                <h1 class="fw-bold display-5 mb-3">
                    Lengkapi Kebutuhan Laboratorium Anda di <span style="color:#fef08a">LabMart</span>
                </h1>
                <p class="lead mb-4">
                    Peralatan laboratorium berkualitas tinggi untuk sekolah, kampus, research center, dan industri. Harga bersaing, kualitas terjamin.
                </p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('public.product') }}" class="btn btn-light btn-lg fw-bold">
                        <i class="bi bi-grid me-1"></i> Lihat Produk
                    </a>
                    <a href="{{ route('public.contact') }}" class="btn btn-outline-light btn-lg">Hubungi Kami</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="bi bi-thermometer-half" style="font-size:14rem;opacity:.25"></i>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-box-seam"></i></div>
                    <h5 class="fw-bold">{{ $totalProduk }}+</h5>
                    <p class="text-muted mb-0">Produk Tersedia</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-tags"></i></div>
                    <h5 class="fw-bold">{{ $totalKategori }}</h5>
                    <p class="text-muted mb-0">Kategori Produk</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-patch-check"></i></div>
                    <h5 class="fw-bold">{{ $kondisiBaik }}</h5>
                    <p class="text-muted mb-0">Unit Kondisi Baik</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title mb-2">Kenapa Belanja di LabMart?</h2>
            <p class="section-subtitle mb-0">Kami hadir untuk memenuhi kebutuhan peralatan laboratorium Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-shield-check"></i></div>
                    <h6 class="fw-bold">Kualitas Terjamin</h6>
                    <p class="small text-muted mb-0">Semua produk telah melalui seleksi kualitas ketat.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-truck"></i></div>
                    <h6 class="fw-bold">Pengiriman Cepat</h6>
                    <p class="small text-muted mb-0">Pesan online, kami kirim ke seluruh Indonesia.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-headset"></i></div>
                    <h6 class="fw-bold">Layanan Konsultasi</h6>
                    <p class="small text-muted mb-0">Tim kami siap membantu memilih produk terbaik.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center p-4">
                    <div class="feature-icon mb-3"><i class="bi bi-currency-dollar"></i></div>
                    <h6 class="fw-bold">Harga Bersaing</h6>
                    <p class="small text-muted mb-0">Harga terbaik untuk kualitas terbaik.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">Produk Terbaru</h2>
                <p class="section-subtitle mb-0">Pilihan peralatan laboratorium terbaru kami</p>
            </div>
            <a href="{{ route('public.product') }}" class="btn btn-outline-lm btn-sm">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @forelse($featured as $alat)
                <div class="col-md-6 col-lg-4">
                    <div class="product-card">
                        <a href="{{ route('public.product.show', $alat) }}" class="text-decoration-none text-reset">
                            @if($alat->gambar)
                                <img src="{{ asset('storage/' . $alat->gambar) }}" class="product-img w-100" alt="{{ $alat->nama_alat }}">
                            @else
                                <img src="https://placehold.co/600x400/e2e8f0/475569?text=No+Image" class="product-img w-100" alt="No Image">
                            @endif
                        </a>
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="category-chip">{{ $alat->jenis }}</span>
                                <span class="badge bg-dark">{{ $alat->id_alat }}</span>
                            </div>
                            <h6 class="fw-bold mb-1">
                                <a href="{{ route('public.product.show', $alat) }}" class="text-decoration-none text-dark">{{ $alat->nama_alat }}</a>
                            </h6>
                            <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($alat->deskripsi ?? 'Peralatan laboratorium berkualitas.', 60) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="price-tag">
                                    @if($alat->harga)
                                        Rp {{ number_format($alat->harga, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted small">Hubungi kami</span>
                                    @endif
                                </div>
                                <span class="badge bg-success">Stok: {{ $alat->stok ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">Belum ada produk tersedia.</div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 class="section-title mb-3">Siap Bekerja Sama dengan LabMart?</h2>
                <p class="text-muted mb-4">
                    Apakah Anda institusi pendidikan, perusahaan riset, atau laboratorium industri?
                    Kami siap menyediakan peralatan laboratorium sesuai kebutuhan Anda dengan konsultasi gratis.
                </p>
                <a href="{{ route('public.contact') }}" class="btn btn-primary-lm">
                    <i class="bi bi-chat-dots me-1"></i> Konsultasi Gratis
                </a>
            </div>
            <div class="col-lg-6">
                <div class="p-4 rounded-4" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                    <div class="row text-center g-3">
                        <div class="col-6">
                            <div class="feature-icon mb-2"><i class="bi bi-people"></i></div>
                            <h6 class="fw-bold mb-0">500+</h6>
                            <small class="text-muted">Pelanggan Puas</small>
                        </div>
                        <div class="col-6">
                            <div class="feature-icon mb-2"><i class="bi bi-award"></i></div>
                            <h6 class="fw-bold mb-0">5 Tahun</h6>
                            <small class="text-muted">Pengalaman</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@extends('layouts.public')

@section('title', $alat->nama_alat . ' — LabMart')

@section('content')

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.product') }}">Product</a></li>
                <li class="breadcrumb-item active">{{ $alat->nama_alat }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="product-card">
                    @if($alat->gambar)
                        <img src="{{ asset('storage/' . $alat->gambar) }}" class="w-100" style="object-fit:cover;max-height:400px" alt="{{ $alat->nama_alat }}">
                    @else
                        <img src="https://placehold.co/600x500/e2e8f0/475569?text=No+Image" class="w-100" style="object-fit:cover;max-height:400px" alt="No Image">
                    @endif
                </div>
            </div>
            <div class="col-lg-7">
                <span class="category-chip mb-2">{{ $alat->jenis }}</span>
                <h1 class="section-title mb-2">{{ $alat->nama_alat }}</h1>
                <p class="text-muted">ID Produk: <strong>{{ $alat->id_alat }}</strong></p>
                <h3 class="price-tag mb-3">
                    @if($alat->harga)
                        Rp {{ number_format($alat->harga, 0, ',', '.') }}
                    @else
                        Hubungi kami untuk harga
                    @endif
                </h3>
                <div class="d-flex gap-2 mb-3">
                    <span class="badge bg-dark">Kondisi: {{ $alat->kondisi }}</span>
                    <span class="badge bg-success">Stok: {{ $alat->stok ?? 0 }}</span>
                </div>
                <hr>
                <h6 class="fw-bold">Deskripsi Produk</h6>
                <p class="text-muted">{{ $alat->deskripsi ?? 'Peralatan laboratorium berkualitas dengan spesifikasi terbaik.' }}</p>
                <hr>
                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded">
                            <small class="text-muted d-block">Lokasi / Asal</small>
                            <strong>{{ $alat->lokasi }}</strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded">
                            <small class="text-muted d-block">Jenis</small>
                            <strong>{{ $alat->jenis }}</strong>
                        </div>
                    </div>
                </div>
                <a href="{{ route('public.contact') }}" class="btn btn-primary-lm">
                    <i class="bi bi-chat-dots me-1"></i> Pesan / Tanya Produk
                </a>
                <a href="{{ route('public.product') }}" class="btn btn-outline-lm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        @if($related->count() > 0)
            <hr class="my-5">
            <h3 class="section-title mb-4">Produk Terkait</h3>
            <div class="row g-4">
                @foreach($related as $item)
                    <div class="col-md-6 col-lg-3">
                        <div class="product-card">
                            <a href="{{ route('public.product.show', $item) }}" class="text-decoration-none text-reset">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="product-img w-100" alt="{{ $item->nama_alat }}">
                                @else
                                    <img src="https://placehold.co/600x400/e2e8f0/475569?text=No+Image" class="product-img w-100" alt="No Image">
                                @endif
                            </a>
                            <div class="p-3">
                                <h6 class="fw-bold mb-1">{{ $item->nama_alat }}</h6>
                                <div class="price-tag small">
                                    @if($item->harga)
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    @else
                                        Hubungi kami
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
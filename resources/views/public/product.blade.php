@extends('layouts.public')

@section('title', 'Product — LabMart')

@section('content')

<section class="py-5" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
    <div class="container">
        <h1 class="section-title mb-2">Produk Kami</h1>
        <p class="section-subtitle mb-0">Berbagai peralatan laboratorium berkualitas untuk kebutuhan Anda</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <form action="{{ route('public.product') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk...">
                    <button class="btn btn-primary-lm"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="col-md-6">
                <form action="{{ route('public.product') }}" method="GET">
                    <select name="jenis" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($jenisList as $jenis)
                            <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <p class="text-muted small mb-3">
            Menampilkan {{ $alats->count() }} produk
            @if(request('q')) untuk pencarian "<strong>{{ request('q') }}</strong>" @endif
        </p>

        <div class="row g-4">
            @forelse($alats as $alat)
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
                            <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($alat->deskripsi ?? 'Peralatan laboratorium berkualitas.', 70) }}</p>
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
                            <a href="{{ route('public.product.show', $alat) }}" class="btn btn-outline-lm btn-sm w-100 mt-3">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info text-center">Tidak ada produk yang cocok dengan pencarian Anda.</div></div>
            @endforelse
        </div>
    </div>
</section>

@endsection
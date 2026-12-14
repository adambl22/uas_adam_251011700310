@extends('layouts.public')

@section('title', 'About — LabMart')

@section('content')

<section class="hero-section">
    <div class="container position-relative text-center">
        <h1 class="fw-bold display-5 mb-3">Tentang LabMart</h1>
        <p class="lead mb-0">Mitra terpercaya untuk kebutuhan peralatan laboratorium Anda</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title mb-3">Siapa Kami?</h2>
                <p class="text-muted">
                    <strong>LabMart</strong> adalah toko peralatan laboratorium yang berdedikasi menyediakan produk-produk
                    berkualitas tinggi untuk mendukung kegiatan pendidikan, penelitian, dan industri di Indonesia.
                </p>
                <p class="text-muted">
                    Berdiri sejak tahun 2021, kami telah melayani ratusan institusi pendidikan, perusahaan riset, dan
                    laboratorium industri di seluruh Indonesia. Kami percaya bahwa kualitas alat laboratorium
                    menentukan kualitas hasil kerja dan penelitian.
                </p>
                <p class="text-muted mb-0">
                    Dengan komitmen pada kualitas, layanan, dan inovasi, kami terus berupaya menjadi mitra terbaik
                    bagi setiap kebutuhan laboratorium Anda.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                            <div class="feature-icon mb-2 mx-auto"><i class="bi bi-box-seam"></i></div>
                            <h4 class="fw-bold mb-0">{{ $totalProduk }}+</h4>
                            <small class="text-muted">Produk</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                            <div class="feature-icon mb-2 mx-auto"><i class="bi bi-tags"></i></div>
                            <h4 class="fw-bold mb-0">{{ $totalKategori }}</h4>
                            <small class="text-muted">Kategori</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                            <div class="feature-icon mb-2 mx-auto"><i class="bi bi-people"></i></div>
                            <h4 class="fw-bold mb-0">500+</h4>
                            <small class="text-muted">Pelanggan</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                            <div class="feature-icon mb-2 mx-auto"><i class="bi bi-award"></i></div>
                            <h4 class="fw-bold mb-0">5 Thn</h4>
                            <small class="text-muted">Pengalaman</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title mb-2">Visi & Misi</h2>
            <p class="section-subtitle">Arah dan tujuan kami</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-4 rounded-4 h-100" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                    <div class="feature-icon mb-3"><i class="bi bi-eye"></i></div>
                    <h5 class="fw-bold">Visi</h5>
                    <p class="text-muted mb-0">
                        Menjadi toko peralatan laboratorium terdepan di Indonesia yang menyediakan produk
                        berkualitas tinggi dengan layanan terbaik untuk mendukung kemajuan riset dan pendidikan.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 rounded-4 h-100" style="background:linear-gradient(135deg,#f0fdfa,#e0f2fe)">
                    <div class="feature-icon mb-3"><i class="bi bi-bullseye"></i></div>
                    <h5 class="fw-bold">Misi</h5>
                    <ul class="text-muted mb-0 small ps-3">
                        <li>Menyediakan peralatan laboratorium berkualitas terbaik</li>
                        <li>Memberikan konsultasi produk yang profesional</li>
                        <li>Menjaga kepuasan pelanggan melalui layanan prima</li>
                        <li>Menghadirkan produk inovatif dengan harga bersaing</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title mb-2">Tim Kami</h2>
            <p class="section-subtitle">Orang-orang di balik LabMart</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="text-center p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                         style="width:100px;height:100px;background:linear-gradient(135deg,#0f766e,#0ea5e9);color:#fff;font-size:2.5rem">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-0">Adam Burhanudin Lubis</h6>
                    <p class="text-muted small mb-2">Founder & Owner</p>
                    <p class="small text-muted mb-0">NIM 251011700310</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                         style="width:100px;height:100px;background:linear-gradient(135deg,#0f766e,#0ea5e9);color:#fff;font-size:2.5rem">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-0">Tim Penjualan</h6>
                    <p class="text-muted small mb-2">Sales & Marketing</p>
                    <p class="small text-muted mb-0">Melayani konsultasi produk</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                         style="width:100px;height:100px;background:linear-gradient(135deg,#0f766e,#0ea5e9);color:#fff;font-size:2.5rem">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-0">Tim Teknis</h6>
                    <p class="text-muted small mb-2">Technical Support</p>
                    <p class="small text-muted mb-0">Bantuan instalasi & perawatan</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
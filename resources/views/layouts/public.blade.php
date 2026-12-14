<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LabMart — Toko Peralatan Laboratorium')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root { --lm-primary:#0f766e; --lm-primary-dark:#0d5f59; --lm-accent:#0ea5e9; }
        body { font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#1e293b; background:#f8fafc; }
        .navbar-labmart { background:#fff; box-shadow:0 2px 12px rgba(15,118,110,.08); }
        .navbar-labmart .navbar-brand { font-weight:800; color:var(--lm-primary); letter-spacing:-.5px; }
        .navbar-labmart .brand-icon {
            display:inline-flex; align-items:center; justify-content:center;
            width:38px; height:38px; border-radius:10px;
            background:linear-gradient(135deg,var(--lm-primary),var(--lm-accent));
            color:#fff; margin-right:8px;
        }
        .navbar-labmart .nav-link { font-weight:500; color:#334155; padding:.5rem 1rem; }
        .navbar-labmart .nav-link:hover, .navbar-labmart .nav-link.active { color:var(--lm-primary); }
        .btn-primary-lm { background:var(--lm-primary); border-color:var(--lm-primary); color:#fff; font-weight:600; }
        .btn-primary-lm:hover { background:var(--lm-primary-dark); border-color:var(--lm-primary-dark); color:#fff; }
        .btn-outline-lm { border-color:var(--lm-primary); color:var(--lm-primary); font-weight:600; }
        .btn-outline-lm:hover { background:var(--lm-primary); color:#fff; }
        .hero-section {
            background:linear-gradient(135deg,#0f766e 0%,#0ea5e9 100%);
            color:#fff; padding:5rem 0; position:relative; overflow:hidden;
        }
        .hero-section::before {
            content:''; position:absolute; top:-50%; right:-10%;
            width:500px; height:500px; background:rgba(255,255,255,.08); border-radius:50%;
        }
        .hero-section::after {
            content:''; position:absolute; bottom:-30%; left:-5%;
            width:350px; height:350px; background:rgba(255,255,255,.06); border-radius:50%;
        }
        .product-card {
            border:0; border-radius:1rem; overflow:hidden; background:#fff;
            box-shadow:0 6px 24px rgba(15,23,42,.06); transition:all .25s ease; height:100%;
        }
        .product-card:hover { transform:translateY(-6px); box-shadow:0 16px 40px rgba(15,118,110,.14); }
        .product-img { height:200px; object-fit:cover; background:#e2e8f0; }
        .price-tag { color:var(--lm-primary); font-weight:700; font-size:1.15rem; }
        .section-title { font-weight:800; color:#0f172a; }
        .section-subtitle { color:#64748b; }
        .feature-icon {
            width:60px; height:60px; border-radius:16px;
            display:inline-flex; align-items:center; justify-content:center;
            font-size:1.5rem;
            background:linear-gradient(135deg,rgba(15,118,110,.12),rgba(14,165,233,.12));
            color:var(--lm-primary);
        }
        .category-chip {
            display:inline-block; padding:.4rem 1rem; border-radius:999px;
            background:rgba(15,118,110,.1); color:var(--lm-primary);
            font-weight:600; font-size:.85rem;
        }
        footer.site-footer { background:#0f172a; color:#cbd5e1; padding:3rem 0 1.5rem; }
        footer.site-footer h6 { color:#fff; font-weight:700; }
        footer.site-footer a { color:#cbd5e1; text-decoration:none; }
        footer.site-footer a:hover { color:#fff; }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-labmart sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('public.home') }}">
            <span class="brand-icon"><i class="bi bi-thermometer-half"></i></span>
            LabMart
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublic">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navPublic">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}"
                       href="{{ route('public.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.product*') ? 'active' : '' }}"
                       href="{{ route('public.product') }}">Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}"
                       href="{{ route('public.about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}"
                       href="{{ route('public.contact') }}">Contact</a>
                </li>
            </ul>

            <a href="{{ route('login') }}" class="btn btn-outline-lm btn-sm px-3">
                <i class="bi bi-shield-lock me-1"></i> Admin
            </a>
        </div>
    </div>
</nav>

@yield('content')

<footer class="site-footer mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h6 class="mb-3"><i class="bi bi-thermometer-half me-1"></i> LabMart</h6>
                <p class="small mb-2">Toko peralatan laboratorium terlengkap untuk kebutuhan pendidikan, penelitian, dan industri.</p>
                <p class="small mb-0">Adam Burhanudin Lubis — NIM 251011700310</p>
            </div>
            <div class="col-md-4">
                <h6 class="mb-3">Navigasi</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('public.home') }}">Home</a></li>
                    <li><a href="{{ route('public.product') }}">Product</a></li>
                    <li><a href="{{ route('public.about') }}">About</a></li>
                    <li><a href="{{ route('public.contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="mb-3">Kontak</h6>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-geo-alt me-2"></i>Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan</li>
                    <li><i class="bi bi-telephone me-2"></i>(021) 742 7010</li>
                    <li><i class="bi bi-envelope me-2"></i>info@labmart.id</li>
                    <li><i class="bi bi-clock me-2"></i>Senin – Jumat, 08.00 – 17.00 WIB</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center small">&copy; {{ date('Y') }} LabMart. UAS Rekayasa Web — Universitas Pamulang.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
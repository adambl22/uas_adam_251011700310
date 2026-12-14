<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LabInventory Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
        }
        .navbar-lab {
            background: linear-gradient(135deg, #0f766e, #0ea5e9);
        }
        .card-lab {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(15, 118, 110, .08);
        }
        .btn-lab {
            background: #0f766e;
            color: #fff;
        }
        .btn-lab:hover {
            background: #0d5f59;
            color: #fff;
        }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-lab shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('alat.index') }}">
            LabInventory
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('alat.index') }}">Data Peralatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('alat.create') }}">Tambah Alat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('alat.pdf') }}">Export PDF</a>
                </li>
            </ul>

            <form action="{{ route('logout') }}" method="POST" class="d-flex">
                @csrf
                <button class="btn btn-outline-light btn-sm">
                    Logout ({{ Auth::user()->username }})
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
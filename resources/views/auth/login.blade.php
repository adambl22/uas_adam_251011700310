<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - LabInventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #ccfbf1, #e0f2fe 50%, #f8fafc);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 20px 50px rgba(15, 118, 110, .15);
        }
        .brand-dot {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0f766e, #0ea5e9);
        }
    </style>
</head>
<body>
<div class="card login-card">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-dot"></div>
            <div>
                <h4 class="mb-0 fw-bold">LabInventory</h4>
                <small class="text-muted">Login Admin</small>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control"
                       value="{{ old('username') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100" style="background:#0f766e;border-color:#0f766e;">
                Login
            </button>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">
                Demo: <strong>admin</strong> / <strong>admin123</strong>
            </small>
        </div>
    </div>
</div>
</body>
</html>
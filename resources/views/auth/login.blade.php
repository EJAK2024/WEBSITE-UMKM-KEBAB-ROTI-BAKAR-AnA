<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #C0392B 0%, #922B21 55%, #2C2C2C 100%);
        }
        .login-card { max-width: 400px; width: 100%; }
        .brand-icon {
            width: 64px; height: 64px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 1rem;
            background: #C0392B; color: #fff;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="login-card px-3">
        <div class="card border-0 shadow-lg">
            <div class="card-body p-4 p-md-5">
                <div class="brand-icon mb-3">
                    <i class="bi bi-shop-window fs-2"></i>
                </div>
                <h1 class="h4 fw-bold text-center mb-1">SISTEM POS KEBAB&ROTI BAKAR AnA</h1>
                <p class="text-center text-secondary small mb-4">POS Kebab & Roti Bakar AnA</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.proses') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" autofocus required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="ingat_saya" id="ingatSaya">
                        <label class="form-check-label" for="ingatSaya">Ingat saya</label>
                    </div>
                    <button class="btn btn-danger w-100 fw-semibold" style="background:#C0392B;border-color:#C0392B;">Masuk</button>
                </form>
            </div>
        </div>
        <p class="text-center text-white-50 small mt-3 mb-0">Akun demo: <strong>owner</strong> / <strong>owner123</strong> &nbsp;·&nbsp; <strong>mamat</strong> / <strong>mamat123</strong></p>
    </div>
</body>
</html>

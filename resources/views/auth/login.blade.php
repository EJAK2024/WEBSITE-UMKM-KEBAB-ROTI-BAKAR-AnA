<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand: #C0392B;
            --brand-dark: #922B21;
            --accent: #F39C12;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.16);
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.28);
        }
        html, body { height: 100%; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f5f1ea;
            color-scheme: dark;
            background: linear-gradient(135deg, #1b1830 0%, #261f3f 40%, #3a2140 100%);
            background-attachment: fixed;
            overflow-x: hidden;
        }
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.45;
            z-index: 0;
            pointer-events: none;
        }
        .bg-blob-1 {
            width: 480px; height: 480px;
            top: -120px; left: -120px;
            background: radial-gradient(circle, rgba(192, 57, 43, 0.75), transparent 70%);
            animation: blobFloat 14s ease-in-out infinite;
        }
        .bg-blob-2 {
            width: 420px; height: 420px;
            bottom: -140px; right: -140px;
            background: radial-gradient(circle, rgba(243, 156, 18, 0.55), transparent 70%);
            animation: blobFloat 18s ease-in-out infinite reverse;
        }
        .bg-blob-3 {
            width: 380px; height: 380px;
            top: 40%; left: 55%;
            background: radial-gradient(circle, rgba(124, 77, 255, 0.5), transparent 70%);
            animation: blobFloat 16s ease-in-out infinite;
        }
        @keyframes blobFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(40px, 30px) scale(1.12); }
        }
        .login-card { max-width: 400px; width: 100%; position: relative; z-index: 1; }
        .brand-icon {
            width: 64px; height: 64px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 1.1rem;
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            color: #fff;
            margin: 0 auto;
            box-shadow: 0 8px 24px rgba(192, 57, 43, 0.4);
        }
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(22px) saturate(160%);
            -webkit-backdrop-filter: blur(22px) saturate(160%);
            border: 1px solid var(--glass-border);
            border-radius: 1.25rem;
            box-shadow: var(--glass-shadow);
        }
        .form-control, .input-group-text {
            background-color: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #f5f1ea;
            border-radius: 0.6rem;
        }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(192, 57, 43, 0.7);
            box-shadow: 0 0 0 0.2rem rgba(192, 57, 43, 0.25);
            color: #fff;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.45); }
        .input-group-text { color: rgba(255, 255, 255, 0.75); }
        .form-label { color: rgba(245, 241, 234, 0.66); font-weight: 600; }
        .form-check-input:checked { background-color: var(--brand); border-color: var(--brand); }
        .form-check-label { color: rgba(245, 241, 234, 0.66); }

        .liquid-btn {
            position: relative;
            overflow: hidden;
            border-radius: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
            box-shadow: 0 6px 20px rgba(192, 57, 43, 0.4);
            transition: transform 0.2s ease, box-shadow 0.25s ease;
        }
        .liquid-btn::after {
            content: '';
            position: absolute;
            z-index: 1;
            left: 50%;
            bottom: -60%;
            width: 240%;
            aspect-ratio: 1;
            border-radius: 42% 58% 55% 45% / 48% 45% 55% 52%;
            background: #fff;
            opacity: 0;
            pointer-events: none;
            transform: translateX(-50%);
            filter: blur(16px);
            transition: bottom 0.55s cubic-bezier(0.4, 0, 0.2, 1),
                        opacity 0.35s ease,
                        border-radius 0.9s ease;
        }
        .liquid-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(192, 57, 43, 0.5);
        }
        .liquid-btn:hover::after {
            bottom: -26%;
            opacity: 0.3;
            border-radius: 55% 45% 40% 60% / 55% 40% 60% 45%;
        }
        .liquid-btn:active { transform: translateY(0); }
        .liquid-btn:active::after { opacity: 0.45; }
        .liquid-btn > * { position: relative; z-index: 2; }
    </style>
</head>
<body>
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>
    <div class="bg-blob bg-blob-3"></div>

    <div class="login-card px-3">
        <div class="glass-card">
            <div class="card-body p-4 p-md-5">
                <div class="brand-icon mb-3">
                    <i class="bi bi-shop-window fs-2"></i>
                </div>
                <h1 class="h4 fw-bold text-center mb-1 text-white">SISTEM POS KEBAB&ROTI BAKAR AnA</h1>
                <p class="text-center small mb-4" style="color:rgba(245,241,234,0.6);">POS Kebab & Roti Bakar AnA</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small" style="background:rgba(231,76,60,0.15);border:1px solid rgba(231,76,60,0.4);color:#ffb0a8;">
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
                    <button class="liquid-btn w-100 py-2">Masuk</button>
                </form>
            </div>
        </div>
        <p class="text-center mt-3 mb-0 small" style="color:rgba(245,241,234,0.55);">Akun demo: <strong style="color:rgba(245,241,234,0.9);">owner</strong> / <strong style="color:rgba(245,241,234,0.9);">owner123</strong> &nbsp;·&nbsp; <strong style="color:rgba(245,241,234,0.9);">mamat</strong> / <strong style="color:rgba(245,241,234,0.9);">mamat123</strong></p>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - KasirKu</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background-color: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
        }

        .form-control {
            background-color: #0f172a;
            border: 1px solid #475569;
            color: #f8fafc;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            background-color: #0f172a;
            border-color: #4f46e5;
            color: #f8fafc;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.25);
        }

        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            border-radius: 8px;
            padding: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            transform: translateY(-1px);
        }

        .invalid-feedback {
            color: #f87171;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-white mb-1"><i class="bi bi-wallet2 text-primary me-2"></i>KasirKu</h2>
        <p class="text-muted small">Point of Sale System</p>
    </div>

    <!-- General validation status -->
    @if ($errors->any())
        <div class="alert alert-danger border-0 p-3 mb-4 rounded small" style="background-color: rgba(248, 113, 113, 0.1); color: #f87171;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label text-white-50 small fw-semibold">Alamat Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="admin@kasirku.com" required autofocus>
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="form-label text-white-50 small fw-semibold">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password..." required autocomplete="current-password">
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="remember" name="remember" style="background-color: #0f172a; border-color: #475569;">
            <label class="form-check-label text-white-50 small" for="remember">Ingat Saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 shadow-sm">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
        </button>
    </form>
</div>

</body>
</html>

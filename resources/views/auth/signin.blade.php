<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-OSCE UNUJA - Sign In Penguji Eksternal</title>

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets3/images/unuja.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }

        .signin-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 24px;
            padding: 40px 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .logo-wrap {
            text-align: center;
            margin-bottom: 8px;
        }

        .logo-wrap img {
            width: 72px;
            height: auto;
        }

        .signin-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            text-align: center;
            margin-bottom: 2px;
            letter-spacing: -0.5px;
        }

        .signin-subtitle {
            font-size: 13px;
            color: #64748b;
            text-align: center;
            margin-bottom: 28px;
            line-height: 1.5;
        }

        .signin-subtitle span {
            color: #0d6efd;
            font-weight: 600;
        }

        .form-floating-custom {
            position: relative;
            margin-bottom: 16px;
        }

        .form-floating-custom .form-control {
            padding: 12px 16px 12px 44px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            color: #0f172a;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .form-floating-custom .form-control:focus {
            border-color: #0d6efd;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
        }

        .form-floating-custom .form-control::placeholder {
            color: #94a3b8;
        }

        .form-floating-custom .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .form-floating-custom .form-control:focus ~ .input-icon {
            color: #0d6efd;
        }

        .btn-signin {
            width: 100%;
            padding: 12px;
            background: #0d6efd;
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px;
        }

        .btn-signin:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
        }

        .btn-signin:active {
            transform: translateY(0);
        }

        .alert-custom {
            background: rgba(220, 38, 38, 0.06);
            border: 1px solid rgba(220, 38, 38, 0.15);
            border-radius: 10px;
            color: #b91c1c;
            padding: 10px 14px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-text {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="signin-card">
        <div class="logo-wrap">
            <img src="{{ asset('assets3/images/unuja.png') }}" alt="Logo UNUJA">
        </div>

        <h1 class="signin-title">E-OSCE</h1>
        <p class="signin-subtitle">
            Masuk sebagai <span>Penguji Eksternal</span>
        </p>

        @if ($errors->any())
            <div class="alert-custom">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('eksternal.login') }}" method="POST">
            @csrf

            <div class="form-floating-custom">
                <input type="text" name="email" class="form-control" placeholder="Username atau Email"
                    value="{{ old('email') }}" required autofocus autocomplete="email">
                <i class="bi bi-person input-icon"></i>
            </div>

            <div class="form-floating-custom">
                <input type="password" name="password" class="form-control" placeholder="Password"
                    required autocomplete="current-password">
                <i class="bi bi-lock input-icon"></i>
            </div>

            <button type="submit" class="btn-signin">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <div class="footer-text">
            &copy; {{ date('Y') }} E-OSCE UNUJA
        </div>
    </div>
</body>

</html>

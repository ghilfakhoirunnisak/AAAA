<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-OSCE UNUJA</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets3/images/unuja.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets3/icons/fontawesome/css/all.min.css') }}" rel="stylesheet">

    <style>
        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, #ff007f, #7f00ff, #00f0ff, #ff00ff, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientAnimation 16s ease infinite;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
            box-sizing: border-box;
        }

        .login-card {
            width: 100%;
            max-width: 350px;
            background: #ffffff;
            border-radius: 20px;
            padding: 35px 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            box-sizing: border-box;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo-img {
            width: 75px;
            height: auto;
        }

        .login-title {
            font-size: 21px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
            text-align: center;
            letter-spacing: 0.5px;
        }

        .login-subtitle {
            font-size: 12px;
            color: #64748b;
            text-align: center;
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 16px;
        }

        .input-group-custom i.icon-prefix {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
            transition: color 0.2s ease;
            z-index: 5;
        }

        .input-control {
            width: 100%;
            padding: 12px 15px 12px 42px;
            /* Diberi padding-left agar tidak menimpa icon */
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s ease-in-out;
        }

        .input-control::placeholder {
            color: #94a3b8;
        }

        .input-control:focus {
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        .input-control:focus+i.icon-prefix {
            color: #6366f1;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #6366f1;
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
            transition: all 0.2s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 0.5px;
            margin-top: 8px;
            box-sizing: border-box;
        }

        .btn-submit:hover {
            background: #4f46e5;
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
            transform: translateY(-1px);
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        .alert-custom {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.18);
            border-radius: 8px;
            color: #b91c1c;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 12.5px;
            line-height: 1.4;
            display: flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="logo-container">
            <img src="{{ asset('assets3/images/unuja.png') }}" class="logo-img" alt="Logo UNUJA">
        </div>

        <h2 class="login-title">E-OSCE</h2>
        <p class="login-subtitle">
            Silakan masukkan akun Anda untuk masuk.
        </p>

        @if ($errors->any())
            <div class="alert-custom">
                <i class="fa fa-exclamation-circle"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="input-group-custom">
                <input type="text" name="email" class="input-control" placeholder="Username / Email"
                    value="{{ old('email') }}" required autofocus autocomplete="email">
                <i class="fa fa-envelope icon-prefix"></i>
            </div>

            <div class="input-group-custom" style="margin-bottom: 24px;">
                <input type="password" name="password" id="password" class="input-control" placeholder="Password"
                    required autocomplete="current-password">
                <i class="fa fa-lock icon-prefix"></i>
            </div>

            <button type="submit" class="btn-submit">
                Masuk
            </button>
        </form>
    </div>

</body>

</html>

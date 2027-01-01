<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            background: #f8f7f0;
        }

        .login-left {
            width: 50%;
            background: #dce8dc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px;
            text-align: center;
        }

        .login-left h1 {
            color: #315b45;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .login-left p {
            color: #536b59;
            font-size: 16px;
            line-height: 1.7;
            max-width: 420px;
        }

        .login-illustration {
            font-size: 100px;
            margin-bottom: 25px;
        }

        .login-right {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .login-brand {
            color: #315b45;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
        }
         /* Memperjelas tulisan pada form login dan register */
        .login-right {
            color: #34483D;
        }

        .login-right h1,
        .login-right h2,
        .login-right h3,
        .login-right p,
        .login-right label,
        .login-right span,
        .login-right a {
            color: #34483D !important;
        }

        .login-right input {
            color: #34483D !important;
        }

        .login-right input::placeholder {
            color: #879187 !important;
        }

        @media (max-width: 768px) {
            .login-page {
                flex-direction: column;
            }

            .login-left,
            .login-right {
                width: 100%;
                box-sizing: border-box;
            }

            .login-left {
                padding: 35px 20px;
            }

            .login-left h1 {
                font-size: 28px;
            }

            .login-illustration {
                font-size: 65px;
                margin-bottom: 10px;
            }

            .login-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>
    <div class="login-page">
        <div class="login-left">
            <div class="login-illustration">🎓</div>
            <h1>Berbagi Ilmu, Bertukar Waktu</h1>
            <p>
                Selamat datang di TukarJam, tempat mahasiswa saling
                berbagi keterampilan dan pengetahuan tanpa menggunakan uang.
                Karena setiap waktu dan ilmu memiliki nilai.
            </p>
        </div>

        <div class="login-right">
            <div class="login-card">
                <div class="login-brand">TukarJam</div>

                {{ $slot }}
            </div>
        </div>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>

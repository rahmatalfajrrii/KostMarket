<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - KostMarket</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ========================================
           RESET DAN DASAR
        ======================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;

            font-family: 'Poppins', sans-serif;
            color: #452713;
            background: #fbf5e9;
        }

        /* ========================================
           CONTAINER UTAMA
        ======================================== */

        .auth-wrapper {
            width: 100%;
            max-width: 1150px;
            min-height: 680px;

            display: grid;
            grid-template-columns: 1.05fr 0.95fr;

            overflow: hidden;
            background: #ffffff;
            border-radius: 24px;

            box-shadow: 0 20px 60px rgba(69, 39, 19, 0.12);

            animation: appear 0.7s ease;
        }

        /* ========================================
           PANEL GAMBAR
        ======================================== */

        .visual-panel {
            position: relative;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            padding: 45px;
            color: #ffffff;

            background:
                linear-gradient(180deg,
                    rgba(55, 32, 17, 0.25),
                    rgba(55, 32, 17, 0.83)),
                url('{{ asset('images/dashboard_kost.jpg') }}') center / cover no-repeat;
        }

        /* BRAND */


        /* BRAND DESKTOP */
        .brand {
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            width: fit-content;
            text-decoration: none;
            line-height: 0;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .kostmarket-logo {
            display: block;
            width: 300px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
            background: transparent;
            border: none;
            box-shadow: none;
        }


        /* KONTEN PANEL GAMBAR */

        .visual-content {
            max-width: 430px;
            margin-bottom: 20px;
        }

        .visual-label {
            display: inline-block;

            margin-bottom: 22px;
            padding: 8px 15px;

            color: #f5d99e;
            background: rgba(234, 196, 119, 0.2);
            border: 1px solid rgba(234, 196, 119, 0.5);
            border-radius: 30px;

            font-size: 12px;
            font-weight: 600;
        }

        .visual-content h1 {
            margin-bottom: 18px;

            font-size: 38px;
            line-height: 1.35;
            font-weight: 700;
        }

        .visual-content p {
            color: rgba(255, 255, 255, 0.83);

            font-size: 14px;
            line-height: 1.9;
        }

        .visual-footer {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
        }

        /* ========================================
           PANEL FORM LOGIN
        ======================================== */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;

            padding: 55px 60px;
            background: #ffffff;
        }

        .form-content {
            width: 100%;
            max-width: 390px;
        }

        /* BRAND MOBILE */

        .mobile-brand {
            display: none;
            align-items: center;
            justify-content: flex-start;
            margin-bottom: 35px;
        }

        .mobile-brand .kostmarket-logo {
            width: 230px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        /* JUDUL FORM */

        .form-heading {
            margin-bottom: 35px;
        }

        .small-title {
            margin-bottom: 12px;

            color: #b17a35;

            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .form-heading h2 {
            margin-bottom: 10px;

            color: #452713;
            font-size: 29px;
            font-weight: 700;
        }

        .form-heading p {
            color: #999999;

            font-size: 13px;
            line-height: 1.8;
        }

        /* ========================================
           ALERT DAN VALIDASI
        ======================================== */

        .alert {
            margin-bottom: 20px;
            padding: 13px 15px;

            border-radius: 10px;

            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            color: #28733a;
            background: #edf7ed;
            border: 1px solid #d4ead5;
        }

        .alert-error {
            color: #b84032;
            background: #fff0ed;
            border: 1px solid #f4d2cc;
        }

        .alert-error p+p {
            margin-top: 4px;
        }

        /* ========================================
           INPUT FORM
        ======================================== */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;

            color: #563b29;

            font-size: 13px;
            font-weight: 600;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 53px;

            padding: 0 48px 0 17px;

            color: #452713;
            background: #fdfcf9;
            border: 1px solid #e8e1d8;
            border-radius: 10px;
            outline: none;

            font-family: inherit;
            font-size: 13px;

            transition: 0.25s;
        }

        .input-wrapper input::placeholder {
            color: #b9b0a6;
        }

        .input-wrapper input:focus {
            background: #ffffff;
            border-color: #b17a35;

            box-shadow: 0 0 0 4px rgba(217, 150, 50, 0.10);
        }

        .input-icon,
        .password-toggle {
            position: absolute;
            top: 50%;
            right: 16px;

            display: flex;
            align-items: center;

            color: #a99a89;

            transform: translateY(-50%);
        }

        .input-icon svg,
        .password-toggle svg {
            width: 19px;
            height: 19px;
        }

        .password-toggle {
            padding: 0;

            background: none;
            border: none;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: #633719;
        }

        /* ========================================
           TOMBOL LOGIN
        ======================================== */

        .btn-login {
            width: 100%;
            height: 53px;

            color: #ffffff;
            background: #633719;
            border: none;
            border-radius: 10px;

            font-family: inherit;
            font-size: 14px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.3s;

            box-shadow: 0 7px 18px rgba(99, 55, 25, 0.17);
        }

        .btn-login:hover {
            background: #452713;
            transform: translateY(-2px);

            box-shadow: 0 10px 22px rgba(69, 39, 19, 0.22);
        }

        /* ========================================
           LINK REGISTER
        ======================================== */

        .register-link {
            margin-top: 27px;

            color: #999999;
            font-size: 12px;
            text-align: center;
        }

        .register-link a {
            margin-left: 4px;

            color: #9b6426;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            color: #452713;
            text-decoration: underline;
        }

        /* FOOTER FORM */

        .form-divider {
            height: 1px;
            margin: 28px 0 20px;

            background: #f0ebe5;
        }

        .bottom-note {
            color: #b2a99f;
            font-size: 11px;
            text-align: center;
        }

        /* ========================================
           ANIMASI
        ======================================== */

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ========================================
           RESPONSIVE TABLET
        ======================================== */

        @media (max-width: 850px) {
            .auth-wrapper {
                max-width: 550px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                padding: 45px 35px;
            }

            .mobile-brand {
                display: flex;
            }

            .mobile-brand .brand-icon {
                width: 40px;
                height: 40px;
            }
        }

        /* ========================================
           RESPONSIVE MOBILE
        ======================================== */

        @media (max-width: 480px) {
            body {
                padding: 12px;
            }

            .auth-wrapper {
                border-radius: 17px;
            }

            .form-panel {
                padding: 35px 23px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">

        <!-- ====================================
             PANEL KIRI: BRAND DAN GAMBAR
        ===================================== -->

        <div class="visual-panel">

            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/logo_Kos.png') }}?v=3" alt="Logo KostMarket"
                    class="kostmarket-logo">
            </a>

            <div class="visual-content">

                <span class="visual-label">
                    HUNIAN NYAMAN, HIDUP LEBIH BAIK
                </span>

                <h1>
                    Temukan Hunian yang Tepat untukmu.
                </h1>

                <p>
                    Temukan berbagai pilihan kamar kos yang nyaman,
                    sesuai kebutuhan dan anggaranmu. Mulai perjalanan
                    menemukan hunian ideal bersama KostMarket.
                </p>

            </div>

            <div class="visual-footer">
                © {{ date('Y') }} KostMarket. All rights reserved.
            </div>

        </div>

        <!-- ====================================
             PANEL KANAN: FORM LOGIN
        ===================================== -->

        <div class="form-panel">

            <div class="form-content">

                <!-- BRAND KHUSUS MOBILE -->

                <div class="mobile-brand">
                    <img src="{{ asset('images/logo_Kos.png') }}?v=3" alt="Logo KostMarket"
                        class="kostmarket-logo">
                </div>

                <!-- JUDUL LOGIN -->

                <div class="form-heading">

                    <div class="small-title">
                        MEMBER AREA
                    </div>

                    <h2>
                        Selamat Datang Kembali!
                    </h2>

                    <p>
                        Silakan masuk menggunakan akun Anda
                        untuk melanjutkan ke KostMarket.
                    </p>

                </div>

                <!-- NOTIFIKASI BERHASIL -->

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- NOTIFIKASI ERROR -->

                @if ($errors->any())
                    <div class="alert alert-error">

                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach

                    </div>
                @endif

                <!-- FORM LOGIN -->

                <form action="{{ url('/login') }}" method="POST">

                    @csrf

                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Alamat Email
                        </label>

                        <div class="input-wrapper">

                            <input type="email" id="email" name="email" placeholder="nama@email.com"
                                value="{{ old('email') }}" autocomplete="email" required>

                            <span class="input-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="3" />
                                    <path d="m3 7 9 6 9-6" />
                                </svg>

                            </span>

                        </div>

                    </div>

                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <input type="password" id="password" name="password" placeholder="Masukkan password Anda"
                                autocomplete="current-password" required>

                            <button type="button" class="password-toggle" id="togglePassword"
                                aria-label="Tampilkan password" aria-controls="password">

                                <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                            </button>

                        </div>

                    </div>

                    <!-- TOMBOL MASUK -->

                    <button type="submit" class="btn-login">
                        Masuk ke Akun
                    </button>

                </form>

                <!-- LINK REGISTER -->

                <div class="register-link">

                    Belum memiliki akun?

                    <a href="{{ route('register') }}">
                        Daftar Sekarang
                    </a>

                </div>

                <div class="form-divider"></div>

                <div class="bottom-note">
                    Temukan hunian nyaman bersama KostMarket.
                </div>

            </div>

        </div>

    </div>

    <!-- ========================================
         JAVASCRIPT: TOGGLE PASSWORD
    ========================================= -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (!togglePassword || !passwordInput || !eyeIcon) {
                return;
            }

            togglePassword.addEventListener('click', function() {

                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';

                this.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );

                eyeIcon.innerHTML = isPassword ?
                    `
                        <path d="M3 3l18 18" />
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                        <path d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3.1 3.8" />
                        <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7a10 10 0 0 0 3-.5" />
                    ` :
                    `
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    `;

            });

        });
    </script>

</body>

</html>

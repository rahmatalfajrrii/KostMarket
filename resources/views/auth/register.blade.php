<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar - KostMarket</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           RESET DAN DASAR
        ========================================= */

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

        /* =========================================
           CONTAINER UTAMA
        ========================================= */

        .auth-wrapper {
            width: 100%;
            max-width: 1180px;
            min-height: 760px;

            display: grid;
            grid-template-columns: 0.85fr 1.15fr;

            overflow: hidden;
            background: #ffffff;
            border-radius: 24px;

            box-shadow: 0 20px 60px rgba(69, 39, 19, 0.12);

            animation: appear 0.7s ease;
        }

        /* =========================================
           PANEL KIRI
        ========================================= */

        .visual-panel {
            position: relative;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            padding: 42px;
            color: #ffffff;

            background:
                linear-gradient(180deg,
                    rgba(55, 32, 17, 0.25),
                    rgba(55, 32, 17, 0.86)),
                url('{{ asset('images/dashboard_kost.jpg') }}') center / cover no-repeat;
        }

        /* =========================================
           BRAND LOGO DESKTOP
        ========================================= */

        .brand {
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;

            width: fit-content;
            max-width: 100%;

            text-decoration: none;
            line-height: 0;
        }

        .kostmarket-logo {
            display: block;

            width: 270px;
            max-width: 100%;
            height: auto;

            object-fit: contain;

            background: transparent;
            border: none;
            box-shadow: none;
        }

        /* =========================================
           KONTEN VISUAL
        ========================================= */

        .visual-content {
            max-width: 390px;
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
            margin-bottom: 16px;

            font-size: 35px;
            line-height: 1.4;
            font-weight: 700;
        }

        .visual-content p {
            color: rgba(255, 255, 255, 0.83);

            font-size: 13px;
            line-height: 1.9;
        }

        .visual-footer {
            color: rgba(255, 255, 255, 0.7);
            font-size: 11px;
        }

        /* =========================================
           PANEL FORM
        ========================================= */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;

            padding: 42px 55px;
            background: #ffffff;
        }

        .form-content {
            width: 100%;
            max-width: 570px;
        }

        /* =========================================
           BRAND MOBILE
        ========================================= */

        .mobile-brand {
            display: none;
            align-items: center;
            justify-content: flex-start;

            margin-bottom: 25px;
        }

        .mobile-brand .kostmarket-logo {
            width: 220px;
            max-width: 100%;
            height: auto;
        }

        /* =========================================
           JUDUL FORM
        ========================================= */

        .form-heading {
            margin-bottom: 24px;
        }

        .small-title {
            margin-bottom: 9px;

            color: #b17a35;

            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .form-heading h2 {
            margin-bottom: 7px;

            color: #452713;
            font-size: 28px;
            font-weight: 700;
        }

        .form-heading p {
            color: #999999;

            font-size: 12px;
            line-height: 1.8;
        }

        /* =========================================
           NOTIFIKASI VALIDASI
        ========================================= */

        .alert {
            margin-bottom: 17px;
            padding: 12px 14px;

            border-radius: 10px;

            font-size: 12px;
            line-height: 1.7;
        }

        .alert-error {
            color: #b84032;
            background: #fff0ed;
            border: 1px solid #f4d2cc;
        }

        .alert-error p+p {
            margin-top: 3px;
        }

        /* =========================================
           FORM INPUT
        ========================================= */

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label,
        .role-label {
            display: block;
            margin-bottom: 7px;

            color: #563b29;

            font-size: 12px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            height: 46px;

            padding: 0 14px;

            color: #452713;
            background: #fdfcf9;
            border: 1px solid #e8e1d8;
            border-radius: 9px;
            outline: none;

            font-family: inherit;
            font-size: 12px;

            transition: 0.25s;
        }

        .form-control::placeholder {
            color: #b9b0a6;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: #b17a35;

            box-shadow: 0 0 0 4px rgba(217, 150, 50, 0.10);
        }

        /* =========================================
           PILIH ROLE
        ========================================= */

        .role-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;

            margin-bottom: 17px;
        }

        .role-option {
            position: relative;
        }

        .role-option input {
            position: absolute;
            width: 1px;
            height: 1px;

            opacity: 0;
        }

        .role-card {
            min-height: 88px;
            padding: 13px;

            display: flex;
            align-items: center;
            gap: 11px;

            background: #fdfcf9;
            border: 1px solid #e8e1d8;
            border-radius: 11px;

            cursor: pointer;
            transition: 0.2s;
        }

        .role-card:hover {
            border-color: #d5b27a;
            transform: translateY(-1px);
        }

        .role-option input:checked+.role-card {
            background: #fff8e9;
            border: 2px solid #c18a3d;

            box-shadow: 0 0 0 3px rgba(217, 150, 50, 0.08);
        }

        .role-option input:focus-visible+.role-card {
            outline: 3px solid rgba(193, 138, 61, 0.3);
            outline-offset: 3px;
        }

        .role-symbol {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #805222;
            background: #f2e5cf;
            border-radius: 10px;
        }

        .role-symbol svg {
            width: 22px;
            height: 22px;
        }

        .role-card strong {
            display: block;
            margin-bottom: 3px;

            color: #563b29;
            font-size: 12px;
        }

        .role-card small {
            display: block;

            color: #999999;
            font-size: 10px;
            line-height: 1.5;
        }

        /* =========================================
           GRID INPUT
        ========================================= */

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 14px;
        }

        /* =========================================
           PASSWORD
        ========================================= */

        .password-wrap {
            position: relative;
        }

        .password-wrap .form-control {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;

            padding: 5px 0;

            color: #9b8c7d;
            background: transparent;
            border: none;

            font-family: inherit;
            font-size: 11px;

            cursor: pointer;

            transform: translateY(-50%);
        }

        .toggle-password:hover {
            color: #633719;
        }

        /* =========================================
           TOMBOL REGISTER
        ========================================= */

        .btn-register {
            width: 100%;
            height: 49px;

            margin-top: 4px;

            color: #ffffff;
            background: #633719;
            border: none;
            border-radius: 10px;

            font-family: inherit;
            font-size: 13px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.25s;

            box-shadow: 0 7px 18px rgba(99, 55, 25, 0.17);
        }

        .btn-register:hover {
            background: #452713;
            transform: translateY(-2px);
        }

        /* =========================================
           LINK LOGIN
        ========================================= */

        .login-link {
            margin-top: 19px;

            color: #999999;
            font-size: 11px;
            text-align: center;
        }

        .login-link a {
            color: #9b6426;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* =========================================
           ANIMASI
        ========================================= */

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

        /* =========================================
           RESPONSIVE TABLET
        ========================================= */

        @media (max-width: 900px) {
            .auth-wrapper {
                max-width: 650px;
                grid-template-columns: 1fr;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                padding: 38px 35px;
            }

            .mobile-brand {
                display: flex;
            }
        }

        /* =========================================
           RESPONSIVE MOBILE
        ========================================= */

        @media (max-width: 560px) {
            body {
                padding: 12px;
            }

            .auth-wrapper {
                border-radius: 17px;
            }

            .form-panel {
                padding: 28px 21px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .role-options {
                gap: 8px;
            }

            .role-card {
                min-height: 95px;
                padding: 10px;

                align-items: flex-start;
                flex-direction: column;
                gap: 7px;
            }

            .role-symbol {
                width: 32px;
                height: 32px;
                flex-basis: 32px;
            }

            .form-heading h2 {
                font-size: 24px;
            }

            .mobile-brand .kostmarket-logo {
                width: 190px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">

        <!-- =====================================
             PANEL KIRI: BRAND DAN INFORMASI
        ====================================== -->

        <div class="visual-panel">

            <!-- LOGO KOSTMARKET DESKTOP -->

            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/logo_Kos.png') }}" alt="Logo KostMarket"
                    class="kostmarket-logo">
            </a>

            <div class="visual-content">

                <span class="visual-label">
                    MULAI PERJALANANMU
                </span>

                <h1>
                    Satu Akun, Banyak Kemudahan.
                </h1>

                <p>
                    Bergabunglah dengan KostMarket. Temukan kamar
                    yang sesuai atau kelola properti kos Anda melalui
                    satu platform yang praktis.
                </p>

            </div>

            <div class="visual-footer">
                © {{ date('Y') }} KostMarket. All rights reserved.
            </div>

        </div>

        <!-- =====================================
             PANEL KANAN: FORM REGISTER
        ====================================== -->

        <div class="form-panel">

            <div class="form-content">

                <!-- LOGO KOSTMARKET MOBILE -->

                <div class="mobile-brand">
                    <img src="{{ asset('images/logo_Kos.png') }}" alt="Logo KostMarket"
                        class="kostmarket-logo">
                </div>

                <!-- JUDUL REGISTER -->

                <div class="form-heading">

                    <div class="small-title">
                        GABUNG BERSAMA KAMI
                    </div>

                    <h2>
                        Buat Akun Baru
                    </h2>

                    <p>
                        Lengkapi informasi berikut untuk mulai
                        menggunakan KostMarket.
                    </p>

                </div>

                <!-- NOTIFIKASI ERROR -->

                @if ($errors->any())

                    <div class="alert alert-error">

                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach

                    </div>

                @endif

                <!-- FORM REGISTER -->

                <form action="{{ url('/register') }}" method="POST">

                    @csrf

                    <!-- PILIH ROLE -->

                    <div class="form-group">

                        <span class="role-label">
                            Daftar Sebagai
                        </span>

                        <div class="role-options">

                            <!-- ROLE PEMILIK -->

                            <label class="role-option">

                                <input type="radio" name="role" value="pemilik"
                                    {{ old('role') == 'pemilik' ? 'checked' : '' }} required>

                                <span class="role-card">

                                    <span class="role-symbol">

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01" />
                                        </svg>

                                    </span>

                                    <span>
                                        <strong>Pemilik Kos</strong>

                                        <small>
                                            Kelola properti dan kamar kos.
                                        </small>
                                    </span>

                                </span>

                            </label>

                            <!-- ROLE PELANGGAN -->

                            <label class="role-option">

                                <input type="radio" name="role" value="pelanggan"
                                    {{ old('role') == 'pelanggan' ? 'checked' : '' }} required>

                                <span class="role-card">

                                    <span class="role-symbol">

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M4 21a8 8 0 0 1 16 0" />
                                        </svg>

                                    </span>

                                    <span>
                                        <strong>Pelanggan</strong>

                                        <small>
                                            Cari dan pesan kamar kos.
                                        </small>
                                    </span>

                                </span>

                            </label>

                        </div>

                    </div>

                    <!-- DATA PENGGUNA -->

                    <div class="form-grid">

                        <!-- NAMA LENGKAP -->

                        <div class="form-group">

                            <label for="name">
                                Nama Lengkap
                            </label>

                            <input class="form-control" type="text" id="name" name="name"
                                placeholder="Nama lengkap" value="{{ old('name') }}" autocomplete="name" required>

                        </div>

                        <!-- EMAIL -->

                        <div class="form-group">

                            <label for="email">
                                Alamat Email
                            </label>

                            <input class="form-control" type="email" id="email" name="email"
                                placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="email" required>

                        </div>

                        <!-- NOMOR HP -->

                        <div class="form-group">

                            <label for="no_hp">
                                Nomor HP
                            </label>

                            <input class="form-control" type="text" id="no_hp" name="no_hp"
                                placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" autocomplete="tel">

                            <small
                                style="
                                    display: block;
                                    color: #a99a89;
                                    font-size: 10px;
                                    margin-top: 5px;
                                ">
                                Wajib diisi jika mendaftar sebagai pelanggan.
                            </small>

                        </div>

                        <!-- ALAMAT -->

                        <div class="form-group">

                            <label for="alamat">
                                Alamat
                            </label>

                            <input class="form-control" type="text" id="alamat" name="alamat"
                                placeholder="Alamat Anda" value="{{ old('alamat') }}" autocomplete="street-address">

                        </div>

                        <!-- PASSWORD -->

                        <div class="form-group">

                            <label for="password">
                                Password
                            </label>

                            <div class="password-wrap">

                                <input class="form-control" type="password" id="password" name="password"
                                    placeholder="Minimal 8 karakter" autocomplete="new-password" required>

                                <button type="button" class="toggle-password" data-target="password"
                                    aria-controls="password" aria-label="Tampilkan password">
                                    Lihat
                                </button>

                            </div>

                        </div>

                        <!-- KONFIRMASI PASSWORD -->

                        <div class="form-group">

                            <label for="password_confirmation">
                                Konfirmasi Password
                            </label>

                            <div class="password-wrap">

                                <input class="form-control" type="password" id="password_confirmation"
                                    name="password_confirmation" placeholder="Ulangi password"
                                    autocomplete="new-password" required>

                                <button type="button" class="toggle-password" data-target="password_confirmation"
                                    aria-controls="password_confirmation" aria-label="Tampilkan konfirmasi password">
                                    Lihat
                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- TOMBOL DAFTAR -->

                    <button type="submit" class="btn-register">
                        Buat Akun KostMarket
                    </button>

                </form>

                <!-- LINK LOGIN -->

                <div class="login-link">

                    Sudah memiliki akun?

                    <a href="{{ route('login') }}">
                        Login sekarang
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- =========================================
         JAVASCRIPT: TOGGLE PASSWORD
    ========================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const passwordButtons = document.querySelectorAll(
                '.toggle-password'
            );

            passwordButtons.forEach(function(button) {

                button.addEventListener('click', function() {

                    const targetId = this.dataset.target;
                    const input = document.getElementById(targetId);

                    if (!input) {
                        return;
                    }

                    const showPassword = input.type === 'password';

                    input.type = showPassword ? 'text' : 'password';

                    this.textContent = showPassword ?
                        'Sembunyi' :
                        'Lihat';

                    this.setAttribute(
                        'aria-label',
                        showPassword ?
                        'Sembunyikan password' :
                        'Tampilkan password'
                    );

                });

            });

        });
    </script>

</body>

</html>

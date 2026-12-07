
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="google-client-id" content="{{ config('google.client_id', env('GOOGLE_CLIENT_ID')) }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Đăng nhập | Maison Mocha Pâtisserie</title>

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500&display=swap"
        rel="stylesheet"
    >

    <!-- CSS GỐC -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <!-- GOOGLE IDENTITY -->
    <script
        src="https://accounts.google.com/gsi/client"
        async
        defer
    ></script>

    <!-- MAISON MOCHA LOGIN STYLE -->
    <style>
        .login-page {
            font-family: "Be Vietnam Pro", Arial, sans-serif;
            color: #49382e;
        }

        .login-page button,
        .login-page input,
        .login-page label {
            font-family: "Be Vietnam Pro", Arial, sans-serif;
        }

        /* LAYOUT */
        .login-page .auth-page {
            display: grid;
            grid-template-columns: 46% 54% !important;
            min-height: 100vh;
            background: #f8f3ed;
        }

        /* LEFT BANNER */
        .login-page .auth-showcase {
            min-height: 100vh;
            padding: 38px 48px;
        }

        .login-page .brand-logo-image {
            width: 180px;
            height: auto;
        }

        .login-page .showcase-content {
            transform: none;
        }

        .login-page .showcase-content h1 {
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(50px, 4.2vw, 72px);
            font-weight: 400;
            line-height: 1.05;
            letter-spacing: -2px;
        }

        .login-page .showcase-content p {
            margin-top: 20px;
            max-width: 430px;
            font-size: 15px;
            line-height: 1.7;
        }

        /* RIGHT PANEL */
        .login-page .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 32px 38px;
        }

        .login-page .auth-container {
            width: min(480px, 100%) !important;
            max-width: 480px;
            margin: 0 auto;
        }

        /* HEADER */
        .login-page .auth-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-page .section-label {
            margin-bottom: 9px;
            color: #a47c63;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 3px;
        }

        .login-page .auth-header h2 {
            margin: 0;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 44px !important;
            font-weight: 400;
            line-height: 1.2;
            letter-spacing: -1.2px;
            color: #49382e;
        }

        .login-page .auth-header p {
            margin-top: 9px;
            font-size: 13px;
            line-height: 1.6;
            color: #806b5c;
        }

        .login-page .auth-header a {
            color: #a07860;
            border-bottom: 1px solid #c9aa96;
        }

        /* OFFICIAL GOOGLE BUTTON */
        .login-page .google-login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin: 18px 0;
        }

        .login-page #googleLoginButton {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            min-height: 44px;
        }

        .login-page #googleLoginButton > div {
            max-width: 100%;
        }

        /* DIVIDER */
        .login-page .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 18px 0 21px;
        }

        .login-page .divider::before,
        .login-page .divider::after {
            background: #dfd1c5;
        }

        .login-page .divider span {
            font-size: 12px;
            color: #958173;
            white-space: nowrap;
        }

        /* FORM */
        .login-page .auth-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .login-page .form-group label {
            margin-bottom: 7px;
            color: #695244;
            font-size: 13px;
            font-weight: 500;
        }

        .login-page .form-group input {
            width: 100%;
            height: 50px !important;
            padding: 0 16px;
            border: 1px solid #e0cfc2;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.55);
            color: #49382e;
            font-size: 13px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .login-page .form-group input::placeholder {
            color: #a99d94;
        }

        .login-page .form-group input:focus {
            border-color: #aa826a;
            outline: none;
            box-shadow: 0 0 0 3px rgba(170, 130, 106, 0.12);
        }

        /* PASSWORD */
        .login-page .password-wrapper {
            position: relative;
        }

        .login-page .password-wrapper input {
            padding-right: 52px;
        }

        .login-page .toggle-password {
            right: 10px;
            color: #998477;
        }

        .login-page .forgot-password {
            color: #a07860;
            font-size: 12px;
            text-decoration: none;
        }

        .login-page .forgot-password:hover {
            text-decoration: underline;
        }

        /* REMEMBER */
        .login-page .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #806b5c;
            font-size: 12px;
        }

        .login-page .remember input {
            width: 17px;
            height: 17px;
            border-color: #aa826a;
        }

        .login-page .remember input:checked {
            background: #92705c;
            border-color: #92705c;
        }

        /* LOGIN BUTTON */
        .login-page .login-submit-button {
            display: flex;
            align-items: center;
            justify-content: center !important;
            width: 100%;
            height: 52px !important;
            padding: 0 20px !important;
            border: none;
            border-radius: 10px !important;
            background: #9b7966;
            color: #ffffff;
            font-family: "Be Vietnam Pro", Arial, sans-serif;
            font-size: 15px !important;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .login-page .login-submit-button:hover:not(:disabled) {
            background: #85634f;
            transform: translateY(-1px);
        }

        .login-page .login-submit-button:active {
            transform: translateY(0);
        }

        /* TERMS */
        .login-page .terms {
            max-width: 440px;
            margin: 20px auto 0;
            color: #968579;
            font-size: 10px;
            line-height: 1.8;
            text-align: center;
        }

        .login-page .terms a {
            color: #a07860;
        }

        /* TABLET */
        @media (max-width: 850px) {
            .login-page .auth-page {
                display: block;
            }

            .login-page .auth-showcase {
                display: none;
            }

            .login-page .auth-panel {
                min-height: 100vh;
                padding: 32px 24px;
            }

            .login-page .auth-container {
                width: 100% !important;
            }

            .login-page .mobile-brand {
                display: flex;
                margin-bottom: 25px;
            }

            .login-page .auth-header h2 {
                font-size: 40px !important;
            }
        }

        /* MOBILE */
        @media (max-width: 480px) {
            .login-page .auth-panel {
                padding: 24px 20px 40px;
            }

            .login-page .auth-header h2 {
                font-size: 36px !important;
            }

            .login-page .divider span {
                font-size: 11px;
            }

            .login-page .form-group input {
                height: 48px !important;
            }

            .login-page .login-submit-button {
                height: 50px !important;
            }
        }
    </style>
</head>

<body class="login-page">

<main class="auth-page">

    <!-- LEFT BANNER -->
    <section class="auth-showcase">

        <div class="showcase-overlay"></div>

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="brand">
            <img
                src="{{ asset('admin/assets/brand-logo.png') }}"
                alt="Maison Mocha Pâtisserie"
                class="brand-logo-image"
            >
        </a>

        <!-- CONTENT -->
        <div class="showcase-content">
            <h1>
                Một chút<br>
                <em>ngọt ngào.</em>
            </h1>

            <p>
                Chào mừng bạn trở lại Maison Mocha.
                Cùng khám phá những chiếc bánh ngọt
                được làm bằng tất cả sự tận tâm.
            </p>
        </div>

        <!-- SIGNATURE -->
        <div class="showcase-signature">
            <span></span>
            <small>M · M</small>
            <span></span>
        </div>

    </section>

    <!-- RIGHT PANEL -->
    <section class="auth-panel">

        <div class="auth-container">

            <!-- MOBILE LOGO -->
            <a href="{{ route('home') }}" class="mobile-brand">
                <img
                    src="{{ asset('admin/assets/brand-logo.png') }}"
                    alt="Maison Mocha Pâtisserie"
                    class="mobile-logo-image"
                >
            </a>

            <!-- HEADER -->
            <header class="auth-header">

                <span class="section-label">
                    CHÀO MỪNG TRỞ LẠI
                </span>

                <h2>Đăng nhập</h2>

                <p>
                    Chưa có tài khoản?
                    <a href="{{ route('register') }}">
                        Đăng ký ngay
                    </a>
                </p>

            </header>

            <!-- GOOGLE LOGIN -->
            <div class="google-login-wrapper">
                <div id="googleLoginButton"></div>
            </div>

            <!-- DIVIDER -->
            <div class="divider">
                <span>hoặc đăng nhập bằng email</span>
            </div>

            <!-- LOGIN FORM -->
            <form
                id="loginForm"
                class="auth-form"
            >

                <!-- EMAIL -->
                <div class="form-group">

                    <label for="loginEmail">
                        Email
                    </label>

                    <input
                        type="email"
                        id="loginEmail"
                        name="email"
                        placeholder="ban@example.com"
                        autocomplete="email"
                        required
                    >

                    <small class="error-message"></small>

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <div class="label-row">

                        <label for="loginPassword">
                            Mật khẩu
                        </label>

                        <a
                            href="{{ route('forgot-password') }}"
                            class="forgot-password"
                        >
                            Quên mật khẩu?
                        </a>

                    </div>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            placeholder="Nhập mật khẩu"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="loginPassword"
                            aria-label="Hiện mật khẩu"
                        >
                            <svg
                                class="eye-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                            >
                                <path
                                    d="M2.5 12S6 6.5 12 6.5 21.5 12 21.5 12 18 17.5 12 17.5 2.5 12 2.5 12Z"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="2.5"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                />
                            </svg>
                        </button>

                    </div>

                    <small class="error-message"></small>

                </div>

                <!-- REMEMBER -->
                <label class="remember">
                    <input type="checkbox" id="rememberMe">
                    <span>Ghi nhớ đăng nhập</span>
                </label>

                <!-- MESSAGE -->
                <div
                    id="loginMessage"
                    class="form-message"
                    aria-live="polite"
                ></div>

                <!-- SUBMIT -->
                <button
                    type="submit"
                    class="primary-button login-submit-button"
                >
                    <span>Đăng nhập</span>
                </button>

            </form>

            <!-- TERMS -->
            <p class="terms">
                Bằng việc tiếp tục, bạn đồng ý với
                <a href="#">Điều khoản sử dụng</a>
                và
                <a href="#">Chính sách bảo mật</a>.
            </p>

        </div>

    </section>

</main>

<!-- AUTH SCRIPT -->
<script src="{{ asset('js/auth.js') }}?v=8"></script>

@include('components.chatbot')

</body>
</html>

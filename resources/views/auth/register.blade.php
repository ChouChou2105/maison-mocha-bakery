
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="google-client-id" content="{{ config('google.client_id', env('GOOGLE_CLIENT_ID')) }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Đăng ký | Maison Mocha Pâtisserie</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500&display=swap"
        rel="stylesheet"
    >

    <!-- CSS GỐC -->
    <link
        rel="stylesheet"
        href="{{ asset('css/auth.css') }}"
    >

    <!-- GOOGLE IDENTITY -->
    <script
        src="https://accounts.google.com/gsi/client"
        async
        defer
    ></script>

    <!-- REGISTER STYLE -->
    <style>
        .register-page {
            font-family: "Be Vietnam Pro", Arial, sans-serif;
            color: #49382e;
        }

        .register-page button,
        .register-page input,
        .register-page label {
            font-family: "Be Vietnam Pro", Arial, sans-serif;
        }

        /* LAYOUT */
        .register-page .auth-page {
            display: grid;
            grid-template-columns: 46% 54%;
            min-height: 100vh;
            background: #f8f3ed;
        }

        /* LEFT BANNER */
        .register-page .auth-showcase {
            min-height: 100vh;
            padding: 38px 48px;
        }

        .register-page .brand-logo-image {
            width: 180px;
            height: auto;
        }

        .register-page .showcase-content {
            transform: none;
        }

        .register-page .showcase-content h1 {
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(48px, 4.2vw, 70px);
            font-weight: 400;
            line-height: 1.05;
            letter-spacing: -2px;
        }

        .register-page .showcase-content p {
            margin-top: 20px;
            max-width: 430px;
            font-size: 15px;
            line-height: 1.7;
        }

        /* RIGHT PANEL */
        .register-page .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 28px 38px;
        }

        .register-page .auth-container {
            width: min(480px, 100%);
            max-width: 480px;
            margin: 0 auto;
        }

        /* HEADER */
        .register-page .auth-header {
            text-align: center;
            margin-bottom: 14px;
        }

        .register-page .section-label {
            display: block;
            margin-bottom: 8px;
            color: #a47c63;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 3px;
        }

        .register-page .auth-header h2 {
            margin: 0;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 42px;
            font-weight: 400;
            line-height: 1.2;
            letter-spacing: -1px;
            color: #49382e;
        }

        .register-page .auth-header p {
            margin-top: 8px;
            font-size: 13px;
            line-height: 1.6;
            color: #806b5c;
        }

        .register-page .auth-header a {
            color: #a07860;
            border-bottom: 1px solid #c9aa96;
            text-decoration: none;
        }

        /* GOOGLE BUTTON */
        .register-page .google-login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin: 12px 0;
        }

        .register-page #googleRegisterButton {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 44px;
        }

        .register-page #googleRegisterButton > div {
            max-width: 100%;
        }

        /* DIVIDER */
        .register-page .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 12px 0 15px;
        }

        .register-page .divider::before,
        .register-page .divider::after {
            background: #dfd1c5;
        }

        .register-page .divider span {
            font-size: 12px;
            color: #958173;
            white-space: nowrap;
        }

        /* FORM */
        .register-page .auth-form {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .register-page .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #695244;
            font-size: 12px;
            font-weight: 500;
        }

        .register-page .form-group input {
            width: 100%;
            height: 46px;
            padding: 0 15px;
            border: 1px solid #e0cfc2;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.55);
            color: #49382e;
            font-size: 13px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .register-page .form-group input::placeholder {
            color: #a99d94;
        }

        .register-page .form-group input:focus {
            border-color: #aa826a;
            outline: none;
            box-shadow: 0 0 0 3px rgba(170, 130, 106, 0.12);
        }

        /* PASSWORD */
        .register-page .password-wrapper {
            position: relative;
        }

        .register-page .password-wrapper input {
            padding-right: 52px;
        }

        .register-page .toggle-password {
            right: 10px;
            color: #998477;
        }

        /* AGREEMENT */
        .register-page .agreement {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 4px 0;
            color: #806b5c;
            font-size: 11px;
            line-height: 1.7;
        }

        .register-page .agreement input {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            flex-shrink: 0;
            border-color: #aa826a;
        }

        .register-page .agreement input:checked {
            background: #92705c;
            border-color: #92705c;
        }

        .register-page .agreement a {
            color: #a07860;
            text-decoration: underline;
        }

        /* REGISTER BUTTON */
        .register-page .register-submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 50px;
            padding: 0 20px;
            border: none;
            border-radius: 10px;
            background: #9b7966;
            color: #ffffff;
            font-family: "Be Vietnam Pro", Arial, sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .register-page .register-submit-button:hover:not(:disabled) {
            background: #85634f;
            transform: translateY(-1px);
        }

        .register-page .register-submit-button:active {
            transform: translateY(0);
        }

        /* MESSAGES */
        .register-page .form-message {
            font-size: 12px;
        }

        .register-page .error-message {
            font-size: 11px;
        }

        /* TABLET */
        @media (max-width: 850px) {
            .register-page .auth-page {
                display: block;
            }

            .register-page .auth-showcase {
                display: none;
            }

            .register-page .auth-panel {
                min-height: 100vh;
                padding: 30px 24px;
            }

            .register-page .auth-container {
                width: 100%;
                max-width: 480px;
            }

            .register-page .mobile-brand {
                display: flex;
                margin-bottom: 20px;
            }

            .register-page .auth-header h2 {
                font-size: 38px;
            }
        }

        /* MOBILE */
        @media (max-width: 480px) {
            .register-page .auth-panel {
                padding: 22px 20px 35px;
            }

            .register-page .auth-header h2 {
                font-size: 34px;
            }

            .register-page .divider span {
                font-size: 11px;
            }

            .register-page .form-group input {
                height: 45px;
            }

            .register-page .register-submit-button {
                height: 48px;
            }
        }
    </style>
</head>

<body class="register-page">

<main class="auth-page">

    <!-- LEFT BANNER -->
    <section class="auth-showcase register-showcase">

        <div class="showcase-overlay"></div>

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="brand">
            <img
                src="{{ asset('admin/assets/brand-logo.png') }}"
                alt="Maison Mocha Pâtisserie"
                class="brand-logo-image"
            >
        </a>

        <!-- SHOWCASE CONTENT -->
        <div class="showcase-content">

            <h1>
                Thêm một chút<br>
                <em>ngọt ngào.</em>
            </h1>

            <p>
                Gia nhập Maison Mocha để lưu lại
                những chiếc bánh yêu thích và
                tận hưởng những khoảnh khắc ngọt ngào.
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

        <div class="auth-container register-container">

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
                    CHÀO MỪNG ĐẾN MAISON MOCHA
                </span>

                <h2>Tạo tài khoản</h2>

                <p>
                    Đã có tài khoản?
                    <a href="{{ route('login') }}">
                        Đăng nhập
                    </a>
                </p>

            </header>

            <!-- OFFICIAL GOOGLE BUTTON -->
            <div class="google-login-wrapper">
                <div id="googleRegisterButton"></div>
            </div>

            <!-- DIVIDER -->
            <div class="divider">
                <span>hoặc đăng ký bằng email</span>
            </div>

            <!-- REGISTER FORM -->
            <form
                id="registerForm"
                class="auth-form"
            >

                <!-- FULL NAME -->
                <div class="form-group">

                    <label for="fullName">
                        Họ và tên
                    </label>

                    <input
                        type="text"
                        id="fullName"
                        name="fullName"
                        placeholder="Nhập họ và tên"
                        autocomplete="name"
                        required
                    >

                    <small class="error-message"></small>

                </div>

                <!-- EMAIL -->
                <div class="form-group">

                    <label for="registerEmail">
                        Email
                    </label>

                    <input
                        type="email"
                        id="registerEmail"
                        name="email"
                        placeholder="ban@example.com"
                        autocomplete="email"
                        required
                    >

                    <small class="error-message"></small>

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="registerPassword">
                        Mật khẩu
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="registerPassword"
                            name="password"
                            placeholder="Tối thiểu 6 ký tự"
                            autocomplete="new-password"
                            minlength="6"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="registerPassword"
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

                <!-- CONFIRM PASSWORD -->
                <div class="form-group">

                    <label for="confirmPassword">
                        Xác nhận mật khẩu
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirmPassword"
                            placeholder="Nhập lại mật khẩu"
                            autocomplete="new-password"
                            minlength="6"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="confirmPassword"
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

                <!-- TERMS AGREEMENT -->
                <label class="remember agreement">

                    <input
                        type="checkbox"
                        id="agreeTerms"
                        required
                    >

                    <span>
                        Tôi đồng ý với
                        <a href="#">Điều khoản sử dụng</a>
                        và
                        <a href="#">Chính sách bảo mật</a>.
                    </span>

                </label>

                <!-- MESSAGE -->
                <div
                    id="registerMessage"
                    class="form-message"
                    aria-live="polite"
                ></div>

                <!-- REGISTER BUTTON -->
                <button
                    type="submit"
                    class="primary-button register-submit-button"
                >
                    <span>Tạo tài khoản</span>
                </button>

            </form>

        </div>

    </section>

</main>

<!-- AUTH SCRIPT -->
<script src="{{ asset('js/auth.js') }}?v=8"></script>
@include('components.chatbot')
</body>
</html>

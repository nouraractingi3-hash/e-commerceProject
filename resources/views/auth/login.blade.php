{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    {{-- <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
            background: #2563EB;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.05);
        }

        .card h1 {
            text-align: center;
            font-size: 26px;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .card .subtitle {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 28px;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .field input[type="email"],
        .field input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .field input.invalid {
            border-color: #ef4444;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            font-size: 13px;
            color: #9ca3af;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .guest-btn {
            display: block;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            color: #4b5563;
            background: #fff;
            border-radius: 10px;
            box-shadow: inset 0 0 0 1.5px #d1d5db;
            transition: background 0.2s, box-shadow 0.2s, transform 0.1s;
        }

        .guest-btn:hover {
            background: #f3f4f6;
            box-shadow: inset 0 0 0 1.5px #9ca3af;
        }

        .guest-btn:active {
            transform: scale(0.98);
        }

        .error {
            color: #ef4444;
            font-size: 13px;
            margin-top: 5px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #374151;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 13px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            background: #2563EB;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        button:hover {
            background: #5a67d8;
        }

        button:active {
            transform: scale(0.98);
        }

        .switch {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin-top: 20px;
        }

        .switch a {
            color: #2563EB;
            font-weight: 600;
            text-decoration: none;
        }

        .switch a:hover {
            text-decoration: underline;
        }
    </style> --}}





    <style>
        @property --angle {
            syntax: '<angle>';
            initial-value: 0deg;
            inherits: false;
        }

        :root {
            --bg: #F8FAFC;
            --primary: #2563EB;
            --secondary: #2563EB;
            --accent: #0EA5E9;
            --text: #1E293B;
            --muted: #64748B;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
            background: var(--bg);
        }




        /* الكارد الزجاجي */
        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 42px 34px;
            border-radius: 26px;
            background: #FFFFFF;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.12),
                inset 0 1px 0 #E2E8F0;
            animation: rise 0.9s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        /* حدود متدرجة ودوّارة */
        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            padding: 1.5px;
            border-radius: inherit;
            background: conic-gradient(from var(--angle),
                    transparent 0deg,
                    var(--secondary) 90deg,
                    var(--primary) 180deg,
                    var(--accent) 270deg,
                    transparent 360deg);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            animation: spin 6s linear infinite;
        }

        .card h1 {
            text-align: center;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
            color: #0F172A;
            animation: shine 6s linear infinite;
        }

        .card .subtitle {
            text-align: center;
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 30px;
        }

        /* الحقول */
        .field {
            margin-bottom: 20px;
            animation: fadeUp 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .field:nth-of-type(1) {
            animation-delay: 0.15s;
        }

        .field:nth-of-type(2) {
            animation-delay: 0.25s;
        }

        .field:nth-of-type(3) {
            animation-delay: 0.35s;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.4px;
            color: var(--muted);
            margin-bottom: 8px;
            transition: color 0.25s;
        }

        .field:focus-within label {
            color: var(--secondary);
        }

        .field input:not([type="checkbox"]) {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            color: #1E293B;
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background 0.25s, transform 0.25s;
        }

        .field input::placeholder {
            color: #94A3B8;
        }

        .field input:focus {
            background: #F8FAFC;
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15), 0 0 24px rgba(37, 99, 235, 0.25);
            transform: translateY(-1px);
        }

        .field input.invalid {
            border-color: #F43F5E;
            box-shadow: 0 0 0 4px rgba(244, 63, 94, 0.15);
        }

        /* الإكمال التلقائي بالمتصفح */
        .field input:-webkit-autofill {
            -webkit-text-fill-color: #1E293B;
            -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset;
            transition: background-color 9999s;
        }

        .error {
            color: #E11D48;
            font-size: 13px;
            margin-top: 6px;
            animation: shake 0.4s;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 22px;
            cursor: pointer;
        }

        .remember input {
            accent-color: var(--primary);
            width: 16px;
            height: 16px;
        }

        /* الزر الرئيسي */
        button {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 14px;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: #fff;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            background: #2563EB;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.22);
            animation: gradientMove 6s linear infinite;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        /* لمعة تعبر الزر */
        button::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            transform: skewX(-20deg);
            transition: left 0.7s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.22);
            background: #1D4ED8;
        }

        button:hover::after {
            left: 140%;
        }

        button:active {
            transform: translateY(0) scale(0.98);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 24px 0;
            font-size: 13px;
            color: var(--muted);
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #E2E8F0;
        }

        /* زر الضيف */
        .guest-btn {
            display: block;
            padding: 13px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            color: var(--text);
            background: #F8FAFC;
            border-radius: 14px;
            box-shadow: inset 0 0 0 1.5px #E2E8F0;
            transition: background 0.25s, box-shadow 0.25s, transform 0.2s;
        }

        .guest-btn:hover {
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px var(--secondary), 0 0 22px rgba(37, 99, 235, 0.2);
            transform: translateY(-2px);
        }

        .guest-btn:active {
            transform: scale(0.98);
        }

        .switch {
            text-align: center;
            font-size: 14px;
            color: var(--muted);
            margin-top: 24px;
        }

        .switch a {
            color: var(--secondary);
            font-weight: 600;
            text-decoration: none;
            background: linear-gradient(var(--secondary, var(--nav-secondary)), var(--secondary, var(--nav-secondary))) no-repeat 0 100% / 0 2px;
            transition: background-size 0.3s;
        }

        .switch a:hover {
            background-size: 100% 2px;
        }

        /* الحركات */
        @keyframes spin {
            to {
            --angle: 360deg;
        }
        }

        @keyframes shine {
            to {
            background-position: 250% center;
        }
        }

        @keyframes gradientMove {
            to {
            background-position: 300% 0;
        }
        }

        @keyframes rise {
            from {
            opacity: 0;
            transform: translateY(40px) scale(0.96);
        }

            to {
            opacity: 1;
            transform: none;
        }
        }

        @keyframes fadeUp {
            from {
            opacity: 0;
            transform: translateY(18px);
        }

            to {
            opacity: 1;
            transform: none;
        }
        }

        @keyframes float1 {

            0%,
            100% {
            transform: translate(0, 0);
        }

            50% {
            transform: translate(120px, 90px);
        }
        }

        @keyframes float2 {

            0%,
            100% {
            transform: translate(0, 0);
        }

            50% {
            transform: translate(-110px, -80px);
        }
        }

        @keyframes shake {

            0%,
            100% {
            transform: translateX(0);
        }

            25% {
            transform: translateX(-5px);
        }

            75% {
            transform: translateX(5px);
        }
        }

        @media (max-width: 480px) {
            .card {
            padding: 32px 22px;
        }

            .card h1 {
            font-size: 26px;
        }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
            animation: none !important;
            transition: none !important;
        }
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            width: 100%;
            padding-inline-end: 50px !important;
        }

        .toggle-pass,
        .toggle-pass:hover,
        .toggle-pass:active {
            position: absolute;
            top: 50%;
            inset-inline-end: 8px;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: none;
            border-radius: 10px;
            box-shadow: none;
            animation: none;
            color: var(--muted);
            cursor: pointer;
            transition: color 0.2s, background 0.2s;
        }

        .toggle-pass::after {
            display: none;
        }

        .toggle-pass:hover {
            color: var(--secondary);
            background: #F8FAFC;
        }

        .toggle-pass:focus-visible {
            outline: 2px solid var(--secondary);
            outline-offset: 2px;
        }

        .toggle-pass .eye-closed {
            display: none;
        }

        .toggle-pass.active .eye-open {
            display: none;
        }

        .toggle-pass.active .eye-closed {
            display: block;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Welcome Back</h1>
        <p class="subtitle">Log in to your account</p>

        <form action="{{ route('login') }}" method="post">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="@error('email') invalid @enderror" autofocus>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" required>
                    <button type="button" class="toggle-pass" aria-label="Show password">
                        <svg class="eye-open" viewBox="0 0 24 24" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg class="eye-closed" viewBox="0 0 24 24" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                            <line x1="1" y1="1" x2="23" y2="23" />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Log in</button>
        </form>
        <div class="divider"><span>or</span></div>

        <a href="{{ route('dashboard') }}" class="guest-btn">Continue as guest</a>
        <p class="switch">
            Don't have an account?
            <a href="{{ route('showRegister') }}">Register</a>
        </p>
    </div>

    <script>
        document.querySelectorAll('.toggle-pass').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.parentElement.querySelector('input');
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.classList.toggle('active', show);
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>

</html>

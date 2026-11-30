<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }


        .field select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background-color: #fff;
            color: #374151;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            cursor: pointer;
            transition: all 0.2s ease;

            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 45px;
        }

        .field select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }

        .field select option {
            padding: 12px;
            color: #374151;
        }

        .field select.invalid {
            border-color: #ef4444;
        }



        .experience-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 10px;
        }

        .experience-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .experience-option:has(input:checked) {
            border-color: #6366f1;
            background: #eef2ff;
        }

        .experience-option input {
            accent-color: #6366f1;
            width: 17px;
            height: 17px;
        }


        .card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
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

        .field input {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .field input.invalid {
            border-color: #ef4444;
        }

        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .skill-option input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .skill-option span {
            display: inline-block;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 600;
            color: #4b5563;
            background: #fff;
            border-radius: 999px;
            box-shadow: inset 0 0 0 1.5px #d1d5db;
            cursor: pointer;
            transition: all 0.2s;
        }

        .skill-option input:checked+span {
            color: #fff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: none;
        }

        .skill-option input:focus-visible+span {
            outline: 3px solid rgba(102, 126, 234, 0.35);
            outline-offset: 2px;
        }

        .field select,
        .field input[type="number"] {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            font-family: inherit;
            color: #1f2937;
            background: #fff;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        /* سهم مخصص للـ select */
        .field select {
            appearance: none;
            -webkit-appearance: none;
            padding-right: 40px;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5.5 7.5l4.5 4.5 4.5-4.5' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
        }

        .field select:focus,
        .field input[type="number"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .field select.invalid,
        .field input[type="number"].invalid {
            border-color: #ef4444;
        }

        .field input[type="number"]::placeholder {
            color: #9ca3af;
        }

        /* ظهور ناعم لحقل السنوات */
        .years-field {
            animation: slideDown 0.25s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error {
            color: #ef4444;
            font-size: 13px;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 13px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            background: #667eea;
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
            color: #667eea;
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
            --bg: #07070f;
            --primary: #7c5cff;
            --secondary: #00d4ff;
            --accent: #ff4ecd;
            --text: #e8e8f5;
            --muted: #9a9ab8;
            color-scheme: dark;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            padding: 30px 20px;
            position: relative;
            overflow-x: hidden;
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
            background:
                radial-gradient(circle at 20% 15%, #1b1245 0%, transparent 50%),
                radial-gradient(circle at 80% 85%, #0b2d4f 0%, transparent 50%),
                var(--bg);
            background-attachment: fixed;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.55;
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            width: 480px;
            height: 480px;
            background: var(--primary);
            top: -140px;
            left: -140px;
            animation: float1 14s ease-in-out infinite;
        }

        body::after {
            width: 420px;
            height: 420px;
            background: var(--accent);
            bottom: -130px;
            right: -110px;
            animation: float2 16s ease-in-out infinite;
        }

        /* margin:auto = توسيط آمن، الكارد الطويل ما بينقص من فوق */
        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            margin: auto;
            padding: 42px 34px;
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.06);
            -webkit-backdrop-filter: blur(26px) saturate(150%);
            backdrop-filter: blur(26px) saturate(150%);
            box-shadow:
                0 30px 80px rgba(0, 0, 0, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.14);
            animation: rise 0.9s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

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
            background: linear-gradient(90deg, #fff, var(--secondary), var(--accent), #fff);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 6s linear infinite;
        }

        .card .subtitle {
            text-align: center;
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 30px;
        }

        /* ---------- الحقول ---------- */
        .field {
            margin-bottom: 20px;
            animation: fadeUp 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .field:nth-of-type(1) {
            animation-delay: 0.10s;
        }

        .field:nth-of-type(2) {
            animation-delay: 0.16s;
        }

        .field:nth-of-type(3) {
            animation-delay: 0.22s;
        }

        .field:nth-of-type(4) {
            animation-delay: 0.28s;
        }

        .field:nth-of-type(5) {
            animation-delay: 0.34s;
        }

        .field:nth-of-type(6) {
            animation-delay: 0.40s;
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

        /* كل الـ inputs ما عدا checkbox/radio (حتى ما يخرب التنسيق لما يتغير type) */
        .field input:not([type="checkbox"]):not([type="radio"]),
        .field select {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            font-family: inherit;
            color: #fff;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background-color 0.25s, transform 0.25s;
        }

        .field input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .field input:not([type="checkbox"]):not([type="radio"]):focus,
        .field select:focus {
            background-color: rgba(255, 255, 255, 0.09);
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(0, 212, 255, 0.15), 0 0 24px rgba(0, 212, 255, 0.25);
            transform: translateY(-1px);
        }

        .field input.invalid,
        .field select.invalid {
            border-color: #ff5c7a;
            box-shadow: 0 0 0 4px rgba(255, 92, 122, 0.15);
        }

        .field input:-webkit-autofill {
            -webkit-text-fill-color: #fff;
            -webkit-box-shadow: 0 0 0 1000px #15152b inset;
            transition: background-color 9999s;
        }

        /* ---------- select ---------- */
        .field select {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            padding-right: 44px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5.5 7.5l4.5 4.5 4.5-4.5' stroke='%2300d4ff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        .field select option {
            background: #15152b;
            color: var(--text);
            padding: 12px;
        }

        /* ---------- number ---------- */
        .field input[type="number"] {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        .field input[type="number"]::-webkit-inner-spin-button,
        .field input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .years-field {
            animation: slideDown 0.3s ease;
        }

        /* ---------- خيارات الخبرة ---------- */
        .experience-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 10px;
        }

        .experience-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            cursor: pointer;
            transition: border-color 0.25s, background 0.25s, box-shadow 0.25s, color 0.25s, transform 0.2s;
        }

        .experience-option:hover {
            border-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .experience-option:has(input:checked) {
            color: #fff;
            border-color: var(--secondary);
            background: rgba(0, 212, 255, 0.1);
            box-shadow: 0 0 22px rgba(0, 212, 255, 0.25);
        }

        .experience-option input {
            accent-color: var(--secondary);
            width: 17px;
            height: 17px;
        }

        /* ---------- المهارات (pills) ---------- */
        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .skill-option {
            position: relative;
        }

        .skill-option input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .skill-option span {
            display: inline-block;
            padding: 9px 18px;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
            background: rgba(255, 255, 255, 0.05);
            border-radius: 999px;
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.14);
            cursor: pointer;
            transition: all 0.25s;
        }

        .skill-option span:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: inset 0 0 0 1.5px var(--secondary);
        }

        .skill-option input:checked+span {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            box-shadow: 0 6px 22px rgba(124, 92, 255, 0.5);
        }

        .skill-option input:focus-visible+span {
            outline: 2px solid var(--secondary);
            outline-offset: 3px;
        }

        .error {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 8px;
            padding: 9px 12px;
            font-size: 13px;
            line-height: 1.4;
            color: #ffb3c0;
            background: rgba(255, 92, 122, 0.1);
            border: 1px solid rgba(255, 92, 122, 0.3);
            border-radius: 10px;
            animation: shake 0.4s;
        }

        .error::before {
            content: "!";
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 800;
            color: #fff;
            background: #ff5c7a;
            border-radius: 50%;
            margin-top: 1px;
        }

        /* ---------- الزر الرئيسي ---------- */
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
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent), var(--primary));
            background-size: 300% 100%;
            box-shadow: 0 10px 30px rgba(124, 92, 255, 0.45);
            animation: gradientMove 6s linear infinite;
            transition: transform 0.2s, box-shadow 0.2s;
        }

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
            box-shadow: 0 16px 40px rgba(0, 212, 255, 0.4);
        }

        button:hover::after {
            left: 140%;
        }

        button[type="submit"] {
            margin-top: 28px !important;
        }

        button:active {
            transform: translateY(0) scale(0.98);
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
            background: linear-gradient(var(--secondary), var(--secondary)) no-repeat 0 100% / 0 2px;
            transition: background-size 0.3s;
        }

        .switch a:hover {
            background-size: 100% 2px;
        }

        /* ---------- زر العين ---------- */
        .password-wrap {
            position: relative;
        }

        .password-wrap input {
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
            background: rgba(255, 255, 255, 0.08);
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

        /* ---------- الحركات ---------- */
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

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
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

            .experience-options {
                grid-template-columns: 1fr;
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
    </style>
</head>

<body>
    <div class="card">
        <h1>Create Account</h1>
        <p class="subtitle">Fill in your details to get started</p>
        <form action="{{ route('register') }}" method="post">
            @csrf

            <div class="field">
                <label for="first_name">first_name</label>
                <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}"
                    class="@error('first_name') invalid @enderror">
                @error('first_name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="last_name">last_name</label>
                <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}"
                    class="@error('last_name') invalid @enderror">
                @error('last_name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="@error('email') invalid @enderror" required>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>


            <div class="field">
                <label for="position">Position</label>

                <select name="position" id="position">
                    <option value="">Select Position</option>

                    <option value="backend" @selected(old('position') == 'backend')>
                        Backend
                    </option>

                    <option value="frontend" @selected(old('position') == 'frontend')>
                        Frontend
                    </option>

                    <option value="mobile" @selected(old('position') == 'mobile')>
                        Mobile
                    </option>
                </select>

                @error('position')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="has_experience">Has experience?</label>
                <select name="has_experience" id="has_experience" required
                    class="@error('has_experience') invalid @enderror"
                    onchange="document.getElementById('yearsField').style.display = (this.value === '1') ? 'block' : 'none'">
                    <option value="">Select</option>
                    <option value="1" {{ old('has_experience') === '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('has_experience') === '0' ? 'selected' : '' }}>No</option>
                </select>
                @error('has_experience')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field years-field" id="yearsField"
                style="display: {{ old('has_experience') === '1' ? 'block' : 'none' }}">
                <label for="experience_years">Years of experience (1 - 20)</label>
                <input type="number" name="experience_years" id="experience_years"
                    value="{{ old('experience_years') }}" min="1" max="20" placeholder="e.g. 3"
                    class="@error('experience_years') invalid @enderror">
                @error('experience_years')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>


            @php
                $allSkills = ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'Vue', 'Git'];
                $selected = old('skills', []);
            @endphp

            <div class="field">
                <label>Skills (choose at least 2)</label>

                <div class="skills-grid">
                    @foreach ($allSkills as $skill)
                        <label class="skill-option">
                            <input type="checkbox" name="skills[]" value="{{ $skill }}"
                                {{ in_array($skill, $selected) ? 'checked' : '' }}>
                            <span>{{ $skill }}</span>
                        </label>
                    @endforeach
                </div>

                @error('skills')
                    <p class="error">{{ $message }}</p>
                @enderror

                @foreach ($errors->get('skills.*') as $messages)
                    @foreach ($messages as $message)
                        <p class="error">{{ $message }}</p>
                    @endforeach
                @endforeach
            </div>


            <div class="field">
                <label for="birth_date">Birth date</label>
                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                    class="{{ $errors->has('birth_date') ? 'invalid' : '' }}">
                @error('birth_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="phone">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                    class="@error('phone') invalid @enderror">
                @error('phone')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password"
                        class="{{ $errors->has('password') ? 'invalid' : '' }}">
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
                @foreach ($errors->get('password') as $message)
                    <div class="error">{{ $message }}</div>
                @endforeach
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <div class="password-wrap">
                    <input type="password" name="password_confirmation" id="password_confirmation">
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

                @error('password_confirmation')
                    <div class="error">{{ $message }}</div>
                @enderror

                <button type="submit">Register</button>
        </form>

        <p class="switch">
            Already have an account?
            <a href="{{ route('login') }}">Log in</a>
        </p>
        </form>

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

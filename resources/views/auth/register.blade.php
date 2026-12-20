<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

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
            color-scheme: light;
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
            background: var(--bg);
            background-attachment: fixed;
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
            background: #FFFFFF;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.12),
                inset 0 1px 0 #E2E8F0;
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
            color: #0F172A;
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
            color: #1E293B;
            background-color: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background-color 0.25s, transform 0.25s;
        }

        .field input::placeholder {
            color: #94A3B8;
        }

        .field input:not([type="checkbox"]):not([type="radio"]):focus,
        .field select:focus {
            background-color: #F8FAFC;
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15), 0 0 24px rgba(37, 99, 235, 0.25);
            transform: translateY(-1px);
        }

        .field input.invalid,
        .field select.invalid {
            border-color: #F43F5E;
            box-shadow: 0 0 0 4px rgba(244, 63, 94, 0.15);
        }

        .field input:-webkit-autofill {
            -webkit-text-fill-color: #1E293B;
            -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset;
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
            background: #FFFFFF;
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
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            cursor: pointer;
            transition: border-color 0.25s, background 0.25s, box-shadow 0.25s, color 0.25s, transform 0.2s;
        }

        .experience-option:hover {
            border-color: #E2E8F0;
            transform: translateY(-2px);
        }

        .experience-option:has(input:checked) {
            color: #1E293B;
            border-color: var(--secondary);
            background: rgba(37, 99, 235, 0.1);
            box-shadow: 0 0 22px rgba(37, 99, 235, 0.25);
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
            background: #F8FAFC;
            border-radius: 999px;
            box-shadow: inset 0 0 0 1.5px #E2E8F0;
            cursor: pointer;
            transition: all 0.25s;
        }

        .skill-option span:hover {
            color: #1E293B;
            transform: translateY(-2px);
            box-shadow: inset 0 0 0 1.5px var(--secondary);
        }

        .skill-option input:checked+span {
            color: #fff;
            background: #2563EB;
            box-shadow: 0 6px 22px rgba(37, 99, 235, 0.22);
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
            color: #E11D48;
            background: rgba(244, 63, 94, 0.1);
            border: 1px solid rgba(244, 63, 94, 0.3);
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
            background: #F43F5E;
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
            background: #2563EB;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.22);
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
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.22);
            background: #1D4ED8;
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
            background: linear-gradient(var(--secondary, var(--nav-secondary)), var(--secondary, var(--nav-secondary))) no-repeat 0 100% / 0 2px;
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
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    class="@error('name') invalid @enderror">
                @error('name')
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


            {{-- <div class="field">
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
            </div> --}}

            {{-- <div class="field">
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
            </div> --}}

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

            {{-- <div class="field">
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
                @enderror --}}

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

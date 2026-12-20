{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce')</title>
    <style>
        :root {
            /* ===== Brand palette ===== */
            --color-primary: #0F172A;       /* Slate 900: header, footer, main headings */
            --color-accent: #2563EB;        /* Blue 600: buttons, links, icons */
            --color-accent-hover: #1D4ED8;  /* Blue 700 */
            --color-secondary: #0EA5E9;     /* Sky 500: badges, light touches */
            --color-bg: #F8FAFC;            /* Slate 50: page background */
            --color-surface: #FFFFFF;       /* cards, modals, dropdowns */
            --color-border: #E2E8F0;        /* Slate 200 */
            --color-text: #1E293B;          /* Slate 800 */
            --color-muted: #64748B;         /* Slate 500 */
            --color-success: #10B981;       /* Emerald 500 */
            --color-sale: #F43F5E;          /* Rose 500 */
            --color-rating: #F59E0B;        /* Amber 500 */

            /* ===== Legacy names used by the page styles ===== */
            --nav-bg: var(--color-bg);
            --nav-primary: var(--color-accent);
            --nav-secondary: var(--color-accent);
            --nav-accent: var(--color-secondary);
            --nav-text: var(--color-text);
            --nav-muted: var(--color-muted);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
            color: var(--color-text);
            background: var(--color-bg);
        }

        /* ---------- Navbar ---------- */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 32px;
            color: #fff;
            background: var(--color-primary);
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.06), 0 4px 16px rgba(15, 23, 42, 0.18);
        }

        .navbar .brand {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #fff;
            text-decoration: none;
        }

        .user-menu {
            position: relative;
        }

        .guest-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .guest-login,
        .guest-register {
            padding: 9px 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 999px;
            transition: background 0.2s, box-shadow 0.2s;
        }

        .guest-login {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.22);
        }

        .guest-login:hover {
            background: rgba(255, 255, 255, 0.14);
            box-shadow: inset 0 0 0 1.5px var(--color-secondary);
        }

        .guest-register {
            color: #fff;
            background: var(--color-accent);
        }

        .guest-register:hover {
            background: var(--color-accent-hover);
        }

        .user-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 14px 5px 5px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            border-radius: 999px;
            box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.22);
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
        }

        .user-trigger:hover,
        .user-menu.open .user-trigger {
            background: rgba(255, 255, 255, 0.14);
            box-shadow: inset 0 0 0 1.5px var(--color-secondary);
        }

        .user-trigger:focus-visible,
        .guest-login:focus-visible,
        .guest-register:focus-visible {
            outline: 2px solid var(--color-secondary);
            outline-offset: 3px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            background: var(--color-accent);
            border-radius: 50%;
        }

        .chevron {
            width: 14px;
            height: 14px;
            color: var(--color-secondary);
            transition: transform 0.25s;
        }

        .user-menu.open .chevron {
            transform: rotate(180deg);
        }

        .dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 12px);
            width: 240px;
            padding: 8px;
            color: var(--color-text);
            background: var(--color-surface);
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.18), inset 0 0 0 1px var(--color-border);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(0.97);
            transform-origin: top right;
            transition: opacity 0.25s, transform 0.25s, visibility 0.25s;
        }

        .user-menu.open .dropdown {
            opacity: 1;
            visibility: visible;
            transform: none;
        }

        .dropdown-header {
            padding: 10px 12px 12px;
            margin-bottom: 6px;
            border-bottom: 1px solid var(--color-border);
        }

        .dropdown-header .name {
            font-size: 15px;
            font-weight: 700;
            color: var(--color-text);
        }

        .dropdown-header .email {
            font-size: 12px;
            color: var(--color-muted);
            margin-top: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dropdown a,
        .dropdown button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            font-size: 14px;
            font-family: inherit;
            color: var(--color-text);
            text-align: left;
            text-decoration: none;
            background: none;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        .dropdown a:hover,
        .dropdown button:hover {
            color: var(--color-accent);
            background: var(--color-bg);
        }

        .dropdown .logout {
            color: var(--color-sale);
        }

        .dropdown .logout:hover {
            color: #E11D48;
            background: rgba(244, 63, 94, 0.08);
        }

        .dropdown hr {
            border: none;
            height: 1px;
            margin: 6px 0;
            background: var(--color-border);
        }

        /* ---------- Layout ---------- */
        .layout {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
        }

        .container {
            flex: 1;
            min-width: 0;
            max-width: 960px;
            margin: 32px auto;
            padding: 0 24px;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 12px 18px;
            }

            .layout {
                flex-direction: column;
            }

            .container {
                margin: 20px auto;
                padding: 0 16px;
            }
        }

        @media (max-width: 480px) {
            .user-trigger .username {
                display: none;
            }

            .user-trigger {
                padding-right: 8px;
            }

            .guest-login,
            .guest-register {
                padding: 8px 14px;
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

    {{-- CSS خاص بكل صفحة --}}
    @stack('styles')
</head>

<body>
    <nav class="navbar">
        <div class="brand">E-Commerce</div>

        @auth
            <div class="user-menu" id="userMenu">
                <button type="button" class="user-trigger" id="userTrigger" aria-haspopup="true" aria-expanded="false">
                    <span class="avatar">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="username">{{ auth()->user()->name }}</span>
                    <svg class="chevron" viewBox="0 0 20 20" fill="none">
                        <path d="M5.5 7.5l4.5 4.5 4.5-4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>

                <div class="dropdown">
                    <div class="dropdown-header">
                        <div class="name">{{ auth()->user()->name }}</div>
                        <div class="email">{{ auth()->user()->email }}</div>
                    </div>

                    <a href="#">👤 Profile</a>
                    <a href="#">⚙️ Settings</a>

                    <hr>

                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="logout">🚪 Logout</button>
                    </form>
                </div>
            </div>
        @else
            <div class="guest-links">
                <a href="{{ route('showLogin') }}" class="guest-login">Log in</a>
                <a href="{{ route('showRegister') }}" class="guest-register">Register</a>
            </div>
        @endauth
    </nav>

    <div class="layout">
        @include('partials.sidebar')

        <main class="container">
            @yield('content')
        </main>
    </div>

    @include('partials.footer')

    <script>
        const menu = document.getElementById('userMenu');
        const trigger = document.getElementById('userTrigger');

        function setOpen(open) {
            menu.classList.toggle('open', open);
            trigger.setAttribute('aria-expanded', open);
        }

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            setOpen(!menu.classList.contains('open'));
        });

        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target)) setOpen(false);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setOpen(false);
        });
    </script>
    @include('partials.deleteModal')

    @stack('scripts')
</body>

</html>

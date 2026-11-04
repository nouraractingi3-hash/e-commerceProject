{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce')</title>
    <style>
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
            background: #f3f4f6;
            color: #1f2937;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }

        .navbar .brand {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        /* ---------- User dropdown ---------- */
        .user-menu {
            position: relative;
        }

        .user-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 12px 5px 5px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            border-radius: 999px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .user-trigger:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            color: #667eea;
            background: #fff;
            border-radius: 50%;
        }

        .chevron {
            width: 14px;
            height: 14px;
            transition: transform 0.2s;
        }

        .user-menu.open .chevron {
            transform: rotate(180deg);
        }

        .dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 230px;
            padding: 8px;
            background: #fff;
            color: #1f2937;
            border-radius: 14px;
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.18);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: opacity 0.2s, transform 0.2s, visibility 0.2s;
        }

        .user-menu.open .dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 10px 12px 12px;
            margin-bottom: 6px;
            border-bottom: 1px solid #e5e7eb;
        }

        .dropdown-header .name {
            font-size: 15px;
            font-weight: 700;
        }

        .dropdown-header .email {
            font-size: 12px;
            color: #6b7280;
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
            color: #374151;
            text-align: left;
            text-decoration: none;
            background: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s;
        }

        .dropdown a:hover,
        .dropdown button:hover {
            background: #f3f4f6;
        }

        .dropdown .logout {
            color: #dc2626;
        }

        .dropdown .logout:hover {
            background: #fef2f2;
        }

        .dropdown hr {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 6px 0;
        }

        /* ---------- Layout ---------- */
        .layout {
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
        }
    </style>

    {{-- CSS خاص بكل صفحة --}}
    @stack('styles')
</head>

<body>
    <nav class="navbar">
        <div class="brand">E-Commerce</div>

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

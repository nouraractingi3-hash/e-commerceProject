{{-- resources/views/partials/navbar.blade.php --}}
<style>
    :root {
        --nav-primary: #7c5cff;
        --nav-secondary: #00d4ff;
        --nav-accent: #ff4ecd;
        --nav-text: #e8e8f5;
        --nav-muted: #9a9ab8;
    }

    .navbar {
        position: sticky;
        top: 0;
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 32px;
        color: var(--nav-text);
        background: rgba(10, 10, 24, 0.72);
        -webkit-backdrop-filter: blur(22px) saturate(160%);
        backdrop-filter: blur(22px) saturate(160%);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
        font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
    }

    /* خط متدرج متحرك تحت الـ navbar */
    .navbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--nav-primary), var(--nav-secondary), var(--nav-accent), var(--nav-primary));
        background-size: 300% 100%;
        animation: navFlow 6s linear infinite;
    }

    .navbar .brand {
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -0.3px;
        text-decoration: none;
        background: linear-gradient(90deg, #fff, var(--nav-secondary), var(--nav-accent), #fff);
        background-size: 250% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: navShine 6s linear infinite;
    }

    .user-menu {
        position: relative;
    }

    .user-trigger {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 5px 14px 5px 5px;
        font-size: 14px;
        font-weight: 600;
        font-family: inherit;
        color: var(--nav-text);
        background: rgba(255, 255, 255, 0.06);
        border: none;
        border-radius: 999px;
        box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.14);
        cursor: pointer;
        transition: background 0.25s, box-shadow 0.25s, transform 0.2s;
    }

    .user-trigger:hover,
    .user-menu.open .user-trigger {
        background: rgba(255, 255, 255, 0.1);
        box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(0, 212, 255, 0.25);
        transform: translateY(-1px);
    }

    .user-trigger:focus-visible {
        outline: 2px solid var(--nav-secondary);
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
        background: linear-gradient(135deg, var(--nav-primary), var(--nav-accent));
        border-radius: 50%;
        box-shadow: 0 4px 16px rgba(124, 92, 255, 0.5);
    }

    .chevron {
        width: 14px;
        height: 14px;
        color: var(--nav-secondary);
        transition: transform 0.25s;
    }

    .user-menu.open .chevron {
        transform: rotate(180deg);
    }

    /* القائمة المنسدلة (زجاجية) */
    .dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 12px);
        width: 240px;
        padding: 8px;
        color: var(--nav-text);
        background: rgba(18, 18, 38, 0.88);
        -webkit-backdrop-filter: blur(26px) saturate(150%);
        backdrop-filter: blur(26px) saturate(150%);
        border-radius: 18px;
        box-shadow:
            0 24px 60px rgba(0, 0, 0, 0.55),
            inset 0 0 0 1px rgba(255, 255, 255, 0.1);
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
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .dropdown-header .name {
        font-size: 15px;
        font-weight: 700;
        color: #fff;
    }

    .dropdown-header .email {
        font-size: 12px;
        color: var(--nav-muted);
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
        color: var(--nav-text);
        text-align: left;
        text-decoration: none;
        background: none;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.2s, color 0.2s, transform 0.2s;
    }

    .dropdown a:hover,
    .dropdown button:hover {
        color: #fff;
        background: rgba(0, 212, 255, 0.1);
        transform: translateX(3px);
    }

    .dropdown .logout {
        color: #ff7b93;
    }

    .dropdown .logout:hover {
        color: #ff9fb0;
        background: rgba(255, 92, 122, 0.12);
    }

    .dropdown hr {
        border: none;
        height: 1px;
        margin: 6px 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.18), transparent);
    }

    @keyframes navFlow {
        to {
            background-position: 300% 0;
        }
    }

    @keyframes navShine {
        to {
            background-position: 250% center;
        }
    }

    @media (max-width: 768px) {
        .navbar {
            padding: 12px 18px;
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

    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="brand">E-Commerce</a>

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

<script>
    (function() {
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
    })();
</script>

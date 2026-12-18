{{-- resources/views/partials/sidebar.blade.php --}}
<style>
    .sidebar {
        position: relative;
        z-index: 1;
        width: 240px;
        flex-shrink: 0;
        padding: 24px 16px;
        color: var(--nav-text);
        background: rgba(10, 10, 24, 0.6);
        -webkit-backdrop-filter: blur(22px) saturate(160%);
        backdrop-filter: blur(22px) saturate(160%);
        box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.08), 10px 0 40px rgba(0, 0, 0, 0.25);
        font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
    }

    .sidebar-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin: 0 12px 14px;
        background: linear-gradient(90deg, var(--nav-secondary), var(--nav-accent));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .sidebar-menu {
        list-style: none;
    }

    .sidebar-menu li {
        margin-bottom: 6px;
    }

    .sidebar-menu a {
        position: relative;
        display: block;
        padding: 12px 14px;
        font-size: 15px;
        color: var(--nav-muted);
        text-decoration: none;
        border-radius: 12px;
        transition: background 0.25s, color 0.25s, transform 0.2s, box-shadow 0.25s;
    }

    .sidebar-menu a:hover {
        color: #fff;
        background: rgba(0, 212, 255, 0.1);
        box-shadow: inset 0 0 0 1px rgba(0, 212, 255, 0.35);
        transform: translateX(4px);
    }

    .sidebar-menu a:focus-visible {
        outline: 2px solid var(--nav-secondary);
        outline-offset: 2px;
    }

    .sidebar-menu a.active {
        color: #fff;
        font-weight: 700;
        background: linear-gradient(135deg, var(--nav-primary), var(--nav-accent));
        box-shadow: 0 8px 24px rgba(124, 92, 255, 0.5);
    }

    .sidebar-menu a.active:hover {
        transform: translateX(4px);
        box-shadow: 0 10px 30px rgba(255, 78, 205, 0.45);
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            padding: 16px;
            box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.08);
        }
    }
</style>

<aside class="sidebar">
    <p class="sidebar-title">Menu</p>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                📦 Products
            </a>
        </li>
        <li>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                🗂️ Categories
            </a>
        </li>
        <li>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                🧾 Orders
            </a>
        </li>
    </ul>
</aside>

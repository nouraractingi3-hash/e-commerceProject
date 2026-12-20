{{-- resources/views/partials/sidebar.blade.php --}}
<style>
    .sidebar {
        position: relative;
        z-index: 1;
        width: 240px;
        flex-shrink: 0;
        padding: 24px 16px;
        color: var(--color-text);
        background: var(--color-surface);
        box-shadow: inset -1px 0 0 var(--color-border);
        font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
    }

    .sidebar-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin: 0 12px 14px;
        color: var(--color-muted);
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
        color: var(--color-text);
        text-decoration: none;
        border-radius: 12px;
        transition: background 0.2s, color 0.2s;
    }

    .sidebar-menu a:hover {
        color: var(--color-accent);
        background: var(--color-bg);
    }

    .sidebar-menu a:focus-visible {
        outline: 2px solid var(--color-accent);
        outline-offset: 2px;
    }

    .sidebar-menu a.active {
        color: #fff;
        font-weight: 700;
        background: var(--color-accent);
    }

    .sidebar-menu a.active:hover {
        color: #fff;
        background: var(--color-accent-hover);
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            padding: 16px;
            box-shadow: inset 0 -1px 0 var(--color-border);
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

{{-- resources/views/partials/sidebar.blade.php --}}
<style>
    .sidebar {
        width: 240px;
        flex-shrink: 0;
        padding: 24px 16px;
        background: #1f2937;
        color: #fff;
        font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
    }

    .sidebar-title {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #9ca3af;
        margin: 0 12px 12px;
    }

    .sidebar-menu {
        list-style: none;
    }

    .sidebar-menu li {
        margin-bottom: 4px;
    }

    .sidebar-menu a {
        display: block;
        padding: 12px 14px;
        font-size: 15px;
        color: #d1d5db;
        text-decoration: none;
        border-radius: 10px;
        transition: background 0.2s, color 0.2s;
    }

    .sidebar-menu a:hover {
        background: #374151;
        color: #fff;
    }

    .sidebar-menu a.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            padding: 16px;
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
    </ul>
</aside>

{{-- resources/views/partials/footer.blade.php --}}
<style>
    .site-footer {
        position: relative;
        z-index: 1;
        margin-top: auto;
        padding: 30px 20px;
        color: #fff;
        background: var(--color-primary);
        font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
    }

    .footer-content {
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
    }

    .footer-brand {
        display: inline-block;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -0.3px;
        margin-bottom: 14px;
        color: #fff;
    }

    .footer-links {
        list-style: none;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px 22px;
        margin: 0 0 16px;
        padding: 0;
    }

    .footer-links a {
        position: relative;
        padding-bottom: 3px;
        color: #94A3B8;
        text-decoration: none;
        font-size: 14px;
        background: linear-gradient(var(--color-secondary), var(--color-secondary)) no-repeat 0 100% / 0 2px;
        transition: color 0.25s, background-size 0.3s;
    }

    .footer-links a:hover {
        color: #fff;
        background-size: 100% 2px;
    }

    .footer-links a:focus-visible {
        outline: 2px solid var(--color-secondary);
        outline-offset: 4px;
        border-radius: 4px;
    }

    .footer-copy {
        margin: 0;
        font-size: 13px;
        color: #94A3B8;
    }

    @media (max-width: 480px) {
        .site-footer {
            padding: 24px 16px;
        }

        .footer-links {
            gap: 8px 16px;
        }
    }
    </style>

<footer class="site-footer">
    <div class="footer-content">
        <div class="footer-brand">E-Commerce</div>

        <ul class="footer-links">
            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Privacy Policy</a></li>
        </ul>

        <p class="footer-copy">
            &copy; {{ date('Y') }} E-Commerce. All rights reserved.
        </p>
    </div>
</footer>

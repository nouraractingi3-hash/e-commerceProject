{{-- resources/views/partials/footer.blade.php --}}
<style>
    .site-footer {
        margin-top: auto;
        padding: 28px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
    }

    .footer-content {
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
    }

    .footer-brand {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .footer-links {
        list-style: none;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        margin: 0 0 14px;
        padding: 0;
    }

    .footer-links a {
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        opacity: 0.9;
        transition: opacity 0.2s;
    }

    .footer-links a:hover {
        opacity: 1;
        text-decoration: underline;
    }

    .footer-copy {
        margin: 0;
        font-size: 13px;
        opacity: 0.8;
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

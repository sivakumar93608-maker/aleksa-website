<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Aleksa Software Technologies</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-dark: #0f172a;
            --secondary-dark: #1a2332;
            --cyan: #00d9ff;
            --cyan-light: #00ffff;
            --text-light: #e0e7ff;
            --text-muted: #a0aec0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.7;
            color: var(--text-light);
            background: linear-gradient(135deg, var(--primary-dark) 0%, #0a0e16 50%, var(--secondary-dark) 100%);
            min-height: 100vh;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        a:hover {
            color: var(--cyan);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        header {
            background: rgba(15, 23, 42, 0.85);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(12px);
            box-shadow: 0 18px 50px rgba(0, 217, 255, 0.08);
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo::before {
            content: '';
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--cyan) 0%, #00b8d4 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--primary-dark);
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.85rem;
            align-items: center;
            justify-content: flex-end;
        }

        nav a {
            color: rgba(255, 255, 255, 0.88);
            padding: 0.65rem 0.95rem;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.25s ease;
        }

        nav a:hover {
            color: var(--cyan);
            background: rgba(0, 217, 255, 0.1);
        }

        header .header-button {
            background: var(--cyan);
            color: var(--primary-dark);
            padding: 0.7rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3);
            transition: all 0.25s ease;
        }

        header .header-button:hover {
            box-shadow: 0 15px 40px rgba(0, 217, 255, 0.5);
            transform: translateY(-2px);
        }

        footer {
            background: rgba(15, 23, 42, 0.9);
            color: #a0aec0;
            padding: 3rem 0 1rem;
            margin-top: 3rem;
            border-top: 1px solid rgba(0, 217, 255, 0.1);
        }

        footer .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        footer h3 {
            margin-bottom: 1rem;
            color: white;
        }

        footer a {
            color: #cbd5e1;
            display: block;
            margin-bottom: 0.5rem;
        }

        footer a:hover {
            color: var(--cyan);
        }

        .footer-bottom {
            border-top: 1px solid rgba(0, 217, 255, 0.1);
            padding-top: 1rem;
            text-align: center;
            color: var(--text-muted);
        }

        main {
            min-height: calc(100vh - 220px);
            margin: 2rem 0;
        }

        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            padding: 4.5rem 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(0, 217, 255, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(0, 217, 255, 0.12);
            border: 1px solid rgba(0, 217, 255, 0.3);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.16em;
            color: var(--cyan);
            border-radius: 999px;
            margin-bottom: 1.5rem;
            width: fit-content;
            font-weight: 700;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 4vw, 4rem);
            line-height: 1.1;
            margin-bottom: 1.25rem;
            color: white;
        }

        .hero h1 strong {
            color: var(--cyan);
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 2rem;
        }

        .hero .btn {
            min-width: 150px;
            font-weight: 600;
        }

        .hero .btn-primary {
            background: linear-gradient(135deg, var(--cyan) 0%, #00b8d4 100%);
            color: var(--primary-dark);
            box-shadow: 0 14px 40px rgba(0, 217, 255, 0.3);
        }

        .hero .btn-primary:hover {
            box-shadow: 0 20px 50px rgba(0, 217, 255, 0.5);
            transform: translateY(-3px);
        }

        .hero .btn-secondary {
            background: rgba(0, 217, 255, 0.12);
            color: var(--cyan);
            border: 1px solid rgba(0, 217, 255, 0.3);
            box-shadow: none;
        }

        .hero .btn-secondary:hover {
            background: rgba(0, 217, 255, 0.2);
            border-color: rgba(0, 217, 255, 0.5);
            transform: translateY(-3px);
        }

        .hero-image {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
            filter: drop-shadow(0 0 30px rgba(0, 217, 255, 0.3));
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.9rem 1.6rem;
            background: var(--cyan);
            color: var(--primary-dark);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.25s ease;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 600;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0, 217, 255, 0.3);
        }

        .btn-secondary {
            background: rgba(0, 217, 255, 0.1);
            color: var(--cyan);
            border: 1px solid rgba(0, 217, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(0, 217, 255, 0.2);
            border-color: var(--cyan);
        }

        .section {
            margin: 3rem 0;
            padding: 2rem 0;
        }

        .section-light {
            background: rgba(26, 35, 50, 0.5);
            border: 1px solid rgba(0, 217, 255, 0.1);
            border-radius: 16px;
            padding: 3rem 2rem;
        }

        .section-head {
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-label {
            display: inline-block;
            padding: 0.5rem 1rem;
            color: var(--cyan);
            background: rgba(0, 217, 255, 0.12);
            border: 1px solid rgba(0, 217, 255, 0.2);
            border-radius: 999px;
            font-weight: 700;
            letter-spacing: 0.08em;
            margin-bottom: 0.75rem;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .section-head h2 {
            font-size: clamp(2rem, 2.5vw, 2.75rem);
            line-height: 1.05;
            max-width: 760px;
            margin: 0 auto;
            color: white;
        }

        .section-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.75rem;
        }

        .card {
            background: rgba(26, 35, 50, 0.6);
            border: 1px solid rgba(0, 217, 255, 0.1);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            background: rgba(26, 35, 50, 0.8);
            border-color: rgba(0, 217, 255, 0.3);
            box-shadow: 0 15px 50px rgba(0, 217, 255, 0.15);
        }

        .card h3 {
            margin-bottom: 0.75rem;
            color: white;
        }

        .card-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin-bottom: 1.25rem;
            background: rgba(0, 217, 255, 0.12);
            border: 1px solid rgba(0, 217, 255, 0.2);
            border-radius: 12px;
            font-size: 1.5rem;
        }

        .card p {
            color: var(--text-muted);
            line-height: 1.8;
        }

        .card .card-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            background: rgba(0, 217, 255, 0.12);
            color: var(--cyan);
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .section-cta {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.1) 0%, rgba(0, 184, 212, 0.05) 100%);
            border: 1px solid rgba(0, 217, 255, 0.2);
            color: white;
            border-radius: 16px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0, 217, 255, 0.1);
        }

        .section-cta h2,
        .section-cta p {
            color: white;
        }

        .section-cta .btn {
            min-width: 190px;
            margin-top: 1rem;
            background: var(--cyan);
            color: var(--primary-dark);
        }

        .section-cta .btn:hover {
            box-shadow: 0 15px 40px rgba(0, 217, 255, 0.4);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.85rem;
            background: rgba(0, 217, 255, 0.12);
            color: var(--cyan);
            margin-bottom: 1rem;
        }

        input, textarea {
            color: white !important;
        }

        input::placeholder, textarea::placeholder {
            color: var(--text-muted) !important;
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                padding: 3rem 1.25rem;
            }

            .section-light {
                padding: 2rem 1.25rem;
            }

            .section-cta {
                padding: 2.5rem 1.25rem;
            }
        }

        @media (max-width: 680px) {
            header .container {
                flex-direction: column;
                align-items: stretch;
            }

            nav {
                justify-content: center;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 2.25rem;
            }

            .section-head h2 {
                font-size: 2rem;
            }

            .hero-actions {
                flex-direction: column;
            }

            .hero .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.875rem;
            }

            .section-head h2 {
                font-size: 1.5rem;
            }

            .logo::before {
                width: 32px;
                height: 32px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">Aleksa</div>
            <nav>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('pricing') }}">Pricing</a>
                <a href="{{ route('team') }}">Team</a>
                <a href="{{ route('blogs.index') }}">Blog</a>
                <a href="{{ route('events.index') }}">Events</a>
                <a href="{{ route('faq') }}">FAQ</a>
                <a href="{{ route('contact') }}">Contact</a>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Admin</a>
                    @endif
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: white;">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" style="color: white;">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div>
                <h3>About Us</h3>
                <p>Aleksa Software Technologies is a leading training and software development company providing innovative solutions and professional development programs.</p>
                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <a href="https://www.linkedin.com/company/aleksa-software" target="_blank" style="width: 40px; height: 40px; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">📱</a>
                    <a href="https://twitter.com/aleksatech" target="_blank" style="width: 40px; height: 40px; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">🐦</a>
                    <a href="https://www.facebook.com/aleksatech" target="_blank" style="width: 40px; height: 40px; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">👥</a>
                    <a href="https://github.com/aleksatech" target="_blank" style="width: 40px; height: 40px; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">💻</a>
                </div>
            </div>
            <div>
                <h3>Our Services</h3>
                <a href="{{ route('services') }}">Training Programs</a>
                <a href="{{ route('services') }}">Workshops</a>
                <a href="{{ route('services') }}">Internships</a>
                <a href="{{ route('services') }}">Consulting</a>
                <a href="{{ route('services') }}">Custom Solutions</a>
            </div>
            <div>
                <h3>Company</h3>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('blogs.index') }}">Blog</a>
                <a href="{{ route('events.index') }}">Events</a>
                <a href="{{ route('contact') }}">Contact Us</a>
                <a href="{{ route('home') }}#faq">FAQ</a>
            </div>
            <div>
                <h3>Legal & Support</h3>
                <a href="{{ route('home') }}#privacy">Privacy Policy</a>
                <a href="{{ route('home') }}#terms">Terms of Service</a>
                <a href="{{ route('home') }}#cookies">Cookie Policy</a>
                <a href="{{ route('contact') }}">Support</a>
                <a href="{{ route('home') }}#security">Security</a>
            </div>
            <div>
                <h3>Contact Info</h3>
                <p style="margin-bottom: 0.75rem;">
                    <strong style="color: white;">Email:</strong><br>
                    <a href="mailto:aleksast2523@gmail.com">aleksast2523@gmail.com</a>
                </p>
                <p style="margin-bottom: 0.75rem;">
                    <strong style="color: white;">Phone:</strong><br>
                    <a href="tel:+919626177111">+91 96261 77111</a>
                </p>
                <p>
                    <strong style="color: white;">Location:</strong><br>
                    35-E2 Somasundrapuram,<br>Bhavani, Tamil Nadu 638401,<br>India
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <p>&copy; 2024 Aleksa Software Technologies. All rights reserved.</p>
                <div style="display: flex; gap: 1rem; font-size: 0.9rem;">
                    <span>🏆 ISO Certified</span>
                    <span>✅ CMMI Level 3</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

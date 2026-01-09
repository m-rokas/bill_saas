<!DOCTYPE html>
<html lang="lt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'BillSaaS' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            color: white;
            min-height: 100vh;
        }

        .nav {
            padding: 20px 40px;
            backdrop-filter: blur(20px);
            background: rgba(15, 23, 42, 0.8);
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-text {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(135deg, #a78bfa, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: white;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            color: white;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 60px 40px;
        }

        .page-title {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #94a3b8;
            font-size: 18px;
            margin-bottom: 40px;
        }

        .content {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 40px;
        }

        .content h2 {
            font-size: 22px;
            margin: 30px 0 15px;
            color: #a78bfa;
        }

        .content h2:first-child {
            margin-top: 0;
        }

        .content p {
            color: #cbd5e1;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .content ul {
            color: #cbd5e1;
            margin-left: 20px;
            margin-bottom: 15px;
        }

        .content li {
            margin-bottom: 8px;
        }

        footer {
            padding: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
        }

        .footer-links {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .footer-links a {
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-copy {
            color: #475569;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <nav class="nav">
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="logo">
                <div class="logo-icon">
                    <svg width="24" height="24" fill="none" stroke="white" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="logo-text">BillSaaS</span>
            </a>
            <div class="nav-links">
                <a href="{{ route('home') }}#features">Funkcijos</a>
                <a href="{{ route('home') }}#pricing">Kainos</a>
                <a href="{{ route('contact') }}">Kontaktai</a>
                <a href="{{ route('login') }}" class="btn btn-primary">Prisijungti</a>
            </div>
        </div>
    </nav>

    <main class="container">
        {{ $slot }}
    </main>

    <footer>
        <div class="footer-links">
            <a href="{{ route('privacy') }}">Privatumo politika</a>
            <a href="{{ route('terms') }}">Naudojimo sąlygos</a>
            <a href="{{ route('contact') }}">Kontaktai</a>
        </div>
        <p class="footer-copy">© 2024 BillSaaS. Visos teisės saugomos.</p>
    </footer>
</body>

</html>
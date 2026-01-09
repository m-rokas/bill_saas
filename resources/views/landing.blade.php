<!DOCTYPE html>
<html lang="lt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BillSaaS - Sąskaitų Valdymo Sistema</title>
    <meta name="description"
        content="Moderni sąskaitų ir pasiūlymų valdymo sistema freelanceriams, agentūroms ir mažoms įmonėms. Nustokite naudoti Word ir Excel - pradėkite valdyti sąskaitas profesionaliai.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            color: white;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .hero-gradient {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 30%, rgba(139, 92, 246, 0.15) 0%, transparent 50%), radial-gradient(circle at 70% 70%, rgba(217, 70, 239, 0.1) 0%, transparent 50%);
            animation: rotate 30s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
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

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -10px rgba(139, 92, 246, 0.5);
        }

        .btn-outline {
            border: 1px solid rgba(148, 163, 184, 0.3);
            color: white;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(148, 163, 184, 0.5);
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            margin: 0 auto;
            padding: 160px 40px 80px;
            text-align: center;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(139, 92, 246, 0.2);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 50px;
            font-size: 14px;
            color: #a78bfa;
            margin-bottom: 30px;
        }

        .hero-title {
            font-size: clamp(40px, 6vw, 72px);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        .hero-title span {
            background: linear-gradient(135deg, #a78bfa, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 20px;
            color: #94a3b8;
            max-width: 600px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .hero-cta {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .hero-image {
            margin-top: 60px;
            position: relative;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 16px;
            box-shadow: 0 50px 100px -20px rgba(0, 0, 0, 0.5);
        }

        .hero-image::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            border-radius: 18px;
            z-index: -1;
            opacity: 0.5;
            filter: blur(20px);
        }

        /* Problem Section */
        .problem {
            padding: 120px 40px;
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
        }

        .problem-inner {
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .section-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .section-subtitle {
            font-size: 18px;
            color: #94a3b8;
            max-width: 600px;
            margin: 0 auto 60px;
        }

        .problems-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .problem-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 32px;
            text-align: left;
        }

        .problem-icon {
            width: 48px;
            height: 48px;
            background: rgba(239, 68, 68, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .problem-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .problem-card p {
            color: #94a3b8;
            font-size: 15px;
            line-height: 1.6;
        }

        /* Features Section */
        .features {
            padding: 120px 40px;
        }

        .features-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
            margin-top: 60px;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.05));
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 20px;
            padding: 40px;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(139, 92, 246, 0.4);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .feature-card h3 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #94a3b8;
            line-height: 1.6;
        }

        /* Pricing Section */
        .pricing {
            padding: 120px 40px;
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
        }

        .pricing-inner {
            max-width: 1100px;
            margin: 0 auto;
            text-align: center;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 60px;
        }

        .pricing-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 40px;
            position: relative;
        }

        .pricing-card.popular {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.15), rgba(217, 70, 239, 0.1));
            border-color: rgba(139, 92, 246, 0.4);
        }

        .pricing-card.popular::before {
            content: 'Populiariausias';
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
        }

        .pricing-name {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .pricing-price {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .pricing-price span {
            font-size: 18px;
            font-weight: 400;
            color: #94a3b8;
        }

        .pricing-desc {
            color: #94a3b8;
            margin-bottom: 30px;
        }

        .pricing-features {
            text-align: left;
            margin-bottom: 30px;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            color: #cbd5e1;
            font-size: 15px;
        }

        .pricing-features li::before {
            content: '✓';
            color: #22c55e;
            font-weight: bold;
        }

        .pricing-features li.disabled {
            color: #64748b;
        }

        .pricing-features li.disabled::before {
            content: '✗';
            color: #64748b;
        }

        /* CTA Section */
        .cta {
            padding: 120px 40px;
            text-align: center;
        }

        .cta-inner {
            max-width: 700px;
            margin: 0 auto;
        }

        .cta-title {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .cta-title span {
            background: linear-gradient(135deg, #a78bfa, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Footer */
        footer {
            padding: 60px 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-links {
            display: flex;
            gap: 30px;
        }

        .footer-links a {
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-copy {
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="nav">
        <div class="nav-inner">
            <a href="/" class="logo">
                <div class="logo-icon">
                    <svg width="24" height="24" fill="none" stroke="white" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="logo-text">BillSaaS</span>
            </a>
            <div class="nav-links">
                <a href="#features">Funkcijos</a>
                <a href="#pricing">Kainos</a>
                <a href="{{ route('login') }}" class="btn btn-outline">Prisijungti</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Pradėti nemokamai</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-gradient"></div>
        <div class="hero-content">
            <div class="hero-badge">🚀 Nauja platforma freelanceriams</div>
            <h1 class="hero-title">
                Sąskaitų valdymas<br>
                <span>be chaoso</span>
            </h1>
            <p class="hero-subtitle">
                Pamirškit Word ir Excel. Kurkite profesionalius pasiūlymus ir sąskaitas per kelias minutes. Idealu
                freelanceriams, agentūroms ir mažoms įmonėms.
            </p>
            <div class="hero-cta">
                <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 16px 32px; font-size: 16px;">
                    Pradėti nemokamai →
                </a>
                <a href="#features" class="btn btn-outline" style="padding: 16px 32px; font-size: 16px;">
                    Sužinoti daugiau
                </a>
            </div>
        </div>
    </section>

    <!-- Problem Section -->
    <section class="problem">
        <div class="problem-inner">
            <h2 class="section-title">😤 Problemos, kurias sprendžiame</h2>
            <p class="section-subtitle">Tikrai žinome kaip atrodo sąskaitų chaosas</p>
            <div class="problems-grid">
                <div class="problem-card">
                    <div class="problem-icon">
                        <svg width="24" height="24" fill="none" stroke="#f87171" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3>Word + Excel = Chaosas</h3>
                    <p>Skirtingi formatai, pamiršti skaičiavimai, sugadintos formulės. Kiekviena sąskaita - naujas
                        nuotykis.</p>
                </div>
                <div class="problem-card">
                    <div class="problem-icon">
                        <svg width="24" height="24" fill="none" stroke="#f87171" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3>Prarastas laikas</h3>
                    <p>Valandų valandos kopijuojant duomenis, tikrinant skaičius ir formatuojant dokumentus.</p>
                </div>
                <div class="problem-card">
                    <div class="problem-icon">
                        <svg width="24" height="24" fill="none" stroke="#f87171" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3>Neprofesionalu</h3>
                    <p>Klientai gauna nevienodus dokumentus. Nėra branding, nėra profesionalumo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="features-inner">
            <h2 class="section-title" style="text-align: center;">✨ Kaip veikia BillSaaS</h2>
            <p class="section-subtitle" style="text-align: center; margin: 0 auto;">Viskas ko reikia vienoje vietoje</p>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3>Pasiūlymai → Sąskaitos</h3>
                    <p>Sukurkite pasiūlymą, klientas priėmė? Vienu paspaudimu konvertuokite į sąskaitą.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3>PDF generavimas</h3>
                    <p>Profesionalūs PDF dokumentai su Jūsų branding. Atsisiųskite arba siųskite tiesiogiai klientui.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3>Statusų valdymas</h3>
                    <p>Sekite sąskaitų statusus: juodraštis, išsiųsta, apmokėta, vėluoja. Visada žinokite situaciją.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3>Kliento portalas</h3>
                    <p>Kiekviena sąskaita turi unikalų URL. Klientas gali peržiūrėti ir atsisiųsti be prisijungimo.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                    </div>
                    <h3>Custom Branding</h3>
                    <p>Įkelkite logotipą, pasirinkite spalvas. Jūsų sąskaitos atrodys kaip Jūsų.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3>Analytics</h3>
                    <p>Dashboard su statistika: gautos pajamos, laukiamos sumos, klientų ir sąskaitų skaičius.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="pricing">
        <div class="pricing-inner">
            <h2 class="section-title">💰 Paprasta kainodara</h2>
            <p class="section-subtitle">Pradėkite nemokamai, augkite kartu su mumis</p>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-name">Free</div>
                    <div class="pricing-price">€0 <span>/ mėn</span></div>
                    <p class="pricing-desc">Idealus pradžiai</p>
                    <ul class="pricing-features">
                        <li>3 sąskaitos per mėnesį</li>
                        <li>Neriboti pasiūlymai</li>
                        <li>PDF eksportas</li>
                        <li>Neriboti klientai</li>
                        <li class="disabled">Kliento portalas</li>
                        <li class="disabled">Custom branding</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-outline"
                        style="width: 100%; text-align: center;">Pradėti nemokamai</a>
                </div>
                <div class="pricing-card popular">
                    <div class="pricing-name">Pro</div>
                    <div class="pricing-price">€9 <span>/ mėn</span></div>
                    <p class="pricing-desc">Daugumai freelancerių</p>
                    <ul class="pricing-features">
                        <li>Neribotai sąskaitų</li>
                        <li>Neriboti pasiūlymai</li>
                        <li>PDF eksportas</li>
                        <li>Neriboti klientai</li>
                        <li>Kliento portalas</li>
                        <li class="disabled">Custom branding</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-primary"
                        style="width: 100%; text-align: center;">Pasirinkti Pro</a>
                </div>
                <div class="pricing-card">
                    <div class="pricing-name">Business</div>
                    <div class="pricing-price">€29 <span>/ mėn</span></div>
                    <p class="pricing-desc">Agentūroms ir komandoms</p>
                    <ul class="pricing-features">
                        <li>Viskas iš Pro</li>
                        <li>Custom branding</li>
                        <li>Logo ant sąskaitų</li>
                        <li>Spalvų pritaikymas</li>
                        <li>Prioritetinė pagalba</li>
                        <li>API prieiga (netrukus)</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-outline"
                        style="width: 100%; text-align: center;">Pasirinkti Business</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-inner">
            <h2 class="cta-title">Pradėkite <span>šiandien</span></h2>
            <p class="section-subtitle" style="margin-bottom: 40px;">Registracija užtrunka 30 sekundžių. Nereikia
                kreditinės kortelės.</p>
            <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 18px 40px; font-size: 18px;">
                Sukurti nemokamą paskyrą →
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-inner">
            <div class="footer-links">
                <a href="#">Privatumo politika</a>
                <a href="#">Naudojimo sąlygos</a>
                <a href="#">Kontaktai</a>
            </div>
            <p class="footer-copy">© 2024 BillSaaS. Visos teisės saugomos.</p>
        </div>
    </footer>
</body>

</html>
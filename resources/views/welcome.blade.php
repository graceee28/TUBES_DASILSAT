<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPredict - Student Dropout Prediction System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --green-primary: #1a7a4a;
            --green-light: #22c55e;
            --green-soft: #dcfce7;
            --green-mid: #16a34a;
            --accent: #bbf7d0;
            --dark: #0f2218;
            --text-main: #1c2b22;
            --text-muted: #5a7a65;
            --white: #ffffff;
            --bg-soft: #f0fdf4;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--white);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        .navbar-custom {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(26,122,74,0.1);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: box-shadow 0.3s;
        }
        .navbar-custom.scrolled { box-shadow: 0 4px 24px rgba(26,122,74,0.12); }
        .navbar-brand-text {
            font-family: 'Instrument Serif', serif;
            font-size: 1.5rem;
            color: var(--green-primary) !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand-text span { color: var(--green-light); }
        .nav-link-custom {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-main) !important;
            padding: 6px 16px !important;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .nav-link-custom:hover { background: var(--green-soft); color: var(--green-primary) !important; }
        .btn-nav-login {
            background: transparent;
            border: 2px solid var(--green-primary);
            color: var(--green-primary) !important;
            font-weight: 600;
            padding: 7px 20px !important;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .btn-nav-login:hover { background: var(--green-primary); color: white !important; }
        .btn-nav-register {
            background: var(--green-primary);
            color: white !important;
            font-weight: 600;
            padding: 7px 20px !important;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .btn-nav-register:hover { background: var(--green-mid); transform: translateY(-1px); }

        /* ── HERO ── */
        .hero-section {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 40%, #bbf7d0 100%);
            min-height: 92vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 80px 0 60px;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -120px; right: -120px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(34,197,94,0.18) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -80px;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(26,122,74,0.12) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--white);
            border: 1px solid var(--accent);
            color: var(--green-primary);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
            margin-bottom: 20px;
            animation: fadeInUp 0.6s ease forwards;
        }
        .hero-badge .dot {
            width: 8px; height: 8px;
            background: var(--green-light);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.3); }
        }
        .hero-title {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(2.4rem, 5vw, 3.6rem);
            line-height: 1.15;
            color: var(--dark);
            margin-bottom: 20px;
            animation: fadeInUp 0.7s ease 0.1s both;
        }
        .hero-title .highlight {
            color: var(--green-primary);
            font-style: italic;
        }
        .hero-desc {
            font-size: 1.05rem;
            color: var(--text-muted);
            line-height: 1.7;
            max-width: 520px;
            margin-bottom: 36px;
            animation: fadeInUp 0.7s ease 0.2s both;
        }
        .hero-cta {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 48px;
            animation: fadeInUp 0.7s ease 0.3s both;
        }
        .btn-hero-primary {
            background: var(--green-primary);
            color: white;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 14px 32px;
            border-radius: 12px;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
            box-shadow: 0 8px 24px rgba(26,122,74,0.3);
        }
        .btn-hero-primary:hover {
            background: var(--green-mid);
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(26,122,74,0.4);
            color: white;
        }
        .btn-hero-outline {
            background: white;
            color: var(--green-primary);
            font-weight: 600;
            font-size: 0.95rem;
            padding: 13px 28px;
            border-radius: 12px;
            border: 2px solid var(--green-primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
        }
        .btn-hero-outline:hover {
            background: var(--green-soft);
            transform: translateY(-2px);
            color: var(--green-primary);
        }
        .hero-stats {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
            animation: fadeInUp 0.7s ease 0.4s both;
        }
        .stat-item { text-align: left; }
        .stat-number {
            font-family: 'Instrument Serif', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--green-primary);
            line-height: 1;
        }
        .stat-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 2px;
        }
        .stat-divider {
            width: 1px;
            background: rgba(26,122,74,0.2);
            align-self: stretch;
        }

        /* Hero illustration card */
        .hero-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 20px 60px rgba(26,122,74,0.15);
            animation: fadeInRight 0.8s ease 0.2s both;
            position: relative;
        }
        .hero-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .hero-card-icon {
            width: 42px; height: 42px;
            background: var(--green-soft);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green-primary);
            font-size: 1.2rem;
        }
        .hero-card-title { font-weight: 700; font-size: 0.95rem; }
        .hero-card-subtitle { font-size: 0.78rem; color: var(--text-muted); }
        .algo-chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .algo-chip {
            background: var(--green-soft);
            color: var(--green-primary);
            font-size: 0.78rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            border: 1px solid var(--accent);
        }
        .algo-chip.active {
            background: var(--green-primary);
            color: white;
            border-color: var(--green-primary);
        }
        .accuracy-bar-wrap { margin-bottom: 14px; }
        .accuracy-bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .accuracy-bar {
            height: 8px;
            background: var(--green-soft);
            border-radius: 10px;
            overflow: hidden;
        }
        .accuracy-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--green-primary), var(--green-light));
            border-radius: 10px;
            animation: growBar 1.2s ease 0.8s both;
        }
        @keyframes growBar {
            from { width: 0; }
        }
        .result-badge-wrap {
            background: var(--bg-soft);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }
        .result-icon {
            width: 36px; height: 36px;
            background: var(--green-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .result-text { font-size: 0.82rem; }
        .result-text strong { color: var(--green-primary); font-size: 0.9rem; }

        /* Floating badges on hero card */
        .float-badge {
            position: absolute;
            background: white;
            border-radius: 12px;
            padding: 8px 14px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            font-size: 0.78rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            animation: float 3s ease-in-out infinite;
        }
        .float-badge-1 { top: -16px; right: 30px; color: var(--green-primary); animation-delay: 0s; }
        .float-badge-2 { bottom: 20px; left: -20px; color: #f59e0b; animation-delay: 1s; }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        /* ── FEATURES ── */
        .features-section {
            padding: 100px 0;
            background: white;
        }
        .section-badge {
            display: inline-block;
            background: var(--green-soft);
            color: var(--green-primary);
            font-size: 0.8rem;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 50px;
            margin-bottom: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .section-title {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(1.8rem, 3.5vw, 2.6rem);
            color: var(--dark);
            margin-bottom: 14px;
        }
        .section-desc {
            font-size: 1rem;
            color: var(--text-muted);
            max-width: 540px;
            line-height: 1.7;
        }
        .feature-card {
            background: white;
            border: 1.5px solid #e8f5ee;
            border-radius: 18px;
            padding: 28px 24px;
            height: 100%;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            right: 0; height: 3px;
            background: linear-gradient(90deg, var(--green-primary), var(--green-light));
            transform: scaleX(0);
            transition: transform 0.3s;
        }
        .feature-card:hover { border-color: var(--accent); box-shadow: 0 12px 40px rgba(26,122,74,0.1); transform: translateY(-4px); }
        .feature-card:hover::before { transform: scaleX(1); }
        .feature-icon {
            width: 52px; height: 52px;
            background: var(--green-soft);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green-primary);
            font-size: 1.4rem;
            margin-bottom: 18px;
            transition: all 0.3s;
        }
        .feature-card:hover .feature-icon { background: var(--green-primary); color: white; }
        .feature-title { font-weight: 700; font-size: 1rem; margin-bottom: 10px; }
        .feature-desc { font-size: 0.88rem; color: var(--text-muted); line-height: 1.65; }

        /* ── HOW IT WORKS ── */
        .how-section {
            background: var(--bg-soft);
            padding: 100px 0;
        }
        .step-card {
            text-align: center;
            padding: 32px 20px;
            position: relative;
        }
        .step-number {
            width: 56px; height: 56px;
            background: var(--green-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Instrument Serif', serif;
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0 auto 20px;
            position: relative;
            z-index: 1;
        }
        .step-connector {
            position: absolute;
            top: 56px;
            left: 60%;
            right: -40%;
            height: 2px;
            background: linear-gradient(90deg, var(--green-primary), var(--accent));
            z-index: 0;
        }
        .step-title { font-weight: 700; font-size: 1rem; margin-bottom: 10px; }
        .step-desc { font-size: 0.88rem; color: var(--text-muted); line-height: 1.6; }

        /* ── ALGORITHM ── */
        .algo-section {
            padding: 100px 0;
            background: white;
        }
        .algo-card {
            background: white;
            border: 2px solid #e8f5ee;
            border-radius: 20px;
            padding: 32px 28px;
            height: 100%;
            transition: all 0.3s;
            text-align: center;
        }
        .algo-card:hover, .algo-card.featured {
            border-color: var(--green-primary);
            box-shadow: 0 16px 50px rgba(26,122,74,0.15);
            transform: translateY(-6px);
        }
        .algo-card.featured { background: linear-gradient(145deg, #f0fdf4, white); }
        .algo-icon-wrap {
            width: 70px; height: 70px;
            background: var(--green-soft);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            color: var(--green-primary);
            transition: all 0.3s;
        }
        .algo-card:hover .algo-icon-wrap { background: var(--green-primary); color: white; }
        .algo-name { font-weight: 800; font-size: 1.1rem; margin-bottom: 6px; }
        .algo-full-name { font-size: 0.82rem; color: var(--text-muted); margin-bottom: 16px; }
        .algo-accuracy {
            font-family: 'Instrument Serif', serif;
            font-size: 2rem;
            color: var(--green-primary);
            font-weight: 700;
        }
        .algo-acc-label { font-size: 0.78rem; color: var(--text-muted); margin-bottom: 16px; }
        .algo-desc { font-size: 0.86rem; color: var(--text-muted); line-height: 1.65; }
        .featured-tag {
            background: var(--green-primary);
            color: white;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 14px;
        }

        /* ── CTA BANNER ── */
        .cta-section {
            background: linear-gradient(135deg, var(--green-primary) 0%, #0d5c35 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: -100px; right: -100px;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -80px; left: 20%;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }
        .cta-title {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(1.8rem, 3.5vw, 2.8rem);
            color: white;
            margin-bottom: 14px;
        }
        .cta-desc { color: rgba(255,255,255,0.75); font-size: 1rem; margin-bottom: 32px; }
        .btn-cta-white {
            background: white;
            color: var(--green-primary);
            font-weight: 700;
            font-size: 0.95rem;
            padding: 14px 32px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }
        .btn-cta-white:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,0.3); color: var(--green-primary); }
        .btn-cta-outline-white {
            background: transparent;
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 13px 28px;
            border-radius: 12px;
            border: 2px solid rgba(255,255,255,0.5);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
        }
        .btn-cta-outline-white:hover { border-color: white; background: rgba(255,255,255,0.1); color: white; }

        /* ── FOOTER ── */
        .footer {
            background: var(--dark);
            color: rgba(255,255,255,0.7);
            padding: 60px 0 30px;
        }
        .footer-brand {
            font-family: 'Instrument Serif', serif;
            font-size: 1.6rem;
            color: white;
            margin-bottom: 12px;
        }
        .footer-brand span { color: var(--green-light); }
        .footer-desc { font-size: 0.88rem; line-height: 1.7; margin-bottom: 20px; }
        .footer-heading { font-size: 0.85rem; font-weight: 700; color: white; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 16px; }
        .footer-link {
            display: block;
            font-size: 0.86rem;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            margin-bottom: 8px;
            transition: color 0.2s;
        }
        .footer-link:hover { color: var(--green-light); }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 24px;
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .footer-bottom-text { font-size: 0.82rem; }

        /* ── ANIMATIONS ── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(28px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .hero-stats { gap: 20px; }
            .stat-divider { display: none; }
            .step-connector { display: none; }
            .float-badge { display: none; }
        }
    </style>
</head>
<body>

<!-- ══════════════════════════════════════
     NAVBAR
══════════════════════════════════════ -->
<nav class="navbar navbar-custom navbar-expand-lg" id="mainNav">
    <div class="container">
        <a class="navbar-brand navbar-brand-text" href="#">
            Edu<span>Predict</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="#fitur">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="#cara-kerja">Cara Kerja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="#algoritma">Algoritma</a>
                </li>
            </ul>
            <div class="d-flex gap-2 mt-3 mt-lg-0">
                <a href="{{ route('login') }}" class="nav-link btn-nav-register">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- ══════════════════════════════════════
     HERO SECTION
══════════════════════════════════════ -->
<section class="hero-section">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center g-5">

            <!-- LEFT: Text -->
            <div class="col-lg-6">
                <div class="hero-badge">
                    <div class="dot"></div>
                    Powered by Machine Learning
                </div>
                <h1 class="hero-title">
                    Prediksi <span class="highlight">Dropout</span><br>
                    Mahasiswa Lebih<br>Cepat & Akurat
                </h1>
                <p class="hero-desc">
                    Platform analitik berbasis AI yang membantu mengidentifikasi risiko dropout mahasiswa menggunakan 3 algoritma machine learning dengan akurasi hingga 99.85%.
                </p>
                <div class="hero-cta">
                    <a href="{{ route('login') }}" class="btn-hero-primary">
                        <i class="bi bi-rocket-takeoff"></i>
                        Mulai Prediksi
                    </a>
                    <a href="#cara-kerja" class="btn-hero-outline">
                        <i class="bi bi-play-circle"></i>
                        Lihat Cara Kerja
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">99.85%</div>
                        <div class="stat-label">Akurasi Tertinggi</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <div class="stat-number">3</div>
                        <div class="stat-label">Algoritma ML</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <div class="stat-number">15</div>
                        <div class="stat-label">Atribut Analisis</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Data Prediksi</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Card -->
            <div class="col-lg-6">
                <div class="hero-card position-relative">
                    <div class="float-badge float-badge-1">
                        <i class="bi bi-shield-check text-success"></i> 99.85% Akurasi
                    </div>
                    <div class="float-badge float-badge-2">
                        <i class="bi bi-lightning-charge" style="color:#f59e0b"></i> Hasil Instan
                    </div>

                    <div class="hero-card-header">
                        <div class="hero-card-icon">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <div>
                            <div class="hero-card-title">Analisis Prediksi</div>
                            <div class="hero-card-subtitle">Pilih algoritma yang diinginkan</div>
                        </div>
                    </div>

                    <div class="algo-chips">
                        <span class="algo-chip active">HPO</span>
                        <span class="algo-chip">Decision Tree</span>
                        <span class="algo-chip">Neural Network</span>
                    </div>

                    <div class="accuracy-bar-wrap">
                        <div class="accuracy-bar-label">
                            <span>HPO (Hyperparameter Optimization)</span>
                            <span style="color:var(--green-primary)">99.85%</span>
                        </div>
                        <div class="accuracy-bar">
                            <div class="accuracy-bar-fill" style="width:99.85%"></div>
                        </div>
                    </div>
                    <div class="accuracy-bar-wrap">
                        <div class="accuracy-bar-label">
                            <span>Decision Tree (DT)</span>
                            <span style="color:var(--green-primary)">96.2%</span>
                        </div>
                        <div class="accuracy-bar">
                            <div class="accuracy-bar-fill" style="width:96.2%; animation-delay:0.2s"></div>
                        </div>
                    </div>
                    <div class="accuracy-bar-wrap">
                        <div class="accuracy-bar-label">
                            <span>Neural Network (NN)</span>
                            <span style="color:var(--green-primary)">97.8%</span>
                        </div>
                        <div class="accuracy-bar">
                            <div class="accuracy-bar-fill" style="width:97.8%; animation-delay:0.4s"></div>
                        </div>
                    </div>

                    <div class="result-badge-wrap">
                        <div class="result-icon"><i class="bi bi-check-lg"></i></div>
                        <div class="result-text">
                            <strong>Lulus</strong><br>
                            <span style="color:var(--text-muted)">Probabilitas kelulusan: 92.3% — Berdasarkan 15 atribut</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     FEATURES SECTION
══════════════════════════════════════ -->
<section class="features-section" id="fitur">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Fitur Unggulan</span>
            <h2 class="section-title">Semua yang Kamu Butuhkan<br>dalam Satu Platform</h2>
            <p class="section-desc mx-auto">
                Dari input manual hingga upload file Excel, analisis dengan berbagai algoritma ML tersedia lengkap.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-person-vcard"></i></div>
                    <h5 class="feature-title">Input 15 Atribut</h5>
                    <p class="feature-desc">Masukkan data mahasiswa melalui form interaktif dengan 15 atribut penentu seperti nilai akademik, kehadiran, dan data sosial-ekonomi.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                    <h5 class="feature-title">Upload File Excel</h5>
                    <p class="feature-desc">Analisis massal dengan mengupload file .xlsx berisi data banyak mahasiswa sekaligus — hemat waktu dan lebih efisien.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-cpu-fill"></i></div>
                    <h5 class="feature-title">3 Algoritma ML</h5>
                    <p class="feature-desc">Pilih antara HPO, Decision Tree, atau Neural Network sesuai kebutuhanmu — bandingkan hasil dari berbagai pendekatan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <h5 class="feature-title">Dashboard Analitik</h5>
                    <p class="feature-desc">Lihat statistik prediksi secara visual dengan grafik interaktif — persentase lulus, dropout, dan distribusi hasil.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
                    <h5 class="feature-title">Riwayat Prediksi</h5>
                    <p class="feature-desc">Semua hasil prediksi tersimpan otomatis. Akses riwayat kapan saja dan unduh laporan dalam format Excel.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                    <h5 class="feature-title">Aman & Terenkripsi</h5>
                    <p class="feature-desc">Data mahasiswa dilindungi dengan autentikasi login yang aman — setiap pengguna hanya bisa melihat data miliknya sendiri.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     HOW IT WORKS
══════════════════════════════════════ -->
<section class="how-section" id="cara-kerja">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Cara Kerja</span>
            <h2 class="section-title">Prediksi dalam 4 Langkah Mudah</h2>
            <p class="section-desc mx-auto">
                Tidak perlu keahlian teknis — cukup ikuti langkah berikut untuk mendapatkan hasil prediksi akurat.
            </p>
        </div>
        <div class="row g-0">
            <div class="col-md-3 position-relative">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h6 class="step-title">Buat Akun</h6>
                    <p class="step-desc">Daftar gratis dengan email & password. Proses registrasi hanya butuh 1 menit.</p>
                </div>
                <div class="step-connector d-none d-md-block"></div>
            </div>
            <div class="col-md-3 position-relative">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h6 class="step-title">Isi Data Mahasiswa</h6>
                    <p class="step-desc">Input 15 atribut secara manual atau upload file Excel untuk analisis massal.</p>
                </div>
                <div class="step-connector d-none d-md-block"></div>
            </div>
            <div class="col-md-3 position-relative">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h6 class="step-title">Pilih Algoritma</h6>
                    <p class="step-desc">Tentukan algoritma ML yang ingin digunakan: HPO, Decision Tree, atau Neural Network.</p>
                </div>
                <div class="step-connector d-none d-md-block"></div>
            </div>
            <div class="col-md-3">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h6 class="step-title">Lihat Hasil</h6>
                    <p class="step-desc">Dapatkan hasil prediksi instan — Lulus atau Dropout — lengkap dengan tingkat kepercayaan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     ALGORITHM SECTION
══════════════════════════════════════ -->
<section class="algo-section" id="algoritma">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Algoritma</span>
            <h2 class="section-title">3 Algoritma Machine Learning</h2>
            <p class="section-desc mx-auto">
                Dikembangkan dan diuji menggunakan Google Colab dengan dataset riil mahasiswa.
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="algo-card featured">
                    <div class="featured-tag">⭐ Akurasi Tertinggi</div>
                    <div class="algo-icon-wrap"><i class="bi bi-lightning-charge-fill"></i></div>
                    <div class="algo-name">HPO</div>
                    <div class="algo-full-name">Hyperparameter Optimization</div>
                    <div class="algo-accuracy">99.85%</div>
                    <div class="algo-acc-label">Akurasi Model</div>
                    <p class="algo-desc">Optimasi parameter otomatis untuk mendapatkan performa terbaik. Cocok untuk hasil paling akurat dan presisi tinggi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="algo-card">
                    <div class="algo-icon-wrap"><i class="bi bi-diagram-3-fill"></i></div>
                    <div class="algo-name">DT</div>
                    <div class="algo-full-name">Decision Tree</div>
                    <div class="algo-accuracy">96.2%</div>
                    <div class="algo-acc-label">Akurasi Model</div>
                    <p class="algo-desc">Algoritma pohon keputusan yang mudah diinterpretasi. Ideal untuk memahami faktor-faktor yang mempengaruhi keputusan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="algo-card">
                    <div class="algo-icon-wrap"><i class="bi bi-share-fill"></i></div>
                    <div class="algo-name">NN</div>
                    <div class="algo-full-name">Neural Network</div>
                    <div class="algo-accuracy">97.8%</div>
                    <div class="algo-acc-label">Akurasi Model</div>
                    <p class="algo-desc">Jaringan saraf tiruan yang belajar dari pola kompleks. Efektif untuk data dengan hubungan non-linear antar atribut.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     CTA SECTION
══════════════════════════════════════ -->
<section class="cta-section">
    <div class="container text-center position-relative" style="z-index:1;">
        <h2 class="cta-title">Siap Mulai Prediksi?</h2>
        <p class="cta-desc">
            Masuk ke akunmu dan mulai analisis data mahasiswa dengan kecerdasan buatan.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('login') }}" class="btn-cta-white">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk & Mulai Prediksi
            </a>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand">Edu<span>Predict</span></div>
                <p class="footer-desc">
                    Platform prediksi dropout mahasiswa berbasis Machine Learning. Dikembangkan sebagai tugas Dasar Ilmu Data.
                </p>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-heading">Navigasi</div>
                <a href="#fitur" class="footer-link">Fitur</a>
                <a href="#cara-kerja" class="footer-link">Cara Kerja</a>
                <a href="#algoritma" class="footer-link">Algoritma</a>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-heading">Akun</div>
                <a href="{{ route('login') }}" class="footer-link">Masuk</a>
            </div>
            <div class="col-lg-4">
                <div class="footer-heading">Tentang</div>
                <p class="footer-desc" style="font-size:0.84rem;">
                    Menggunakan algoritma HPO, Decision Tree, dan Neural Network dengan 15 atribut untuk menganalisis risiko dropout mahasiswa secara akurat.
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-bottom-text">© 2024 EduPredict — Dibuat oleh Kelompok 6</span>
            <span class="footer-bottom-text">Machine Learning · Google Colab</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        nav.classList.toggle('scrolled', window.scrollY > 20);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPredict — Masuk</title>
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
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Background blobs */
        body::before {
            content: '';
            position: fixed;
            top: -150px; right: -150px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(34,197,94,0.2) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px; left: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(26,122,74,0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* ── MAIN CARD ── */
        .auth-card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 24px 80px rgba(26,122,74,0.18);
            width: 100%;
            max-width: 860px;
            min-height: 520px;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        /* ── ILLUSTRATION PANEL ── */
        .illus-panel {
            width: 45%;
            background: linear-gradient(145deg, #0f2218 0%, #1a7a4a 60%, #22c55e 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 30px;
            overflow: hidden;
            flex-shrink: 0;
            transition: order 0.05s;
        }

        /* Green mesh overlay */
        .illus-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(34,197,94,0.25) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(15,34,24,0.4) 0%, transparent 50%);
        }

        .illus-content { position: relative; z-index: 1; text-align: center; }

        /* SVG Toga Illustration */
        .toga-svg-wrap {
            width: 200px;
            height: 200px;
            margin: 0 auto 24px;
            position: relative;
        }

        /* Floating particles */
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(187,247,208,0.4);
            animation: floatParticle linear infinite;
        }
        @keyframes floatParticle {
            0% { transform: translateY(0) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-300px) rotate(360deg); opacity: 0; }
        }

        .illus-title {
            font-family: 'Instrument Serif', serif;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 8px;
            line-height: 1.3;
        }
        .illus-subtitle {
            font-size: 0.82rem;
            color: rgba(187,247,208,0.8);
            line-height: 1.6;
        }

        /* Stats row on illustration */
        .illus-stats {
            display: flex;
            gap: 20px;
            margin-top: 24px;
            justify-content: center;
        }
        .illus-stat {
            text-align: center;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 10px 14px;
            backdrop-filter: blur(4px);
        }
        .illus-stat-num {
            font-family: 'Instrument Serif', serif;
            font-size: 1.2rem;
            color: var(--green-light);
            font-weight: 700;
        }
        .illus-stat-label {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.7);
            margin-top: 2px;
        }

        /* ── FORM PANEL ── */
        .form-panel {
            flex: 1;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        /* Back to home */
        .back-home {
            position: absolute;
            top: 20px; left: 20px;
            font-size: 0.8rem;
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }
        .back-home:hover { color: var(--green-primary); }

        .form-brand {
            font-family: 'Instrument Serif', serif;
            font-size: 1.1rem;
            color: var(--green-primary);
            margin-bottom: 28px;
        }
        .form-brand span { color: var(--green-light); }

        /* Tab switcher */
        .auth-tabs {
            display: flex;
            background: var(--bg-soft);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 28px;
        }
        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 9px;
            font-size: 0.88rem;
            font-weight: 600;
            border-radius: 9px;
            cursor: pointer;
            transition: all 0.25s;
            color: var(--text-muted);
            border: none;
            background: transparent;
        }
        .auth-tab.active {
            background: var(--green-primary);
            color: white;
            box-shadow: 0 4px 12px rgba(26,122,74,0.3);
        }

        /* Forms */
        .auth-form { display: none; }
        .auth-form.active { display: block; }

        .form-title {
            font-family: 'Instrument Serif', serif;
            font-size: 1.7rem;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .form-subtitle {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        /* Input groups */
        .input-group-custom {
            position: relative;
            margin-bottom: 16px;
        }
        .input-group-custom .form-control {
            border: 1.5px solid #d1fae5;
            border-radius: 12px;
            padding: 12px 16px 12px 44px;
            font-size: 0.9rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-soft);
            color: var(--text-main);
            transition: all 0.2s;
            width: 100%;
        }
        .input-group-custom .form-control:focus {
            outline: none;
            border-color: var(--green-primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(26,122,74,0.1);
        }
        .input-group-custom .form-control::placeholder { color: #9ca3af; }
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.2s;
        }
        .input-group-custom:focus-within .input-icon { color: var(--green-primary); }

        /* Toggle password */
        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.2s;
        }
        .toggle-pass:hover { color: var(--green-primary); }

        /* Error messages */
        .field-error {
            font-size: 0.78rem;
            color: #dc2626;
            margin-top: -10px;
            margin-bottom: 10px;
            padding-left: 4px;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            background: var(--green-primary);
            color: white;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 13px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.25s;
            margin-top: 6px;
            box-shadow: 0 6px 20px rgba(26,122,74,0.3);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-submit:hover {
            background: var(--green-mid);
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(26,122,74,0.4);
        }
        .btn-submit:active { transform: translateY(0); }

        /* Switch link */
        .switch-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .switch-link a {
            color: var(--green-primary);
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .switch-link a:hover { text-decoration: underline; }

        /* Alert messages */
        .alert-custom {
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 10px 14px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ── SLIDE ANIMATION ── */
        .auth-card.show-register .illus-panel {
            order: 2;
        }
        .auth-card.show-register .form-panel {
            order: 1;
        }

        /* Slide transition */
        .illus-panel {
            transition: transform 0.5s cubic-bezier(0.77,0,0.175,1);
        }
        .form-panel {
            transition: opacity 0.3s ease;
        }

        /* Toga SVG animation */
        .toga-hat {
            animation: togaBob 3s ease-in-out infinite;
            transform-origin: center bottom;
        }
        @keyframes togaBob {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-8px) rotate(2deg); }
        }
        .toga-star {
            animation: starTwinkle 2s ease-in-out infinite;
        }
        .toga-star:nth-child(2) { animation-delay: 0.4s; }
        .toga-star:nth-child(3) { animation-delay: 0.8s; }
        @keyframes starTwinkle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(0.7); }
        }
        .toga-chart-bar {
            animation: barGrow 2s ease-out infinite alternate;
            transform-origin: bottom;
        }
        .toga-chart-bar:nth-child(2) { animation-delay: 0.2s; }
        .toga-chart-bar:nth-child(3) { animation-delay: 0.4s; }
        .toga-chart-bar:nth-child(4) { animation-delay: 0.6s; }
        @keyframes barGrow {
            from { transform: scaleY(0.6); }
            to { transform: scaleY(1); }
        }
        .toga-scroll-line {
            animation: scrollWrite 2.5s ease-in-out infinite;
            stroke-dasharray: 60;
            stroke-dashoffset: 60;
        }
        @keyframes scrollWrite {
            0% { stroke-dashoffset: 60; opacity: 0; }
            20% { opacity: 1; }
            80% { stroke-dashoffset: 0; opacity: 1; }
            100% { stroke-dashoffset: 0; opacity: 0; }
        }

        /* Responsive */
        @media (max-width: 640px) {
            .illus-panel { display: none; }
            .form-panel { padding: 40px 28px; }
            .auth-card { max-width: 420px; }
        }
    </style>
</head>
<body>

<div class="auth-card" id="authCard">

    <!-- ══ ILLUSTRATION PANEL ══ -->
    <div class="illus-panel" id="illusPanel">
        <!-- Floating particles -->
        <div class="particle" style="width:8px;height:8px;left:15%;animation-duration:4s;animation-delay:0s;"></div>
        <div class="particle" style="width:5px;height:5px;left:35%;animation-duration:5s;animation-delay:1s;"></div>
        <div class="particle" style="width:10px;height:10px;left:65%;animation-duration:3.5s;animation-delay:0.5s;"></div>
        <div class="particle" style="width:6px;height:6px;left:80%;animation-duration:4.5s;animation-delay:2s;"></div>
        <div class="particle" style="width:4px;height:4px;left:50%;animation-duration:6s;animation-delay:1.5s;"></div>

        <div class="illus-content">
            <!-- TOGA + DATA SVG ILLUSTRATION -->
            <div class="toga-svg-wrap">
                <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" width="200" height="200">
                    <!-- Glow effect -->
                    <defs>
                        <radialGradient id="glowGrad" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#22c55e" stop-opacity="0.3"/>
                            <stop offset="100%" stop-color="#22c55e" stop-opacity="0"/>
                        </radialGradient>
                        <filter id="glow">
                            <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                            <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>
                    </defs>

                    <!-- Background circle glow -->
                    <circle cx="100" cy="100" r="85" fill="url(#glowGrad)"/>

                    <!-- ── TOGA HAT ── -->
                    <g class="toga-hat" filter="url(#glow)">
                        <!-- Board (flat top) -->
                        <rect x="52" y="52" width="96" height="12" rx="3" fill="#bbf7d0"/>
                        <!-- Cap body -->
                        <path d="M65 64 L135 64 L130 82 L70 82 Z" fill="#22c55e"/>
                        <!-- Tassel string -->
                        <line x1="148" y1="58" x2="155" y2="90" stroke="#bbf7d0" stroke-width="2" stroke-linecap="round"/>
                        <!-- Tassel end -->
                        <circle cx="155" cy="93" r="5" fill="#f0fdf4"/>
                        <line x1="153" y1="98" x2="151" y2="108" stroke="#bbf7d0" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="155" y1="98" x2="155" y2="109" stroke="#bbf7d0" stroke-width="1.5" stroke-linecap="round"/>
                        <line x1="157" y1="98" x2="159" y2="108" stroke="#bbf7d0" stroke-width="1.5" stroke-linecap="round"/>
                    </g>

                    <!-- ── SCROLL / DIPLOMA ── -->
                    <g transform="translate(55, 88)">
                        <!-- Scroll body -->
                        <rect x="0" y="0" width="90" height="58" rx="6" fill="white" opacity="0.9"/>
                        <!-- Scroll ends (rolled) -->
                        <ellipse cx="0" cy="29" rx="7" ry="29" fill="#dcfce7"/>
                        <ellipse cx="90" cy="29" rx="7" ry="29" fill="#dcfce7"/>
                        <!-- Lines on scroll -->
                        <line class="toga-scroll-line" x1="14" y1="18" x2="74" y2="18" stroke="#1a7a4a" stroke-width="2.5" stroke-linecap="round"/>
                        <line class="toga-scroll-line" x1="14" y1="28" x2="74" y2="28" stroke="#16a34a" stroke-width="1.5" stroke-linecap="round" style="animation-delay:0.3s"/>
                        <line class="toga-scroll-line" x1="14" y1="36" x2="60" y2="36" stroke="#16a34a" stroke-width="1.5" stroke-linecap="round" style="animation-delay:0.6s"/>
                        <!-- Red seal -->
                        <circle cx="72" cy="43" r="8" fill="#22c55e" opacity="0.85"/>
                        <text x="72" y="47" text-anchor="middle" font-size="9" fill="white" font-weight="bold">✓</text>
                    </g>

                    <!-- ── MINI BAR CHART (data/ML vibe) ── -->
                    <g transform="translate(28, 110)">
                        <rect class="toga-chart-bar" x="0"  y="20" width="10" height="30" rx="3" fill="#22c55e" opacity="0.7"/>
                        <rect class="toga-chart-bar" x="14" y="10" width="10" height="40" rx="3" fill="#22c55e" opacity="0.9"/>
                        <rect class="toga-chart-bar" x="28" y="15" width="10" height="35" rx="3" fill="#16a34a" opacity="0.8"/>
                        <rect class="toga-chart-bar" x="42" y="5"  width="10" height="45" rx="3" fill="#1a7a4a" opacity="1"/>
                    </g>

                    <!-- ── STARS ── -->
                    <g class="toga-star" style="transform-origin:30px 42px">
                        <polygon points="30,36 32,40 37,40 33,43 35,48 30,45 25,48 27,43 23,40 28,40" fill="#bbf7d0" opacity="0.9" transform="scale(0.7)"/>
                    </g>
                    <g class="toga-star" style="transform-origin:170px 50px;animation-delay:0.5s">
                        <polygon points="170,44 172,49 177,49 173,52 175,57 170,54 165,57 167,52 163,49 168,49" fill="#bbf7d0" opacity="0.7" transform="scale(0.6) translate(47,-15)"/>
                    </g>
                    <g class="toga-star" style="animation-delay:1s">
                        <polygon points="168,155 170,160 175,160 171,163 173,168 168,165 163,168 165,163 161,160 166,160" fill="#dcfce7" opacity="0.6"/>
                    </g>
                </svg>
            </div>

            <div class="illus-title" id="illusTitle">Selamat Datang<br>Kembali!</div>
            <div class="illus-subtitle" id="illusSubtitle">Masuk Untuk Melanjutkan<br>Analisis Akademik</div>

            <div class="illus-stats">
                <div class="illus-stat">
                    <div class="illus-stat-num">99.85%</div>
                    <div class="illus-stat-label">Akurasi</div>
                </div>
                <div class="illus-stat">
                    <div class="illus-stat-num">3 Algo</div>
                    <div class="illus-stat-label">ML Model</div>
                </div>
                <div class="illus-stat">
                    <div class="illus-stat-num">15</div>
                    <div class="illus-stat-label">Atribut</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ FORM PANEL ══ -->
    <div class="form-panel">
        <a href="{{ url('/') }}" class="back-home">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="form-brand">Edu<span>Predict</span></div>

        <!-- Tab Switcher -->
        <div class="auth-tabs">
            <button class="auth-tab active" id="tabLogin" onclick="switchTab('login')">Masuk</button>
            <button class="auth-tab" id="tabRegister" onclick="switchTab('register')">Daftar</button>
        </div>

        <!-- ══ LOGIN FORM ══ -->
        <div class="auth-form active" id="formLogin">
            <h2 class="form-title">Masuk</h2>
            <p class="form-subtitle">Sign in to your account</p>

            @if(session('error'))
                <div class="alert-custom alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="alert-custom alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="input-group-custom">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control"
                           placeholder="Email" value="{{ old('email') }}" required>
                </div>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror

                <div class="input-group-custom">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="password" id="loginPass" class="form-control"
                           placeholder="Password" required>
                    <i class="bi bi-eye toggle-pass" onclick="togglePass('loginPass', this)"></i>
                </div>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror

                <button type="submit" class="btn-submit">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>

            <div class="switch-link">
                Belum punya akun?
                <a onclick="switchTab('register')">Daftar di sini</a>
            </div>
        </div>

        <!-- ══ REGISTER FORM ══ -->
        <div class="auth-form" id="formRegister">
            <h2 class="form-title">Buat Akun</h2>
            <p class="form-subtitle">Isi data berikut untuk mendaftar</p>

            @if(session('reg_error'))
                <div class="alert-custom alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('reg_error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="input-group-custom">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" name="name" class="form-control"
                           placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                </div>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror

                <div class="input-group-custom">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control"
                           placeholder="Email" value="{{ old('email') }}" required>
                </div>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror

                <div class="input-group-custom">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="password" id="regPass" class="form-control"
                           placeholder="Password" required>
                    <i class="bi bi-eye toggle-pass" onclick="togglePass('regPass', this)"></i>
                </div>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror

                <div class="input-group-custom">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Konfirmasi Password" required>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-person-plus me-2"></i>Buat Akun
                </button>
            </form>

            <div class="switch-link">
                Sudah punya akun?
                <a onclick="switchTab('login')">Masuk di sini</a>
            </div>
        </div>

    </div><!-- end form-panel -->
</div><!-- end auth-card -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function switchTab(tab) {
        const card       = document.getElementById('authCard');
        const illusPanel = document.getElementById('illusPanel');
        const formPanel  = document.querySelector('.form-panel');
        const tabLogin   = document.getElementById('tabLogin');
        const tabReg     = document.getElementById('tabRegister');
        const fLogin     = document.getElementById('formLogin');
        const fReg       = document.getElementById('formRegister');
        const illusTitle = document.getElementById('illusTitle');
        const illusSub   = document.getElementById('illusSubtitle');

        if (tab === 'register') {
            // Illustration moves to LEFT, form on right
            card.style.flexDirection = 'row-reverse';

            // Fade out form
            formPanel.style.opacity = '0';
            setTimeout(() => {
                fLogin.classList.remove('active');
                fReg.classList.add('active');
                tabLogin.classList.remove('active');
                tabReg.classList.add('active');
                illusTitle.innerHTML = 'Bergabung<br>Sekarang!';
                illusSub.innerHTML   = 'Daftar dan Mulai Analisis Akademik';
                formPanel.style.opacity = '1';
            }, 250);
        } else {
            // Illustration moves back to RIGHT
            card.style.flexDirection = 'row';

            formPanel.style.opacity = '0';
            setTimeout(() => {
                fReg.classList.remove('active');
                fLogin.classList.add('active');
                tabReg.classList.remove('active');
                tabLogin.classList.add('active');
                illusTitle.innerHTML = 'Selamat Datang<br>Kembali!';
                illusSub.innerHTML   = 'Masuk untuk menganalisis<br>prediksi dropout mahasiswa';
                formPanel.style.opacity = '1';
            }, 250);
        }
    }

    function togglePass(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    // Auto-switch to register if URL has ?mode=register
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('mode') === 'register') switchTab('register');

    // Smooth transition on card flex-direction change
    document.getElementById('authCard').style.transition = 'all 0.5s cubic-bezier(0.77,0,0.175,1)';
    document.querySelector('.form-panel').style.transition = 'opacity 0.25s ease';
</script>
</body>
</html>
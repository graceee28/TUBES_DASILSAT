<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPredict — Ganti Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --green-primary: #1a7a4a;
            --green-light:   #22c55e;
            --green-soft:    #dcfce7;
            --green-mid:     #16a34a;
            --accent:        #bbf7d0;
            --dark:          #0f2218;
            --text-main:     #1c2b22;
            --text-muted:    #5a7a65;
            --bg-soft:       #f0fdf4;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        body::before {
            content: '';
            position: fixed;
            top: -150px; right: -150px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(34,197,94,0.2) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .pw-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(26,122,74,0.15);
            width: 100%;
            max-width: 460px;
            padding: 40px 36px;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 24px;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--green-primary); }

        .brand {
            font-family: 'Instrument Serif', serif;
            font-size: 1.1rem;
            color: var(--green-primary);
            margin-bottom: 6px;
        }
        .brand span { color: var(--green-light); }

        .page-icon {
            width: 56px; height: 56px;
            background: var(--green-soft);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            color: var(--green-primary);
            margin-bottom: 16px;
        }

        h2 {
            font-family: 'Instrument Serif', serif;
            font-size: 1.7rem;
            color: var(--dark);
            margin-bottom: 4px;
        }
        .subtitle {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        /* Alert */
        .alert-box {
            border-radius: 11px;
            font-size: 0.85rem;
            padding: 11px 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* Input */
        .input-wrap {
            position: relative;
            margin-bottom: 16px;
        }
        .input-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 6px;
            display: block;
        }
        .input-field {
            width: 100%;
            border: 1.5px solid #d1fae5;
            border-radius: 11px;
            padding: 11px 42px 11px 14px;
            font-size: 0.9rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-soft);
            color: var(--text-main);
            transition: all 0.2s;
        }
        .input-field:focus {
            outline: none;
            border-color: var(--green-primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(26,122,74,0.08);
        }
        .toggle-eye {
            position: absolute;
            right: 13px;
            bottom: 11px;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.2s;
        }
        .toggle-eye:hover { color: var(--green-primary); }

        /* Field error */
        .field-err {
            font-size: 0.78rem;
            color: #dc2626;
            margin-top: -10px;
            margin-bottom: 10px;
            padding-left: 2px;
        }

        /* Password strength */
        .strength-bar {
            height: 4px;
            background: #e5e7eb;
            border-radius: 4px;
            margin-top: 6px;
            overflow: hidden;
        }
        .strength-fill {
            height: 100%;
            border-radius: 4px;
            transition: all 0.3s;
            width: 0;
        }
        .strength-text {
            font-size: 0.72rem;
            margin-top: 3px;
            font-weight: 600;
        }

        /* Requirements */
        .req-list {
            background: var(--bg-soft);
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 20px;
            font-size: 0.79rem;
        }
        .req-item {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--text-muted);
            padding: 3px 0;
            transition: color 0.2s;
        }
        .req-item.ok { color: var(--green-primary); }
        .req-item i { font-size: 0.75rem; }

        /* Submit */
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
            box-shadow: 0 6px 20px rgba(26,122,74,0.3);
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        .btn-submit:hover {
            background: var(--green-mid);
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(26,122,74,0.4);
        }
        .btn-back {
            width: 100%;
            background: white;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.9rem;
            padding: 12px;
            border-radius: 12px;
            border: 1.5px solid #e8f5ee;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-back:hover {
            border-color: var(--accent);
            color: var(--green-primary);
            background: var(--bg-soft);
        }

        /* Divider */
        .divider {
            height: 1px;
            background: #e8f5ee;
            margin: 20px 0;
        }

        /* Success state */
        .success-state {
            text-align: center;
            padding: 20px 0;
            display: none;
            animation: fadeInUp 0.4s ease;
        }
        .success-icon {
            width: 70px; height: 70px;
            background: var(--green-soft);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            color: var(--green-primary);
            margin: 0 auto 16px;
        }
    </style>
</head>
<body>

<div class="pw-card">
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>

    <div class="brand">Edu<span>Predict</span></div>

    <div class="page-icon">
        <i class="bi bi-key-fill"></i>
    </div>

    <h2>Ganti Password</h2>
    <p class="subtitle">Masukkan password lama dan password baru kamu.</p>

    {{-- Alert sukses --}}
    @if(session('pw_success'))
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('pw_success') }}
        </div>
    @endif

    {{-- Alert error --}}
    @if(session('pw_error'))
        <div class="alert-box alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('pw_error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" id="pwForm">
        @csrf
        @method('PUT')

        {{-- Password Lama --}}
        <div class="input-wrap">
            <label class="input-label">Password Lama</label>
            <input type="password" name="current_password" id="oldPass"
                   class="input-field" placeholder="Masukkan password saat ini" required>
            <i class="bi bi-eye toggle-eye" onclick="togglePass('oldPass', this)"></i>
        </div>
        @error('current_password')
            <div class="field-err">{{ $message }}</div>
        @enderror

        <div class="divider"></div>

        {{-- Password Baru --}}
        <div class="input-wrap">
            <label class="input-label">Password Baru</label>
            <input type="password" name="new_password" id="newPass"
                   class="input-field" placeholder="Min. 6 karakter"
                   required oninput="checkStrength(this.value)">
            <i class="bi bi-eye toggle-eye" onclick="togglePass('newPass', this)"></i>
            <div class="strength-bar">
                <div class="strength-fill" id="strengthFill"></div>
            </div>
            <div class="strength-text" id="strengthText" style="color:var(--text-muted)"></div>
        </div>
        @error('new_password')
            <div class="field-err">{{ $message }}</div>
        @enderror

        {{-- Konfirmasi Password --}}
        <div class="input-wrap">
            <label class="input-label">Konfirmasi Password Baru</label>
            <input type="password" name="new_password_confirmation" id="confirmPass"
                   class="input-field" placeholder="Ulangi password baru"
                   required oninput="checkMatch()">
            <i class="bi bi-eye toggle-eye" onclick="togglePass('confirmPass', this)"></i>
        </div>

        {{-- Requirements --}}
        <div class="req-list">
            <div class="req-item" id="req-min">
                <i class="bi bi-circle"></i> Minimal 6 karakter
            </div>
            <div class="req-item" id="req-match">
                <i class="bi bi-circle"></i> Password baru & konfirmasi cocok
            </div>
        </div>

        <button type="submit" class="btn-submit" id="btnSubmit">
            <i class="bi bi-shield-lock-fill"></i>
            Simpan Password Baru
        </button>

        <a href="{{ route('dashboard') }}" class="btn-back">
            <i class="bi bi-x"></i> Batal
        </a>
    </form>
</div>

<script>
    function togglePass(id, icon) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    }

    function checkStrength(val) {
        const fill = document.getElementById('strengthFill');
        const text = document.getElementById('strengthText');
        const reqMin = document.getElementById('req-min');

        let score = 0;
        if (val.length >= 6)  score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        // Req min
        if (val.length >= 6) {
            reqMin.classList.add('ok');
            reqMin.querySelector('i').className = 'bi bi-check-circle-fill';
        } else {
            reqMin.classList.remove('ok');
            reqMin.querySelector('i').className = 'bi bi-circle';
        }

        // Bar
        const levels = [
            { w: '0%',   color: '#e5e7eb', label: '' },
            { w: '25%',  color: '#ef4444', label: 'Lemah' },
            { w: '50%',  color: '#f59e0b', label: 'Cukup' },
            { w: '75%',  color: '#3b82f6', label: 'Kuat' },
            { w: '100%', color: '#22c55e', label: 'Sangat Kuat' },
        ];
        const lvl = Math.min(score, 4);
        fill.style.width      = levels[lvl].w;
        fill.style.background = levels[lvl].color;
        text.textContent      = val.length > 0 ? levels[lvl].label : '';
        text.style.color      = levels[lvl].color;

        checkMatch();
    }

    function checkMatch() {
        const nw   = document.getElementById('newPass').value;
        const cf   = document.getElementById('confirmPass').value;
        const req  = document.getElementById('req-match');
        const btn  = document.getElementById('btnSubmit');

        if (cf.length > 0 && nw === cf) {
            req.classList.add('ok');
            req.querySelector('i').className = 'bi bi-check-circle-fill';
            btn.style.opacity = '1';
        } else {
            req.classList.remove('ok');
            req.querySelector('i').className = 'bi bi-circle';
            btn.style.opacity = cf.length > 0 && nw !== cf ? '0.6' : '1';
        }
    }
</script>
</body>
</html>
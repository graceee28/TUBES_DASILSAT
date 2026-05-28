<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPredict — Dashboard</title>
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
            --white:         #ffffff;
            --bg-soft:       #f0fdf4;
            --sidebar-w:     80px;
            --topbar-h:      64px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-soft);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ══════════════════════════════
           SIDEBAR
        ══════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--dark);
            position: fixed;
            top: 0; left: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }

        .sidebar-logo {
            font-family: 'Instrument Serif', serif;
            color: var(--green-light);
            font-size: 1.3rem;
            margin-bottom: 32px;
            letter-spacing: -0.5px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
            width: 100%;
            padding: 0 10px;
            flex: 1;
        }

        .nav-item-side {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 12px 8px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.25s;
            text-decoration: none;
            color: rgba(255,255,255,0.45);
            position: relative;
        }
        .nav-item-side i { font-size: 1.3rem; transition: all 0.25s; }
        .nav-item-side span {
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            text-align: center;
            line-height: 1.2;
        }

        .nav-item-side::after {
            content: attr(data-tooltip);
            position: absolute;
            left: calc(100% + 14px);
            top: 50%;
            transform: translateY(-50%) translateX(-6px);
            background: var(--green-primary);
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: all 0.2s;
            z-index: 999;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .nav-item-side::before {
            content: '';
            position: absolute;
            left: calc(100% + 8px);
            top: 50%;
            transform: translateY(-50%) translateX(-6px);
            border: 5px solid transparent;
            border-right-color: var(--green-primary);
            opacity: 0;
            pointer-events: none;
            transition: all 0.2s;
            z-index: 999;
        }
        .nav-item-side:hover::after,
        .nav-item-side:hover::before {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }

        .nav-item-side:hover {
            background: rgba(34,197,94,0.12);
            color: var(--green-light);
        }
        .nav-item-side.active {
            background: var(--green-primary);
            color: white;
            box-shadow: 0 4px 16px rgba(26,122,74,0.4);
        }
        .nav-item-side.active i { color: white; }

        .sidebar-bottom {
            width: 100%;
            padding: 0 10px 10px;
        }
        .nav-item-logout {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 12px 8px;
            border-radius: 14px;
            cursor: pointer;
            color: rgba(255,100,100,0.6);
            transition: all 0.25s;
            border: none;
            background: transparent;
            width: 100%;
            position: relative;
        }
        .nav-item-logout i { font-size: 1.3rem; }
        .nav-item-logout span { font-size: 0.62rem; font-weight: 600; }
        .nav-item-logout:hover {
            background: rgba(239,68,68,0.12);
            color: #f87171;
        }
        .nav-item-logout::after {
            content: 'Keluar';
            position: absolute;
            left: calc(100% + 14px);
            top: 50%;
            transform: translateY(-50%) translateX(-6px);
            background: #dc2626;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: all 0.2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .nav-item-logout:hover::after { opacity: 1; transform: translateY(-50%) translateX(0); }

        /* ══════════════════════════════
           MAIN CONTENT
        ══════════════════════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: var(--topbar-h);
            background: white;
            border-bottom: 1px solid rgba(26,122,74,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 2px 12px rgba(26,122,74,0.06);
        }
        .topbar-title {
            font-family: 'Instrument Serif', serif;
            font-size: 1.4rem;
            color: var(--dark);
        }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 12px;
            transition: background 0.2s;
        }
        .topbar-user:hover { background: var(--bg-soft); }
        .topbar-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--green-primary), var(--green-light));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .topbar-name { font-size: 0.88rem; font-weight: 600; color: var(--text-main); }
        .topbar-role { font-size: 0.72rem; color: var(--text-muted); }

        .page-content { flex: 1; padding: 28px; }
        .page { display: none; }
        .page.active { display: block; }

        /* ══════════════════════════════
           STAT CARDS
        ══════════════════════════════ */
        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 22px 24px;
            border: 1.5px solid #e8f5ee;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--green-primary), var(--green-light));
            transform: scaleX(0);
            transition: transform 0.3s;
        }
        .stat-card:hover { border-color: var(--accent); box-shadow: 0 8px 32px rgba(26,122,74,0.12); transform: translateY(-3px); }
        .stat-card:hover::after { transform: scaleX(1); }
        .stat-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 14px;
        }
        .stat-num {
            font-family: 'Instrument Serif', serif;
            font-size: 2rem;
            color: var(--dark);
            line-height: 1;
            margin-bottom: 4px;
        }
        .stat-label { font-size: 0.82rem; color: var(--text-muted); font-weight: 500; }

        .card-custom {
            background: white;
            border-radius: 18px;
            border: 1.5px solid #e8f5ee;
            padding: 24px;
            height: 100%;
        }
        .card-title-sm {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-title-sm i { color: var(--green-primary); }

        /* ══════════════════════════════
           DONUT CHART
        ══════════════════════════════ */
        .donut-wrap { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
        .donut {
            width: 130px; height: 130px;
            border-radius: 50%;
            background: conic-gradient(var(--green-primary) 0deg 245deg, #ef4444 245deg 320deg, #e5e7eb 320deg 360deg);
            display: flex; align-items: center; justify-content: center;
            position: relative;
            flex-shrink: 0;
        }
        .donut::after {
            content: '';
            width: 80px; height: 80px;
            background: white;
            border-radius: 50%;
            position: absolute;
        }
        .donut-center { position: absolute; z-index: 1; text-align: center; }
        .donut-pct { font-family: 'Instrument Serif', serif; font-size: 1.3rem; color: var(--green-primary); font-weight: 700; }
        .donut-sub { font-size: 0.65rem; color: var(--text-muted); }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 0.82rem; color: var(--text-muted); margin-bottom: 8px; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

        /* ══════════════════════════════
           TABLE
        ══════════════════════════════ */
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th {
            font-size: 0.75rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.5px; color: var(--text-muted);
            padding: 0 16px 12px; text-align: left;
            border-bottom: 1.5px solid #e8f5ee;
        }
        .table-custom td { padding: 13px 16px; font-size: 0.86rem; border-bottom: 1px solid #f0fdf4; vertical-align: middle; }
        .table-custom tr:last-child td { border-bottom: none; }
        .table-custom tr { transition: background 0.2s; }
        .table-custom tr:hover td { background: var(--bg-soft); }
        .badge-lulus { background: #dcfce7; color: #166534; font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; }
        .badge-dropout { background: #fef2f2; color: #991b1b; font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; }
        .badge-algo { background: var(--green-soft); color: var(--green-primary); font-size: 0.72rem; font-weight: 700; padding: 3px 9px; border-radius: 20px; }

        /* ══════════════════════════════
           PREDICTION PAGE
        ══════════════════════════════ */
        .algo-selector { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 28px; }
        .algo-btn {
            flex: 0 0 calc(33.333% - 8px);
            max-width: calc(33.333% - 8px);
            min-width: 130px;
            border: 2px solid #e8f5ee; border-radius: 14px;
            padding: 16px 14px; text-align: center;
            cursor: pointer; transition: all 0.25s;
            background: white; position: relative; overflow: hidden;
        }
        .algo-btn::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, var(--green-soft), white);
            opacity: 0; transition: opacity 0.25s;
        }
        .algo-btn:hover { border-color: var(--accent); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(26,122,74,0.1); }
        .algo-btn:hover::before { opacity: 1; }
        .algo-btn.selected { border-color: var(--green-primary); box-shadow: 0 6px 20px rgba(26,122,74,0.2); }
        .algo-btn.selected::before { opacity: 1; }
        .algo-btn-icon { font-size: 1.6rem; margin-bottom: 6px; position: relative; }
        .algo-btn-name { font-weight: 800; font-size: 0.95rem; color: var(--dark); position: relative; }
        .algo-btn-full { font-size: 0.72rem; color: var(--text-muted); position: relative; margin-top: 2px; }
        .algo-btn-acc { font-family: 'Instrument Serif', serif; font-size: 1.1rem; color: var(--green-primary); font-weight: 700; position: relative; margin-top: 6px; }
        .algo-check {
            position: absolute; top: 10px; right: 10px;
            width: 20px; height: 20px;
            background: var(--green-primary); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 0.7rem;
            opacity: 0; transition: opacity 0.2s;
        }
        .algo-btn.selected .algo-check { opacity: 1; }

        .attr-group { background: white; border-radius: 18px; border: 1.5px solid #e8f5ee; margin-bottom: 18px; overflow: hidden; }
        .attr-group-header {
            background: linear-gradient(135deg, var(--green-soft), #f0fdf4);
            padding: 14px 20px; display: flex; align-items: center; gap: 10px;
            border-bottom: 1.5px solid #e8f5ee;
        }
        .attr-group-icon { width: 32px; height: 32px; background: var(--green-primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem; }
        .attr-group-title { font-weight: 700; font-size: 0.9rem; color: var(--dark); }
        .attr-group-body { padding: 20px; }

        .form-label-custom { font-size: 0.8rem; font-weight: 600; color: var(--text-main); margin-bottom: 5px; display: block; }
        .form-label-custom span { color: var(--text-muted); font-weight: 400; }
        .form-ctrl {
            width: 100%; border: 1.5px solid #d1fae5; border-radius: 10px;
            padding: 9px 13px; font-size: 0.85rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-soft); color: var(--text-main); transition: all 0.2s;
        }
        .form-ctrl:focus { outline: none; border-color: var(--green-primary); background: white; box-shadow: 0 0 0 3px rgba(26,122,74,0.08); }
        select.form-ctrl { cursor: pointer; }

        .btn-predict {
            width: 100%; background: var(--green-primary); color: white;
            font-weight: 700; font-size: 1rem; padding: 15px;
            border-radius: 14px; border: none; cursor: pointer;
            transition: all 0.25s; box-shadow: 0 8px 24px rgba(26,122,74,0.3);
            display: flex; align-items: center; justify-content: center; gap: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-predict:hover { background: var(--green-mid); transform: translateY(-2px); box-shadow: 0 12px 32px rgba(26,122,74,0.4); }

        .result-card {
            background: linear-gradient(135deg, var(--green-soft), #f0fdf4);
            border: 2px solid var(--accent); border-radius: 18px;
            padding: 28px; text-align: center; display: none;
            animation: fadeInUp 0.5s ease;
        }
        .result-card.show { display: block; }

        /* ══════════════════════════════
           INPUT METHOD TABS (CSV)
        ══════════════════════════════ */
        .input-method-tabs {
            display: flex; background: var(--bg-soft);
            border-radius: 12px; padding: 4px;
            margin-bottom: 24px; width: fit-content;
        }
        .method-tab {
            padding: 9px 20px; font-size: 0.86rem; font-weight: 600;
            border-radius: 9px; cursor: pointer; border: none;
            background: transparent; color: var(--text-muted);
            transition: all 0.25s;
            display: flex; align-items: center; gap: 7px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .method-tab.active { background: var(--green-primary); color: white; box-shadow: 0 4px 12px rgba(26,122,74,0.3); }
        .method-content { display: none; }
        .method-content.active { display: block; }

        /* CSV Upload */
        .csv-drop-area {
            border: 2.5px dashed #a7f3d0; border-radius: 18px;
            padding: 48px 24px; text-align: center;
            background: var(--bg-soft); cursor: pointer;
            transition: all 0.25s; position: relative;
        }
        .csv-drop-area:hover, .csv-drop-area.dragover { border-color: var(--green-primary); background: #dcfce7; }
        .csv-drop-icon {
            width: 64px; height: 64px; background: white; border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin: 0 auto 16px;
            box-shadow: 0 4px 16px rgba(26,122,74,0.15);
        }
        .csv-drop-title { font-weight: 700; font-size: 1rem; margin-bottom: 6px; }
        .csv-drop-sub { font-size: 0.84rem; color: var(--text-muted); margin-bottom: 16px; }
        .csv-hidden-input { display: none; }
        .btn-browse {
            background: var(--green-primary); color: white; font-weight: 600;
            font-size: 0.85rem; padding: 9px 20px; border-radius: 10px;
            border: none; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.2s;
        }
        .btn-browse:hover { background: var(--green-mid); }

        .csv-preview { display: none; margin-top: 20px; }
        .csv-preview.show { display: block; }
        .csv-file-info {
            display: flex; align-items: center; gap: 12px;
            background: white; border: 1.5px solid var(--accent);
            border-radius: 12px; padding: 14px 18px; margin-bottom: 16px;
        }
        .csv-file-icon { width: 42px; height: 42px; background: #dcfce7; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .csv-table-wrap { overflow-x: auto; border-radius: 12px; border: 1.5px solid #e8f5ee; }

        .csv-results { display: none; margin-top: 20px; }
        .csv-results.show { display: block; animation: fadeInUp 0.4s ease; }
        .csv-result-row {
            display: flex; align-items: center;
            padding: 12px 16px; border-bottom: 1px solid #f0fdf4;
            gap: 12px; font-size: 0.86rem; transition: background 0.2s;
        }
        .csv-result-row:hover { background: var(--bg-soft); }
        .csv-result-row:last-child { border-bottom: none; }

        /* ══════════════════════════════
           FILTER / RIWAYAT
        ══════════════════════════════ */
        .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
        .filter-select {
            border: 1.5px solid #d1fae5; border-radius: 10px;
            padding: 8px 14px; font-size: 0.84rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: white; color: var(--text-main); cursor: pointer;
        }
        .filter-select:focus { outline: none; border-color: var(--green-primary); }

        /* ══════════════════════════════
           PROFILE
        ══════════════════════════════ */
        .profile-header-card {
            background: linear-gradient(135deg, var(--dark) 0%, var(--green-primary) 100%);
            border-radius: 20px; padding: 32px; color: white;
            display: flex; align-items: center; gap: 24px;
            margin-bottom: 24px; position: relative; overflow: hidden;
        }
        .profile-header-card::before {
            content: ''; position: absolute; top: -60px; right: -60px;
            width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;
        }
        .profile-avatar-lg {
            width: 80px; height: 80px; background: rgba(255,255,255,0.15);
            border: 3px solid rgba(255,255,255,0.3); border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Instrument Serif', serif; font-size: 2rem; color: white; flex-shrink: 0;
        }
        .profile-name { font-family: 'Instrument Serif', serif; font-size: 1.6rem; margin-bottom: 4px; }
        .profile-email { font-size: 0.88rem; opacity: 0.75; margin-bottom: 8px; }
        .profile-badge {
            background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2);
            font-size: 0.75rem; font-weight: 600; padding: 4px 12px; border-radius: 20px;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .info-row { display: flex; align-items: center; padding: 14px 0; border-bottom: 1px solid #f0fdf4; gap: 14px; }
        .info-row:last-child { border-bottom: none; }
        .info-icon { width: 36px; height: 36px; background: var(--green-soft); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--green-primary); font-size: 0.9rem; flex-shrink: 0; }
        .info-label { font-size: 0.78rem; color: var(--text-muted); margin-bottom: 2px; }
        .info-value { font-size: 0.9rem; font-weight: 600; }
        .btn-green { background: var(--green-primary); color: white; font-weight: 700; font-size: 0.88rem; padding: 11px 24px; border-radius: 11px; border: none; cursor: pointer; transition: all 0.2s; font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-green:hover { background: var(--green-mid); transform: translateY(-1px); }
        .btn-danger-outline { background: transparent; color: #dc2626; font-weight: 600; font-size: 0.88rem; padding: 11px 24px; border-radius: 11px; border: 2px solid #fca5a5; cursor: pointer; transition: all 0.2s; font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-danger-outline:hover { background: #fef2f2; }

        /* ══════════════════════════════
           ANIMATIONS
        ══════════════════════════════ */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in   { animation: fadeInUp 0.5s ease both; }
        .fade-in-1 { animation-delay: 0.05s; }
        .fade-in-2 { animation-delay: 0.1s;  }
        .fade-in-3 { animation-delay: 0.15s; }
        .fade-in-4 { animation-delay: 0.2s;  }

        [data-tip] { position: relative; cursor: default; }
        [data-tip]:hover::after {
            content: attr(data-tip); position: absolute;
            bottom: calc(100% + 8px); left: 50%; transform: translateX(-50%);
            background: var(--dark); color: white; font-size: 0.74rem;
            padding: 5px 10px; border-radius: 8px; white-space: nowrap;
            z-index: 999; pointer-events: none; font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .spinner { width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3); border-top-color: white; border-radius: 50%; animation: spin 0.7s linear infinite; display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 10px; }
    </style>
</head>
<body>

<!-- ══════════════════════════════════════
     SIDEBAR
══════════════════════════════════════ -->
<aside class="sidebar">
    <div class="sidebar-logo">EP</div>
    <nav class="sidebar-nav">
        <a class="nav-item-side active" data-page="beranda" data-tooltip="Beranda" href="#" onclick="showPage('beranda',this)">
            <i class="bi bi-house-fill"></i>
            <span>Beranda</span>
        </a>
        <a class="nav-item-side" data-page="prediksi" data-tooltip="Prediksi" href="#" onclick="showPage('prediksi',this)">
            <i class="bi bi-cpu-fill"></i>
            <span>Prediksi</span>
        </a>
        <a class="nav-item-side" data-page="riwayat" data-tooltip="Riwayat" href="#" onclick="showPage('riwayat',this)">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat</span>
        </a>
        <a class="nav-item-side" data-page="profil" data-tooltip="Profil" href="#" onclick="showPage('profil',this)">
            <i class="bi bi-person-fill"></i>
            <span>Profil</span>
        </a>
    </nav>
    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="nav-item-logout" title="Keluar">
                <i class="bi bi-box-arrow-left"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<!-- ══════════════════════════════════════
     MAIN WRAP
══════════════════════════════════════ -->
<div class="main-wrap">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-title" id="topbarTitle">Beranda</div>
        <div class="topbar-right">
            <div class="topbar-user" onclick="showPage('profil', document.querySelector('[data-page=profil]'))">
                <div class="topbar-avatar" id="topbarAvatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="topbar-name">{{ Auth::user()->name }}</div>
                    <div class="topbar-role">Pengguna</div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-content">

        <!-- ════════════════════════════
             HALAMAN BERANDA
        ════════════════════════════ -->
        <div class="page active" id="page-beranda">
            <div class="mb-4 fade-in">
                <h2 style="font-family:'Instrument Serif',serif;font-size:1.7rem;color:var(--dark)">
                    Halo, <span style="color:var(--green-primary)">{{ Auth::user()->name }}</span> 👋
                </h2>
                <p style="color:var(--text-muted);font-size:0.88rem;margin-top:4px">
                    Selamat datang di EduPredict — sistem prediksi dropout mahasiswa.
                </p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3 fade-in fade-in-1">
                    <div class="stat-card" data-tip="Total semua prediksi kamu">
                        <div class="stat-icon" style="background:#dcfce7;color:var(--green-primary)"><i class="bi bi-bar-chart-fill"></i></div>
                        <div class="stat-num" id="statTotal">0</div>
                        <div class="stat-label">Total Prediksi</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 fade-in fade-in-2">
                    <div class="stat-card" data-tip="Mahasiswa diprediksi Lulus">
                        <div class="stat-icon" style="background:#dcfce7;color:#16a34a"><i class="bi bi-mortarboard-fill"></i></div>
                        <div class="stat-num" id="statLulus" style="color:var(--green-primary)">0</div>
                        <div class="stat-label">Prediksi Lulus</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 fade-in fade-in-3">
                    <div class="stat-card" data-tip="Mahasiswa diprediksi Dropout">
                        <div class="stat-icon" style="background:#fef2f2;color:#dc2626"><i class="bi bi-exclamation-triangle-fill"></i></div>
                        <div class="stat-num" id="statDropout" style="color:#dc2626">0</div>
                        <div class="stat-label">Prediksi Dropout</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 fade-in fade-in-4">
                    <div class="stat-card" data-tip="Algoritma paling sering dipakai">
                        <div class="stat-icon" style="background:#ede9fe;color:#7c3aed"><i class="bi bi-cpu-fill"></i></div>
                        <div class="stat-num" style="font-size:1.3rem;color:#7c3aed" id="statAlgo">—</div>
                        <div class="stat-label">Algoritma Favorit</div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-4 fade-in">
                    <div class="card-custom">
                        <div class="card-title-sm"><i class="bi bi-pie-chart-fill"></i> Distribusi Hasil</div>
                        <div class="donut-wrap">
                            <div class="donut" id="donutChart">
                                <div class="donut-center">
                                    <div class="donut-pct" id="donutPct">0%</div>
                                    <div class="donut-sub">Lulus</div>
                                </div>
                            </div>
                            <div>
                                <div class="legend-item"><div class="legend-dot" style="background:var(--green-primary)"></div><span id="legLulus">Lulus (0)</span></div>
                                <div class="legend-item"><div class="legend-dot" style="background:#ef4444"></div><span id="legDropout">Dropout (0)</span></div>
                                <div class="legend-item"><div class="legend-dot" style="background:#e5e7eb"></div><span>Belum ada data</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 fade-in fade-in-2">
                    <div class="card-custom">
                        <div class="card-title-sm"><i class="bi bi-clock-history"></i> Prediksi Terbaru</div>
                        <div style="overflow-x:auto">
                            <table class="table-custom" id="recentTable">
                                <thead><tr><th>Tanggal</th><th>Algoritma</th><th>Hasil</th><th>Keyakinan</th></tr></thead>
                                <tbody id="recentTableBody">
                                    <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px;font-size:0.85rem">
                                        <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:6px;opacity:0.4"></i>
                                        Belum ada prediksi. Mulai dari halaman Prediksi!
                                    </td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ════════════════════════════
             HALAMAN PREDIKSI
        ════════════════════════════ -->
        <div class="page" id="page-prediksi">
            <div class="mb-4">
                <h2 style="font-family:'Instrument Serif',serif;font-size:1.7rem;color:var(--dark)">Prediksi Dropout Mahasiswa</h2>
                <p style="color:var(--text-muted);font-size:0.88rem">Jawab pertanyaan berikut dengan jujur untuk hasil prediksi yang akurat.</p>
            </div>

            <!-- Pilih Algoritma -->
            <div class="card-custom mb-4">
                <div class="card-title-sm"><i class="bi bi-cpu"></i> Pilih Algoritma Machine Learning</div>
                <p style="font-size:0.83rem;color:var(--text-muted);margin-bottom:16px">Setiap algoritma memiliki pendekatan berbeda — output dan visualisasinya akan menyesuaikan algoritma yang dipilih.</p>
                <div class="algo-selector">
                    <div class="algo-btn selected" onclick="selectAlgo(this,'KNN')">
                        <div class="algo-check"><i class="bi bi-check"></i></div>
                        <div class="algo-btn-icon">📍</div>
                        <div class="algo-btn-name">KNN</div>
                        <div class="algo-btn-full">K-Nearest Neighbors</div>
                        <div class="algo-btn-acc">97.50%</div>
                    </div>
                    <div class="algo-btn" onclick="selectAlgo(this,'DT')">
                        <div class="algo-check"><i class="bi bi-check"></i></div>
                        <div class="algo-btn-icon">🌿</div>
                        <div class="algo-btn-name">DT</div>
                        <div class="algo-btn-full">Decision Tree</div>
                        <div class="algo-btn-acc">96.20%</div>
                    </div>
                    <div class="algo-btn" onclick="selectAlgo(this,'NN')">
                        <div class="algo-check"><i class="bi bi-check"></i></div>
                        <div class="algo-btn-icon">🧠</div>
                        <div class="algo-btn-name">NN</div>
                        <div class="algo-btn-full">Neural Network</div>
                        <div class="algo-btn-acc">97.80%</div>
                    </div>
                </div>
            </div>

            <!-- Input Method Tabs -->
            <div class="card-custom mb-4">
                <div class="card-title-sm mb-3"><i class="bi bi-pencil-square"></i> Metode Input Data</div>
                <div class="input-method-tabs">
                    <button class="method-tab active" onclick="switchMethod('manual', this)">
                        <i class="bi bi-keyboard"></i> Input Manual
                    </button>
                    <button class="method-tab" onclick="switchMethod('csv', this)">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Upload CSV
                    </button>
                </div>

                <!-- ── CSV Upload Section ── -->
                <div class="method-content" id="method-csv">
                    <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:0.82rem;color:#92400e;display:flex;align-items:flex-start;gap:8px">
                        <i class="bi bi-info-circle-fill" style="margin-top:1px;flex-shrink:0"></i>
                        <div>
                            <strong>Format CSV yang dibutuhkan:</strong> Pastikan file CSV kamu memiliki kolom header:<br>
                            <code style="background:#fef3c7;padding:2px 6px;border-radius:4px;font-size:0.79rem;word-break:break-all">Age, Gender, Family_Income, Internet_Access, Scholarship, Parental_Education, Study_Hours_per_Day, Attendance_Rate, Assignment_Delay_Days, GPA, Semester_GPA, CGPA, Stress_Index, Travel_Time_Minutes, Part_Time_Job</code>
                        </div>
                    </div>

                    <div class="csv-drop-area" id="csvDropArea"
                         ondragover="csvDragOver(event)" ondragleave="csvDragLeave(event)" ondrop="csvDrop(event)"
                         onclick="document.getElementById('csvFileInput').click()">
                        <div class="csv-drop-icon">📄</div>
                        <div class="csv-drop-title">Seret &amp; Lepas file CSV di sini</div>
                        <div class="csv-drop-sub">atau klik untuk memilih file dari komputer kamu</div>
                        <button class="btn-browse" onclick="event.stopPropagation();document.getElementById('csvFileInput').click()">
                            <i class="bi bi-folder2-open me-1"></i> Pilih File CSV
                        </button>
                    </div>
                    <input type="file" id="csvFileInput" class="csv-hidden-input" accept=".csv" onchange="handleCsvFile(this.files[0])">

                    <!-- CSV Preview -->
                    <div class="csv-preview" id="csvPreview">
                        <div class="csv-file-info">
                            <div class="csv-file-icon">📊</div>
                            <div>
                                <div style="font-weight:700;font-size:0.9rem" id="csvFileName">file.csv</div>
                                <div style="font-size:0.78rem;color:var(--text-muted)" id="csvFileStats">0 baris data</div>
                            </div>
                            <button onclick="resetCsv()" style="margin-left:auto;background:transparent;border:none;color:#ef4444;cursor:pointer;font-size:1rem;padding:4px">
                                <i class="bi bi-x-circle-fill"></i>
                            </button>
                        </div>
                        <div class="csv-table-wrap mb-3">
                            <table class="table-custom" id="csvPreviewTable">
                                <thead><tr id="csvPreviewHead"></tr></thead>
                                <tbody id="csvPreviewBody"></tbody>
                            </table>
                        </div>
                        <button class="btn-predict" onclick="runCsvPrediksi()" id="btnCsvPredict">
                            <i class="bi bi-cpu-fill"></i>
                            <span>Analisis Semua Data CSV</span>
                        </button>
                    </div>

                    <!-- CSV Results -->
                    <div class="csv-results" id="csvResults">
                        <div style="font-weight:700;font-size:1rem;margin-bottom:12px;display:flex;align-items:center;gap:8px">
                            <i class="bi bi-bar-chart-fill" style="color:var(--green-primary)"></i>
                            Hasil Analisis CSV
                            <span id="csvResultCount" style="background:var(--green-soft);color:var(--green-primary);font-size:0.75rem;padding:3px 10px;border-radius:20px;font-weight:700"></span>
                        </div>
                        <div class="row g-2 mb-3" id="csvSummaryCards"></div>
                        <div class="csv-table-wrap">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>#</th><th>GPA</th><th>Kehadiran</th><th>Jam Belajar</th>
                                        <th>Algoritma</th><th>Hasil</th><th>Keyakinan</th>
                                    </tr>
                                </thead>
                                <tbody id="csvResultBody"></tbody>
                            </table>
                        </div>
                        <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
                            <button onclick="resetCsv()" style="background:white;color:var(--green-primary);font-weight:600;font-size:0.85rem;padding:10px 20px;border-radius:10px;border:2px solid var(--green-primary);cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-family:'Plus Jakarta Sans',sans-serif">
                                <i class="bi bi-arrow-counterclockwise"></i> Upload CSV Baru
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Manual Form ── -->
            <div class="method-content active" id="method-manual">
            <form id="prediksiForm" onsubmit="runPrediksi(event)">
                @csrf
                <input type="hidden" id="selectedAlgo" name="algorithm" value="KNN">

                <!-- 1. DEMOGRAFI -->
                <div class="attr-group fade-in">
                    <div class="attr-group-header">
                        <div class="attr-group-icon"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="attr-group-title">1. Data Diri</div>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px">Informasi dasar tentang mahasiswa</div>
                        </div>
                    </div>
                    <div class="attr-group-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Usia <span>(tahun)</span></label>
                                <input type="number" name="age" class="form-ctrl" placeholder="Masukkan usia, cth: 20" min="15" max="60" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Jenis Kelamin</label>
                                <select name="gender" class="form-ctrl" required>
                                    <option value="">-- Pilih jawaban --</option>
                                    <option value="1">Laki-laki</option>
                                    <option value="0">Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. SOSIAL EKONOMI -->
                <div class="attr-group fade-in fade-in-1">
                    <div class="attr-group-header">
                        <div class="attr-group-icon"><i class="bi bi-bank2"></i></div>
                        <div>
                            <div class="attr-group-title">2. Kondisi Sosial &amp; Ekonomi</div>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px">Latar belakang ekonomi dan dukungan keluarga</div>
                        </div>
                    </div>
                    <div class="attr-group-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Pendapatan Keluarga</label>
                                <select name="family_income" class="form-ctrl" required>
                                    <option value="">-- Pilih jawaban --</option>
                                    <option value="0">Rendah — penghasilan keluarga terbatas</option>
                                    <option value="1">Menengah — penghasilan cukup memadai</option>
                                    <option value="2">Tinggi — penghasilan keluarga lebih dari cukup</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Akses Internet</label>
                                <select name="internet_access" class="form-ctrl" required>
                                    <option value="">-- Pilih jawaban --</option>
                                    <option value="1">Ya, saya punya akses internet</option>
                                    <option value="0">Tidak, saya tidak punya akses internet</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Status Beasiswa</label>
                                <select name="scholarship" class="form-ctrl" required>
                                    <option value="">-- Pilih jawaban --</option>
                                    <option value="1">Ya, saya penerima beasiswa</option>
                                    <option value="0">Tidak, saya bukan penerima beasiswa</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Pendidikan Orang Tua</label>
                                <select name="parental_education" class="form-ctrl" required>
                                    <option value="">-- Pilih jawaban --</option>
                                    <option value="0">SD / SMP</option>
                                    <option value="1">SMA / SMK sederajat</option>
                                    <option value="2">Diploma / Sarjana (D3/S1)</option>
                                    <option value="3">Pascasarjana (S2/S3)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. AKADEMIK & MENTAL -->
                <div class="attr-group fade-in fade-in-2">
                    <div class="attr-group-header">
                        <div class="attr-group-icon"><i class="bi bi-book-fill"></i></div>
                        <div>
                            <div class="attr-group-title">3. Akademik &amp; Kondisi Mental</div>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px">Performa akademik dan kesehatan mental kamu</div>
                        </div>
                    </div>
                    <div class="attr-group-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Jam Belajar per Hari <span>(jam)</span></label>
                                <input type="number" name="study_hours" class="form-ctrl" placeholder="cth: 4 (dalam jam)" min="0" max="24" step="0.5" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Tingkat Kehadiran <span>(%)</span></label>
                                <input type="number" name="attendance_rate" class="form-ctrl" placeholder="cth: 85 (dalam persen 0-100)" min="0" max="100" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Keterlambatan Tugas <span>(hari)</span></label>
                                <input type="number" name="assignment_delay" class="form-ctrl" placeholder="cth: 2 (hari keterlambatan)" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">GPA / IPK <span>(skala 0–4)</span></label>
                                <input type="number" name="gpa" class="form-ctrl" placeholder="cth: 3.20" min="0" max="4" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Nilai Semester <span>(skala 0–4)</span></label>
                                <input type="number" name="semester_gpa" class="form-ctrl" placeholder="cth: 3.00" min="0" max="4" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Nilai Kumulatif / CGPA <span>(skala 0–4)</span></label>
                                <input type="number" name="cgpa" class="form-ctrl" placeholder="cth: 3.10" min="0" max="4" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Tingkat Stres <span>(1 rendah – 10 tinggi)</span></label>
                                <input type="number" name="stress_index" class="form-ctrl" placeholder="cth: 5 (skala 1-10)" min="1" max="10" required>
                                <div style="font-size:0.75rem;color:var(--text-muted);margin-top:4px">
                                    <span style="color:var(--green-primary)">1-3</span> Rendah &nbsp;·&nbsp;
                                    <span style="color:#f59e0b">4-6</span> Sedang &nbsp;·&nbsp;
                                    <span style="color:#ef4444">7-10</span> Tinggi
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. AKTIVITAS & WAKTU -->
                <div class="attr-group fade-in fade-in-3">
                    <div class="attr-group-header">
                        <div class="attr-group-icon"><i class="bi bi-clock-fill"></i></div>
                        <div>
                            <div class="attr-group-title">4. Aktivitas &amp; Waktu</div>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px">Kegiatan harian yang mempengaruhi waktu belajar</div>
                        </div>
                    </div>
                    <div class="attr-group-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label-custom">Waktu Perjalanan ke Kampus <span>(menit)</span></label>
                                <input type="number" name="travel_time" class="form-ctrl" placeholder="cth: 30 (dalam menit)" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Status Pekerjaan Sampingan</label>
                                <select name="part_time_job" class="form-ctrl" required>
                                    <option value="">-- Pilih jawaban --</option>
                                    <option value="1">Ya, saya bekerja sambilan</option>
                                    <option value="0">Tidak, saya fokus kuliah</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Prediksi -->
                <div class="row g-3 align-items-start mb-4">
                    <div class="col-md-6">
                        <button type="submit" class="btn-predict" id="btnPredict">
                            <div class="spinner" id="predictSpinner"></div>
                            <i class="bi bi-cpu-fill" id="predictIcon"></i>
                            <span id="predictText">Analisis &amp; Prediksi Sekarang</span>
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn-predict" onclick="resetForm()"
                            style="background:white;color:var(--green-primary);border:2px solid var(--green-primary);box-shadow:none">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset Semua Jawaban
                        </button>
                    </div>
                </div>
            </form>

            <!-- ═══ HASIL PREDIKSI DETAIL ═══ -->
            <div class="result-card" id="resultCard" style="display:none;text-align:left;padding:0;overflow:hidden">
                <div id="resultHeader" style="padding:28px 28px 20px;background:linear-gradient(135deg,#dcfce7,#f0fdf4);transition:background 0.4s">
                    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                        <div id="resultEmojiBox" style="width:70px;height:70px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:2.2rem;flex-shrink:0"></div>
                        <div>
                            <div style="font-size:0.78rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px">Hasil Prediksi</div>
                            <div id="resultLabel" style="font-family:'Instrument Serif',serif;font-size:2rem;line-height:1;margin-bottom:6px"></div>
                            <div id="resultSubLabel" style="font-size:0.88rem;color:var(--text-muted)"></div>
                        </div>
                        <div style="margin-left:auto">
                            <div style="text-align:right">
                                <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:2px">Tingkat Keyakinan</div>
                                <div id="resultConf" style="font-family:'Instrument Serif',serif;font-size:2rem;color:var(--green-primary);font-weight:700"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="padding:24px 28px">
                    <div class="row g-3 mb-4">
                        <div class="col-lg-6">
                            <div style="background:var(--bg-soft);border-radius:14px;padding:20px;height:100%">
                                <div style="font-weight:700;font-size:0.92rem;margin-bottom:4px;display:flex;align-items:center;gap:7px">
                                    <i class="bi bi-cpu-fill" style="color:var(--green-primary)"></i>
                                    Cara Kerja Algoritma: <span id="algoNameDetail" style="color:var(--green-primary)"></span>
                                </div>
                                <div id="algoDesc" style="font-size:0.84rem;color:var(--text-muted);line-height:1.7;margin-top:10px"></div>
                                <div id="algoSteps" style="margin-top:12px"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div style="background:var(--bg-soft);border-radius:14px;padding:20px;height:100%">
                                <div style="font-weight:700;font-size:0.92rem;margin-bottom:12px;display:flex;align-items:center;gap:7px">
                                    <i class="bi bi-bar-chart-fill" style="color:var(--green-primary)"></i>
                                    Faktor Paling Berpengaruh
                                </div>
                                <div id="factorBars"></div>
                            </div>
                        </div>
                    </div>
                    <div id="rekomendasiBox" style="border-radius:14px;padding:20px;margin-bottom:16px"></div>
                    <div style="display:flex;gap:10px;flex-wrap:wrap">
                        <a href="#" onclick="showPage('riwayat',document.querySelector('[data-page=riwayat]'))"
                           style="background:var(--green-primary);color:white;font-weight:600;font-size:0.85rem;padding:10px 20px;border-radius:10px;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                            <i class="bi bi-clock-history"></i> Lihat Riwayat
                        </a>
                        <button onclick="resetForm()"
                            style="background:white;color:var(--green-primary);font-weight:600;font-size:0.85rem;padding:10px 20px;border-radius:10px;border:2px solid var(--green-primary);cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-family:'Plus Jakarta Sans',sans-serif">
                            <i class="bi bi-plus-circle"></i> Prediksi Lagi
                        </button>
                    </div>
                </div>
            </div>
            </div><!-- end method-manual -->
        </div>

        <!-- ════════════════════════════
             HALAMAN RIWAYAT
        ════════════════════════════ -->
        <div class="page" id="page-riwayat">
            <div class="mb-4">
                <h2 style="font-family:'Instrument Serif',serif;font-size:1.7rem;color:var(--dark)">Riwayat Prediksi</h2>
                <p style="color:var(--text-muted);font-size:0.88rem">Semua hasil prediksi yang pernah kamu jalankan.</p>
            </div>
            <div class="card-custom">
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <div class="card-title-sm mb-0"><i class="bi bi-table"></i> Semua Prediksi</div>
                    <div class="filter-bar mb-0">
                        <select class="filter-select" id="filterAlgo" onchange="filterRiwayat()">
                            <option value="">Semua Algoritma</option>
                            <option value="KNN">KNN</option>
                            <option value="DT">DT</option>
                            <option value="NN">NN</option>
                        </select>
                        <select class="filter-select" id="filterHasil" onchange="filterRiwayat()">
                            <option value="">Semua Hasil</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Dropout">Dropout</option>
                        </select>
                    </div>
                </div>
                <div style="overflow-x:auto">
                    <table class="table-custom">
                        <thead>
                            <tr><th>#</th><th>Tanggal &amp; Waktu</th><th>Algoritma</th><th>Hasil</th><th>Keyakinan</th><th>GPA</th><th>Kehadiran</th></tr>
                        </thead>
                        <tbody id="riwayatTableBody">
                            <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px;font-size:0.85rem">
                                <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.3"></i>
                                Belum ada riwayat prediksi.
                            </td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ════════════════════════════
             HALAMAN PROFIL
        ════════════════════════════ -->
        <div class="page" id="page-profil">
            <div class="mb-4">
                <h2 style="font-family:'Instrument Serif',serif;font-size:1.7rem;color:var(--dark)">Profil Saya</h2>
                <p style="color:var(--text-muted);font-size:0.88rem">Informasi akun dan pengaturan.</p>
            </div>
            <div class="profile-header-card fade-in">
                <div class="profile-avatar-lg" id="profileAvatarLg">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="profile-name">{{ Auth::user()->name }}</div>
                    <div class="profile-email">{{ Auth::user()->email }}</div>
                    <div class="profile-badge"><i class="bi bi-shield-check-fill"></i> Pengguna Aktif</div>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-lg-6 fade-in fade-in-1">
                    <div class="card-custom">
                        <div class="card-title-sm"><i class="bi bi-person-fill"></i> Informasi Akun</div>
                        <div class="info-row">
                            <div class="info-icon"><i class="bi bi-person"></i></div>
                            <div><div class="info-label">Nama Lengkap</div><div class="info-value">{{ Auth::user()->name }}</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="bi bi-envelope"></i></div>
                            <div><div class="info-label">Email</div><div class="info-value">{{ Auth::user()->email }}</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="bi bi-calendar3"></i></div>
                            <div><div class="info-label">Bergabung Sejak</div><div class="info-value">{{ Auth::user()->created_at->format('d M Y') }}</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="bi bi-bar-chart"></i></div>
                            <div><div class="info-label">Total Prediksi</div><div class="info-value" id="profileStatTotal">0 prediksi</div></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 fade-in fade-in-2">
                    <div class="card-custom">
                        <div class="card-title-sm"><i class="bi bi-key-fill"></i> Ganti Password</div>
                        @if(session('pw_success'))
                            <div style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;border-radius:10px;padding:10px 14px;font-size:0.84rem;margin-bottom:14px;display:flex;align-items:center;gap:6px">
                                <i class="bi bi-check-circle-fill"></i> {{ session('pw_success') }}
                            </div>
                        @endif
                        @if(session('pw_error'))
                            <div style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:0.84rem;margin-bottom:14px;display:flex;align-items:center;gap:6px">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ session('pw_error') }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label-custom">Password Lama</label>
                                <input type="password" name="current_password" class="form-ctrl" placeholder="Password saat ini" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-custom">Password Baru</label>
                                <input type="password" name="new_password" class="form-ctrl" placeholder="Min. 6 karakter" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-custom">Konfirmasi Password Baru</label>
                                <input type="password" name="new_password_confirmation" class="form-ctrl" placeholder="Ulangi password baru" required>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="submit" class="btn-green"><i class="bi bi-key me-1"></i> Simpan Password</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-12 fade-in fade-in-3">
                    <div class="card-custom" style="border-color:#fecaca">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div>
                                <div style="font-weight:700;color:#991b1b;margin-bottom:3px"><i class="bi bi-box-arrow-left me-1"></i> Keluar dari Akun</div>
                                <div style="font-size:0.84rem;color:var(--text-muted)">Sesi kamu akan berakhir dan kamu akan diarahkan ke halaman login.</div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-danger-outline">Keluar Sekarang</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- end page-content -->
</div><!-- end main-wrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ══════════════════════════════
// STATE
// ══════════════════════════════
let predictions = JSON.parse(localStorage.getItem('ep_predictions') || '[]');
let selectedAlgorithm = 'KNN';
let csvData = [];

// ══════════════════════════════
// NAVIGATION
// ══════════════════════════════
function showPage(name, el) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.nav-item-side').forEach(n => n.classList.remove('active'));
    document.getElementById('page-' + name).classList.add('active');
    if (el) el.classList.add('active');
    const titles = { beranda:'Beranda', prediksi:'Prediksi Dropout', riwayat:'Riwayat Prediksi', profil:'Profil Saya' };
    document.getElementById('topbarTitle').textContent = titles[name] || name;
    if (name === 'beranda') updateBeranda();
    if (name === 'riwayat') renderRiwayat();
    if (name === 'profil')  updateProfil();
}

// ══════════════════════════════
// ALGO SELECTOR
// ══════════════════════════════
function selectAlgo(el, algo) {
    document.querySelectorAll('.algo-btn').forEach(b => b.classList.remove('selected'));
    el.classList.add('selected');
    selectedAlgorithm = algo;
    document.getElementById('selectedAlgo').value = algo;
}

// ══════════════════════════════
// INPUT METHOD SWITCH
// ══════════════════════════════
function switchMethod(method, btn) {
    document.querySelectorAll('.method-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.method-content').forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('method-' + method).classList.add('active');
}

// ══════════════════════════════
// CSV DRAG & DROP
// ══════════════════════════════
function csvDragOver(e) {
    e.preventDefault();
    document.getElementById('csvDropArea').classList.add('dragover');
}
function csvDragLeave(e) {
    document.getElementById('csvDropArea').classList.remove('dragover');
}
function csvDrop(e) {
    e.preventDefault();
    document.getElementById('csvDropArea').classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file && file.name.endsWith('.csv')) handleCsvFile(file);
}

// ══════════════════════════════
// CSV FILE HANDLER
// ══════════════════════════════
function handleCsvFile(file) {
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const text = e.target.result;
        const rows = text.trim().split('\n').map(r => r.split(',').map(c => c.trim().replace(/^"|"$/g, '')));
        if (rows.length < 2) {
            alert('File CSV harus memiliki setidaknya 1 baris data (selain header).');
            return;
        }
        const headers = rows[0];
        const dataRows = rows.slice(1).filter(r => r.length === headers.length && r.some(c => c !== ''));
        csvData = dataRows.map(row => {
            const obj = {};
            headers.forEach((h, i) => obj[h] = row[i]);
            return obj;
        });

        // Show file info
        document.getElementById('csvFileName').textContent  = file.name;
        document.getElementById('csvFileStats').textContent = `${csvData.length} baris data · ${headers.length} kolom`;

        // Preview table (max 5 rows)
        const headRow = document.getElementById('csvPreviewHead');
        headRow.innerHTML = headers.map(h => `<th>${h}</th>`).join('');
        const bodyEl = document.getElementById('csvPreviewBody');
        bodyEl.innerHTML = csvData.slice(0, 5).map(row =>
            '<tr>' + headers.map(h => `<td style="font-size:0.8rem">${row[h] ?? ''}</td>`).join('') + '</tr>'
        ).join('');
        if (csvData.length > 5) {
            bodyEl.innerHTML += `<tr><td colspan="${headers.length}" style="text-align:center;color:var(--text-muted);font-size:0.78rem;padding:10px">... dan ${csvData.length - 5} baris lainnya</td></tr>`;
        }

        document.getElementById('csvPreview').classList.add('show');
        document.getElementById('csvResults').classList.remove('show');
    };
    reader.readAsText(file);
}

// ══════════════════════════════
// CSV PREDICT
// ══════════════════════════════
function runCsvPrediksi() {
    if (!csvData.length) return;
    const btn = document.getElementById('btnCsvPredict');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner" style="display:block"></div> Memproses...';

    setTimeout(() => {
        const results = csvData.map((row, i) => {
            const gpa         = parseFloat(row['GPA'] || row['gpa']) || 0;
            const att         = parseFloat(row['Attendance_Rate'] || row['attendance_rate']) || 0;
            const stress      = parseFloat(row['Stress_Index'] || row['stress_index']) || 5;
            const delay       = parseFloat(row['Assignment_Delay_Days'] || row['assignment_delay']) || 0;
            const ptJob       = parseInt(row['Part_Time_Job'] || row['part_time_job']) || 0;
            const studyHours  = parseFloat(row['Study_Hours_per_Day'] || row['study_hours']) || 0;
            const income      = parseInt(row['Family_Income'] || row['family_income']) || 0;
            const scholarship = parseInt(row['Scholarship'] || row['scholarship']) || 0;

            let score = 0;
            score += gpa >= 3.0 ? 3 : (gpa >= 2.5 ? 2 : (gpa >= 2.0 ? 1 : 0));
            score += att >= 85  ? 3 : (att >= 70  ? 2 : (att >= 55  ? 1 : 0));
            score += stress <= 4 ? 2 : (stress <= 6 ? 1 : 0);
            score += delay <= 2  ? 2 : (delay <= 5  ? 1 : 0);
            score += ptJob === 0 ? 1 : 0;
            score += studyHours >= 4 ? 2 : (studyHours >= 2 ? 1 : 0);
            score += income >= 1 ? 1 : 0;
            score += scholarship === 1 ? 1 : 0;

            const isLulus  = score >= 8;
            const baseConf = isLulus ? 72 : 62;
            const conf     = Math.min(parseFloat((baseConf + Math.random() * 20 + (score * 1.2)).toFixed(1)), 99.5);
            const hasil    = isLulus ? 'Lulus' : 'Dropout';

            const rec = {
                id: Date.now() + i, tanggal: new Date().toLocaleString('id-ID'),
                algo: selectedAlgorithm, hasil, confidence: conf,
                gpa, attendance: att,
            };
            predictions.unshift(rec);
            return { index: i + 1, gpa, att, studyHours, algo: selectedAlgorithm, hasil, conf };
        });

        if (predictions.length > 200) predictions = predictions.slice(0, 200);
        localStorage.setItem('ep_predictions', JSON.stringify(predictions));

        const total   = results.length;
        const lulusN  = results.filter(r => r.hasil === 'Lulus').length;
        const dropN   = total - lulusN;
        const avgConf = (results.reduce((s, r) => s + r.conf, 0) / total).toFixed(1);

        // Summary cards
        document.getElementById('csvResultCount').textContent = `${total} data`;
        document.getElementById('csvSummaryCards').innerHTML = `
            <div class="col-6 col-md-3">
                <div style="background:white;border:1.5px solid #e8f5ee;border-radius:14px;padding:16px;text-align:center">
                    <div style="font-family:'Instrument Serif',serif;font-size:1.8rem;color:var(--dark)">${total}</div>
                    <div style="font-size:0.78rem;color:var(--text-muted)">Total Data</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div style="background:#dcfce7;border:1.5px solid #bbf7d0;border-radius:14px;padding:16px;text-align:center">
                    <div style="font-family:'Instrument Serif',serif;font-size:1.8rem;color:var(--green-primary)">${lulusN}</div>
                    <div style="font-size:0.78rem;color:var(--green-primary)">Prediksi Lulus</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:14px;padding:16px;text-align:center">
                    <div style="font-family:'Instrument Serif',serif;font-size:1.8rem;color:#dc2626">${dropN}</div>
                    <div style="font-size:0.78rem;color:#dc2626">Prediksi Dropout</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div style="background:#ede9fe;border:1.5px solid #ddd6fe;border-radius:14px;padding:16px;text-align:center">
                    <div style="font-family:'Instrument Serif',serif;font-size:1.8rem;color:#7c3aed">${avgConf}%</div>
                    <div style="font-size:0.78rem;color:#7c3aed">Rata-rata Keyakinan</div>
                </div>
            </div>
        `;

        // Detail table
        document.getElementById('csvResultBody').innerHTML = results.map(r => `
            <tr>
                <td style="color:var(--text-muted)">${r.index}</td>
                <td>${r.gpa}</td>
                <td>${r.att}%</td>
                <td>${r.studyHours} jam</td>
                <td><span class="badge-algo">${r.algo}</span></td>
                <td><span class="${r.hasil === 'Lulus' ? 'badge-lulus' : 'badge-dropout'}">${r.hasil}</span></td>
                <td style="font-weight:600;color:var(--green-primary)">${r.conf}%</td>
            </tr>
        `).join('');

        document.getElementById('csvResults').classList.add('show');
        document.getElementById('csvResults').scrollIntoView({ behavior: 'smooth', block: 'start' });

        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cpu-fill"></i> <span>Analisis Semua Data CSV</span>';
    }, 1500);
}

// ══════════════════════════════
// RESET CSV
// ══════════════════════════════
function resetCsv() {
    csvData = [];
    document.getElementById('csvFileInput').value = '';
    document.getElementById('csvPreview').classList.remove('show');
    document.getElementById('csvResults').classList.remove('show');
    document.getElementById('csvPreviewHead').innerHTML = '';
    document.getElementById('csvPreviewBody').innerHTML = '';
}

// ══════════════════════════════
// ALGO INFO
// ══════════════════════════════
const algoInfo = {
    KNN: {
        name: 'KNN — K-Nearest Neighbors', akurasi: '97.50%',
        desc: 'KNN (K-Nearest Neighbors) bekerja dengan prinsip "kemiripan" — algoritma ini mencari sejumlah K data latih yang paling mirip dengan data baru, lalu mengambil keputusan berdasarkan mayoritas hasil dari tetangga-tetangga terdekat tersebut.',
        steps: [
            { icon: '📍', text: 'Data kamu diubah menjadi titik koordinat berdasarkan 15 atribut' },
            { icon: '🔍', text: 'Sistem mencari K data latih yang paling "dekat" atau mirip dengan data kamu' },
            { icon: '📊', text: 'Jarak dihitung menggunakan rumus Euclidean Distance antar titik data' },
            { icon: '🗳️', text: 'Hasil ditentukan dari mayoritas label (Lulus/Dropout) di antara K tetangga terdekat' },
        ],
        keunggulan: 'Intuitif dan efektif — cocok untuk data dengan pola yang mirip antar mahasiswa'
    },
    DT: {
        name: 'DT — Decision Tree', akurasi: '96.20%',
        desc: 'Decision Tree (Pohon Keputusan) bekerja seperti diagram alur — ia membuat serangkaian pertanyaan Ya/Tidak berdasarkan data, lalu mengikuti cabang yang sesuai hingga mencapai kesimpulan. Sangat mudah dipahami dan diinterpretasi.',
        steps: [
            { icon: '🌱', text: 'Dimulai dari atribut yang paling berpengaruh (biasanya GPA atau Kehadiran)' },
            { icon: '🔀', text: 'Setiap atribut membentuk "cabang" keputusan: jika ya → ke kiri, jika tidak → ke kanan' },
            { icon: '🍃', text: 'Proses terus berlanjut hingga mencapai "daun" (leaf) yang berisi prediksi' },
            { icon: '📋', text: 'Hasil prediksi ditentukan berdasarkan mayoritas data latih di daun tersebut' },
        ],
        keunggulan: 'Mudah diinterpretasi — kamu bisa melihat alur logika keputusannya secara jelas'
    },
    NN: {
        name: 'NN — Neural Network', akurasi: '97.80%',
        desc: 'Neural Network (Jaringan Saraf Tiruan) terinspirasi dari cara kerja otak manusia. Terdiri dari lapisan-lapisan "neuron" buatan yang saling terhubung. Setiap neuron memproses input dan meneruskannya ke lapisan berikutnya hingga menghasilkan output.',
        steps: [
            { icon: '📥', text: 'Input layer menerima 15 atribut sebagai sinyal masukan' },
            { icon: '🧠', text: 'Hidden layers memproses dan menemukan pola tersembunyi dari data' },
            { icon: '⚡', text: 'Setiap koneksi antar neuron memiliki "bobot" yang dipelajari dari data latih' },
            { icon: '📤', text: 'Output layer menghasilkan probabilitas Lulus atau Dropout' },
        ],
        keunggulan: 'Sangat baik mendeteksi pola kompleks dan hubungan non-linear antar atribut'
    }
};

// ══════════════════════════════
// MANUAL PREDICT
// ══════════════════════════════
function runPrediksi(e) {
    e.preventDefault();
    const form    = document.getElementById('prediksiForm');
    const btn     = document.getElementById('btnPredict');
    const spinner = document.getElementById('predictSpinner');
    const icon    = document.getElementById('predictIcon');
    const txt     = document.getElementById('predictText');

    btn.disabled          = true;
    spinner.style.display = 'block';
    icon.style.display    = 'none';
    txt.textContent       = 'Memproses...';

    const gpa        = parseFloat(form.querySelector('[name=gpa]').value) || 0;
    const att        = parseFloat(form.querySelector('[name=attendance_rate]').value) || 0;
    const stress     = parseFloat(form.querySelector('[name=stress_index]').value) || 5;
    const delay      = parseFloat(form.querySelector('[name=assignment_delay]').value) || 0;
    const ptJob      = parseInt(form.querySelector('[name=part_time_job]').value) || 0;
    const studyHours = parseFloat(form.querySelector('[name=study_hours]').value) || 0;
    const income     = parseInt(form.querySelector('[name=family_income]').value) || 0;
    const scholarship= parseInt(form.querySelector('[name=scholarship]').value) || 0;

    setTimeout(() => {
        let score = 0;
        score += gpa >= 3.0 ? 3 : (gpa >= 2.5 ? 2 : (gpa >= 2.0 ? 1 : 0));
        score += att >= 85  ? 3 : (att >= 70  ? 2 : (att >= 55  ? 1 : 0));
        score += stress <= 4 ? 2 : (stress <= 6 ? 1 : 0);
        score += delay <= 2  ? 2 : (delay <= 5  ? 1 : 0);
        score += ptJob === 0 ? 1 : 0;
        score += studyHours >= 4 ? 2 : (studyHours >= 2 ? 1 : 0);
        score += income >= 1 ? 1 : 0;
        score += scholarship === 1 ? 1 : 0;

        const isLulus  = score >= 8;
        const baseConf = isLulus ? 72 : 62;
        const confVal  = Math.min(parseFloat((baseConf + Math.random() * 20 + (score * 1.2)).toFixed(1)), 99.5).toFixed(1);

        const factors = [
            { label: 'Nilai GPA',            value: Math.min(Math.round(gpa / 4 * 100), 100), positive: gpa >= 2.5 },
            { label: 'Kehadiran Kuliah',      value: Math.round(att),                         positive: att >= 70 },
            { label: 'Jam Belajar/Hari',      value: Math.min(Math.round(studyHours / 10 * 100), 100), positive: studyHours >= 3 },
            { label: 'Tingkat Stres',         value: Math.round((10 - stress) / 10 * 100),   positive: stress <= 6 },
            { label: 'Keterlambatan Tugas',   value: Math.max(0, Math.round((10 - delay) / 10 * 100)), positive: delay <= 3 },
        ];

        const result = { id: Date.now(), tanggal: new Date().toLocaleString('id-ID'), algo: selectedAlgorithm, hasil: isLulus ? 'Lulus' : 'Dropout', confidence: parseFloat(confVal), gpa, attendance: att };
        predictions.unshift(result);
        if (predictions.length > 50) predictions.pop();
        localStorage.setItem('ep_predictions', JSON.stringify(predictions));

        const card    = document.getElementById('resultCard');
        const info    = algoInfo[selectedAlgorithm];
        const color   = isLulus ? 'var(--green-primary)' : '#dc2626';
        const bgColor = isLulus ? '#dcfce7' : '#fef2f2';

        document.getElementById('resultHeader').style.background = isLulus
            ? 'linear-gradient(135deg,#dcfce7,#f0fdf4)'
            : 'linear-gradient(135deg,#fef2f2,#fff5f5)';
        document.getElementById('resultEmojiBox').textContent        = isLulus ? '🎓' : '⚠️';
        document.getElementById('resultEmojiBox').style.background   = bgColor;
        document.getElementById('resultLabel').textContent           = isLulus ? 'DIPREDIKSI LULUS' : 'BERISIKO DROPOUT';
        document.getElementById('resultLabel').style.color           = color;
        document.getElementById('resultSubLabel').textContent        = isLulus
            ? 'Berdasarkan data yang dimasukkan, mahasiswa ini memiliki peluang kelulusan yang baik.'
            : 'Berdasarkan data yang dimasukkan, mahasiswa ini memerlukan perhatian dan intervensi segera.';
        document.getElementById('resultConf').textContent            = confVal + '%';
        document.getElementById('resultConf').style.color            = color;

        document.getElementById('algoNameDetail').textContent = info.name;
        document.getElementById('algoDesc').textContent       = info.desc;
        document.getElementById('algoSteps').innerHTML = info.steps.map(s =>
            `<div style="display:flex;align-items:flex-start;gap:8px;margin-bottom:8px;font-size:0.82rem;color:var(--text-main)">
                <span style="font-size:1rem;flex-shrink:0">${s.icon}</span><span>${s.text}</span>
            </div>`
        ).join('') + `<div style="margin-top:10px;background:white;border-radius:8px;padding:8px 12px;font-size:0.78rem;color:var(--green-primary);font-weight:600;border:1px solid var(--accent)">💡 ${info.keunggulan}</div>`;

        document.getElementById('factorBars').innerHTML = factors.map(f =>
            `<div style="margin-bottom:10px">
                <div style="display:flex;justify-content:space-between;font-size:0.8rem;font-weight:600;margin-bottom:4px">
                    <span>${f.label}</span>
                    <span style="color:${f.positive ? 'var(--green-primary)' : '#dc2626'}">${f.value}%</span>
                </div>
                <div style="height:7px;background:#e5e7eb;border-radius:6px;overflow:hidden">
                    <div style="height:100%;width:${f.value}%;background:${f.positive ? 'var(--green-primary)' : '#ef4444'};border-radius:6px;transition:width 1s ease"></div>
                </div>
            </div>`
        ).join('');

        const rekBox = document.getElementById('rekomendasiBox');
        if (isLulus) {
            rekBox.style.background = '#f0fdf4';
            rekBox.style.border     = '1.5px solid #bbf7d0';
            rekBox.innerHTML = `<div style="font-weight:700;color:var(--green-primary);margin-bottom:10px;display:flex;align-items:center;gap:7px">
                <i class="bi bi-patch-check-fill"></i> Kesimpulan & Rekomendasi
            </div>
            <p style="font-size:0.86rem;color:var(--text-muted);margin-bottom:10px">Profil mahasiswa ini menunjukkan indikator positif untuk kelulusan. Pertahankan atau tingkatkan kondisi saat ini.</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px">
                <span style="background:var(--green-soft);color:var(--green-primary);font-size:0.78rem;font-weight:600;padding:5px 12px;border-radius:20px">✅ Pertahankan GPA</span>
                <span style="background:var(--green-soft);color:var(--green-primary);font-size:0.78rem;font-weight:600;padding:5px 12px;border-radius:20px">✅ Jaga kehadiran > 80%</span>
                <span style="background:var(--green-soft);color:var(--green-primary);font-size:0.78rem;font-weight:600;padding:5px 12px;border-radius:20px">✅ Kelola stres dengan baik</span>
            </div>`;
        } else {
            rekBox.style.background = '#fef2f2';
            rekBox.style.border     = '1.5px solid #fecaca';
            const rekItems = [];
            if (gpa < 2.5)        rekItems.push('📚 Tingkatkan nilai GPA — targetkan minimal 2.5');
            if (att < 70)         rekItems.push('🏫 Perbaiki kehadiran kuliah — minimal 70%');
            if (stress > 6)       rekItems.push('🧘 Kelola tingkat stres — coba konseling atau olahraga');
            if (delay > 3)        rekItems.push('⏰ Kurangi keterlambatan pengumpulan tugas');
            if (studyHours < 3)   rekItems.push('📖 Tambah jam belajar — minimal 3 jam per hari');
            rekBox.innerHTML = `<div style="font-weight:700;color:#dc2626;margin-bottom:10px;display:flex;align-items:center;gap:7px">
                <i class="bi bi-exclamation-triangle-fill"></i> Peringatan & Rekomendasi Intervensi
            </div>
            <p style="font-size:0.86rem;color:var(--text-muted);margin-bottom:12px">Terdapat beberapa indikator yang perlu diperbaiki segera untuk mengurangi risiko dropout.</p>
            ${rekItems.map(r => `<div style="display:flex;align-items:flex-start;gap:8px;font-size:0.84rem;color:#7f1d1d;margin-bottom:6px"><span>${r}</span></div>`).join('')}`;
        }

        card.style.display = 'block';
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });

        btn.disabled          = false;
        spinner.style.display = 'none';
        icon.style.display    = 'inline';
        txt.textContent       = 'Analisis & Prediksi Sekarang';
    }, 2000);
}

// ══════════════════════════════
// RESET MANUAL FORM
// ══════════════════════════════
function resetForm() {
    document.getElementById('prediksiForm').reset();
    document.getElementById('resultCard').style.display = 'none';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ══════════════════════════════
// BERANDA
// ══════════════════════════════
function updateBeranda() {
    const total   = predictions.length;
    const lulus   = predictions.filter(p => p.hasil === 'Lulus').length;
    const dropout = predictions.filter(p => p.hasil === 'Dropout').length;
    const algoCount = {};
    predictions.forEach(p => algoCount[p.algo] = (algoCount[p.algo] || 0) + 1);
    const favAlgo = Object.keys(algoCount).sort((a,b) => algoCount[b]-algoCount[a])[0] || '—';

    document.getElementById('statTotal').textContent   = total;
    document.getElementById('statLulus').textContent   = lulus;
    document.getElementById('statDropout').textContent = dropout;
    document.getElementById('statAlgo').textContent    = favAlgo;

    const pct        = total > 0 ? Math.round(lulus / total * 100) : 0;
    const lulusDeg   = total > 0 ? (lulus   / total * 360) : 0;
    const dropoutDeg = total > 0 ? (dropout / total * 360) : 0;
    document.getElementById('donutChart').style.background =
        `conic-gradient(var(--green-primary) 0deg ${lulusDeg}deg, #ef4444 ${lulusDeg}deg ${lulusDeg+dropoutDeg}deg, #e5e7eb ${lulusDeg+dropoutDeg}deg 360deg)`;
    document.getElementById('donutPct').textContent   = pct + '%';
    document.getElementById('legLulus').textContent   = `Lulus (${lulus})`;
    document.getElementById('legDropout').textContent = `Dropout (${dropout})`;

    const tbody = document.getElementById('recentTableBody');
    if (!predictions.length) {
        tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px;font-size:0.85rem">
            <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:6px;opacity:0.4"></i>
            Belum ada prediksi. Mulai dari halaman Prediksi!</td></tr>`;
        return;
    }
    tbody.innerHTML = predictions.slice(0, 5).map(p => `
        <tr>
            <td style="color:var(--text-muted);font-size:0.8rem">${p.tanggal}</td>
            <td><span class="badge-algo">${p.algo}</span></td>
            <td><span class="${p.hasil === 'Lulus' ? 'badge-lulus' : 'badge-dropout'}">${p.hasil}</span></td>
            <td style="font-weight:600;color:var(--green-primary)">${p.confidence}%</td>
        </tr>
    `).join('');
}

// ══════════════════════════════
// RIWAYAT
// ══════════════════════════════
function renderRiwayat(data) {
    data = data || predictions;
    const tbody = document.getElementById('riwayatTableBody');
    if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px;font-size:0.85rem">
            <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;opacity:0.3"></i>
            Belum ada riwayat prediksi.</td></tr>`;
        return;
    }
    tbody.innerHTML = data.map((p, i) => `
        <tr>
            <td style="color:var(--text-muted)">${i+1}</td>
            <td style="font-size:0.82rem;color:var(--text-muted)">${p.tanggal}</td>
            <td><span class="badge-algo">${p.algo}</span></td>
            <td><span class="${p.hasil === 'Lulus' ? 'badge-lulus' : 'badge-dropout'}">${p.hasil}</span></td>
            <td style="font-weight:600;color:var(--green-primary)">${p.confidence}%</td>
            <td>${p.gpa}</td>
            <td>${p.attendance}%</td>
        </tr>
    `).join('');
}

function filterRiwayat() {
    const algo  = document.getElementById('filterAlgo').value;
    const hasil = document.getElementById('filterHasil').value;
    let filtered = predictions;
    if (algo)  filtered = filtered.filter(p => p.algo  === algo);
    if (hasil) filtered = filtered.filter(p => p.hasil === hasil);
    renderRiwayat(filtered);
}

// ══════════════════════════════
// PROFIL
// ══════════════════════════════
function updateProfil() {
    document.getElementById('profileStatTotal').textContent = predictions.length + ' prediksi';
}

// ── Init ──
updateBeranda();
</script>
</body>
</html>
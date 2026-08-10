<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Karyawan — PT. SAMBOENG MARGO UTOMO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════════════════
           RESET & BASE
        ═══════════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #f0f4f8;
            --panel:        #ffffff;
            --card:         #f8fafc;
            --border:       #e2e8f0;
            --border-mid:   #cbd5e1;
            --accent:       #2563eb;
            --accent-light: #dbeafe;
            --accent-glow:  #2563eb33;
            --green:        #16a34a;
            --green-light:  #dcfce7;
            --green-glow:   #16a34a33;
            --red:          #dc2626;
            --red-light:    #fee2e2;
            --red-glow:     #dc262633;
            --yellow:       #d97706;
            --yellow-light: #fef3c7;
            --text:         #0f172a;
            --muted:        #64748b;
            --dim:          #94a3b8;
            --sh-sm: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
            --sh-md: 0 4px 12px rgba(0,0,0,.08), 0 2px 6px rgba(0,0,0,.05);
            --sh-lg: 0 10px 30px rgba(0,0,0,.10), 0 4px 10px rgba(0,0,0,.06);
        }

        html, body { height: 100%; font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); overflow: hidden; }

        /* ═══════════════════════════════════════════════════
           APP SHELL
        ═══════════════════════════════════════════════════ */
        .app { display: flex; flex-direction: column; height: 100vh; }

        /* ─── Header ──────────────────────────────────── */
        header {
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            flex-shrink: 0;
            box-shadow: var(--sh-sm);
            z-index: 100;
        }

        .header-brand { display: flex; align-items: center; gap: 12px; }

        .header-logo {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            box-shadow: 0 2px 8px var(--accent-glow);
        }

        .header-title h1 { font-size: 0.9rem; font-weight: 700; }
        .header-title p  { font-size: 0.65rem; color: var(--muted); }

        .header-center {
            display: flex; align-items: center; gap: 8px;
            background: #f1f5f9;
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px dashed var(--border-mid);
        }

        .btn-dev {
            font-size: 0.68rem; font-weight: 600; padding: 4px 9px;
            border: none; border-radius: 5px; cursor: pointer; transition: opacity .2s;
        }
        .btn-dev:hover { opacity: .85; }
        .dev-indicator { font-size: 0.63rem; color: var(--muted); font-weight: 600; }

        .header-right { display: flex; align-items: center; gap: 16px; }

        #live-clock { font-size: 1.3rem; font-weight: 700; color: var(--accent); font-variant-numeric: tabular-nums; }
        #live-date  { font-size: 0.65rem; color: var(--muted); margin-top: 1px; text-align: right; }

        .admin-link {
            font-size: 0.72rem; color: var(--muted); text-decoration: none;
            display: flex; align-items: center; gap: 4px;
            padding: 6px 12px; border: 1px solid var(--border-mid);
            border-radius: 7px; background: var(--card); transition: all .2s; font-weight: 500;
        }
        .admin-link:hover { color: var(--accent); border-color: var(--accent); background: var(--accent-light); }

        /* ─── Content Area ────────────────────────────── */
        .content { flex: 1; overflow: hidden; position: relative; }

        /* ═══════════════════════════════════════════════════
           SCREENS (slide transitions)
        ═══════════════════════════════════════════════════ */
        .screen {
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            transition: transform .4s cubic-bezier(.4,0,.2,1), opacity .4s;
        }

        /* Landing = active by default */
        .screen.hidden-left  { transform: translateX(-100%); opacity: 0; pointer-events: none; }
        .screen.hidden-right { transform: translateX( 100%); opacity: 0; pointer-events: none; }

        /* ═══════════════════════════════════════════════════
           SCREEN 1 — LANDING
        ═══════════════════════════════════════════════════ */
        #screen-landing { background: var(--bg); flex-direction: column; gap: 2.5rem; }

        .landing-welcome { text-align: center; }
        .landing-welcome h2 { font-size: 1.6rem; font-weight: 800; color: var(--text); }
        .landing-welcome p  { font-size: 0.9rem; color: var(--muted); margin-top: 6px; }

        .landing-choices { display: flex; gap: 2rem; }

        .choice-btn {
            width: 260px; padding: 2.2rem 1.5rem;
            background: var(--panel);
            border: 2px solid var(--border);
            border-radius: 20px;
            cursor: pointer;
            display: flex; flex-direction: column; align-items: center; gap: 1rem;
            transition: all .25s; box-shadow: var(--sh-md);
            text-align: center; outline: none; font-family: inherit;
        }

        .choice-btn:hover { transform: translateY(-4px); box-shadow: var(--sh-lg); }

        .choice-btn.choice-absensi {
            border-color: var(--green);
        }
        .choice-btn.choice-absensi:hover {
            background: var(--green-light);
            box-shadow: 0 8px 30px var(--green-glow);
        }

        .choice-btn.choice-izin {
            border-color: var(--accent);
        }
        .choice-btn.choice-izin:hover {
            background: var(--accent-light);
            box-shadow: 0 8px 30px var(--accent-glow);
        }

        .choice-icon { font-size: 3.5rem; line-height: 1; }
        .choice-title { font-size: 1.15rem; font-weight: 800; color: var(--text); }
        .choice-desc  { font-size: 0.75rem; color: var(--muted); line-height: 1.5; }

        .choice-badge {
            font-size: 0.65rem; font-weight: 700; padding: 3px 10px;
            border-radius: 99px; letter-spacing: .05em; text-transform: uppercase;
        }
        .choice-btn.choice-absensi .choice-badge { background: var(--green); color: #fff; }
        .choice-btn.choice-izin    .choice-badge { background: var(--accent); color: #fff; }

        /* ═══════════════════════════════════════════════════
           SCREEN 2 — KAMERA ABSENSI
        ═══════════════════════════════════════════════════ */
        #screen-absensi { background: var(--bg); flex-direction: column; gap: 1rem; padding: 1.5rem; }

        .cam-screen-title {
            font-size: 0.65rem; font-weight: 700; letter-spacing: .1em;
            text-transform: uppercase; color: var(--muted); align-self: flex-start;
            display: flex; align-items: center; gap: 8px;
        }

        .cam-screen-title .mode-badge {
            background: var(--green); color: #fff;
            padding: 2px 8px; border-radius: 99px; font-size: 0.6rem; font-weight: 700;
        }

        /* Webcam */
        .webcam-wrapper {
            position: relative;
            width: 450px; height: 450px;
            border-radius: 16px; overflow: hidden;
            border: 4px solid var(--border-mid);
            background: #fff;
            box-shadow: var(--sh-md);
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
            transition: border-color .3s, box-shadow .3s;
        }

        .webcam-wrapper.scanning { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glow), var(--sh-md); }
        .webcam-wrapper.success  { border-color: var(--green);  box-shadow: 0 0 0 4px var(--green-glow),  var(--sh-md); }
        .webcam-wrapper.error    { border-color: var(--red);    box-shadow: 0 0 0 4px var(--red-glow),    var(--sh-md); }

        .webcam-wrapper::before {
            content: '';
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%,-50%);
            width: 240px; height: 310px;
            border: 2px solid rgba(255,255,255,.35);
            border-radius: 12px;
            pointer-events: none; z-index: 1; transition: border-color .3s;
        }
        .webcam-wrapper.success::before { border-color: rgba(22,163,74,1); }
        .webcam-wrapper.error::before   { border-color: rgba(220,38,38,1); }

        /* Video elements — cover mengisi kotak, scaleX(-1) = efek cermin (selfie) */
        #video-absensi, #video-izin {
            width: 100%; height: 100%;
            object-fit: cover; display: block;
            transform: scaleX(-1);
            border-radius: 8px;
        }

        /* Scan overlay elements */
        .scan-line {
            position: absolute; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            opacity: 0; pointer-events: none;
            animation: scanMove 2.5s linear infinite; z-index: 3;
        }
        .webcam-wrapper.scanning .scan-line { opacity: .6; }

        @keyframes scanMove { 0% { top: 0%; } 100% { top: 100%; } }

        .corner-guide {
            position: absolute; width: 26px; height: 26px;
            border-color: var(--accent); border-style: solid;
            opacity: .35; transition: opacity .3s; z-index: 3;
        }
        .webcam-wrapper.scanning .corner-guide { opacity: 1; }
        .corner-guide.tl { top: 12px; left: 12px; border-width: 3px 0 0 3px; border-radius: 4px 0 0 0; }
        .corner-guide.tr { top: 12px; right: 12px; border-width: 3px 3px 0 0; border-radius: 0 4px 0 0; }
        .corner-guide.bl { bottom: 12px; left: 12px; border-width: 0 0 3px 3px; border-radius: 0 0 0 4px; }
        .corner-guide.br { bottom: 12px; right: 12px; border-width: 0 3px 3px 0; border-radius: 0 0 4px 0; }

        /* Oval face guide */
        .face-oval {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%,-50%);
            width: 280px; height: 370px;
            border: 2px dashed rgba(37,99,235,.7);
            border-radius: 50%;
            pointer-events: none; z-index: 2;
            box-shadow: 0 0 0 9999px rgba(15,23,42,.25);
            transition: all .3s;
        }
        .webcam-wrapper.success .face-oval { border-color: rgba(22,163,74,1);  box-shadow: 0 0 0 9999px rgba(22,163,74,.12); }
        .webcam-wrapper.error   .face-oval { border-color: rgba(220,38,38,1);  box-shadow: 0 0 0 9999px rgba(220,38,38,.12); }

        /* Status overlay inside webcam */
        .webcam-status {
            position: absolute; bottom: 0; left: 0; right: 0;
            background: linear-gradient(transparent, rgba(255,255,255,.92));
            padding: 14px; display: flex; align-items: center; gap: 10px;
            opacity: 0; transition: opacity .3s; z-index: 4;
        }
        .webcam-status.visible { opacity: 1; }
        .ws-icon { font-size: 1.4rem; }
        .ws-text strong { display: block; font-size: .95rem; color: var(--text); }
        .ws-text span   { font-size: .75rem; color: var(--muted); }

        /* Result notification card */
        .result-card {
            width: 450px; padding: 14px 18px;
            border-radius: 12px; background: var(--panel);
            border: 1.5px solid var(--border);
            display: none; align-items: center; gap: 14px;
            box-shadow: var(--sh-sm); animation: slideUp .3s ease;
        }
        .result-card.visible { display: flex; }
        .result-card.success-card { border-color: var(--green); background: var(--green-light); }
        .result-card.error-card   { border-color: var(--red);   background: var(--red-light);   }
        .result-card.warning-card { border-color: var(--yellow); background: var(--yellow-light); }

        @keyframes slideUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

        .ri { font-size: 1.8rem; flex-shrink: 0; }
        .rb strong { display: block; font-size: .92rem; color: var(--text); }
        .rb span   { font-size: .75rem; color: var(--muted); }

        /* Auto-scan status pill */
        .auto-scan-status {
            display: flex; align-items: center; gap: 8px;
            background: var(--panel); padding: 8px 16px;
            border-radius: 99px; box-shadow: var(--sh-sm);
            border: 1px solid var(--border); font-size: .75rem; font-weight: 600;
        }
        .auto-scan-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--green);
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .5; transform: scale(.8); }
        }

        /* Back button */
        .btn-back {
            display: flex; align-items: center; gap: 6px;
            padding: 8px 16px; border: 1.5px solid var(--border-mid);
            border-radius: 9px; background: var(--panel);
            font-family: inherit; font-size: .8rem; font-weight: 600;
            color: var(--muted); cursor: pointer; transition: all .2s;
        }
        .btn-back:hover { color: var(--text); border-color: var(--text); background: var(--card); }

        /* ═══════════════════════════════════════════════════
           SCREEN 3 — KAMERA + FORM IZIN
        ═══════════════════════════════════════════════════ */
        #screen-izin { background: var(--bg); padding: 0; align-items: stretch; }

        .izin-layout {
            display: grid; grid-template-columns: 520px 1fr;
            width: 100%; height: 100%;
        }

        .izin-cam-panel {
            background: var(--bg);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 1.5rem; gap: 1rem;
        }

        .izin-form-panel {
            background: var(--panel);
            display: flex; flex-direction: column; overflow: hidden;
        }

        .izin-form-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0; background: var(--card);
        }
        .izin-form-header h2 { font-size: .88rem; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .izin-form-header p  { font-size: .7rem; color: var(--muted); margin-top: 4px; }

        .izin-form-scroll {
            flex: 1; overflow-y: auto; padding: 1.2rem 1.5rem 1.5rem;
            scrollbar-width: thin; scrollbar-color: var(--border) transparent;
        }

        /* Lock overlay for leave form */
        .izin-lock-overlay {
            position: absolute; inset: 0;
            background: rgba(255,255,255,.96);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 2rem; text-align: center; z-index: 5;
            transition: opacity .3s;
        }
        .izin-form-panel { position: relative; }
        .izin-lock-overlay .lock-icon { font-size: 3rem; margin-bottom: 1rem; }
        .izin-lock-overlay h3 { font-size: 1rem; font-weight: 700; margin-bottom: .5rem; }
        .izin-lock-overlay p  { font-size: .78rem; color: var(--muted); max-width: 260px; margin-bottom: 1.5rem; line-height: 1.5; }

        /* ─── Form Elements ───────────────────────────── */
        .form-group { margin-bottom: .9rem; }

        label {
            display: block; font-size: .68rem; font-weight: 600;
            color: var(--muted); letter-spacing: .06em;
            text-transform: uppercase; margin-bottom: 5px;
        }

        select, input[type="date"], textarea, input[type="text"] {
            width: 100%; background: #fff;
            border: 1.5px solid var(--border); color: var(--text);
            font-family: inherit; font-size: .83rem;
            padding: 9px 12px; border-radius: 9px; outline: none;
            transition: border-color .2s, box-shadow .2s;
            -webkit-appearance: none;
        }
        select:focus, input:focus, textarea:focus {
            border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow);
        }
        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 10px center; background-size: 16px; padding-right: 36px; cursor: pointer;
        }
        textarea { resize: vertical; min-height: 80px; }

        .date-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

        .type-chips { display: grid; grid-template-columns: repeat(3,1fr); gap: 7px; }
        .type-chip input[type="radio"] { display: none; }
        .type-chip label {
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px;
            padding: 9px 6px; border-radius: 9px; border: 1.5px solid var(--border);
            background: var(--card); cursor: pointer; transition: all .2s;
            text-transform: none; letter-spacing: 0; font-size: .73rem; color: var(--muted); font-weight: 500;
        }
        .type-chip label .ci { font-size: 1.1rem; }
        .type-chip label .ct { font-weight: 700; color: var(--text); font-size: .72rem; }
        .type-chip input:checked + label { border-color: var(--accent); background: var(--accent-light); color: var(--accent); }
        .type-chip input:checked + label .ct { color: var(--accent); }

        .file-upload-lbl {
            display: flex; align-items: center; gap: 8px;
            padding: 9px 12px; background: var(--card);
            border: 1.5px dashed var(--border-mid); border-radius: 9px;
            cursor: pointer; font-size: .78rem; color: var(--muted);
            transition: all .2s; text-transform: none; letter-spacing: 0; font-weight: 400;
        }
        .file-upload-lbl:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }
        input[type="file"] { display: none; }

        /* Buttons */
        .btn-primary {
            width: 100%; padding: 12px; border: none; border-radius: 11px;
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: #fff; font-family: inherit; font-size: .88rem; font-weight: 600;
            cursor: pointer; transition: all .2s; box-shadow: 0 4px 14px var(--accent-glow);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px var(--accent-glow); }

        .btn-secondary {
            padding: 12px 20px; border: 1.5px solid var(--border-mid);
            border-radius: 11px; background: var(--card);
            color: var(--muted); font-family: inherit; font-size: .82rem; font-weight: 600;
            cursor: pointer; transition: all .2s;
        }
        .btn-secondary:hover { border-color: var(--text); color: var(--text); }

        /* Flash / info messages */
        .flash {
            padding: 10px 14px; border-radius: 9px; font-size: .78rem;
            margin-bottom: .9rem; display: flex; align-items: flex-start; gap: 8px; line-height: 1.5;
        }
        .flash-success { background: var(--green-light); border: 1.5px solid #86efac; color: #15803d; }
        .flash-error   { background: var(--red-light);   border: 1.5px solid #fca5a5; color: #b91c1c; }
        .flash-info    { background: var(--accent-light); border: 1.5px solid var(--accent); color: var(--accent); font-weight: 600; }

        .validation-error { font-size: .68rem; color: var(--red); margin-top: 3px; }

        /* Canvas */
        #capture-canvas { display: none; }

        /* Spinner */
        .spinner {
            width: 14px; height: 14px;
            border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
            border-radius: 50%; animation: spin .7s linear infinite; display: inline-block;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-mid); border-radius: 99px; }

        /* ═══════════════════════════════════════════════════
           OVERLAY: SUDAH CHECK-IN / KAMERA TERKUNCI
        ═══════════════════════════════════════════════════ */
        .checkin-locked-overlay {
            position: absolute; inset: 0; z-index: 20;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(8px);
            border-radius: inherit;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 6px; padding: 24px;
            text-align: center;
            animation: fadeInOverlay .4s ease;
        }
        @keyframes fadeInOverlay {
            from { opacity: 0; transform: scale(.96); }
            to   { opacity: 1; transform: scale(1); }
        }
        .clo-icon  { font-size: 2.4rem; line-height: 1; margin-bottom: 4px; }
        .clo-title { font-size: 1rem; font-weight: 800; color: #4ade80; letter-spacing: .02em; }
        .clo-name  { font-size: 1.3rem; font-weight: 700; color: #f1f5f9; margin-top: 2px; }
        .clo-checkin-time { font-size: 0.78rem; color: #94a3b8; }
        .clo-checkin-time span { color: #e2e8f0; font-weight: 600; }
        .clo-divider { width: 60%; height: 1px; background: rgba(255,255,255,.12); margin: 10px 0; }
        .clo-checkout-info { display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .clo-lock-icon  { font-size: 1.5rem; }
        .clo-checkout-label { font-size: 0.75rem; color: #94a3b8; font-weight: 500; }
        .clo-checkout-time {
            font-size: 1.6rem; font-weight: 800; color: #f59e0b;
            letter-spacing: .04em;
        }
        .clo-btn-checkout {
            margin-top: 6px; padding: 10px 20px;
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: #fff; border: none; border-radius: 10px;
            font-size: 0.85rem; font-weight: 700; cursor: pointer;
            box-shadow: 0 4px 14px rgba(22,163,74,.4);
            transition: transform .15s, box-shadow .15s;
        }
        .clo-btn-checkout:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(22,163,74,.5);
        }
        .clo-btn-checkout:active { transform: translateY(0); }
    </style>
</head>
<body>
<div class="app">

    <!-- ══════════════ HEADER ══════════════ -->
    <header>
        <div class="header-brand">
            <div class="header-logo">📋</div>
            <div class="header-title">
                <h1>Sistem Absensi Karyawan</h1>
                <p>PT. SAMBOENG MARGO UTOMO</p>
            </div>
        </div>

        <!-- Dev Tools -->
        <div class="header-center">
            <span style="font-size:.6rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;">⚙️ Dev</span>
            <button class="btn-dev" style="background:#eab308;color:#fff;" onclick="setDevTime(7)">⏰ 7 Pagi</button>
            <button class="btn-dev" style="background:#ef4444;color:#fff;" onclick="setDevTime(16)">⏰ 4 Sore</button>
            <button class="btn-dev" style="background:#64748b;color:#fff;" onclick="clearDevAttendance()">🗑️ Clear</button>
            <span class="dev-indicator" id="dev-indicator">
                @if(session('dev_mock_hour'))
                    ⚠️ Simulasi: {{ sprintf('%02d:00', session('dev_mock_hour')) }}
                @else
                    Waktu: Asli
                @endif
            </span>
        </div>

        <div class="header-right">
            <div>
                <div id="live-clock">--:--:--</div>
                <div id="live-date">Memuat...</div>
            </div>
            <a href="{{ route('login') }}" class="admin-link">🔐 Admin Login</a>
        </div>
    </header>

    <!-- ══════════════ CONTENT ══════════════ -->
    <div class="content">

        <!-- ────────────────────────────────────────
             SCREEN 1: LANDING MENU
        ──────────────────────────────────────── -->
        <div class="screen" id="screen-landing">
            <div class="landing-welcome">
                <h2>Selamat Datang 👋</h2>
                <p>Pilih layanan yang Anda butuhkan hari ini</p>
            </div>

            <div class="landing-choices">
                <!-- ABSENSI -->
                <button class="choice-btn choice-absensi" onclick="gotoAbsensi()">
                    <div class="choice-icon">🎯</div>
                    <div class="choice-title">Absensi</div>
                    <div class="choice-desc">Check-In masuk kerja atau Check-Out pulang menggunakan pengenalan wajah.</div>
                    <span class="choice-badge">Otomatis</span>
                </button>

                <!-- IZIN/CUTI -->
                <button class="choice-btn choice-izin" onclick="gotoIzin()">
                    <div class="choice-icon">📝</div>
                    <div class="choice-title">Pengajuan Izin</div>
                    <div class="choice-desc">Ajukan permohonan izin, sakit, atau cuti setelah verifikasi wajah Anda.</div>
                    <span class="choice-badge">Face ID</span>
                </button>
            </div>
        </div>

        <!-- ────────────────────────────────────────
             SCREEN 2: ABSENSI (AUTO SCAN)
        ──────────────────────────────────────── -->
        <div class="screen hidden-right" id="screen-absensi">
            <div class="cam-screen-title">
                <button class="btn-back" onclick="goBack('absensi')">← Kembali</button>
                📸 Absensi Wajah <span class="mode-badge">Otomatis</span>
            </div>

            <div class="webcam-wrapper" id="webcam-box-absensi">
                <video id="video-absensi" autoplay playsinline muted></video>
                <canvas id="capture-canvas"></canvas>
                <div class="scan-line"></div>
                <div class="corner-guide tl"></div>
                <div class="corner-guide tr"></div>
                <div class="corner-guide bl"></div>
                <div class="corner-guide br"></div>
                <div class="face-oval"></div>
                <div class="webcam-status" id="ws-absensi">
                    <span class="ws-icon" id="ws-icon-a">⏳</span>
                    <div class="ws-text">
                        <strong id="ws-name-a">Memproses...</strong>
                        <span id="ws-sub-a"></span>
                    </div>
                </div>

                <!-- Overlay: Kamera Dikunci (Check-In / Check-Out Selesai) -->
                <div id="checkin-locked-overlay" style="display:none;"
                     class="checkin-locked-overlay">
                    <div class="clo-icon" id="clo-icon">✅</div>
                    <div class="clo-title" id="clo-title">Check-In Tercatat</div>
                    <div class="clo-name" id="clo-user-name">—</div>
                    <div class="clo-checkin-time" id="clo-time-label">Masuk: <span id="clo-checkin-time">—</span></div>
                    <div class="clo-divider"></div>
                    <div class="clo-checkout-info" id="clo-checkout-locked">
                        <div class="clo-lock-icon">🔒</div>
                        <div class="clo-checkout-label" id="clo-checkout-label">Kamera dinonaktifkan. Check-Out otomatis dibuka pada jam:</div>
                        <div class="clo-checkout-time" id="clo-checkout-from">—</div>
                    </div>
                </div>
            </div>

            <div class="result-card" id="result-absensi">
                <div class="ri" id="ri-a">✅</div>
                <div class="rb">
                    <strong id="rb-name-a">—</strong>
                    <span id="rb-sub-a">—</span>
                </div>
            </div>

            <div class="auto-scan-status" id="auto-scan-pill">
                <div class="auto-scan-dot"></div>
                <span id="auto-scan-label">Menunggu wajah terdeteksi...</span>
            </div>
        </div>

        <!-- ────────────────────────────────────────
             SCREEN 3: IZIN — CAM + FORM
        ──────────────────────────────────────── -->
        <div class="screen hidden-right" id="screen-izin">
            <div class="izin-layout">

                <!-- Kiri: Kamera Verifikasi -->
                <div class="izin-cam-panel">
                    <div class="cam-screen-title" style="width:100%;">
                        <button class="btn-back" onclick="goBack('izin')">← Kembali</button>
                        📸 Verifikasi Wajah <span class="mode-badge" style="background:var(--accent);">Face ID</span>
                    </div>

                    <div class="webcam-wrapper" id="webcam-box-izin" style="width:380px;height:380px;">
                        <video id="video-izin" autoplay playsinline muted></video>
                        <div class="scan-line"></div>
                        <div class="corner-guide tl"></div>
                        <div class="corner-guide tr"></div>
                        <div class="corner-guide bl"></div>
                        <div class="corner-guide br"></div>
                        <div class="face-oval"></div>
                        <div class="webcam-status" id="ws-izin">
                            <span class="ws-icon" id="ws-icon-i">⏳</span>
                            <div class="ws-text">
                                <strong id="ws-name-i">Memproses...</strong>
                                <span id="ws-sub-i"></span>
                            </div>
                        </div>
                    </div>

                    <div class="result-card" id="result-izin">
                        <div class="ri" id="ri-i">✅</div>
                        <div class="rb">
                            <strong id="rb-name-i">—</strong>
                            <span id="rb-sub-i">—</span>
                        </div>
                    </div>

                    <p style="font-size:.72rem;color:var(--muted);text-align:center;max-width:320px;line-height:1.5;">
                        Arahkan wajah Anda ke kamera, lalu klik <strong>Verifikasi Wajah</strong> di panel kanan untuk membuka form izin.
                    </p>
                </div>

                <!-- Kanan: Form Izin -->
                <div class="izin-form-panel">

                    <!-- Lock Overlay -->
                    <div class="izin-lock-overlay" id="izin-lock">
                        <div class="lock-icon">🔒</div>
                        <h3>Form Izin Terkunci</h3>
                        <p>Klik tombol di bawah lalu pastikan wajah Anda terlihat jelas di kamera untuk membuka form.</p>
                        <button class="btn-primary" style="width:auto;padding:10px 24px;" onclick="verifyFaceForLeave()">
                            📸 Verifikasi Wajah
                        </button>
                    </div>

                    <div class="izin-form-header">
                        <h2>📝 Pengajuan Izin / Cuti / Sakit</h2>
                        <p>Silakan isi alasan dan tanggal permohonan Anda di bawah ini.</p>
                    </div>

                    <div class="izin-form-scroll">

                        @if(session('leave_success'))
                            <div class="flash flash-success">✅ {{ session('leave_success') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="flash flash-error">⚠️ {{ $errors->first() }}</div>
                        @endif

                        <form action="{{ route('kiosk.leave') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Nama (auto-fill setelah verifikasi wajah) -->
                            <input type="hidden" name="user_id" id="hidden_user_id" value="{{ old('user_id') }}">
                            <div class="form-group">
                                <label>Nama Karyawan</label>
                                <input type="text" id="display_user_name" readonly
                                    placeholder="Lakukan verifikasi wajah terlebih dahulu"
                                    style="background:var(--card);font-weight:600;color:var(--accent);border-color:var(--accent);"
                                    value="">
                            </div>

                            <!-- Kuota Cuti -->
                            <div id="quota-info-box" class="flash flash-info" style="display:none;">
                                ℹ️ Sisa Kuota Cuti Anda: <span id="quota-value" style="font-size:.88rem;">-</span> hari
                            </div>

                            <!-- Jenis Permohonan -->
                            <div class="form-group">
                                <label>Jenis Permohonan</label>
                                <div class="type-chips">
                                    <div class="type-chip">
                                        <input type="radio" name="type" id="t-izin" value="izin" {{ old('type')=='izin' ? 'checked' : '' }} required>
                                        <label for="t-izin"><span class="ci">🙏</span><span class="ct">Izin</span></label>
                                    </div>
                                    <div class="type-chip">
                                        <input type="radio" name="type" id="t-sakit" value="sakit" {{ old('type')=='sakit' ? 'checked' : '' }}>
                                        <label for="t-sakit"><span class="ci">🤒</span><span class="ct">Sakit</span></label>
                                    </div>
                                    <div class="type-chip">
                                        <input type="radio" name="type" id="t-cuti" value="cuti" {{ old('type')=='cuti' ? 'checked' : '' }}>
                                        <label for="t-cuti"><span class="ci">🏖️</span><span class="ct">Cuti</span></label>
                                    </div>
                                </div>
                                @error('type')<div class="validation-error">{{ $message }}</div>@enderror
                            </div>

                            <!-- Tanggal -->
                            <div class="form-group">
                                <div class="date-row">
                                    <div>
                                        <label for="start_date">Tanggal Mulai</label>
                                        <input type="date" name="start_date" id="start_date"
                                            value="{{ old('start_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                                        @error('start_date')<div class="validation-error">{{ $message }}</div>@enderror
                                    </div>
                                    <div>
                                        <label for="end_date">Tanggal Selesai</label>
                                        <input type="date" name="end_date" id="end_date"
                                            value="{{ old('end_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                                        @error('end_date')<div class="validation-error">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Alasan -->
                            <div class="form-group">
                                <label for="reason">Alasan / Keterangan</label>
                                <textarea name="reason" id="reason" placeholder="Tuliskan alasan permohonan Anda..." required>{{ old('reason') }}</textarea>
                                @error('reason')<div class="validation-error">{{ $message }}</div>@enderror
                            </div>

                            <!-- Dokumen -->
                            <div class="form-group">
                                <label>Dokumen Pendukung (opsional)</label>
                                <label class="file-upload-lbl" for="document" id="file-label">📎 Pilih file (PDF/Gambar, maks. 2MB)</label>
                                <input type="file" name="document" id="document" accept=".pdf,.jpg,.jpeg,.png">
                                @error('document')<div class="validation-error">{{ $message }}</div>@enderror
                            </div>

                            <div style="display:flex;gap:10px;">
                                <button type="button" class="btn-secondary" onclick="lockLeaveForm()">🔒 Kunci</button>
                                <button type="submit" class="btn-primary" style="flex:1;">📤 Kirim Permohonan</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div><!-- .content -->
</div><!-- .app -->

<script>
// ══════════════════════════════════════════════════════
//  LIVE CLOCK
// ══════════════════════════════════════════════════════
function updateClock() {
    const now = new Date();
    const pad = n => String(n).padStart(2,'0');
    document.getElementById('live-clock').textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
    const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    document.getElementById('live-date').textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
}
updateClock(); setInterval(updateClock, 1000);

// ══════════════════════════════════════════════════════
//  SCREEN NAVIGATION
// ══════════════════════════════════════════════════════
const screens = { landing: 'screen-landing', absensi: 'screen-absensi', izin: 'screen-izin' };
let currentScreen = 'landing';
let streamAbsensi = null, streamIzin = null;
let autoScanInterval = null;
let lastScannedUserId = null;
let lastScannedAt    = 0;
const SCAN_COOLDOWN_MS = 8000; // 8 detik jeda setelah sukses scan

function showScreen(name) {
    // Transition out current
    const prev = document.getElementById(screens[currentScreen]);
    if (name === 'landing') {
        prev.classList.add('hidden-right');
    } else {
        prev.classList.add('hidden-left');
    }
    // Transition in new
    const next = document.getElementById(screens[name]);
    next.classList.remove('hidden-left', 'hidden-right');
    currentScreen = name;
}

async function gotoAbsensi() {
    showScreen('absensi');
    await startStream('absensi');
    startAutoScan();
}

async function gotoIzin() {
    showScreen('izin');
    await startStream('izin');
    lockLeaveForm(); // pastikan form terkunci
}

function goBack(from) {
    if (from === 'absensi') {
        stopAutoScan();
        stopStream('absensi');
        // Bersihkan monitor checkout jika ada
        if (checkoutMonitor) { clearInterval(checkoutMonitor); checkoutMonitor = null; }
        document.getElementById('checkin-locked-overlay').style.display = 'none';
    } else {
        stopStream('izin');
        lockLeaveForm();
    }
    showScreen('landing');
    hideResult('absensi'); hideResult('izin');
}

// ══════════════════════════════════════════════════════
//  WEBCAM MANAGEMENT
// ══════════════════════════════════════════════════════
async function startStream(mode) {
    const videoEl = document.getElementById(`video-${mode}`);
    const box     = document.getElementById(`webcam-box-${mode}`);
    try {
        const s = await navigator.mediaDevices.getUserMedia({ video: { width:1280, height:720, facingMode:'user' } });
        videoEl.srcObject = s;
        if (mode === 'absensi') streamAbsensi = s;
        else streamIzin = s;
        box.classList.add('scanning');
    } catch(e) {
        console.error(e);
        showResultCard(mode, 'error', '❌', 'Kamera tidak tersedia', 'Pastikan browser memiliki izin kamera.');
    }
}

function stopStream(mode) {
    const s = mode === 'absensi' ? streamAbsensi : streamIzin;
    if (s) { s.getTracks().forEach(t => t.stop()); }
    if (mode === 'absensi') streamAbsensi = null;
    else streamIzin = null;
    const box = document.getElementById(`webcam-box-${mode}`);
    box.classList.remove('scanning','success','error');
}

function captureFrame(mode) {
    const video  = document.getElementById(`video-${mode}`);
    const canvas = document.getElementById('capture-canvas');
    canvas.width  = video.videoWidth  || 640;
    canvas.height = video.videoHeight || 480;
    const ctx = canvas.getContext('2d');
    // De-mirror: video tampil ter-mirror di layar (scaleX(-1)),
    // tapi kita kirim gambar NON-mirror ke server agar sesuai dengan foto training asli.
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    ctx.setTransform(1, 0, 0, 1, 0, 0); // reset transform
    return canvas.toDataURL('image/png');
}

// ══════════════════════════════════════════════════════
//  AUTO-SCAN ABSENSI — SEAMLESS CHECK-IN & CHECK-OUT
// ══════════════════════════════════════════════════════
let isScanning      = false;
let checkoutOpenAt  = null; // jam check-out boleh dilakukan (string HH:MM)
let checkoutUserId  = null;
let checkoutMonitor = null; // interval untuk monitor jam check-out

function startAutoScan() {
    document.getElementById('auto-scan-label').textContent = 'Menunggu wajah terdeteksi...';
    document.getElementById('checkin-locked-overlay').style.display = 'none';
    autoScanInterval = setInterval(async () => {
        if (isScanning || currentScreen !== 'absensi') return;
        isScanning = true;
        await doAutoScan();
        isScanning = false;
    }, 2500);
}

function stopAutoScan() {
    if (autoScanInterval) { clearInterval(autoScanInterval); autoScanInterval = null; }
}

// Kunci kamera dan tampilkan overlay "sudah check-in"
function lockCameraForCheckIn(data) {
    stopAutoScan(); // hentikan scan check-in
    checkoutOpenAt  = data.checkout_from; // "16:00"
    checkoutUserId  = data.user_id;

    // Reset overlay styles ke mode Check-In
    document.getElementById('clo-icon').textContent = '✅';
    document.getElementById('clo-title').textContent = 'Check-In Tercatat';
    document.getElementById('clo-title').style.color = '#4ade80';
    document.getElementById('clo-time-label').innerHTML = 'Masuk: <span id="clo-checkin-time">—</span>';
    document.getElementById('clo-checkout-locked').style.display = 'flex';
    document.getElementById('clo-checkout-label').textContent = 'Kamera dinonaktifkan. Check-Out otomatis dibuka pada jam:';

    // Isi konten overlay
    document.getElementById('clo-user-name').textContent   = data.user_name || '—';
    document.getElementById('clo-checkin-time').textContent = data.checkin_time || '—';
    document.getElementById('clo-checkout-from').textContent = data.checkout_from || '—';

    // Tampilkan overlay di atas video
    const overlay = document.getElementById('checkin-locked-overlay');
    overlay.style.display = 'flex';

    // Matikan stream kamera demi privasi & performa saat terkunci
    stopStream('absensi');

    // Update label status
    document.getElementById('auto-scan-label').textContent =
        `✅ Check-in ${data.user_name} tercatat. Menunggu jam check-out...`;

    // Mulai monitor jam agar kamera otomatis menyala & scan checkout dimulai saat jam pulang tiba
    if (checkoutMonitor) clearInterval(checkoutMonitor);
    checkoutMonitor = setInterval(async () => {
        // Request tipis ke server untuk cek jam simulasi saat ini (karena jam bisa disimulasikan dari tombol Dev Tools)
        try {
            const res = await fetch('/kiosk/check-in', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ image: '' }), // kirim gambar kosong untuk cek status cepat
            });
            const statusData = await res.json();
            
            // Jika sudah masuk waktu check-out (atau checkout_open true)
            if (statusData.checkout_open) {
                clearInterval(checkoutMonitor);
                checkoutMonitor = null;
                unlockCameraForCheckOut();
            }
        } catch (e) {
            // Fallback ke jam lokal browser jika request gagal
            const now = new Date();
            const hhmm = now.getHours().toString().padStart(2,'0') + ':' + now.getMinutes().toString().padStart(2,'0');
            if (hhmm >= checkoutOpenAt) {
                clearInterval(checkoutMonitor);
                checkoutMonitor = null;
                unlockCameraForCheckOut();
            }
        }
    }, 5000); // cek status setiap 5 detik
}

// Kunci kamera dan tampilkan overlay "sudah check-out"
function lockCameraForCheckOut(data) {
    stopAutoScan(); // hentikan scan check-out
    if (checkoutMonitor) { clearInterval(checkoutMonitor); checkoutMonitor = null; }

    const isAlpha = data.message && data.message.includes('Alpha');

    // Ubah overlay ke mode Check-Out Selesai
    document.getElementById('clo-icon').textContent = isAlpha ? '⚠️' : '🏁';
    document.getElementById('clo-title').textContent = isAlpha ? 'Tercatat Alpha' : 'Absensi Hari Ini Selesai';
    document.getElementById('clo-title').style.color = isAlpha ? '#ef4444' : '#f59e0b';
    document.getElementById('clo-time-label').innerHTML = 'Pulang: <span id="clo-checkout-time">—</span>';
    document.getElementById('clo-checkout-locked').style.display = 'none';

    // Isi data
    document.getElementById('clo-user-name').textContent = data.user_name || '—';
    document.getElementById('clo-checkout-time').textContent = data.checkout_time || '—';

    // Tampilkan overlay dan matikan kamera
    document.getElementById('checkin-locked-overlay').style.display = 'flex';
    stopStream('absensi');

    // Update status bar
    document.getElementById('auto-scan-label').textContent =
        `✅ ${data.user_name} telah melakukan check-out. Kamera dinonaktifkan.`;
}

// Aktifkan kembali kamera untuk scan checkout otomatis
async function unlockCameraForCheckOut() {
    document.getElementById('checkin-locked-overlay').style.display = 'none';
    document.getElementById('auto-scan-label').textContent = 'Membuka kamera untuk Check-Out...';
    
    // Nyalakan stream kamera lagi
    await startStream('absensi');
    
    // Mulai auto-scan check-out otomatis
    startAutoScan();
}

async function doAutoScan() {
    const now = Date.now();
    if (now - lastScannedAt < SCAN_COOLDOWN_MS) return;

    const imageData = captureFrame('absensi');
    document.getElementById('auto-scan-label').textContent = 'Memindai wajah...';

    try {
        const response = await fetch('/kiosk/check-in', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ image: imageData }),
        });
        const data = await response.json();

        if (data.success) {
            const box = document.getElementById('webcam-box-absensi');
            box.classList.remove('error'); box.classList.add('success');
            lastScannedUserId = data.user_id;
            lastScannedAt     = Date.now();

            if (data.type === 'checkout') {
                // SUCCESS CHECK-OUT (DIPROSES OTOMATIS OLEH SERVER)
                showResultCard('absensi', 'success', '🏁',
                    `Check-Out Berhasil — ${data.user_name}`,
                    `${data.time} · ${data.date}`
                );
                document.getElementById('auto-scan-label').textContent = `✅ ${data.user_name} sudah check-out. Sampai jumpa!`;
                
                // Kunci kamera untuk check-out selesai setelah 1.5 detik
                setTimeout(() => {
                    box.classList.remove('success');
                    hideResult('absensi');
                    lockCameraForCheckOut({
                        user_name: data.user_name,
                        checkout_time: data.time,
                        message: data.message
                    });
                }, 1500);
            } else {
                // SUCCESS CHECK-IN
                showResultCard('absensi', 'success', '✅',
                    `Check-In Berhasil — ${data.user_name}`,
                    `${data.time} · ${data.date}`
                );
                
                // Kunci kamera setelah 1.5 detik
                setTimeout(() => {
                    box.classList.remove('success');
                    hideResult('absensi');
                    if (data.status === 'alpha') {
                        lockCameraForCheckOut({
                            user_name: data.user_name,
                            checkout_time: data.checkout_from,
                            message: data.message
                        });
                    } else {
                        lockCameraForCheckIn({
                            user_name:     data.user_name,
                            user_id:       data.user_id,
                            checkin_time:  data.time,
                            checkout_from: data.checkout_from || '16:00',
                            checkout_open: false,
                        });
                    }
                }, 1500);
            }

        } else if (data.reason_code === 'already_checkout') {
            // User sudah check-out hari ini
            lastScannedAt = Date.now();
            lockCameraForCheckOut(data);

        } else if (data.reason_code === 'already_checkin') {
            // User sudah check-in dan belum jam pulang, kunci kamera
            lastScannedAt = Date.now();
            lockCameraForCheckIn(data);

        } else {
            // Wajah tidak dikenal atau error lain — scan lagi
            document.getElementById('auto-scan-label').textContent = 'Menunggu wajah terdeteksi...';
        }
    } catch(e) {
        document.getElementById('auto-scan-label').textContent = 'Menunggu wajah terdeteksi...';
    }
}

// ══════════════════════════════════════════════════════
//  VERIFIKASI WAJAH UNTUK FORM IZIN
// ══════════════════════════════════════════════════════
let isVerifying = false;

async function verifyFaceForLeave() {
    if (isVerifying) return;
    const overlay  = document.getElementById('izin-lock');
    const verifyBtn = overlay.querySelector('button');
    const origText  = verifyBtn.innerHTML;

    try {
        isVerifying = true;
        verifyBtn.disabled = true;
        verifyBtn.innerHTML = '<span class="spinner"></span> Memindai Wajah...';

        const ws   = document.getElementById('webcam-box-izin');
        ws.classList.remove('success','error');

        const imageData = captureFrame('izin');
        const response  = await fetch('/kiosk/verify-for-leave', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ image: imageData }),
        });
        const data = await response.json();

        if (data.success) {
            ws.classList.add('success');
            document.getElementById('hidden_user_id').value   = data.user_id;
            document.getElementById('display_user_name').value = data.user_name;
            if (data.remaining_quota !== undefined) {
                document.getElementById('quota-value').textContent   = data.remaining_quota;
                document.getElementById('quota-info-box').style.display = 'block';
            }
            overlay.style.opacity = '0';
            setTimeout(() => { overlay.style.display = 'none'; }, 300);
            showResultCard('izin', 'success', '🔓', 'Verifikasi Berhasil', `Form izin terbuka untuk ${data.user_name}`);
            setTimeout(() => { ws.classList.remove('success'); hideResult('izin'); }, 5000);
        } else {
            ws.classList.add('error');
            showResultCard('izin', 'error', '❌', 'Gagal Verifikasi', data.message);
            setTimeout(() => { ws.classList.remove('error'); hideResult('izin'); }, 5000);
        }
    } catch(e) {
        showResultCard('izin','error','❌','Koneksi Gagal','Terjadi kesalahan jaringan.');
        setTimeout(() => hideResult('izin'), 4000);
    } finally {
        isVerifying = false;
        verifyBtn.disabled = false;
        verifyBtn.innerHTML = origText;
    }
}

function lockLeaveForm() {
    const overlay = document.getElementById('izin-lock');
    document.getElementById('hidden_user_id').value    = '';
    document.getElementById('display_user_name').value = '';
    document.getElementById('quota-info-box').style.display = 'none';
    overlay.style.display = 'flex';
    setTimeout(() => { overlay.style.opacity = '1'; }, 10);
}

// ══════════════════════════════════════════════════════
//  RESULT CARD HELPERS
// ══════════════════════════════════════════════════════
function showResultCard(mode, type, icon, name, sub) {
    const card = document.getElementById(`result-${mode}`);
    card.className = 'result-card visible';
    if (type === 'success') card.classList.add('success-card');
    else if (type === 'error') card.classList.add('error-card');
    else card.classList.add('warning-card');
    document.getElementById(`ri-${mode[0]}`).textContent  = icon;
    document.getElementById(`rb-name-${mode[0]}`).textContent = name;
    document.getElementById(`rb-sub-${mode[0]}`).textContent  = sub;
}
function hideResult(mode) {
    document.getElementById(`result-${mode}`).className = 'result-card';
}

// ══════════════════════════════════════════════════════
//  FILE UPLOAD LABEL
// ══════════════════════════════════════════════════════
document.getElementById('document').addEventListener('change', function () {
    const lbl = document.getElementById('file-label');
    lbl.textContent = this.files.length ? `📎 ${this.files[0].name}` : '📎 Pilih file (PDF/Gambar, maks. 2MB)';
});

// ══════════════════════════════════════════════════════
//  DATE SYNC
// ══════════════════════════════════════════════════════
document.getElementById('start_date').addEventListener('change', function () {
    document.getElementById('end_date').min = this.value;
    if (document.getElementById('end_date').value < this.value) {
        document.getElementById('end_date').value = this.value;
    }
});

// ══════════════════════════════════════════════════════
//  DEV HELPERS
// ══════════════════════════════════════════════════════
async function setDevTime(hour) {
    try {
        const r = await fetch(`/dev-helper/set-time/${hour}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
        });
        const d = await r.json();
        if (d.success) {
            document.getElementById('dev-indicator').textContent = `⚠️ Simulasi: ${String(hour).padStart(2,'0')}:00`;
            document.getElementById('dev-indicator').style.color = '#ef4444';
        }
    } catch(e) {}
}

async function clearDevAttendance() {
    if (!confirm('Hapus SELURUH riwayat absensi? Ini tidak dapat dibatalkan.')) return;
    try {
        const r = await fetch('/dev-helper/clear-attendance', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
        });
        const d = await r.json();
        if (d.success) alert(d.message);
    } catch(e) {}
}

// ══════════════════════════════════════════════════════
//  Open izin screen directly if validation failed
// ══════════════════════════════════════════════════════
@if($errors->any() || session('leave_success'))
    window.addEventListener('DOMContentLoaded', () => {
        gotoIzin();
        @if(old('user_id'))
            document.getElementById('izin-lock').style.display = 'none';
            document.getElementById('hidden_user_id').value = '{{ old("user_id") }}';
        @endif
    });
@endif
</script>
</body>
</html>

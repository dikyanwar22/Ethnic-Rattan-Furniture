<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - Marketplace</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue: #007bff;
            --blue-dark: #0056b3;
            --blue-soft: #e8f3ff;
            --text: #1a1a2e;
            --muted: #6b7280;
            --border: #e5e7eb;
            --bg: #f4f6f9;
            --white: #ffffff;
            --accent: #ffc107;
        }

        * { box-sizing: border-box; }
        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            padding-bottom: 80px;
        }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: var(--blue); padding: 12px 16px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }
        .top-navbar .share-btn {
            color: white; font-size: 14px; text-decoration: none;
            background: rgba(255,255,255,0.2); padding: 4px 10px;
            border-radius: 6px; font-weight: 500;
        }

        /* ── Desktop Navbar ── */
        .navbar-desktop {
            display: flex; align-items: center; background: var(--blue);
            padding: 0 24px; height: 56px; position: sticky; top: 0; z-index: 200; gap: 16px;
        }
        .navbar-desktop .nd-brand {
            color: #fff; font-weight: 700; font-size: 17px; white-space: nowrap;
            text-decoration: none !important; display: flex; align-items: center; gap: 8px; flex-shrink: 0;
        }
        .navbar-desktop .nd-menu { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
        .navbar-desktop .nd-link {
            color: rgba(255,255,255,0.82); font-size: 13px; font-weight: 500;
            padding: 6px 12px; border-radius: 6px; text-decoration: none !important;
            display: flex; align-items: center; gap: 6px;
            transition: background .15s, color .15s; white-space: nowrap; cursor: pointer;
        }
        .navbar-desktop .nd-link:hover { background: rgba(255,255,255,0.15); color: #fff; }
        .navbar-desktop .nd-link.active {
            background: rgba(255,255,255,0.22);
            color: #fff;
            font-weight: 700;
            border-radius: 6px;
        }
        .navbar-desktop .nd-search { flex: 1; position: relative; max-width: 480px; }
        .navbar-desktop .nd-search input {
            width: 100%; padding: 7px 14px 7px 36px; border-radius: 20px;
            border: none; font-size: 13px; outline: none; background: rgba(255,255,255,0.95);
        }
        .navbar-desktop .nd-search .fa-search {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 13px;
        }
        .navbar-desktop .nd-cart { position: relative; color: #fff; flex-shrink: 0; text-decoration: none !important; }
        .navbar-desktop .nd-divider { width: 1px; height: 24px; background: rgba(255,255,255,0.3); flex-shrink: 0; }
        .notification-badge {
            position: absolute; top: -5px; right: -5px; background: red; color: white;
            font-size: 12px; width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .nd-dropdown { position: relative; }
        .nd-dropdown-toggle { cursor: pointer; user-select: none; }
        .nd-dropdown-toggle .nd-caret { font-size: 10px; margin-left: 3px; opacity: .7; transition: transform .2s; }
        .nd-dropdown.open .nd-caret { transform: rotate(180deg); }
        .nd-dropdown-menu {
            display: none; position: absolute; top: calc(100% + 8px); left: 0;
            background: #fff; border-radius: 10px; box-shadow: 0 8px 28px rgba(0,0,0,0.14);
            min-width: 220px; z-index: 500; padding: 6px 0;
        }
        .nd-dropdown.open .nd-dropdown-menu { display: block; animation: dropFade .15s ease; }
        @keyframes dropFade { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
        .nd-dropdown-menu .dd-item {
            display: flex; align-items: center; gap: 10px; padding: 9px 16px;
            font-size: 13px; color: #333; text-decoration: none !important;
            transition: background .12s, color .12s; position: relative; cursor: pointer;
        }
        .nd-dropdown-menu .dd-item:hover { background: #f0f5ff; color: var(--blue); }
        .nd-dropdown-menu .dd-item i.dd-icon { width: 16px; text-align: center; color: #888; font-size: 13px; }
        .nd-dropdown-menu .dd-item:hover i.dd-icon { color: var(--blue); }
        .nd-dropdown-menu .dd-label {
            font-size: 10px; font-weight: 700; color: #aaa; text-transform: uppercase;
            letter-spacing: .8px; padding: 10px 16px 4px; display: block;
        }
        .nd-dropdown-menu .dd-divider { border-top: 1px solid #f0f0f0; margin: 4px 0; }
        .nd-dropdown-menu .dd-item.has-sub::after {
            content: '\f054'; font-family: 'Font Awesome 5 Free'; font-weight: 900; font-size: 10px; color: #ccc; margin-left: auto;
        }
        .nd-dropdown-menu .dd-submenu {
            position: absolute; left: 100%; top: 0; background: #fff; border-radius: 10px;
            box-shadow: 0 8px 28px rgba(0,0,0,0.14); min-width: 180px; display: none; padding: 6px 0; z-index: 600;
        }
        .nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu { display: block; animation: dropFade .15s ease; }

        /* ── Hero Banner ── */
        .hero-banner {
            background: linear-gradient(135deg, var(--blue) 0%, #0056b3 60%, #003d82 100%);
            padding: 40px 20px 60px;
            position: relative; overflow: hidden; text-align: center;
        }
        .hero-banner::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 200px; height: 200px; border-radius: 50%;
            background: rgba(255,255,255,0.06);
        }
        .hero-banner::after {
            content: ''; position: absolute; bottom: -60px; left: -30px;
            width: 260px; height: 260px; border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }
        .hero-icon {
            width: 64px; height: 64px; border-radius: 18px;
            background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 28px; color: white; margin-bottom: 16px;
            border: 1.5px solid rgba(255,255,255,0.25);
        }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px; font-weight: 800; color: white; margin: 0 0 8px;
            line-height: 1.2;
        }
        .hero-subtitle { font-size: 13px; color: rgba(255,255,255,0.75); margin: 0 0 20px; }
        .hero-meta {
            display: inline-flex; align-items: center; gap: 16px;
            background: rgba(255,255,255,0.12); border-radius: 20px;
            padding: 8px 18px; font-size: 11px; color: rgba(255,255,255,0.85);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .hero-meta span { display: flex; align-items: center; gap: 5px; }

        /* ── Layout ── */
        .page-wrapper {
            max-width: 900px; margin: 0 auto;
            padding: 0 12px;
        }

        /* ── TOC (Table of Contents) ── */
        .toc-card {
            background: white; border-radius: 14px; padding: 18px;
            margin-top: -28px; position: relative; z-index: 10;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .toc-title {
            font-size: 12px; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;
            display: flex; align-items: center; gap: 8px;
        }
        .toc-title::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }
        .toc-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 6px;
        }
        .toc-item {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 10px; border-radius: 8px; cursor: pointer;
            font-size: 12px; color: var(--muted); font-weight: 500;
            transition: all 0.2s; text-decoration: none;
            border: 1px solid transparent;
        }
        .toc-item:hover {
            background: var(--blue-soft); color: var(--blue);
            border-color: #c8e0ff; text-decoration: none;
        }
        .toc-num {
            width: 22px; height: 22px; border-radius: 6px;
            background: var(--bg); display: flex; align-items: center; justify-content: center;
            font-size: 10px; font-weight: 800; color: var(--blue); flex-shrink: 0;
        }
        .toc-item:hover .toc-num { background: var(--blue); color: white; }

        /* ── Section Cards ── */
        .section-card {
            background: white; border-radius: 14px; padding: 22px;
            margin-bottom: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid var(--blue); position: relative;
            opacity: 0; transform: translateY(16px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .section-card.visible { opacity: 1; transform: translateY(0); }

        .section-header {
            display: flex; align-items: flex-start; gap: 14px; margin-bottom: 14px;
        }
        .section-icon-wrap {
            width: 44px; height: 44px; border-radius: 12px;
            background: var(--blue-soft); display: flex; align-items: center;
            justify-content: center; font-size: 18px; color: var(--blue); flex-shrink: 0;
        }
        .section-num {
            font-size: 10px; font-weight: 800; color: var(--blue);
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px; font-weight: 700; color: var(--text); margin: 0; line-height: 1.3;
        }

        .section-body { font-size: 13px; color: #4b5563; line-height: 1.75; }
        .section-body p { margin-bottom: 10px; }
        .section-body p:last-child { margin-bottom: 0; }

        /* ── Sub list ── */
        .term-list { list-style: none; padding: 0; margin: 10px 0 0; }
        .term-list li {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 8px 0; border-bottom: 1px solid var(--border);
            font-size: 13px; color: #4b5563; line-height: 1.6;
        }
        .term-list li:last-child { border-bottom: none; padding-bottom: 0; }
        .term-list li .bullet {
            width: 20px; height: 20px; border-radius: 50%; background: var(--blue-soft);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px;
        }
        .term-list li .bullet i { font-size: 8px; color: var(--blue); }

        /* ── Highlight Box ── */
        .highlight-box {
            border-radius: 10px; padding: 12px 14px; margin: 12px 0;
            font-size: 12.5px; line-height: 1.65;
        }
        .highlight-box.info    { background: #e8f4fd; border-left: 3px solid #17a2b8; color: #0c5460; }
        .highlight-box.warning { background: #fff8e1; border-left: 3px solid var(--accent); color: #7d5a00; }
        .highlight-box.success { background: #e8f5e9; border-left: 3px solid #28a745; color: #155724; }
        .highlight-box.danger  { background: #fdecea; border-left: 3px solid #dc3545; color: #721c24; }
        .highlight-box strong  { display: flex; align-items: center; gap: 6px; margin-bottom: 5px; font-size: 12px; }

        /* ── Contact Card ── */
        .contact-card {
            background: linear-gradient(135deg, var(--blue), #0056b3);
            border-radius: 14px; padding: 22px; margin-bottom: 20px;
            text-align: center; color: white;
        }
        .contact-card h6 { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
        .contact-card p { font-size: 13px; opacity: 0.9; margin-bottom: 16px; line-height: 1.5; }
        .contact-btn {
            display: inline-flex; align-items: center; gap: 8px;
            background: white; color: var(--blue); padding: 10px 20px;
            border-radius: 25px; text-decoration: none; font-size: 14px;
            font-weight: 600; transition: all 0.2s;
        }
        .contact-btn:hover {
            transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            color: var(--blue); text-decoration: none;
        }

        /* ── Scroll Progress ── */
        .scroll-progress {
            position: fixed; top: 0; left: 0; height: 3px;
            background: linear-gradient(90deg, var(--accent), #ff9800);
            z-index: 9999; width: 0%; transition: width 0.1s linear;
        }

        /* ── Back to Top ── */
        .back-to-top {
            position: fixed; bottom: 90px; right: 16px;
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--blue); color: white; border: none;
            font-size: 16px; display: none; align-items: center; justify-content: center;
            box-shadow: 0 4px 14px rgba(0,123,255,0.4); cursor: pointer; z-index: 500;
            transition: all 0.2s;
        }
        .back-to-top:hover { transform: translateY(-2px); }
        .back-to-top.show { display: flex; }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: var(--blue); padding: 0.2rem 0; z-index: 1000;
        }
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%);
            width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex; justify-content: center; align-items: center;
            color: white; font-size: 18px;
        }
        .report-button::before {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 70px; height: 70px; background-color: white;
            border-radius: 50%; transform: translate(-50%, -50%); z-index: -2;
        }
        .report-button::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 58px; height: 58px; background-color: #32CD32;
            border-radius: 50%; transform: translate(-50%, -50%); z-index: -1;
        }

        /* ── Mobile spacer ── */
        .page-bottom-spacer { height: 80px; }

        /* ── Scroll Margin for Smooth Navigation ── */
        .content-card[id], .section-card[id] {
            scroll-margin-top: 80px;
        }

        @media (max-width: 991.98px) {
            body { padding-left: 0; padding-right: 0; }
            .toc-grid { grid-template-columns: 1fr; }
        }

        /* ══ DESKTOP ══ */
        @media (min-width: 992px) {
            .top-navbar    { display: none !important; }
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0; }

            .back-to-top { bottom: 32px; right: 32px; }

            .page-wrapper {
                display: grid;
                grid-template-columns: 240px 1fr;
                gap: 24px;
                align-items: start;
                padding: 0 24px;
                max-width: 1060px;
            }
            .sidebar {
                position: sticky; top: 76px;
                background: white; border-radius: 14px;
                padding: 18px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);
                display: block !important;
            }
            .toc-card { display: none; } /* use sidebar on desktop */
            .hero-banner { padding: 48px 20px 70px; }
            .hero-title { font-size: 36px; }
            .main-content { min-width: 0; }

            /* Footer */
            .desktop-footer {
                width: 100%; background: #fff; padding: 32px 40px 0;
                border-top: 1px solid var(--border); margin-top: 40px;
            }
            .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; max-width: 1200px; margin: 0 auto 28px; }
            .footer-heading { font-size: 11px; font-weight: 700; color: #444; letter-spacing: 1px; margin-bottom: 12px; }
            .footer-links { list-style: none; padding: 0; margin: 0; }
            .footer-links li { font-size: 13px; color: #666; margin-bottom: 8px; }
            .footer-links a { font-size: 13px; color: #666 !important; text-decoration: none !important; transition: color .15s; }
            .footer-links a:hover { color: var(--blue) !important; }
            .footer-store-btn {
                display: inline-flex; align-items: center; gap: 10px; background: #111;
                color: #fff !important; border-radius: 8px; padding: 8px 14px;
                font-size: 13px; text-decoration: none !important; transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; }
            .footer-socials { display: flex; gap: 14px; margin-top: 4px; }
            .footer-socials a { font-size: 20px; color: #444 !important; text-decoration: none !important; transition: color .15s; }
            .footer-socials a:hover { color: var(--blue) !important; }
            .footer-bottom {
                border-top: 1px solid var(--border); text-align: center; font-size: 12px; color: #aaa;
                padding: 16px 40px 8px;
            }

            .chat-float {
                position: fixed; bottom: 28px; right: 24px; z-index: 9999;
                display: flex; align-items: center; gap: 8px; background: #dc3545;
                color: #fff; border-radius: 50px; padding: 12px 20px;
                font-size: 14px; font-weight: 700; text-decoration: none !important;
                box-shadow: 0 4px 16px rgba(220,53,69,0.4); transition: opacity .2s, transform .2s;
            }
            .chat-float:hover { opacity: .9; transform: translateY(-2px); color: #fff; }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat { margin-left: 6px; font-size: 13px; opacity: .7; cursor: pointer; }
        }
    </style>
</head>
<body>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- Top Navbar (mobile) -->
<div class="top-navbar d-lg-none">
    <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
    <span class="title">Kebijakan Privasi</span>
    <a href="#" class="share-btn" onclick="copyLink(event)"><i class="fas fa-share-alt"></i></a>
</div>

<!-- Desktop Navbar -->
<nav class="navbar-desktop d-none d-lg-flex">
    <a class="nd-brand" href="#"><i class="fas fa-shopping-bag"></i> Marketplace</a>
    <div class="nd-divider"></div>
    <div class="nd-menu">
        <a class="nd-link" href="#"><i class="fas fa-home"></i> Beranda</a>
        <a class="nd-link" href="#"><i class="fas fa-tasks"></i> Aktivitas</a>
        <div class="nd-dropdown" id="dd-laporan">
            <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-laporan')">
                <i class="fas fa-file-alt"></i> Laporan <i class="fas fa-chevron-down nd-caret"></i>
            </span>
            <div class="nd-dropdown-menu">
                <span class="dd-label">Keuangan</span>
                <a class="dd-item" href="#"><i class="fas fa-chart-bar dd-icon"></i> Laporan Penjualan</a>
                <a class="dd-item" href="#"><i class="fas fa-wallet dd-icon"></i> Laporan Keuangan</a>
                <div class="dd-divider"></div>
                <span class="dd-label">Operasional</span>
                <a class="dd-item" href="#"><i class="fas fa-boxes dd-icon"></i> Laporan Stok</a>
                <div class="dd-item has-sub">
                    <i class="fas fa-shopping-bag dd-icon"></i> Laporan Pesanan
                    <div class="dd-submenu">
                        <a class="dd-item" href="#"><i class="fas fa-clock dd-icon"></i> Pesanan Pending</a>
                        <a class="dd-item" href="#"><i class="fas fa-check-circle dd-icon"></i> Pesanan Selesai</a>
                        <a class="dd-item" href="#"><i class="fas fa-times-circle dd-icon"></i> Pesanan Dibatalkan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div style="flex:0 0 10px;"></div>
    <div class="nd-search">
        <i class="fas fa-search"></i>
        <input type="search" placeholder="Cari produk..." autocomplete="off">
    </div>
    <div class="nd-divider"></div>
    <div class="nd-dropdown" id="dd-profil">
        <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-profil')" style="gap:8px;">
            <span style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-user" style="font-size:13px;"></i>
            </span>
            <i class="fas fa-chevron-down nd-caret"></i>
        </span>
        <div class="nd-dropdown-menu" style="right:0;left:auto;min-width:180px;">
            <div style="padding:12px 16px 10px;border-bottom:1px solid #f0f0f0;">
                <div style="font-weight:700;font-size:13px;color:#222;">Nama Pengguna</div>
                <div style="font-size:11px;color:#aaa;">user@email.com</div>
            </div>
            <a class="dd-item" href="#"><i class="fas fa-id-card dd-icon"></i> Data Diri</a>
            <a class="dd-item" href="#"><i class="fas fa-lock dd-icon"></i> Ganti Password</a>
            <a class="dd-item" href="#"><i class="fas fa-bell dd-icon"></i> Notifikasi</a>
            <div class="dd-divider"></div>
            <a class="dd-item" href="#" style="color:#dc3545;"><i class="fas fa-sign-out-alt dd-icon" style="color:#dc3545;"></i> Logout</a>
        </div>
    </div>
    <a class="nd-cart" href="#">
        <i class="fas fa-shopping-cart fa-lg"></i>
        <span class="notification-badge">0</span>
    </a>
</nav>

<!-- Hero Banner -->
<div class="hero-banner">
    <div class="hero-icon"><i class="fas fa-shield-alt"></i></div>
    <h1 class="hero-title">Kebijakan Privasi</h1>
    <p class="hero-subtitle">Komitmen kami untuk melindungi data pribadi Anda</p>
    <div class="hero-meta">
        <span><i class="fas fa-calendar-alt"></i> Berlaku: 1 Januari 2026</span>
        <span><i class="fas fa-sync-alt"></i> Diperbarui: 10 Mei 2026</span>
        <span><i class="fas fa-layer-group"></i> 8 Bagian</span>
    </div>
</div>

<!-- Main Page Wrapper -->
<div style="padding: 0 12px;">
<div class="page-wrapper">

    <!-- Sidebar (desktop only) -->
    <aside class="sidebar d-none d-lg-block">
        <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:12px;">
            <i class="fas fa-list-ul mr-1"></i> Daftar Isi
        </div>
        <nav id="sidebar-nav">
            <a href="#section-1" class="toc-item" style="display:flex;"><span class="toc-num">1</span> Informasi yang Dikumpulkan</a>
            <a href="#section-2" class="toc-item" style="display:flex;"><span class="toc-num">2</span> Penggunaan Informasi</a>
            <a href="#section-3" class="toc-item" style="display:flex;"><span class="toc-num">3</span> Keamanan Data</a>
            <a href="#section-4" class="toc-item" style="display:flex;"><span class="toc-num">4</span> Berbagi dengan Pihak Ketiga</a>
            <a href="#section-5" class="toc-item" style="display:flex;"><span class="toc-num">5</span> Hak Pengguna</a>
            <a href="#section-6" class="toc-item" style="display:flex;"><span class="toc-num">6</span> Cookie &amp; Pelacakan</a>
            <a href="#section-7" class="toc-item" style="display:flex;"><span class="toc-num">7</span> Perubahan Kebijakan</a>
            <a href="#section-8" class="toc-item" style="display:flex;"><span class="toc-num">8</span> Hubungi Kami</a>
        </nav>
        <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
            <div style="font-size:11px;color:var(--muted);margin-bottom:8px;font-weight:600;">Butuh bantuan?</div>
            <a href="mailto:privacy@marketplace.com" style="display:flex;align-items:center;gap:8px;background:#e8f5e9;border-radius:8px;padding:8px 10px;font-size:12px;color:#155724;text-decoration:none;font-weight:600;">
                <i class="fas fa-envelope" style="color:#28a745;font-size:16px;"></i> Email Tim Privasi
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">

        <!-- TOC Mobile -->
        <div class="toc-card">
            <div class="toc-title"><i class="fas fa-list-ul"></i> Daftar Isi</div>
            <div class="toc-grid">
                <a href="#section-1" class="toc-item"><span class="toc-num">1</span> Informasi yang Dikumpulkan</a>
                <a href="#section-2" class="toc-item"><span class="toc-num">2</span> Penggunaan Informasi</a>
                <a href="#section-3" class="toc-item"><span class="toc-num">3</span> Keamanan Data</a>
                <a href="#section-4" class="toc-item"><span class="toc-num">4</span> Berbagi dengan Pihak Ketiga</a>
                <a href="#section-5" class="toc-item"><span class="toc-num">5</span> Hak Pengguna</a>
                <a href="#section-6" class="toc-item"><span class="toc-num">6</span> Cookie &amp; Pelacakan</a>
                <a href="#section-7" class="toc-item"><span class="toc-num">7</span> Perubahan Kebijakan</a>
                <a href="#section-8" class="toc-item"><span class="toc-num">8</span> Hubungi Kami</a>
            </div>
        </div>

        <!-- Info Alert -->
        <div class="highlight-box info">
            <strong><i class="fas fa-info-circle"></i> Informasi Penting</strong>
            <strong>Marketplace</strong> berkomitmen untuk melindungi privasi dan keamanan data pribadi Anda. Kebijakan ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi Anda.
        </div>

        <!-- SECTION 1 -->
        <div class="section-card" id="section-1">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-database"></i></div>
                <div>
                    <div class="section-num">Pasal 1</div>
                    <h2 class="section-title">Informasi yang Kami Kumpulkan</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Kami mengumpulkan berbagai jenis informasi untuk memberikan layanan terbaik kepada Anda:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Informasi Pribadi:</strong> Nama, alamat email, nomor telepon, alamat pengiriman, dan tanggal lahir</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Informasi Akun:</strong> Username, password (terenkripsi), dan preferensi akun</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Informasi Transaksi:</strong> Riwayat pembelian, metode pembayaran, dan detail pesanan</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Informasi Teknis:</strong> Alamat IP, jenis perangkat, browser, dan sistem operasi</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Informasi Lokasi:</strong> Lokasi geografis untuk pengiriman dan layanan lokal</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Komunikasi:</strong> Email, chat, dan komunikasi lain dengan customer service</li>
                </ul>
            </div>
        </div>

        <!-- SECTION 2 -->
        <div class="section-card" id="section-2">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-cogs"></i></div>
                <div>
                    <div class="section-num">Pasal 2</div>
                    <h2 class="section-title">Bagaimana Kami Menggunakan Informasi</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Informasi yang kami kumpulkan digunakan untuk tujuan berikut:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Memproses dan mengelola pesanan serta pengiriman produk</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Memberikan layanan customer support yang responsif</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Mengirimkan notifikasi tentang status pesanan dan promosi</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Meningkatkan pengalaman pengguna dan personalisasi konten</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Mencegah penipuan dan aktivitas yang mencurigakan</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Mematuhi kewajiban hukum dan peraturan yang berlaku</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Melakukan analisis data untuk pengembangan layanan</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Mengirimkan newsletter dan penawaran khusus (dengan persetujuan Anda)</li>
                </ul>
                
                <div class="highlight-box warning">
                    <strong><i class="fas fa-exclamation-triangle"></i> Penting</strong>
                    Kami tidak akan pernah menjual atau menyewakan informasi pribadi Anda kepada pihak ketiga untuk tujuan pemasaran tanpa persetujuan eksplisit Anda.
                </div>
            </div>
        </div>

        <!-- SECTION 3 -->
        <div class="section-card" id="section-3">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-shield-alt"></i></div>
                <div>
                    <div class="section-num">Pasal 3</div>
                    <h2 class="section-title">Keamanan Data Anda</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Keamanan data Anda adalah prioritas utama kami. Kami menerapkan berbagai langkah keamanan teknis dan organisasi:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Enkripsi SSL/TLS:</strong> Semua data yang ditransmisikan dienkripsi dengan standar industri</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Firewall dan Proteksi DDoS:</strong> Sistem keamanan berlapis untuk melindungi server</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Autentikasi Dua Faktor:</strong> Opsi keamanan tambahan untuk akun Anda</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Pemantauan 24/7:</strong> Sistem monitoring untuk mendeteksi aktivitas mencurigakan</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Backup Berkala:</strong> Data dicadangkan secara rutin untuk mencegah kehilangan</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Akses Terbatas:</strong> Hanya karyawan tertentu yang dapat mengakses data sensitif</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Audit Keamanan:</strong> Pemeriksaan keamanan rutin oleh pihak ketiga independen</li>
                </ul>
                <p>Meskipun kami menerapkan langkah-langkah keamanan yang ketat, tidak ada sistem yang 100% aman. Kami mendorong Anda untuk menggunakan password yang kuat dan unik.</p>
            </div>
        </div>

        <!-- SECTION 4 -->
        <div class="section-card" id="section-4">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-share-alt"></i></div>
                <div>
                    <div class="section-num">Pasal 4</div>
                    <h2 class="section-title">Berbagi Informasi dengan Pihak Ketiga</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Kami dapat membagikan informasi Anda kepada pihak ketiga dalam kondisi terbatas berikut:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Mitra Pengiriman:</strong> Untuk memproses dan mengirimkan pesanan Anda (JNE, J&T, SiCepat, dll)</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Payment Gateway:</strong> Untuk memproses pembayaran Anda dengan aman</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Penyedia Layanan Cloud:</strong> Untuk hosting dan penyimpanan data</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Analitik:</strong> Google Analytics dan layanan sejenis untuk analisis penggunaan</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Kewajiban Hukum:</strong> Jika diwajibkan oleh hukum atau proses pengadilan</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Merger atau Akuisisi:</strong> Dalam kasus perubahan kepemilikan perusahaan</li>
                </ul>
                <p>Semua pihak ketiga yang kami ajak bekerja sama diwajibkan untuk menjaga kerahasiaan data Anda dan hanya menggunakannya untuk tujuan yang telah ditentukan.</p>
            </div>
        </div>

        <!-- SECTION 5 -->
        <div class="section-card" id="section-5">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-user-shield"></i></div>
                <div>
                    <div class="section-num">Pasal 5</div>
                    <h2 class="section-title">Hak Anda sebagai Pengguna</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Sebagai pengguna Marketplace, Anda memiliki hak-hak berikut terkait data pribadi Anda:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Hak Akses:</strong> Meminta salinan data pribadi yang kami simpan tentang Anda</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Hak Koreksi:</strong> Memperbarui atau memperbaiki data yang tidak akurat</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Hak Penghapusan:</strong> Meminta penghapusan data pribadi Anda (dengan ketentuan tertentu)</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Hak Pembatasan:</strong> Membatasi pemrosesan data Anda dalam kondisi tertentu</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Hak Portabilitas:</strong> Menerima data Anda dalam format yang dapat dibaca mesin</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Hak Menolak:</strong> Menolak pemrosesan data untuk tujuan pemasaran</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Hak Penarikan Persetujuan:</strong> Menarik persetujuan kapan saja</li>
                </ul>
                
                <div class="highlight-box info">
                    <strong><i class="fas fa-info-circle"></i> Cara Menggunakan Hak Anda</strong>
                    Untuk menggunakan hak-hak Anda, silakan hubungi kami melalui email di <strong>privacy@marketplace.com</strong> atau melalui halaman kontak kami.
                </div>
            </div>
        </div>

        <!-- SECTION 6 -->
        <div class="section-card" id="section-6">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-cookie-bite"></i></div>
                <div>
                    <div class="section-num">Pasal 6</div>
                    <h2 class="section-title">Cookie dan Teknologi Pelacakan</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Kami menggunakan cookie dan teknologi serupa untuk meningkatkan pengalaman Anda:</p>
                <p><strong>Jenis Cookie yang Kami Gunakan:</strong></p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Cookie Esensial:</strong> Diperlukan untuk fungsi dasar website (login, keranjang belanja)</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Cookie Performa:</strong> Membantu kami memahami bagaimana pengunjung menggunakan website</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Cookie Fungsional:</strong> Mengingat preferensi dan pilihan Anda</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> <strong>Cookie Pemasaran:</strong> Menampilkan iklan yang relevan dengan minat Anda</li>
                </ul>
                <p>Anda dapat mengatur browser Anda untuk menolak cookie, namun beberapa fitur website mungkin tidak berfungsi dengan baik. Anda dapat mengelola preferensi cookie di pengaturan akun Anda.</p>
            </div>
        </div>

        <!-- SECTION 7 -->
        <div class="section-card" id="section-7">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-edit"></i></div>
                <div>
                    <div class="section-num">Pasal 7</div>
                    <h2 class="section-title">Perubahan Kebijakan Privasi</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu untuk mencerminkan perubahan dalam praktik kami atau untuk alasan hukum dan regulasi lainnya.</p>
                <p>Setiap perubahan signifikan akan kami informasikan melalui:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Notifikasi email ke alamat email terdaftar Anda</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pemberitahuan di halaman utama website</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Notifikasi push melalui aplikasi mobile</li>
                </ul>
                <p>Kami mendorong Anda untuk meninjau Kebijakan Privasi ini secara berkala. Tanggal "Diperbarui" di bagian atas halaman menunjukkan kapan kebijakan ini terakhir direvisi.</p>
            </div>
        </div>

        <!-- SECTION 8 -->
        <div class="section-card" id="section-8">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-phone-alt"></i></div>
                <div>
                    <div class="section-num">Pasal 8</div>
                    <h2 class="section-title">Hubungi Kami</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Jika Anda memiliki pertanyaan, kekhawatiran, atau permintaan terkait Kebijakan Privasi ini atau praktik privasi kami, silakan hubungi kami:</p>
                <p>
                    <strong>Data Protection Officer (DPO)</strong><br>
                    PT Marketplace Indonesia<br>
                    Jl. Sudirman No. 123, Jakarta Pusat 10110<br>
                    Email: <strong>privacy@marketplace.com</strong><br>
                    Telepon: <strong>(021) 2929-2828</strong><br>
                    WhatsApp: <strong>0821-1252-9122</strong>
                </p>
                <p>
                    Kami akan merespons pertanyaan Anda dalam waktu maksimal <strong>7 hari kerja</strong>.
                </p>
            </div>
        </div>

        <!-- Contact Box -->
        <div class="contact-card">
            <h6>Ada Pertanyaan tentang Privasi Anda?</h6>
            <p>
                Tim kami siap membantu Anda memahami dan melindungi hak privasi Anda.
            </p>
            <a href="mailto:privacy@marketplace.com" class="contact-btn">
                <i class="fas fa-envelope"></i>
                Hubungi Tim Privasi
            </a>
        </div>

        <div class="page-bottom-spacer"></div>
    </div><!-- end main-content -->

</div><!-- end page-wrapper -->
</div><!-- end padding wrapper -->

<!-- Footer (desktop only) -->
<footer class="desktop-footer d-none d-lg-block">
    <div class="footer-grid">
        <div>
            <p class="footer-heading">APLIKASI</p>
            <a href="#" class="footer-store-btn">
                <i class="fab fa-google-play"></i>
                <span><small>Temukan di</small><br><strong>Google Play</strong></span>
            </a>
            <p class="footer-heading mt-4">LET'S GET SOCIAL</p>
            <div class="footer-socials">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-x-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        <div>
            <p class="footer-heading">MARKETPLACE</p>
            <ul class="footer-links">
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Berita</a></li>
                <li><a href="#">Akun</a></li>
                <li><a href="#">Hubungi Kami</a></li>
            </ul>
        </div>
        <div>
            <p class="footer-heading">INFORMASI LAYANAN</p>
            <ul class="footer-links">
                <li><a href="#">Pengembalian Barang</a></li>
                <li><a href="#">Syarat dan Ketentuan</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
                <li><a href="#">Lokasi Toko</a></li>
            </ul>
        </div>
        <div>
            <p class="footer-heading">CONTACT CENTER</p>
            <ul class="footer-links">
                <li><i class="fas fa-phone-alt"></i> (021) 2929-2828</li>
                <li><i class="fab fa-whatsapp"></i> 0821-1252-9122</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">&copy; 2026 Marketplace. All rights reserved.</div>
</footer>

<!-- Bottom Navbar (mobile) -->
<nav class="navbar-custom navbar-expand bg-primary d-lg-none">
    <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
        <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-home fa-lg"></i><br><span>HOME</span></a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-tasks fa-lg"></i><br><span>ACTIVITY</span></a></li>
        <li class="nav-item"><a class="nav-link-custom report-button" href="#"><i class="fas fa-file-alt fa-2x"></i></a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-user fa-lg"></i><br><span>PROFILE</span></a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-sign-out-alt fa-lg"></i><br><span>LOGOUT</span></a></li>
    </ul>
</nav>

<!-- Chat Float (desktop) -->
<div class="chat-float d-none d-lg-flex" id="chatFloat">
    <i class="fab fa-whatsapp"></i>
    <span>Chat Kami</span>
    <span class="close-chat" onclick="document.getElementById('chatFloat').style.display='none'">✕</span>
</div>

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

// ── Scroll Progress + Back to Top ──
window.addEventListener('scroll', function() {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const pct = (scrollTop / docHeight) * 100;
    document.getElementById('scrollProgress').style.width = pct + '%';

    const btn = document.getElementById('backToTop');
    if (scrollTop > 300) btn.classList.add('show');
    else btn.classList.remove('show');

    // Active sidebar nav
    highlightSidebar();
});

// ── Highlight active sidebar item ──
function highlightSidebar() {
    const sections = document.querySelectorAll('[id^="section-"]');
    let active = null;
    sections.forEach(sec => {
        const rect = sec.getBoundingClientRect();
        if (rect.top <= 100) active = sec.id;
    });
    document.querySelectorAll('#sidebar-nav .toc-item').forEach(a => {
        a.style.background = '';
        a.style.color = '';
        a.style.borderColor = '';
        a.querySelector('.toc-num').style.background = '';
        a.querySelector('.toc-num').style.color = '';
    });
    if (active) {
        const el = document.querySelector(`#sidebar-nav a[href="#${active}"]`);
        if (el) {
            el.style.background = 'var(--blue-soft)';
            el.style.color = 'var(--blue)';
            el.style.borderColor = '#c8e0ff';
            el.querySelector('.toc-num').style.background = 'var(--blue)';
            el.querySelector('.toc-num').style.color = 'white';
        }
    }
}

// ── Smooth scroll for TOC links ──
document.querySelectorAll('a[href^="#section-"]').forEach(a => {
    a.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const offset = 70;
            const top = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top, behavior: 'smooth' });
        }
    });
});

// ── Scroll reveal for section cards ──
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, { threshold: 0.08 });

document.querySelectorAll('.section-card').forEach(card => observer.observe(card));

// ── Dropdown Toggle ──
function toggleDropdown(id) {
    var el = document.getElementById(id);
    var isOpen = el.classList.contains('open');
    document.querySelectorAll('.nd-dropdown').forEach(d => d.classList.remove('open'));
    if (!isOpen) el.classList.add('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nd-dropdown')) {
        document.querySelectorAll('.nd-dropdown').forEach(d => d.classList.remove('open'));
    }
});

// ── Copy Link ──
function copyLink(e) {
    e.preventDefault();
    navigator.clipboard.writeText(window.location.href).then(() => {
        const btn = e.target.closest('.share-btn');
        btn.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(() => btn.innerHTML = '<i class="fas fa-share-alt"></i>', 2000);
    });
}

</script>
</body>
</html>
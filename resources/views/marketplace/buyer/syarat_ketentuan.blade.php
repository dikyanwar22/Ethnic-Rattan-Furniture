<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - Marketplace</title>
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
            background: rgba(255,255,255,0.22); color: #fff; font-weight: 700;
            border-bottom: 3px solid #fff; border-radius: 6px 6px 0 0;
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

        /* ── Tag pills ── */
        .tag-group { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
        .tag {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;
            background: var(--blue-soft); color: var(--blue); border: 1px solid #c8e0ff;
        }
        .tag i { font-size: 9px; }

        /* ── Special: Tukar Barang banner ── */
        .tukar-banner {
            background: linear-gradient(135deg, #fff8e1, #fff3cd);
            border: 1.5px solid #ffc107; border-radius: 12px; padding: 16px;
            margin: 12px 0;
        }
        .tukar-banner h6 {
            font-size: 13px; font-weight: 700; color: #856404;
            margin-bottom: 10px; display: flex; align-items: center; gap: 8px;
        }
        .tukar-steps { display: flex; flex-direction: column; gap: 8px; }
        .tukar-step {
            display: flex; align-items: flex-start; gap: 10px; font-size: 12px; color: #5c4300;
        }
        .tukar-step-num {
            width: 22px; height: 22px; border-radius: 50%; background: #ffc107;
            color: white; font-size: 10px; font-weight: 800;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        /* ── Accordion ── */
        .faq-item {
            background: white; border-radius: 10px; margin-bottom: 8px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.05); overflow: hidden;
        }
        .faq-question {
            padding: 14px 16px; font-size: 13px; font-weight: 600; color: var(--text);
            display: flex; align-items: center; justify-content: space-between;
            cursor: pointer; user-select: none; transition: background 0.2s;
        }
        .faq-question:hover { background: var(--blue-soft); }
        .faq-question .faq-icon { font-size: 11px; color: var(--blue); transition: transform 0.3s; }
        .faq-question.open .faq-icon { transform: rotate(180deg); }
        .faq-answer {
            display: none; padding: 0 16px 14px;
            font-size: 12.5px; color: #4b5563; line-height: 1.7;
            border-top: 1px solid var(--border);
        }

        /* ── Effective Date Card ── */
        .effective-card {
            background: linear-gradient(135deg, var(--blue), #0056b3);
            border-radius: 14px; padding: 22px; margin-bottom: 20px;
            text-align: center; color: white;
        }
        .effective-card h6 { font-size: 12px; opacity: .75; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; }
        .effective-card .date-big { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 800; margin-bottom: 4px; }
        .effective-card p { font-size: 12px; opacity: .75; margin: 0; }

        /* ── Contact Card ── */
        .contact-card {
            background: white; border-radius: 14px; padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06); margin-bottom: 20px;
            border: 1.5px solid var(--border);
        }
        .contact-card h6 { font-size: 14px; font-weight: 700; margin-bottom: 14px; }
        .contact-row {
            display: flex; align-items: center; gap: 12px;
            padding: 10px; border-radius: 10px; background: var(--bg);
            margin-bottom: 8px; font-size: 13px; color: var(--text);
        }
        .contact-row:last-child { margin-bottom: 0; }
        .contact-row .c-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
        }
        .c-icon.phone { background: #e8f4fd; color: #17a2b8; }
        .c-icon.wa    { background: #e8f5e9; color: #25d366; }
        .c-icon.email { background: var(--blue-soft); color: var(--blue); }
        .contact-row small { display: block; font-size: 10px; color: var(--muted); }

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

        /* ── Bottom Navbar (mobile) ── */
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

        @media (max-width: 991.98px) {
            .page-bottom-spacer { height: 80px; }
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
    <span class="title">Syarat &amp; Ketentuan</span>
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
    <div style="flex:1;"></div>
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
    <div class="hero-icon"><i class="fas fa-file-contract"></i></div>
    <h1 class="hero-title">Syarat &amp; Ketentuan</h1>
    <p class="hero-subtitle">Harap baca dengan seksama sebelum menggunakan layanan kami</p>
    <div class="hero-meta">
        <span><i class="fas fa-calendar-alt"></i> Berlaku: 1 Januari 2026</span>
        <span><i class="fas fa-sync-alt"></i> Diperbarui: 10 Mei 2026</span>
        <span><i class="fas fa-layer-group"></i> 10 Bagian</span>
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
            <a href="#s1" class="toc-item" style="display:flex;"><span class="toc-num">1</span> Ketentuan Umum</a>
            <a href="#s2" class="toc-item" style="display:flex;"><span class="toc-num">2</span> Pendaftaran Akun</a>
            <a href="#s3" class="toc-item" style="display:flex;"><span class="toc-num">3</span> Pembelian &amp; Pembayaran</a>
            <a href="#s4" class="toc-item" style="display:flex;"><span class="toc-num">4</span> Pengiriman Barang</a>
            <a href="#s5" class="toc-item" style="display:flex;"><span class="toc-num">5</span> Tukar Barang</a>
            <a href="#s6" class="toc-item" style="display:flex;"><span class="toc-num">6</span> Hak &amp; Kewajiban</a>
            <a href="#s7" class="toc-item" style="display:flex;"><span class="toc-num">7</span> Larangan</a>
            <a href="#s8" class="toc-item" style="display:flex;"><span class="toc-num">8</span> Privasi Data</a>
            <a href="#s9" class="toc-item" style="display:flex;"><span class="toc-num">9</span> Penyelesaian Sengketa</a>
            <a href="#s10" class="toc-item" style="display:flex;"><span class="toc-num">10</span> Perubahan Ketentuan</a>
        </nav>
        <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
            <div style="font-size:11px;color:var(--muted);margin-bottom:8px;font-weight:600;">Butuh bantuan?</div>
            <a href="https://wa.me/6282112529122" style="display:flex;align-items:center;gap:8px;background:#e8f5e9;border-radius:8px;padding:8px 10px;font-size:12px;color:#155724;text-decoration:none;font-weight:600;">
                <i class="fab fa-whatsapp" style="color:#25d366;font-size:16px;"></i> Chat via WhatsApp
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">

        <!-- TOC Mobile -->
        <div class="toc-card">
            <div class="toc-title"><i class="fas fa-list-ul"></i> Daftar Isi</div>
            <div class="toc-grid">
                <a href="#s1" class="toc-item"><span class="toc-num">1</span> Ketentuan Umum</a>
                <a href="#s2" class="toc-item"><span class="toc-num">2</span> Pendaftaran Akun</a>
                <a href="#s3" class="toc-item"><span class="toc-num">3</span> Pembelian &amp; Pembayaran</a>
                <a href="#s4" class="toc-item"><span class="toc-num">4</span> Pengiriman Barang</a>
                <a href="#s5" class="toc-item"><span class="toc-num">5</span> Tukar Barang</a>
                <a href="#s6" class="toc-item"><span class="toc-num">6</span> Hak &amp; Kewajiban</a>
                <a href="#s7" class="toc-item"><span class="toc-num">7</span> Larangan</a>
                <a href="#s8" class="toc-item"><span class="toc-num">8</span> Privasi Data</a>
                <a href="#s9" class="toc-item"><span class="toc-num">9</span> Penyelesaian Sengketa</a>
                <a href="#s10" class="toc-item"><span class="toc-num">10</span> Perubahan Ketentuan</a>
            </div>
        </div>

        <!-- ── SECTION 1: Ketentuan Umum ── -->
        <div class="section-card" id="s1">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-info-circle"></i></div>
                <div>
                    <div class="section-num">Pasal 1</div>
                    <h2 class="section-title">Ketentuan Umum</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Selamat datang di <strong>Marketplace</strong>. Dengan mengakses atau menggunakan layanan kami, Anda dinyatakan telah membaca, memahami, dan menyetujui seluruh Syarat &amp; Ketentuan yang berlaku pada halaman ini.</p>
                <p>Syarat &amp; Ketentuan ini merupakan perjanjian yang mengikat antara Anda sebagai pengguna dengan Marketplace selaku penyedia layanan platform jual beli online yang mencakup semua kategori produk.</p>
                <div class="highlight-box info">
                    <strong><i class="fas fa-info-circle"></i> Informasi Penting</strong>
                    Jika Anda tidak menyetujui salah satu ketentuan dalam dokumen ini, kami mohon untuk tidak menggunakan layanan Marketplace. Penggunaan layanan berarti persetujuan penuh terhadap seluruh ketentuan.
                </div>
                <p>Marketplace berhak mengubah ketentuan ini sewaktu-waktu. Perubahan akan diberitahukan melalui notifikasi aplikasi atau email terdaftar.</p>
            </div>
        </div>

        <!-- ── SECTION 2: Pendaftaran Akun ── -->
        <div class="section-card" id="s2">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-user-plus"></i></div>
                <div>
                    <div class="section-num">Pasal 2</div>
                    <h2 class="section-title">Pendaftaran Akun</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Untuk menggunakan layanan Marketplace secara penuh, Anda wajib memiliki akun yang terdaftar secara resmi. Berikut ketentuan pendaftaran akun:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pendaftaran akun hanya dapat dilakukan oleh individu berusia minimal <strong>17 tahun</strong> atau yang telah memiliki kapasitas hukum penuh.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Setiap pengguna hanya diperkenankan memiliki <strong>satu akun aktif</strong>. Pembuatan akun ganda dapat mengakibatkan penangguhan seluruh akun.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Data yang dimasukkan saat pendaftaran — termasuk nama, alamat email, dan nomor telepon — harus <strong>valid dan akurat</strong>.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pengguna bertanggung jawab penuh atas kerahasiaan kata sandi dan seluruh aktivitas yang terjadi pada akun mereka.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Segera laporkan kepada kami jika Anda mendeteksi akses tidak sah atau penyalahgunaan akun melalui saluran yang tersedia.</li>
                </ul>
                <div class="highlight-box warning">
                    <strong><i class="fas fa-exclamation-triangle"></i> Perhatian</strong>
                    Marketplace tidak bertanggung jawab atas kerugian yang timbul akibat kelalaian pengguna dalam menjaga kerahasiaan informasi akun.
                </div>
            </div>
        </div>

        <!-- ── SECTION 3: Pembelian & Pembayaran ── -->
        <div class="section-card" id="s3">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-credit-card"></i></div>
                <div>
                    <div class="section-num">Pasal 3</div>
                    <h2 class="section-title">Pembelian &amp; Pembayaran</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Semua transaksi pembelian di Marketplace tunduk pada ketentuan berikut:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Harga yang tertera pada halaman produk adalah harga dalam <strong>Rupiah (IDR)</strong> dan sudah termasuk PPN bila berlaku, namun belum termasuk biaya pengiriman.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pesanan dianggap sah setelah pembayaran dikonfirmasi oleh sistem kami. Konfirmasi pembayaran akan dikirimkan melalui notifikasi dan email.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Batas waktu pembayaran adalah <strong>2×24 jam</strong> sejak pesanan dibuat. Lewat batas waktu, pesanan akan dibatalkan otomatis.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Marketplace menyediakan berbagai metode pembayaran: transfer bank, dompet digital, kartu kredit/debit, dan COD (Cash on Delivery) untuk area tertentu.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Marketplace berhak membatalkan pesanan yang terindikasi penipuan atau pelanggaran ketentuan tanpa pemberitahuan sebelumnya.</li>
                </ul>
                <div class="tag-group">
                    <span class="tag"><i class="fas fa-university"></i> Transfer Bank</span>
                    <span class="tag"><i class="fas fa-wallet"></i> Dompet Digital</span>
                    <span class="tag"><i class="fas fa-credit-card"></i> Kartu Kredit/Debit</span>
                    <span class="tag"><i class="fas fa-money-bill-wave"></i> COD</span>
                </div>
            </div>
        </div>

        <!-- ── SECTION 4: Pengiriman ── -->
        <div class="section-card" id="s4">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-shipping-fast"></i></div>
                <div>
                    <div class="section-num">Pasal 4</div>
                    <h2 class="section-title">Pengiriman Barang</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Marketplace bekerja sama dengan mitra ekspedisi terpercaya untuk memastikan barang sampai dengan aman dan tepat waktu.</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Estimasi waktu pengiriman bervariasi tergantung lokasi tujuan dan jenis layanan ekspedisi yang dipilih, umumnya <strong>1–7 hari kerja</strong>.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Marketplace tidak bertanggung jawab atas keterlambatan pengiriman yang disebabkan oleh force majeure, bencana alam, atau kebijakan mitra ekspedisi.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pastikan alamat pengiriman yang dicantumkan sudah lengkap dan benar sebelum melakukan konfirmasi pesanan. Perubahan alamat setelah barang dikirim tidak dapat dilayani.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pengguna wajib memeriksa kondisi paket saat diterima. Jika terdapat kerusakan akibat pengiriman, dokumentasikan dan laporkan dalam waktu <strong>24 jam</strong>.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Biaya pengiriman ditanggung oleh pembeli kecuali ada promo bebas ongkir yang sedang berlaku.</li>
                </ul>
                <div class="highlight-box success">
                    <strong><i class="fas fa-shield-alt"></i> Jaminan Keamanan Paket</strong>
                    Setiap produk dikemas dengan standar packing yang aman. Untuk produk bernilai tinggi, tersedia opsi asuransi pengiriman yang dapat dipilih saat checkout.
                </div>
            </div>
        </div>

        <!-- ── SECTION 5: Tukar Barang ── -->
        <div class="section-card" id="s5" style="border-left-color: #ffc107;">
            <div class="section-header">
                <div class="section-icon-wrap" style="background:#fff8e1;color:#856404;"><i class="fas fa-exchange-alt"></i></div>
                <div>
                    <div class="section-num" style="color:#856404;">Pasal 5</div>
                    <h2 class="section-title">Kebijakan Tukar Barang</h2>
                </div>
            </div>
            <div class="section-body">
                <div class="highlight-box warning">
                    <strong><i class="fas fa-exclamation-triangle"></i> Kebijakan Kami</strong>
                    Marketplace <strong>tidak menyediakan pengembalian dana (refund)</strong>. Namun kami berkomitmen memberikan solusi terbaik melalui program <strong>Tukar Barang</strong> untuk produk yang memenuhi syarat.
                </div>

                <p><strong>Syarat pengajuan tukar barang:</strong></p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pengajuan tukar barang dilakukan maksimal <strong>3×24 jam</strong> setelah barang diterima (berdasarkan konfirmasi penerimaan atau bukti ekspedisi).</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Barang yang dapat ditukar adalah produk dengan kondisi: <strong>cacat produksi, rusak saat tiba, tidak sesuai deskripsi, salah kirim</strong>, atau ukuran tidak sesuai pesanan.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Barang harus dalam kondisi <strong>belum digunakan, tag masih terpasang</strong> (untuk fashion), dan dikembalikan dalam kemasan asli beserta seluruh aksesori/bonus.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pengajuan wajib disertai foto/video bukti kerusakan atau ketidaksesuaian yang jelas minimal <strong>3 foto</strong> dari berbagai sudut.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Produk yang <strong>tidak dapat</strong> ditukar: produk digital, produk habis pakai (makanan, suplemen, kosmetik yang sudah dibuka), produk custom/made-to-order, dan produk yang sudah dimodifikasi.</li>
                </ul>

                <div class="tukar-banner">
                    <h6><i class="fas fa-route"></i> Alur Proses Tukar Barang</h6>
                    <div class="tukar-steps">
                        <div class="tukar-step"><span class="tukar-step-num">1</span><span>Ajukan permintaan tukar barang melalui menu <strong>Pengembalian Barang</strong> dalam aplikasi beserta foto bukti.</span></div>
                        <div class="tukar-step"><span class="tukar-step-num">2</span><span>Tim kami akan meninjau pengajuan dalam <strong>1–2 hari kerja</strong> dan menginformasikan hasil review via notifikasi.</span></div>
                        <div class="tukar-step"><span class="tukar-step-num">3</span><span>Jika disetujui, kirimkan barang ke gudang kami dalam <strong>3 hari kerja</strong> dengan nomor resi yang valid.</span></div>
                        <div class="tukar-step"><span class="tukar-step-num">4</span><span>Barang pengganti akan dikirim dalam <strong>2–3 hari kerja</strong> setelah barang lama diterima dan diverifikasi.</span></div>
                        <div class="tukar-step"><span class="tukar-step-num">5</span><span>Biaya pengiriman barang pengganti ditanggung <strong>Marketplace</strong>. Biaya kirim barang lama ditanggung pembeli.</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── SECTION 6: Hak & Kewajiban ── -->
        <div class="section-card" id="s6">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-balance-scale"></i></div>
                <div>
                    <div class="section-num">Pasal 6</div>
                    <h2 class="section-title">Hak &amp; Kewajiban Pengguna</h2>
                </div>
            </div>
            <div class="section-body">
                <p><strong>Hak Pengguna:</strong></p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Mendapatkan informasi produk yang jelas, jujur, dan tidak menyesatkan.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Mengajukan komplain atau sengketa melalui saluran yang tersedia.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Mendapatkan perlindungan data pribadi sesuai kebijakan privasi yang berlaku.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Menerima produk sesuai dengan deskripsi, kondisi, dan waktu yang dijanjikan.</li>
                </ul>
                <p style="margin-top:12px;"><strong>Kewajiban Pengguna:</strong></p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Memberikan informasi yang akurat dan jujur dalam setiap transaksi dan pendaftaran.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Melakukan pembayaran tepat waktu sesuai metode dan nominal yang telah disepakati.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Menggunakan layanan Marketplace hanya untuk tujuan yang sah dan tidak melanggar hukum.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Menjaga etika berkomunikasi dengan penjual, tim CS, dan pengguna lain di platform.</li>
                </ul>
            </div>
        </div>

        <!-- ── SECTION 7: Larangan ── -->
        <div class="section-card" id="s7" style="border-left-color:#dc3545;">
            <div class="section-header">
                <div class="section-icon-wrap" style="background:#fdecea;color:#dc3545;"><i class="fas fa-ban"></i></div>
                <div>
                    <div class="section-num" style="color:#dc3545;">Pasal 7</div>
                    <h2 class="section-title">Larangan Penggunaan</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Pengguna dilarang keras melakukan hal-hal berikut di platform Marketplace:</p>
                <ul class="term-list">
                    <li><span class="bullet" style="background:#fdecea;"><i class="fas fa-times" style="color:#dc3545;font-size:8px;"></i></span> Menjual atau mempromosikan produk ilegal, berbahaya, atau yang melanggar peraturan perundang-undangan yang berlaku.</li>
                    <li><span class="bullet" style="background:#fdecea;"><i class="fas fa-times" style="color:#dc3545;font-size:8px;"></i></span> Melakukan penipuan, manipulasi harga, pemalsuan ulasan, atau tindakan curang lainnya.</li>
                    <li><span class="bullet" style="background:#fdecea;"><i class="fas fa-times" style="color:#dc3545;font-size:8px;"></i></span> Menyalahgunakan sistem promosi, voucher, atau program loyalitas untuk keuntungan yang tidak sah.</li>
                    <li><span class="bullet" style="background:#fdecea;"><i class="fas fa-times" style="color:#dc3545;font-size:8px;"></i></span> Melakukan transaksi di luar platform untuk menghindari sistem keamanan dan perlindungan pembeli.</li>
                    <li><span class="bullet" style="background:#fdecea;"><i class="fas fa-times" style="color:#dc3545;font-size:8px;"></i></span> Menggunakan bot, scraper, atau alat otomatis lain untuk mengakses atau memanipulasi data platform.</li>
                </ul>
                <div class="highlight-box danger">
                    <strong><i class="fas fa-gavel"></i> Sanksi Pelanggaran</strong>
                    Pelanggaran terhadap ketentuan ini dapat mengakibatkan penangguhan sementara, pemblokiran permanen akun, pembatalan semua transaksi aktif, dan/atau pelaporan kepada pihak berwenang sesuai hukum yang berlaku.
                </div>
            </div>
        </div>

        <!-- ── SECTION 8: Privasi ── -->
        <div class="section-card" id="s8">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-shield-alt"></i></div>
                <div>
                    <div class="section-num">Pasal 8</div>
                    <h2 class="section-title">Privasi &amp; Keamanan Data</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Marketplace berkomitmen untuk melindungi privasi dan keamanan data pribadi pengguna sesuai dengan peraturan perlindungan data yang berlaku di Indonesia.</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Data pribadi yang dikumpulkan (nama, alamat, nomor telepon, email) digunakan <strong>semata-mata</strong> untuk keperluan transaksi, pengiriman, dan peningkatan layanan.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Marketplace <strong>tidak akan menjual</strong> data pribadi pengguna kepada pihak ketiga tanpa persetujuan pengguna.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Pengguna memiliki hak untuk mengakses, memperbarui, atau meminta penghapusan data pribadi mereka kapan saja.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Marketplace menerapkan enkripsi SSL dan sistem keamanan berlapis untuk melindungi data transaksi pengguna.</li>
                </ul>
                <div class="highlight-box info">
                    <strong><i class="fas fa-lock"></i> Komitmen Kami</strong>
                    Seluruh data pembayaran diproses melalui gateway pembayaran bersertifikat PCI-DSS. Kami tidak menyimpan informasi kartu kredit/debit Anda di server kami.
                </div>
            </div>
        </div>

        <!-- ── SECTION 9: Penyelesaian Sengketa ── -->
        <div class="section-card" id="s9">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-handshake"></i></div>
                <div>
                    <div class="section-num">Pasal 9</div>
                    <h2 class="section-title">Penyelesaian Sengketa</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Jika terjadi perselisihan antara pengguna dengan Marketplace atau antar pengguna, prosedur penyelesaian yang berlaku adalah:</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span><span><strong>Langkah 1 — Negosiasi:</strong> Para pihak dianjurkan menyelesaikan perselisihan secara musyawarah mufakat dalam waktu <strong>14 hari kalender</strong>.</span></li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span><span><strong>Langkah 2 — Mediasi Tim CS:</strong> Apabila negosiasi gagal, pengguna dapat mengajukan sengketa kepada tim Customer Service Marketplace yang akan bertindak sebagai mediator netral.</span></li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span><span><strong>Langkah 3 — Arbitrase:</strong> Jika mediasi tidak menghasilkan kesepakatan, sengketa akan diselesaikan melalui Badan Arbitrase Nasional Indonesia (BANI) sesuai peraturan yang berlaku.</span></li>
                </ul>
                <p>Seluruh ketentuan dalam dokumen ini tunduk pada <strong>hukum Republik Indonesia</strong>.</p>
            </div>
        </div>

        <!-- ── SECTION 10: Perubahan ── -->
        <div class="section-card" id="s10">
            <div class="section-header">
                <div class="section-icon-wrap"><i class="fas fa-edit"></i></div>
                <div>
                    <div class="section-num">Pasal 10</div>
                    <h2 class="section-title">Perubahan Ketentuan</h2>
                </div>
            </div>
            <div class="section-body">
                <p>Marketplace berhak mengubah, menambah, atau menghapus sebagian maupun seluruh isi Syarat &amp; Ketentuan ini kapan saja tanpa pemberitahuan terlebih dahulu.</p>
                <ul class="term-list">
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Perubahan ketentuan akan diumumkan melalui notifikasi di aplikasi, email, atau pembaruan halaman ini.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Tanggal "Diperbarui" di bagian atas halaman ini mencerminkan kapan perubahan terakhir dilakukan.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Penggunaan layanan Marketplace setelah perubahan dianggap sebagai persetujuan terhadap ketentuan yang baru.</li>
                    <li><span class="bullet"><i class="fas fa-check"></i></span> Kami menyarankan pengguna untuk memeriksa halaman ini secara berkala agar selalu mengetahui ketentuan terbaru.</li>
                </ul>
            </div>
        </div>

        <!-- FAQ -->
        <div class="section-card" style="border-left-color:#28a745;">
            <div class="section-header">
                <div class="section-icon-wrap" style="background:#e8f5e9;color:#28a745;"><i class="fas fa-question-circle"></i></div>
                <div>
                    <div class="section-num" style="color:#28a745;">FAQ</div>
                    <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
                </div>
            </div>
            <div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Apakah saya bisa mendapatkan uang kembali (refund)?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer" style="padding-top:12px;">
                        Marketplace <strong>tidak menyediakan layanan refund</strong>. Sebagai gantinya, kami menyediakan program Tukar Barang untuk produk yang memenuhi syarat (rusak, cacat produksi, tidak sesuai pesanan). Pengajuan dilakukan melalui menu Pengembalian Barang dalam aplikasi.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Berapa lama batas waktu pengajuan tukar barang?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer" style="padding-top:12px;">
                        Pengajuan tukar barang harus dilakukan maksimal <strong>3×24 jam</strong> setelah barang diterima. Lewat dari batas waktu tersebut, pengajuan tidak dapat diproses.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Produk apa saja yang tidak bisa ditukar?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer" style="padding-top:12px;">
                        Produk yang tidak dapat ditukar antara lain: produk digital (voucher, lisensi software), produk habis pakai yang sudah dibuka (makanan, suplemen, kosmetik), produk custom/made-to-order, serta produk yang sudah dimodifikasi atau tidak dalam kondisi aslinya.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Siapa yang menanggung biaya kirim saat tukar barang?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer" style="padding-top:12px;">
                        Biaya pengiriman barang lama ke gudang kami ditanggung oleh <strong>pembeli</strong>. Sedangkan biaya pengiriman barang pengganti ke alamat pembeli ditanggung oleh <strong>Marketplace</strong>.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Bagaimana cara menghubungi tim Customer Service?
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-answer" style="padding-top:12px;">
                        Anda dapat menghubungi tim CS kami melalui: <strong>Live Chat</strong> di aplikasi (Senin–Sabtu, 08.00–17.00 WIB), <strong>WhatsApp</strong> di 0821-1252-9122, atau <strong>Telepon</strong> di (021) 2929-2828.
                    </div>
                </div>
            </div>
        </div>

        <!-- Effective Date -->
        <div class="effective-card">
            <h6>Berlaku Sejak</h6>
            <div class="date-big">1 Januari 2026</div>
            <p>Terakhir diperbarui: 10 Mei 2026 &bull; Versi 2.1</p>
        </div>

        <!-- Contact Card -->
        <div class="contact-card">
            <h6><i class="fas fa-headset mr-2" style="color:var(--blue);"></i>Hubungi Kami</h6>
            <div class="contact-row">
                <div class="c-icon phone"><i class="fas fa-phone-alt"></i></div>
                <div>
                    <div>(021) 2929-2828</div>
                    <small>Senin – Sabtu, 08.00 – 17.00 WIB</small>
                </div>
            </div>
            <div class="contact-row">
                <div class="c-icon wa"><i class="fab fa-whatsapp"></i></div>
                <div>
                    <div>0821-1252-9122</div>
                    <small>WhatsApp Chat</small>
                </div>
            </div>
            <div class="contact-row">
                <div class="c-icon email"><i class="fas fa-envelope"></i></div>
                <div>
                    <div>cs@marketplace.id</div>
                    <small>Balasan dalam 1×24 jam kerja</small>
                </div>
            </div>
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
    const sections = document.querySelectorAll('[id^="s"]');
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
document.querySelectorAll('a[href^="#s"]').forEach(a => {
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

// ── FAQ Toggle ──
function toggleFaq(el) {
    const answer = el.nextElementSibling;
    const isOpen = el.classList.contains('open');
    // Close all
    document.querySelectorAll('.faq-question').forEach(q => {
        q.classList.remove('open');
        q.nextElementSibling.style.display = 'none';
    });
    // Open clicked
    if (!isOpen) {
        el.classList.add('open');
        answer.style.display = 'block';
    }
}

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
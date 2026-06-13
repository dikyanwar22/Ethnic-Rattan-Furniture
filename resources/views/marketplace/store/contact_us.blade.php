<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        a { text-decoration: none !important; color: inherit; }

        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        /* ══════════════════════════════════════
           MOBILE — Top Navbar
        ══════════════════════════════════════ */
        .top-navbar-mobile {
            background: #007bff;
            padding: 0 16px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .top-navbar-mobile .back-btn { color: white; font-size: 18px; width: 36px; }
        .top-navbar-mobile .nav-title { color: white; font-weight: 700; font-size: 16px; }

        /* ══════════════════════════════════════
           HERO
        ══════════════════════════════════════ */
        .hero-section {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            padding: 40px 20px 32px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -40px;
            width: 260px; height: 260px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .hero-logo {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            border: 2px solid rgba(255,255,255,0.3);
        }
        .hero-logo i { font-size: 32px; color: white; }
        .hero-title { font-size: 26px; font-weight: 700; margin-bottom: 8px; }
        .hero-tagline { font-size: 14px; opacity: 0.9; margin: 0 0 16px; }
        .badge-live {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px; padding: 6px 14px;
            font-size: 12px; font-weight: 600; color: white;
        }
        .badge-live .dot {
            width: 8px; height: 8px;
            background: #4ade80; border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

        /* ══════════════════════════════════════
           CONTENT CARDS
        ══════════════════════════════════════ */
        .content-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .content-title {
            font-size: 14px;
            font-weight: 700;
            color: #222;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid #007bff;
            padding-left: 12px;
        }
        .content-title i { font-size: 15px; color: #007bff; }

        /* ══════════════════════════════════════
           CTA BAR
        ══════════════════════════════════════ */
        .cta-bar {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border-radius: 14px;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            color: white;
        }
        .cta-bar h2 { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
        .cta-bar p { font-size: 13px; opacity: 0.85; margin: 0; }
        .cta-bar .btn-wa {
            background: #25d366;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            display: flex; align-items: center; gap: 8px;
            flex-shrink: 0;
        }
        .cta-bar .btn-wa:hover { background: #1ebe5d; color: white; }

        /* ══════════════════════════════════════
           CONTACT ITEMS
        ══════════════════════════════════════ */
        .contact-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            background: #f8f9fa;
            border-radius: 11px;
            margin-bottom: 10px;
            color: #333;
            transition: all 0.2s;
            cursor: pointer;
        }
        .contact-item:last-of-type { margin-bottom: 0; }
        .contact-item:hover { background: #e8f0fe; transform: translateX(4px); }
        .contact-icon {
            width: 46px; height: 46px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .ci-phone    { background: #d1ecf1; color: #17a2b8; }
        .ci-whatsapp { background: #d4edda; color: #25d366; }
        .ci-email    { background: #fde8e8; color: #dc3545; }
        .ci-email2   { background: #e9d8fd; color: #7c3aed; }
        .ci-location { background: #fff3cd; color: #e0a800; }
        .contact-label { font-size: 11px; color: #999; margin-bottom: 2px; font-weight: 500; letter-spacing: 0.3px; }
        .contact-value { font-size: 13.5px; font-weight: 600; color: #222; margin: 0; }
        .contact-chevron { margin-left: auto; color: #ccc; font-size: 13px; }

        /* ══════════════════════════════════════
           SOCIAL BUTTONS
        ══════════════════════════════════════ */
        .social-links { display: flex; justify-content: center; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
        .social-btn {
            width: 46px; height: 46px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .social-btn:hover { transform: translateY(-4px); box-shadow: 0 6px 16px rgba(0,0,0,0.18); }
        .sb-facebook  { background: #1877f2; color: white; }
        .sb-instagram { background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color: white; }
        .sb-twitter   { background: #000; color: white; }
        .sb-youtube   { background: #ff0000; color: white; }
        .sb-tiktok    { background: #010101; color: white; font-size: 13px; font-weight: 700; }

        /* ══════════════════════════════════════
           JAM OPERASIONAL
        ══════════════════════════════════════ */
        .op-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .op-row:last-child { border-bottom: none; }
        .op-day { font-size: 13px; font-weight: 600; color: #333; }
        .op-time { font-size: 13px; color: #666; }
        .badge-open   { background: #d4edda; color: #155724; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-closed { background: #f8d7da; color: #721c24; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .info-note {
            background: #e8f4fd;
            border-radius: 9px;
            padding: 10px 12px;
            font-size: 12.5px;
            color: #2563a8;
            margin-top: 14px;
            line-height: 1.5;
        }

        /* ══════════════════════════════════════
           MAP BOX
        ══════════════════════════════════════ */
        .map-placeholder {
            background: linear-gradient(135deg, #e8f0fe, #f0f4ff);
            border-radius: 12px;
            height: 160px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 1px dashed #c5d4f0;
            margin-top: 14px;
        }
        .map-placeholder .map-icon-box {
            width: 52px; height: 52px;
            background: #007bff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 20px;
        }
        .map-placeholder p { font-size: 12.5px; color: #5a7ab5; text-align: center; line-height: 1.5; margin: 0; }
        .map-placeholder a { color: #007bff; font-weight: 600; }

        /* ══════════════════════════════════════
           FORM
        ══════════════════════════════════════ */
        .form-label-custom {
            font-size: 11.5px;
            font-weight: 700;
            color: #888;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
        }
        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            font-size: 13.5px;
            color: #333;
            font-family: 'Segoe UI', sans-serif;
            background: #fff;
            transition: border 0.2s;
            outline: none;
        }
        .form-control-custom:focus { border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1); }
        textarea.form-control-custom { height: 100px; resize: vertical; }
        .btn-send {
            width: 100%;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Segoe UI', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 4px;
        }
        .btn-send:hover { background: #0056b3; transform: translateY(-1px); }
        .btn-send.sent { background: #28a745; }

        /* ══════════════════════════════════════
           FAQ
        ══════════════════════════════════════ */
        .faq-item {
            padding: 14px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .faq-item:last-child { border-bottom: none; padding-bottom: 0; }
        .faq-q {
            font-size: 13.5px;
            font-weight: 600;
            color: #222;
            margin-bottom: 6px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .faq-badge {
            width: 20px; height: 20px;
            background: #e7f3ff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 9px;
            font-weight: 700;
            color: #007bff;
            margin-top: 1px;
        }
        .faq-a { font-size: 13px; color: #777; line-height: 1.6; padding-left: 28px; margin: 0; }

        /* ══════════════════════════════════════
           QUICK ACTION CARDS
        ══════════════════════════════════════ */
        .quick-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .quick-icon {
            width: 56px; height: 56px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 12px;
        }
        .quick-card h3 { font-size: 14px; font-weight: 700; color: #222; margin-bottom: 6px; }
        .quick-card p { font-size: 12.5px; color: #888; line-height: 1.5; margin-bottom: 14px; flex: 1; }
        .quick-btn {
            width: 100%;
            border: none;
            border-radius: 9px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Segoe UI', sans-serif;
            transition: all 0.2s;
        }
        .quick-btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-blue   { background: #007bff; color: #fff; }
        .btn-green  { background: #28a745; color: #fff; }
        .btn-yellow { background: #ffc107; color: #856404; }

        /* ══════════════════════════════════════
           MOBILE — Bottom Navbar
        ══════════════════════════════════════ */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0; z-index: 1000;
        }
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%);
            width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32;
            display: flex; justify-content: center; align-items: center;
            color: white; font-size: 18px;
        }
        .report-button::before {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 70px; height: 70px; background-color: white;
            border-radius: 50%; transform: translate(-50%,-50%); z-index: -2;
        }
        .report-button::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 58px; height: 58px; background-color: #32CD32;
            border-radius: 50%; transform: translate(-50%,-50%); z-index: -1;
        }
        .page-bottom-spacer { height: 70px; }

        /* ══════════════════════════════════════
           DESKTOP
        ══════════════════════════════════════ */
        @media (min-width: 992px) {
            .top-navbar-mobile { display: none !important; }
            .navbar-custom { display: none !important; }
            .page-bottom-spacer { display: none; }

            .hero-section {
                border-radius: 16px;
                padding: 56px 40px 48px;
            }
            .hero-title  { font-size: 32px; }
            .hero-tagline { font-size: 16px; }

            .desktop-wrapper {
                max-width: 960px;
                margin: 0 auto;
                padding: 32px 24px 48px;
                display: flex;
                flex-direction: column;
                gap: 18px;
            }
            .desktop-two-col {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 18px;
            }
            .desktop-three-col {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 18px;
            }
            .content-card { padding: 28px 30px; }
            .content-title { font-size: 15px; }
        }

        @media (max-width: 991.98px) {
            html, body { overflow-x: hidden !important; max-width: 100%; }
            .hero-section { margin-bottom: 14px; border-radius: 0; }
            .mobile-wrapper { padding: 0 12px; }
            .mobile-wrapper > * { margin-bottom: 14px; }
            .cta-bar { flex-direction: column; text-align: center; }
            .cta-bar .btn-wa { width: 100%; justify-content: center; }
        }

        /* Dropdown */
        .nd-dropdown { position: relative; }
        .nd-dropdown-toggle { cursor: pointer; user-select: none; }
        .nd-dropdown-toggle .nd-caret { font-size: 10px; margin-left: 3px; opacity:.7; transition: transform .2s; }
        .nd-dropdown.open .nd-caret { transform: rotate(180deg); }
        .nd-dropdown-menu {
            display: none; position: absolute; top: calc(100% + 8px); left: 0;
            background: #fff; border-radius: 10px; box-shadow: 0 8px 28px rgba(0,0,0,0.14);
            min-width: 220px; z-index: 500; padding: 6px 0;
        }
        .nd-dropdown.open .nd-dropdown-menu { display: block; }
        .nd-dropdown-menu .dd-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px; font-size: 13px; color: #333;
            transition: background .12s, color .12s; cursor: pointer;
        }
        .nd-dropdown-menu .dd-item:hover { background: #f0f5ff; color: #007bff; }
    
        .alert-success-box {
            background: #d4edda;
            color: #155724;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .is-invalid-custom {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220,53,69,0.1) !important;
        }
        .error-msg {
            font-size: 12px;
            color: #dc3545;
            margin-top: 4px;
            padding-left: 4px;
        }
    </style>
</head>
<body>

    {{-- ── MOBILE: Top Navbar ── --}}
    <div class="top-navbar-mobile d-lg-none">
        <a href="#" onclick="window.history.back()" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <span class="nav-title">Hubungi Kami</span>
        <span style="width:24px;"></span>
    </div>

    {{-- ── DESKTOP: Navbar ── --}}
    @include('marketplace.navbar')


    {{-- ══════════════════════════════════════
         MOBILE LAYOUT
    ══════════════════════════════════════ --}}
    <div class="d-lg-none">

        {{-- Hero --}}
        <div class="hero-section">
            <div class="hero-logo"><i class="fas fa-headset"></i></div>
            <h1 class="hero-title">Hubungi Kami</h1>
            <p class="hero-tagline">Tim kami siap membantu Anda kapan saja</p>
            <div class="badge-live">
                <span class="dot"></span> Customer Support Aktif Sekarang
            </div>
        </div>

        <div class="mobile-wrapper">

            {{-- CTA WhatsApp --}}
            <div class="cta-bar">
                <div>
                    <h2>Butuh bantuan segera?</h2>
                    <p>Chat langsung dengan tim support kami</p>
                </div>
                <a href="https://wa.me/{{ '62' . ltrim(mystore()->hp_toko, '0') }}?text=Hay%20kak%20saya%20mau%20order%20sesuatu" class="btn-wa">
                    <i class="fab fa-whatsapp fa-lg"></i> Chat WhatsApp
                </a>
            </div>

            {{-- Informasi Kontak --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-address-book"></i> Informasi Kontak</h3>

                <a href="tel:02129292828" class="contact-item">
                    <div class="contact-icon ci-phone"><i class="fas fa-phone"></i></div>
                    <div style="flex:1">
                        <div class="contact-label">Telepon</div>
                        <p class="contact-value">{{ mystore()->telp_toko }}</p>
                    </div>
                    <i class="fas fa-chevron-right contact-chevron"></i>
                </a>

                <a href="https://wa.me/{{ '62' . ltrim(mystore()->hp_toko, '0') }}?text=Hay%20kak%20saya%20mau%20order%20sesuatu" class="contact-item">
                    <div class="contact-icon ci-whatsapp"><i class="fab fa-whatsapp"></i></div>
                    <div style="flex:1">
                        <div class="contact-label">WhatsApp</div>
                        <p class="contact-value">{{ mystore()->hp_toko }}</p>
                    </div>
                    <i class="fas fa-chevron-right contact-chevron"></i>
                </a>

                <a href="mailto:{{ mystore()->email }}" class="contact-item">
                    <div class="contact-icon ci-email"><i class="fas fa-envelope"></i></div>
                    <div style="flex:1">
                        <div class="contact-label">Email Support</div>
                        <p class="contact-value">{{ mystore()->email }}</p>
                    </div>
                    <i class="fas fa-chevron-right contact-chevron"></i>
                </a>

                <div class="contact-item" style="cursor:default;">
                    <div class="contact-icon ci-location"><i class="fas fa-map-marker-alt"></i></div>
                    <div style="flex:1">
                        <div class="contact-label">Alamat Kantor</div>
                        <p class="contact-value" style="font-size:13px;">{{ mystore()->alamat }}</p>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#" class="social-btn sb-facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn sb-instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn sb-twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="social-btn sb-youtube"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-btn sb-tiktok">TK</a>
                </div>
            </div>

            {{-- Jam Operasional --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-clock"></i> Jam Operasional</h3>
                <div class="op-row">
                    <span class="op-day">Senin – Jumat</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="op-time">08.00 – 21.00</span>
                        <span class="badge-open">Buka</span>
                    </div>
                </div>
                <div class="op-row">
                    <span class="op-day">Sabtu</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="op-time">09.00 – 18.00</span>
                        <span class="badge-open">Buka</span>
                    </div>
                </div>
                <div class="op-row">
                    <span class="op-day">Minggu</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="op-time">10.00 – 15.00</span>
                        <span class="badge-open">Buka</span>
                    </div>
                </div>
                <div class="op-row">
                    <span class="op-day">Hari Libur Nasional</span>
                    <span class="badge-closed">Tutup</span>
                </div>
                <div class="info-note">
                    <i class="fas fa-info-circle me-1"></i>
                    Chat & email tetap diproses 24/7 oleh sistem otomatis kami
                </div>
            </div>

            {{-- Lokasi --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-map-marked-alt"></i> Lokasi Kami</h3>
                <p style="font-size:13px; color:#777; line-height:1.6;">
                    {{ mystore()->alamat }}
                </p>
                <div class="map-placeholder">
                    <div class="map-icon-box"><i class="fas fa-map-marker-alt"></i></div>
                    <p>Klik untuk membuka di Google Maps<br>
                        <a href="https://maps.google.com" target="_blank">Lihat Peta &rarr;</a>
                    </p>
                </div>
            </div>

            {{-- Form Pesan --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-paper-plane"></i> Kirim Pesan</h3>

                <form id="formMobile">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-custom">Nama Lengkap</label>
                        <input type="text" name="nama" id="m_nama" class="form-control-custom" placeholder="Masukkan nama Anda">
                        <div class="error-msg" id="err_m_nama"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Email / Nomor HP</label>
                        <input type="text" name="kontak" id="m_kontak" class="form-control-custom" placeholder="email@contoh.com atau 08xx">
                        <div class="error-msg" id="err_m_kontak"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Topik Pertanyaan</label>
                        <select name="topik" id="m_topik" class="form-control-custom">
                            <option value="">-- Pilih Topik --</option>
                            <option>Pesanan &amp; Pengiriman</option>
                            <option>Pembayaran &amp; Tagihan</option>
                            <option>Pengembalian Barang</option>
                            <option>Akun &amp; Keamanan</option>
                            <option>Kemitraan Seller</option>
                            <option>Lainnya</option>
                        </select>
                        <div class="error-msg" id="err_m_topik"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Pesan</label>
                        <textarea name="pesan" id="m_pesan" class="form-control-custom" placeholder="Ceritakan masalah atau pertanyaan Anda..."></textarea>
                        <div class="error-msg" id="err_m_pesan"></div>
                    </div>
                    <button type="button" class="btn-send" onclick="submitForm('formMobile')">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- FAQ --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h3>
                <div class="faq-item">
                    <div class="faq-q"><div class="faq-badge">Q</div>Berapa lama waktu respon support?</div>
                    <p class="faq-a">Kami merespon dalam <strong>1–3 jam</strong> di jam operasional, dan maksimal 24 jam untuk email.</p>
                </div>
                <div class="faq-item">
                    <div class="faq-q"><div class="faq-badge">Q</div>Bagaimana cara komplain pesanan saya?</div>
                    <p class="faq-a">Hubungi via WhatsApp atau email dengan menyertakan nomor pesanan Anda.</p>
                </div>
                <div class="faq-item">
                    <div class="faq-q"><div class="faq-badge">Q</div>Apakah ada layanan refund?</div>
                    <p class="faq-a">Ya! Kami memberikan <strong>garansi uang kembali 100%</strong> jika produk tidak sesuai deskripsi.</p>
                </div>
                <div class="faq-item">
                    <div class="faq-q"><div class="faq-badge">Q</div>Cara daftar menjadi seller?</div>
                    <p class="faq-a">Kirim email ke business@marketplace.com atau isi formulir pendaftaran seller di aplikasi kami.</p>
                </div>
                <div class="faq-item">
                    <div class="faq-q"><div class="faq-badge">Q</div>Metode pembayaran apa saja?</div>
                    <p class="faq-a">Transfer bank, kartu kredit/debit, e-wallet (GoPay, OVO, DANA), dan COD untuk area tertentu.</p>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="row g-3">
                <div class="col-4">
                    <div class="quick-card">
                        <div class="quick-icon" style="background:#e7f3ff;"><i class="fas fa-mobile-alt" style="color:#007bff;font-size:22px;"></i></div>
                        <h3>Aplikasi</h3>
                        <p>App Store &amp; Google Play</p>
                        <button class="quick-btn btn-blue">Download</button>
                    </div>
                </div>
                <div class="col-4">
                    <div class="quick-card">
                        <div class="quick-icon" style="background:#d4edda;"><i class="fas fa-life-ring" style="color:#28a745;font-size:22px;"></i></div>
                        <h3>Bantuan</h3>
                        <p>Artikel &amp; panduan lengkap</p>
                        <button class="quick-btn btn-green">Buka</button>
                    </div>
                </div>
                <div class="col-4">
                    <div class="quick-card">
                        <div class="quick-icon" style="background:#fff3cd;"><i class="fas fa-star" style="color:#ffc107;font-size:22px;"></i></div>
                        <h3>Ulasan</h3>
                        <p>Beri penilaian kami</p>
                        <button class="quick-btn btn-yellow">Nilai</button>
                    </div>
                </div>
            </div>

        </div>{{-- /mobile-wrapper --}}

        <div class="page-bottom-spacer"></div>
    </div>{{-- /d-lg-none --}}


    {{-- ══════════════════════════════════════
         DESKTOP LAYOUT
    ══════════════════════════════════════ --}}
    <div class="d-none d-lg-block">
        <div class="desktop-wrapper">

            {{-- Hero --}}
            <div class="hero-section">
                <div class="hero-logo"><i class="fas fa-headset"></i></div>
                <h1 class="hero-title">Hubungi Kami</h1>
                <p class="hero-tagline">Tim kami siap membantu Anda kapan saja — respon cepat, solusi tepat</p>
                <div class="badge-live mt-2">
                    <span class="dot"></span> Customer Support Aktif Sekarang
                </div>
            </div>

            {{-- CTA Bar --}}
            <div class="cta-bar">
                <div>
                    <h2>Butuh bantuan segera?</h2>
                    <p>Chat langsung dengan tim support kami via WhatsApp — respon dalam hitungan menit</p>
                </div>
                <a href="https://wa.me/{{ '62' . ltrim(mystore()->hp_toko, '0') }}?text=Hay%20kak%20saya%20mau%20order%20sesuatu" class="btn-wa">
                    <i class="fab fa-whatsapp fa-lg"></i> Chat WhatsApp Sekarang
                </a>
            </div>

            {{-- Kontak + Operasional --}}
            <div class="desktop-two-col">

                {{-- Informasi Kontak --}}
                <div class="content-card">
                    <h3 class="content-title"><i class="fas fa-address-book"></i> Informasi Kontak</h3>

                    <a href="tel:02129292828" class="contact-item">
                        <div class="contact-icon ci-phone"><i class="fas fa-phone"></i></div>
                        <div style="flex:1">
                            <div class="contact-label">Telepon</div>
                            <p class="contact-value">{{ mystore()->telp_toko }}</p>
                        </div>
                        <i class="fas fa-chevron-right contact-chevron"></i>
                    </a>

                    <a href="https://wa.me/{{ '62' . ltrim(mystore()->hp_toko, '0') }}?text=Hay%20kak%20saya%20mau%20order%20sesuatu" class="contact-item">
                        <div class="contact-icon ci-whatsapp"><i class="fab fa-whatsapp"></i></div>
                        <div style="flex:1">
                            <div class="contact-label">WhatsApp</div>
                            <p class="contact-value">{{ mystore()->hp_toko }}</p>
                        </div>
                        <i class="fas fa-chevron-right contact-chevron"></i>
                    </a>

                    <a href="mailto:{{ mystore()->email }}" class="contact-item">
                        <div class="contact-icon ci-email"><i class="fas fa-envelope"></i></div>
                        <div style="flex:1">
                            <div class="contact-label">Email Support</div>
                            <p class="contact-value">{{ mystore()->email }}</p>
                        </div>
                        <i class="fas fa-chevron-right contact-chevron"></i>
                    </a>

                    <div class="contact-item" style="cursor:default;">
                        <div class="contact-icon ci-location"><i class="fas fa-map-marker-alt"></i></div>
                        <div style="flex:1">
                            <div class="contact-label">Alamat Kantor</div>
                            <p class="contact-value" style="font-size:13px;">{{ mystore()->alamat }}</p>
                        </div>
                    </div>

                    <div class="social-links">
                        <a href="#" class="social-btn sb-facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn sb-instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn sb-twitter"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" class="social-btn sb-youtube"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-btn sb-tiktok">TK</a>
                    </div>
                </div>

                {{-- Jam Operasional + Lokasi --}}
                <div style="display:flex;flex-direction:column;gap:18px;">
                    <div class="content-card">
                        <h3 class="content-title"><i class="fas fa-clock"></i> Jam Operasional</h3>
                        <div class="op-row">
                            <span class="op-day">Senin – Jumat</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="op-time">08.00 – 21.00</span>
                                <span class="badge-open">Buka</span>
                            </div>
                        </div>
                        <div class="op-row">
                            <span class="op-day">Sabtu</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="op-time">09.00 – 18.00</span>
                                <span class="badge-open">Buka</span>
                            </div>
                        </div>
                        <div class="op-row">
                            <span class="op-day">Minggu</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="op-time">10.00 – 15.00</span>
                                <span class="badge-open">Buka</span>
                            </div>
                        </div>
                        <div class="op-row">
                            <span class="op-day">Hari Libur Nasional</span>
                            <span class="badge-closed">Tutup</span>
                        </div>
                        <div class="info-note">
                            <i class="fas fa-info-circle me-1"></i>
                            Chat &amp; email tetap diproses 24/7 oleh sistem otomatis kami
                        </div>
                    </div>

                    <div class="content-card">
                        <h3 class="content-title"><i class="fas fa-map-marked-alt"></i> Lokasi Kami</h3>
                        <p style="font-size:13px;color:#777;line-height:1.6;">
                        {{ mystore()->alamat }}
                        </p>
                        <div class="map-placeholder">
                            <div class="map-icon-box"><i class="fas fa-map-marker-alt"></i></div>
                            <p>Klik untuk membuka di Google Maps<br>
                                <a href="https://maps.google.com" target="_blank">Lihat Peta &rarr;</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form + FAQ --}}
            <div class="desktop-two-col">

                {{-- Form Pesan Desktop --}}
                <div class="content-card">
                    <h3 class="content-title"><i class="fas fa-paper-plane"></i> Kirim Pesan</h3>

                    <form id="formDesktop">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label-custom">Nama Lengkap</label>
                            <input type="text" name="nama" id="d_nama" class="form-control-custom" placeholder="Masukkan nama Anda">
                            <div class="error-msg" id="err_d_nama"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Email / Nomor HP</label>
                            <input type="text" name="kontak" id="d_kontak" class="form-control-custom" placeholder="email@contoh.com atau 08xx">
                            <div class="error-msg" id="err_d_kontak"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Topik Pertanyaan</label>
                            <select name="topik" id="d_topik" class="form-control-custom">
                                <option value="">-- Pilih Topik --</option>
                                <option>Pesanan &amp; Pengiriman</option>
                                <option>Pembayaran &amp; Tagihan</option>
                                <option>Pengembalian Barang</option>
                                <option>Akun &amp; Keamanan</option>
                                <option>Kemitraan Seller</option>
                                <option>Lainnya</option>
                            </select>
                            <div class="error-msg" id="err_d_topik"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Pesan</label>
                            <textarea name="pesan" id="d_pesan" class="form-control-custom" placeholder="Ceritakan masalah atau pertanyaan Anda..."></textarea>
                            <div class="error-msg" id="err_d_pesan"></div>
                        </div>
                        <button type="button" class="btn-send" onclick="submitForm('formDesktop')">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                        </button>
                    </form>
                </div>

                {{-- FAQ --}}
                <div class="content-card">
                    <h3 class="content-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h3>
                    <div class="faq-item">
                        <div class="faq-q"><div class="faq-badge">Q</div>Berapa lama waktu respon support?</div>
                        <p class="faq-a">Kami merespon dalam <strong>1–3 jam</strong> di jam operasional, dan maksimal 24 jam untuk email.</p>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q"><div class="faq-badge">Q</div>Bagaimana cara komplain pesanan saya?</div>
                        <p class="faq-a">Hubungi via WhatsApp atau email dengan menyertakan nomor pesanan Anda.</p>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q"><div class="faq-badge">Q</div>Apakah ada layanan refund?</div>
                        <p class="faq-a">Ya! Kami memberikan <strong>garansi uang kembali 100%</strong> jika produk tidak sesuai deskripsi.</p>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q"><div class="faq-badge">Q</div>Cara daftar menjadi seller?</div>
                        <p class="faq-a">Kirim email ke business@marketplace.com atau isi formulir pendaftaran seller di aplikasi kami.</p>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q"><div class="faq-badge">Q</div>Metode pembayaran apa saja yang tersedia?</div>
                        <p class="faq-a">Transfer bank, kartu kredit/debit, e-wallet (GoPay, OVO, DANA), dan COD untuk area tertentu.</p>
                    </div>
                </div>
            </div>

            {{-- Quick Action Cards --}}
            <div class="desktop-three-col">
                <div class="quick-card">
                    <div class="quick-icon" style="background:#e7f3ff;"><i class="fas fa-mobile-alt" style="color:#007bff;font-size:22px;"></i></div>
                    <h3>Unduh Aplikasi</h3>
                    <p>Tersedia di App Store &amp; Google Play untuk pengalaman belanja terbaik</p>
                    <button class="quick-btn btn-blue">Download Sekarang</button>
                </div>
                <div class="quick-card">
                    <div class="quick-icon" style="background:#d4edda;"><i class="fas fa-life-ring" style="color:#28a745;font-size:22px;"></i></div>
                    <h3>Pusat Bantuan</h3>
                    <p>Temukan jawaban cepat di artikel &amp; panduan lengkap kami</p>
                    <button class="quick-btn btn-green">Buka Bantuan</button>
                </div>
                <div class="quick-card">
                    <div class="quick-icon" style="background:#fff3cd;"><i class="fas fa-star" style="color:#ffc107;font-size:22px;"></i></div>
                    <h3>Beri Ulasan</h3>
                    <p>Bantu kami berkembang lebih baik dengan ulasan &amp; penilaian Anda</p>
                    <button class="quick-btn btn-yellow">Tulis Ulasan</button>
                </div>
            </div>

        </div>{{-- /desktop-wrapper --}}
    </div>{{-- /d-none d-lg-block --}}

    @include('marketplace.footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function submitForm(formId) {
        var form   = document.getElementById(formId);
        var prefix = formId === 'formMobile' ? 'm' : 'd';

        // Reset error
        form.querySelectorAll('.error-msg').forEach(el => el.innerText = '');
        form.querySelectorAll('.form-control-custom').forEach(el => el.classList.remove('is-invalid-custom'));

        var formData = new FormData(form);

        fetch('{{ url("send_message") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Kosongkan form
                form.querySelectorAll('input, textarea').forEach(el => el.value = '');
                form.querySelectorAll('select').forEach(el => el.selectedIndex = 0);

                // SweetAlert sukses
                Swal.fire({
                    icon: 'success',
                    title: 'Terkirim!',
                    text: data.message,
                    confirmButtonColor: '#007bff',
                    confirmButtonText: 'Oke'
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan, coba lagi.', confirmButtonColor: '#dc3545' });
            }
        })
        .catch(err => {
            // Tangkap error validasi Laravel (422)
            if (err && err.status === 422) {
                err.json().then(data => {
                    Object.keys(data.errors).forEach(field => {
                        var errEl = document.getElementById('err_' + prefix + '_' + field);
                        var inputEl = document.getElementById(prefix + '_' + field);
                        if (errEl) errEl.innerText = data.errors[field][0];
                        if (inputEl) inputEl.classList.add('is-invalid-custom');
                    });
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Koneksi bermasalah.', confirmButtonColor: '#dc3545' });
            }
        });
    }

    // Fetch error 422 perlu ditangkap manual
    var _origFetch = window.fetch;
    window.fetch = function() {
        return _origFetch.apply(this, arguments).then(function(res) {
            if (!res.ok && res.status === 422) {
                return res.json().then(function(data) {
                    var err = new Error('Validation error');
                    err.status = 422;
                    err.json = () => Promise.resolve(data);
                    throw err;
                });
            }
            return res;
        });
    };

    // Dropdown toggle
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
</script>
</body>
</html>
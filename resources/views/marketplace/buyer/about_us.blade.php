<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Marketplace</title>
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
        .top-navbar-mobile .back-btn {
            color: white;
            font-size: 18px;
            width: 36px;
        }
        .top-navbar-mobile .nav-title {
            color: white;
            font-weight: 700;
            font-size: 16px;
        }

        /* ══════════════════════════════════════
           SHARED — Hero Section
        ══════════════════════════════════════ */
        .hero-section {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            padding: 36px 20px 28px;
            text-align: center;
            color: white;
        }
        .hero-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .hero-logo i { font-size: 36px; color: #007bff; }
        .hero-title { font-size: 26px; font-weight: 700; margin-bottom: 8px; }
        .hero-tagline { font-size: 14px; opacity: 0.9; margin: 0; }

        /* ══════════════════════════════════════
           SHARED — Content Cards
        ══════════════════════════════════════ */
        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .content-title {
            font-size: 15px;
            font-weight: 700;
            color: #222;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid #007bff;
            padding-left: 10px;
        }
        .content-title i { font-size: 16px; color: #007bff; }
        .content-text {
            font-size: 14px;
            color: #666;
            line-height: 1.75;
            margin-bottom: 0;
            text-align: justify;
        }

        /* ══════════════════════════════════════
           SHARED — Stats Grid
        ══════════════════════════════════════ */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 18px 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 20px;
        }
        .stat-icon.blue   { background: #e7f3ff; color: #007bff; }
        .stat-icon.green  { background: #d4edda; color: #28a745; }
        .stat-icon.orange { background: #fff3cd; color: #ffc107; }
        .stat-icon.red    { background: #f8d7da; color: #dc3545; }
        .stat-number { font-size: 22px; font-weight: 700; color: #222; margin-bottom: 4px; }
        .stat-label  { font-size: 12px; color: #888; margin: 0; }

        /* ══════════════════════════════════════
           SHARED — Feature List
        ══════════════════════════════════════ */
        .feature-list { list-style: none; padding: 0; margin: 0; }
        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f0f0f0;
        }
        .feature-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }
        .feature-icon.blue   { background: #e7f3ff; color: #007bff; }
        .feature-icon.green  { background: #d4edda; color: #28a745; }
        .feature-icon.purple { background: #e2d9f3; color: #6f42c1; }
        .feature-icon.orange { background: #fff3cd; color: #fd7e14; }
        .feature-title { font-size: 14px; font-weight: 700; color: #222; margin-bottom: 4px; }
        .feature-desc  { font-size: 13px; color: #666; margin: 0; line-height: 1.5; }

        /* ══════════════════════════════════════
           SHARED — Timeline
        ══════════════════════════════════════ */
        .timeline { position: relative; padding-left: 28px; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 7px; top: 8px; bottom: 8px;
            width: 2px;
            background: #e0e0e0;
        }
        .timeline-item { position: relative; margin-bottom: 20px; }
        .timeline-item:last-child { margin-bottom: 0; }
        .timeline-dot {
            position: absolute;
            left: -24px; top: 4px;
            width: 16px; height: 16px;
            border-radius: 50%;
            background: #007bff;
            border: 3px solid #f4f6f9;
            box-shadow: 0 0 0 2px #007bff;
        }
        .timeline-year { font-size: 15px; font-weight: 700; color: #007bff; margin-bottom: 4px; }
        .timeline-text { font-size: 13px; color: #666; line-height: 1.5; margin: 0; }

        /* ══════════════════════════════════════
           SHARED — Contact Items
        ══════════════════════════════════════ */
        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
            color: #333;
            transition: all 0.2s;
        }
        .contact-item:last-of-type { margin-bottom: 0; }
        .contact-item:hover { background: #e9ecef; transform: translateX(4px); }
        .contact-icon {
            width: 44px; height: 44px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .contact-icon.phone    { background: #d1ecf1; color: #17a2b8; }
        .contact-icon.whatsapp { background: #d4edda; color: #25d366; }
        .contact-icon.email    { background: #f8d7da; color: #dc3545; }
        .contact-icon.location { background: #fff3cd; color: #ffc107; }
        .contact-label { font-size: 11px; color: #888; margin-bottom: 2px; }
        .contact-value { font-size: 14px; font-weight: 600; color: #222; margin: 0; }

        /* ══════════════════════════════════════
           SHARED — Social Buttons
        ══════════════════════════════════════ */
        .social-links { display: flex; justify-content: center; gap: 12px; margin-top: 16px; }
        .social-btn {
            width: 46px; height: 46px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .social-btn:hover { transform: translateY(-3px); box-shadow: 0 4px 14px rgba(0,0,0,0.2); }
        .social-btn.facebook  { background: #1877f2; color: white; }
        .social-btn.instagram { background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color: white; }
        .social-btn.twitter   { background: #1da1f2; color: white; }
        .social-btn.youtube   { background: #ff0000; color: white; }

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
           MOBILE — Layout (default)
        ══════════════════════════════════════ */
        .mobile-wrapper {
            padding: 0 10px;
        }
        .mobile-wrapper .content-card,
        .mobile-wrapper .stats-grid {
            margin-bottom: 14px;
        }
        /* Hero di mobile: sudut tidak rounded */
        .hero-section {
            border-radius: 0;
            margin-bottom: 14px;
        }

        /* ══════════════════════════════════════
           DESKTOP — Override
        ══════════════════════════════════════ */
        @media (min-width: 992px) {

            /* Sembunyikan elemen mobile */
            .top-navbar-mobile { display: none !important; }
            .navbar-custom { display: none !important; }
            .page-bottom-spacer { display: none; }

            body { background: #f4f6f9; padding-bottom: 0; }

            /* Hero desktop: lebar penuh, lebih tinggi */
            .hero-section {
                padding: 56px 40px 48px;
                border-radius: 16px;
                margin-bottom: 0;
            }
            .hero-logo { width: 96px; height: 96px; }
            .hero-logo i { font-size: 44px; }
            .hero-title  { font-size: 32px; }
            .hero-tagline { font-size: 16px; }

            /* Stats: 4 kolom di desktop */
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 16px;
            }
            .stat-card { padding: 24px 16px; }
            .stat-number { font-size: 26px; }

            /* Content card */
            .content-card { padding: 28px 32px; }
            .content-title { font-size: 17px; }
            .content-text  { font-size: 14.5px; }

            /* Feature icon lebih besar */
            .feature-icon { width: 46px; height: 46px; font-size: 20px; }
            .feature-title { font-size: 15px; }
            .feature-desc  { font-size: 13.5px; }

            /* Mobile wrapper tidak aktif di desktop */
            .mobile-wrapper {
                padding: 0;
            }

            /* Desktop layout: max width, centered */
            .desktop-about-wrapper {
                max-width: 960px;
                margin: 0 auto;
                padding: 32px 24px 48px;
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            /* Grid 2 kolom untuk beberapa section */
            .desktop-two-col {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }

            /* Sembunyikan top navbar mobile & include navbar dari partials */
        }

        /* ══════════════════════════════════════
           Prevent horizontal scroll mobile
        ══════════════════════════════════════ */
        @media (max-width: 991.98px) {
            html, body { overflow-x: hidden !important; max-width: 100%; }
        }

        /* ══════════════════════════════════════
           Dropdown (dipakai oleh navbar include)
        ══════════════════════════════════════ */
        .nd-dropdown { position: relative; }
        .nd-dropdown-toggle { cursor: pointer; user-select: none; }
        .nd-dropdown-toggle .nd-caret { font-size: 10px; margin-left: 3px; opacity:.7; transition: transform .2s; }
        .nd-dropdown.open .nd-caret { transform: rotate(180deg); }
        .nd-dropdown-menu {
            display: none; position: absolute; top: calc(100% + 8px); left: 0;
            background: #fff; border-radius: 10px; box-shadow: 0 8px 28px rgba(0,0,0,0.14);
            min-width: 220px; z-index: 500; padding: 6px 0;
        }
        .nd-dropdown.open .nd-dropdown-menu { display: block; animation: dropFade .15s ease; }
        @keyframes dropFade {
            from { opacity:0; transform:translateY(-6px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .nd-dropdown-menu .dd-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px; font-size: 13px; color: #333;
            text-decoration: none !important;
            transition: background .12s, color .12s;
            cursor: pointer;
        }
        .nd-dropdown-menu .dd-item:hover { background: #f0f5ff; color: #007bff; }
        .nd-dropdown-menu .dd-item i.dd-icon { width: 16px; text-align: center; color: #888; font-size: 13px; }
        .nd-dropdown-menu .dd-item:hover i.dd-icon { color: #007bff; }
        .nd-dropdown-menu .dd-label {
            font-size: 10px; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: .8px;
            padding: 10px 16px 4px; display: block;
        }
        .nd-dropdown-menu .dd-divider { border-top: 1px solid #f0f0f0; margin: 4px 0; }
        .notification-badge {
            position: absolute; top: -5px; right: -5px;
            background: red; color: white; font-size: 12px;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
    </style>
</head>
<body>

    {{-- ── MOBILE: Top Navbar ── --}}
    <div class="top-navbar-mobile d-lg-none">
        <a href="#" onclick="window.history.back()" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <span class="nav-title">Tentang Kami</span>
        <span style="width:24px;"></span>
    </div>

    {{-- ── DESKTOP: Navbar (include sama seperti index) ── --}}
    @include('marketplace.navbar')

    {{-- ══════════════════════════════════════
         KONTEN UTAMA
    ══════════════════════════════════════ --}}

    {{-- MOBILE layout --}}
    <div class="d-lg-none">

        {{-- Hero --}}
        <div class="hero-section">
            <div class="hero-logo"><i class="fas fa-shopping-bag"></i></div>
            <h1 class="hero-title">Marketplace</h1>
            <p class="hero-tagline">Platform Belanja Online Terpercaya #1 di Indonesia</p>
        </div>

        <div class="mobile-wrapper">

            {{-- Stats --}}
            <div class="stats-grid mb-3">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                    <div class="stat-number">2.5M+</div>
                    <p class="stat-label">Pengguna Aktif</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-box"></i></div>
                    <div class="stat-number">500K+</div>
                    <p class="stat-label">Produk Tersedia</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-store"></i></div>
                    <div class="stat-number">10K+</div>
                    <p class="stat-label">Seller Terdaftar</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-heart"></i></div>
                    <div class="stat-number">4.8/5</div>
                    <p class="stat-label">Rating Kepuasan</p>
                </div>
            </div>

            {{-- Tentang --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-info-circle"></i> Tentang Marketplace</h3>
                <p class="content-text">
                    <strong>Marketplace</strong> adalah platform e-commerce terdepan di Indonesia yang didirikan pada tahun 2020. Kami berkomitmen untuk menyediakan pengalaman berbelanja online yang aman, nyaman, dan terpercaya bagi seluruh masyarakat Indonesia.
                </p>
                <p class="content-text mt-3">
                    Dengan lebih dari <strong>2.5 juta pengguna aktif</strong> dan <strong>500 ribu produk</strong> dari berbagai kategori, kami terus berinovasi untuk memberikan layanan terbaik kepada pelanggan dan mitra seller kami.
                </p>
            </div>

            {{-- Visi Misi --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-bullseye"></i> Visi &amp; Misi</h3>
                <p class="content-text mb-3">
                    <strong>Visi:</strong><br>
                    Menjadi platform e-commerce pilihan utama yang menghubungkan jutaan pembeli dan penjual di seluruh Indonesia dengan teknologi inovatif dan layanan terpercaya.
                </p>
                <p class="content-text">
                    <strong>Misi:</strong><br>
                    • Memberikan pengalaman belanja online yang mudah dan aman<br>
                    • Memberdayakan UMKM untuk berkembang di era digital<br>
                    • Menyediakan produk berkualitas dengan harga terjangkau<br>
                    • Menghadirkan inovasi teknologi untuk kemudahan transaksi
                </p>
            </div>

            {{-- Keunggulan --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-star"></i> Keunggulan Kami</h3>
                <ul class="feature-list">
                    <li class="feature-item">
                        <div class="feature-icon blue"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <div class="feature-title">Keamanan Terjamin</div>
                            <p class="feature-desc">Sistem keamanan berlapis dengan enkripsi data dan proteksi pembayaran untuk transaksi yang aman.</p>
                        </div>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon green"><i class="fas fa-shipping-fast"></i></div>
                        <div>
                            <div class="feature-title">Pengiriman Cepat</div>
                            <p class="feature-desc">Bekerja sama dengan berbagai ekspedisi terpercaya untuk pengiriman yang cepat ke seluruh Indonesia.</p>
                        </div>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon purple"><i class="fas fa-headset"></i></div>
                        <div>
                            <div class="feature-title">Customer Support 24/7</div>
                            <p class="feature-desc">Tim support kami siap membantu Anda kapan saja melalui chat, email, atau telepon.</p>
                        </div>
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon orange"><i class="fas fa-undo-alt"></i></div>
                        <div>
                            <div class="feature-title">Garansi Uang Kembali</div>
                            <p class="feature-desc">Jaminan uang kembali 100% jika produk tidak sesuai atau terjadi masalah dalam transaksi.</p>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Timeline --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-history"></i> Perjalanan Kami</h3>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-year">2020</div>
                        <p class="timeline-text">Marketplace resmi diluncurkan dengan 100 seller pertama dan 10.000 produk awal.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-year">2021</div>
                        <p class="timeline-text">Mencapai 500.000 pengguna aktif dan ekspansi ke 50 kota di Indonesia.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-year">2023</div>
                        <p class="timeline-text">Meluncurkan aplikasi mobile dan mencapai 1 juta transaksi per bulan.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-year">2024</div>
                        <p class="timeline-text">Meraih penghargaan "Best E-commerce Platform" dan mencapai 2 juta pengguna.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-year">2026</div>
                        <p class="timeline-text">Terus berinovasi dengan fitur AI dan pengalaman belanja yang lebih personal.</p>
                    </div>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-phone-alt"></i> Hubungi Kami</h3>

                <a href="tel:02129292828" class="contact-item">
                    <div class="contact-icon phone"><i class="fas fa-phone"></i></div>
                    <div class="contact-info" style="flex:1;">
                        <div class="contact-label">Telepon</div>
                        <p class="contact-value">(021) 2929-2828</p>
                    </div>
                    <i class="fas fa-chevron-right" style="color:#ccc;"></i>
                </a>
                <a href="https://wa.me/6282112529122" class="contact-item">
                    <div class="contact-icon whatsapp"><i class="fab fa-whatsapp"></i></div>
                    <div class="contact-info" style="flex:1;">
                        <div class="contact-label">WhatsApp</div>
                        <p class="contact-value">0821-1252-9122</p>
                    </div>
                    <i class="fas fa-chevron-right" style="color:#ccc;"></i>
                </a>
                <a href="mailto:support@marketplace.com" class="contact-item">
                    <div class="contact-icon email"><i class="fas fa-envelope"></i></div>
                    <div class="contact-info" style="flex:1;">
                        <div class="contact-label">Email</div>
                        <p class="contact-value">support@marketplace.com</p>
                    </div>
                    <i class="fas fa-chevron-right" style="color:#ccc;"></i>
                </a>
                <div class="contact-item" style="cursor:default;">
                    <div class="contact-icon location"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-info" style="flex:1;">
                        <div class="contact-label">Alamat Kantor</div>
                        <p class="contact-value">Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10110</p>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

        </div>{{-- /mobile-wrapper --}}

        <div class="page-bottom-spacer"></div>

    </div>{{-- /d-lg-none --}}


    {{-- ══════════════════════════════════════
         DESKTOP LAYOUT
    ══════════════════════════════════════ --}}
    <div class="d-none d-lg-block">
        <div class="desktop-about-wrapper">

            {{-- Hero --}}
            <div class="hero-section">
                <div class="hero-logo"><i class="fas fa-shopping-bag"></i></div>
                <h1 class="hero-title">Marketplace</h1>
                <p class="hero-tagline">Platform Belanja Online Terpercaya #1 di Indonesia</p>
            </div>

            {{-- Stats: 4 kolom --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                    <div class="stat-number">2.5M+</div>
                    <p class="stat-label">Pengguna Aktif</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-box"></i></div>
                    <div class="stat-number">500K+</div>
                    <p class="stat-label">Produk Tersedia</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-store"></i></div>
                    <div class="stat-number">10K+</div>
                    <p class="stat-label">Seller Terdaftar</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-heart"></i></div>
                    <div class="stat-number">4.8/5</div>
                    <p class="stat-label">Rating Kepuasan</p>
                </div>
            </div>

            {{-- Tentang + Visi Misi — 2 kolom --}}
            <div class="desktop-two-col">
                <div class="content-card">
                    <h3 class="content-title"><i class="fas fa-info-circle"></i> Tentang Marketplace</h3>
                    <p class="content-text">
                        <strong>Marketplace</strong> adalah platform e-commerce terdepan di Indonesia yang didirikan pada tahun 2020. Kami berkomitmen untuk menyediakan pengalaman berbelanja online yang aman, nyaman, dan terpercaya bagi seluruh masyarakat Indonesia.
                    </p>
                    <p class="content-text mt-3">
                        Dengan lebih dari <strong>2.5 juta pengguna aktif</strong> dan <strong>500 ribu produk</strong> dari berbagai kategori, kami terus berinovasi untuk memberikan layanan terbaik kepada pelanggan dan mitra seller kami.
                    </p>
                </div>
                <div class="content-card">
                    <h3 class="content-title"><i class="fas fa-bullseye"></i> Visi &amp; Misi</h3>
                    <p class="content-text mb-3">
                        <strong>Visi:</strong><br>
                        Menjadi platform e-commerce pilihan utama yang menghubungkan jutaan pembeli dan penjual di seluruh Indonesia dengan teknologi inovatif dan layanan terpercaya.
                    </p>
                    <p class="content-text">
                        <strong>Misi:</strong><br>
                        • Memberikan pengalaman belanja online yang mudah dan aman<br>
                        • Memberdayakan UMKM untuk berkembang di era digital<br>
                        • Menyediakan produk berkualitas dengan harga terjangkau<br>
                        • Menghadirkan inovasi teknologi untuk kemudahan transaksi
                    </p>
                </div>
            </div>

            {{-- Keunggulan full width --}}
            <div class="content-card">
                <h3 class="content-title"><i class="fas fa-star"></i> Keunggulan Kami</h3>
                <div style="display:grid; grid-template-columns: repeat(2,1fr); gap:0 32px;">
                    <ul class="feature-list">
                        <li class="feature-item">
                            <div class="feature-icon blue"><i class="fas fa-shield-alt"></i></div>
                            <div>
                                <div class="feature-title">Keamanan Terjamin</div>
                                <p class="feature-desc">Sistem keamanan berlapis dengan enkripsi data dan proteksi pembayaran untuk transaksi yang aman.</p>
                            </div>
                        </li>
                        <li class="feature-item" style="border:none; margin:0; padding:0;">
                            <div class="feature-icon green"><i class="fas fa-shipping-fast"></i></div>
                            <div>
                                <div class="feature-title">Pengiriman Cepat</div>
                                <p class="feature-desc">Bekerja sama dengan berbagai ekspedisi terpercaya untuk pengiriman yang cepat ke seluruh Indonesia.</p>
                            </div>
                        </li>
                    </ul>
                    <ul class="feature-list">
                        <li class="feature-item">
                            <div class="feature-icon purple"><i class="fas fa-headset"></i></div>
                            <div>
                                <div class="feature-title">Customer Support 24/7</div>
                                <p class="feature-desc">Tim support kami siap membantu Anda kapan saja melalui chat, email, atau telepon.</p>
                            </div>
                        </li>
                        <li class="feature-item" style="border:none; margin:0; padding:0;">
                            <div class="feature-icon orange"><i class="fas fa-undo-alt"></i></div>
                            <div>
                                <div class="feature-title">Garansi Uang Kembali</div>
                                <p class="feature-desc">Jaminan uang kembali 100% jika produk tidak sesuai atau terjadi masalah dalam transaksi.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Timeline + Kontak — 2 kolom --}}
            <div class="desktop-two-col">
                <div class="content-card">
                    <h3 class="content-title"><i class="fas fa-history"></i> Perjalanan Kami</h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-year">2020</div>
                            <p class="timeline-text">Marketplace resmi diluncurkan dengan 100 seller pertama dan 10.000 produk awal.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-year">2021</div>
                            <p class="timeline-text">Mencapai 500.000 pengguna aktif dan ekspansi ke 50 kota di Indonesia.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-year">2023</div>
                            <p class="timeline-text">Meluncurkan aplikasi mobile dan mencapai 1 juta transaksi per bulan.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-year">2024</div>
                            <p class="timeline-text">Meraih penghargaan "Best E-commerce Platform" dan mencapai 2 juta pengguna.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-year">2026</div>
                            <p class="timeline-text">Terus berinovasi dengan fitur AI dan pengalaman belanja yang lebih personal.</p>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <h3 class="content-title"><i class="fas fa-phone-alt"></i> Hubungi Kami</h3>

                    <a href="tel:02129292828" class="contact-item">
                        <div class="contact-icon phone"><i class="fas fa-phone"></i></div>
                        <div class="contact-info" style="flex:1;">
                            <div class="contact-label">Telepon</div>
                            <p class="contact-value">(021) 2929-2828</p>
                        </div>
                        <i class="fas fa-chevron-right" style="color:#ccc;"></i>
                    </a>
                    <a href="https://wa.me/6282112529122" class="contact-item">
                        <div class="contact-icon whatsapp"><i class="fab fa-whatsapp"></i></div>
                        <div class="contact-info" style="flex:1;">
                            <div class="contact-label">WhatsApp</div>
                            <p class="contact-value">0821-1252-9122</p>
                        </div>
                        <i class="fas fa-chevron-right" style="color:#ccc;"></i>
                    </a>
                    <a href="mailto:support@marketplace.com" class="contact-item">
                        <div class="contact-icon email"><i class="fas fa-envelope"></i></div>
                        <div class="contact-info" style="flex:1;">
                            <div class="contact-label">Email</div>
                            <p class="contact-value">support@marketplace.com</p>
                        </div>
                        <i class="fas fa-chevron-right" style="color:#ccc;"></i>
                    </a>
                    <div class="contact-item" style="cursor:default;">
                        <div class="contact-icon location"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-info" style="flex:1;">
                            <div class="contact-label">Alamat Kantor</div>
                            <p class="contact-value">Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10110</p>
                        </div>
                    </div>

                    <div class="social-links">
                        <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

        </div>{{-- /desktop-about-wrapper --}}
    </div>{{-- /d-none d-lg-block --}}

    {{-- Footer (desktop only, sama seperti index) --}}
    @include('marketplace.footer')

    {{-- ── MOBILE: Bottom Navbar ── --}}
    <nav class="navbar-custom navbar-expand bg-primary d-lg-none">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item">
                <a class="nav-link-custom" href="{{ url('marketplace') }}">
                    <i class="fas fa-home fa-lg"></i><br>
                    <span>HOME</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-tasks fa-lg"></i><br>
                    <span>ACTIVITY</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom report-button" href="#">
                    <i class="fas fa-file-alt fa-2x"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-user fa-lg"></i><br>
                    <span>PROFILE</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-sign-out-alt fa-lg"></i><br>
                    <span>LOGOUT</span>
                </a>
            </li>
        </ul>
    </nav>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    // ── Dropdown toggle (sama seperti index) ──
    function toggleDropdown(id) {
        var el = document.getElementById(id);
        var isOpen = el.classList.contains('open');
        document.querySelectorAll('.nd-dropdown').forEach(function(d) {
            d.classList.remove('open');
        });
        if (!isOpen) el.classList.add('open');
    }
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.nd-dropdown')) {
            document.querySelectorAll('.nd-dropdown').forEach(function(d) {
                d.classList.remove('open');
            });
        }
    });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style type="text/css">
        a {
            text-decoration: none !important;
            color: inherit;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .category-icon {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .product-card img {
            border-radius: 10px;
        }
        @media (min-width: 768px) {
            .product-card img {
                height: 200px;
                object-fit: cover;
            }
        }
        .banner img {
            width: 100%;
            border-radius: 10px;
        }

        .category-scroll {
            display: flex;
            overflow-x: auto;
            gap: 15px;
            padding-bottom: 10px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .category-scroll::-webkit-scrollbar {
            display: none;
        }

        .search-container {
            position: relative;
            flex-grow: 1;
            max-width: 85%;
        }
        .search-container input {
            padding-left: 40px;
            padding-right: 10px;
            width: 100%;
        }
        .search-container .fa-search {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }

        .icon-container {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }
        .product-rating {
            font-size: 11px;
            color: #f5a623;
            margin: 2px 0 0;
        }
        .product-rating span {
            color: #999;
            font-size: 10px;
        }
        .product-original-price {
            font-size: 11px;
            color: #aaa;
            text-decoration: line-through;
            margin: 0;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            font-size: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #007bff;
            padding: 0.2rem 0;
            z-index: 1000;
        }
        .nav-link-custom {
            color: white;
            text-align: center;
            padding: 0.5rem;
            text-decoration: none;
        }
        .nav-link-custom span {
            display: block;
            font-size: 10px;
        }
        .report-button {
            position: relative;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #32CD32;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 18px;
        }
        .report-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 70px;
            height: 70px;
            background-color: white;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -2;
        }
        .report-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 58px;
            height: 58px;
            background-color: #32CD32;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }

        /* ── Mobile: pastikan konten punya padding ── */
        .desktop-main {
            padding: 12px;
        }

        /* ── Desktop-specific overrides ── */
        @media (min-width: 992px) {

            /* Sembunyikan bottom navbar di desktop */
            .navbar-custom {
                display: none !important;
            }

            /* Tidak perlu padding bawah untuk bottom navbar */
            body {
                padding-bottom: 0 !important;
            }

            /* Tambah sidebar navigasi kiri di desktop */
            .desktop-layout {
                display: flex;
                min-height: 100vh;
            }

            .desktop-sidebar {
                width: 220px;
                flex-shrink: 0;
                background: #fff;
                border-right: 1px solid #e9ecef;
                padding: 20px 0;
                position: fixed;
                top: 56px; /* tinggi navbar atas */
                bottom: 0;
                overflow-y: auto;
            }

            .desktop-sidebar .sidebar-title {
                font-size: 11px;
                font-weight: 700;
                color: #aaa;
                text-transform: uppercase;
                letter-spacing: 1px;
                padding: 0 20px 8px;
            }

            .desktop-sidebar .sidebar-link {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 20px;
                color: #444;
                font-size: 14px;
                transition: background .15s, color .15s;
                border-radius: 0;
            }
            .desktop-sidebar .sidebar-link:hover,
            .desktop-sidebar .sidebar-link.active {
                background: #e8f0fe;
                color: #007bff;
            }
            .desktop-sidebar .sidebar-link i {
                width: 20px;
                text-align: center;
                font-size: 15px;
            }

            .desktop-main {
                margin-left: 220px;
                flex: 1;
                padding: 24px;
                max-width: 1200px;
                box-sizing: border-box;
            }

            /* Search bar di desktop lebih besar */
            .search-container {
                max-width: 500px;
            }

            /* Kartu produk lebih rapi di desktop */
            .product-card {
                transition: box-shadow .2s, transform .2s;
                border: 1px solid #eee;
            }
            .product-card:hover {
                box-shadow: 0 6px 20px rgba(0,0,0,.12);
                transform: translateY(-3px);
            }

            /* Carousel lebih tinggi di desktop */
            #promoCarousel .carousel-inner img {
                max-height: 340px !important;
            }

            /* Kategori: tampilkan grid rapi di desktop (tidak scroll) */
            .category-scroll {
                flex-wrap: wrap;
                overflow-x: visible;
                gap: 20px;
            }
            .category-scroll .text-center {
                min-width: 70px;
            }

            /* Section heading desktop */
            h5.section-title {
                font-size: 18px;
                font-weight: 700;
                margin-bottom: 16px;
                color: #222;
                border-left: 4px solid #007bff;
                padding-left: 10px;
            }
        }



    /* ── Footer full width di desktop ── */
    .desktop-footer {
        margin-left: 0 !important;
        width: 100%;
        background: #fff;
        padding: 32px 40px 0;
        border-top: 1px solid #e9ecef;
        margin-top: 0;
    }
    .desktop-footer .footer-grid {
        max-width: 1200px;
        margin: 0 auto 28px;
    }
    .desktop-footer .footer-bottom {
        max-width: 100%;
        margin: 0 -40px;
        padding: 16px 40px;
    }
            /* ── Desktop footer (override) ── */
            .desktop-footer-x {
                margin-top: 40px;
                border-top: 1px solid #e9ecef;
                padding-top: 32px;
            }
            .footer-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 32px;
                margin-bottom: 28px;
            }
            .footer-heading {
                font-size: 11px;
                font-weight: 700;
                color: #444;
                letter-spacing: 1px;
                margin-bottom: 12px;
            }
            .footer-links {
                list-style: none;
                padding: 0; margin: 0;
            }
            .footer-links li {
                font-size: 13px;
                color: #666;
                margin-bottom: 8px;
            }
            .footer-links a {
                font-size: 13px;
                color: #666 !important;
                text-decoration: none !important;
                transition: color .15s;
            }
            .footer-links a:hover { color: #007bff !important; }
            .footer-store-btn {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: #111;
                color: #fff !important;
                border-radius: 8px;
                padding: 8px 14px;
                font-size: 13px;
                text-decoration: none !important;
                transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials {
                display: flex;
                gap: 14px;
                margin-top: 4px;
            }
            .footer-socials a {
                font-size: 20px;
                color: #444 !important;
                text-decoration: none !important;
                transition: color .15s;
            }
            .footer-socials a:hover { color: #007bff !important; }
            .footer-bottom {
                border-top: 1px solid #e9ecef;
                padding-top: 16px;
                text-align: center;
                font-size: 12px;
                color: #aaa;
                padding-bottom: 8px;
            }


            /* ── Chat Kami floating button (desktop only) ── */
            .chat-float {
                position: fixed;
                bottom: 28px;
                right: 24px;
                z-index: 9999;
                display: flex;
                align-items: center;
                gap: 8px;
                background: #dc3545;
                color: #fff;
                border-radius: 50px;
                padding: 12px 20px;
                font-size: 14px;
                font-weight: 700;
                text-decoration: none !important;
                box-shadow: 0 4px 16px rgba(220,53,69,0.4);
                transition: opacity .2s, transform .2s;
            }
            .chat-float:hover {
                opacity: .9;
                transform: translateY(-2px);
                color: #fff;
            }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat {
                margin-left: 6px;
                font-size: 13px;
                opacity: .7;
                cursor: pointer;
                line-height: 1;
            }
            .chat-float .close-chat:hover { opacity: 1; }



            /* ── Dropdown menu ── */
            .nd-dropdown {
                position: relative;
            }
            .nd-dropdown-toggle {
                cursor: pointer;
                user-select: none;
            }
            .nd-dropdown-toggle .nd-caret {
                font-size: 10px;
                margin-left: 3px;
                opacity: .7;
                transition: transform .2s;
            }
            .nd-dropdown.open .nd-caret {
                transform: rotate(180deg);
            }
            .nd-dropdown-menu {
                display: none;
                position: absolute;
                top: calc(100% + 8px);
                left: 0;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 220px;
                z-index: 500;
                padding: 6px 0;
            }
            .nd-dropdown.open .nd-dropdown-menu {
                display: block;
                animation: dropFade .15s ease;
            }
            @keyframes dropFade {
                from { opacity:0; transform:translateY(-6px); }
                to   { opacity:1; transform:translateY(0); }
            }
            .nd-dropdown-menu .dd-item {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 9px 16px;
                font-size: 13px;
                color: #333;
                text-decoration: none !important;
                transition: background .12s, color .12s;
                position: relative;
                cursor: pointer;
            }
            .nd-dropdown-menu .dd-item:hover {
                background: #f0f5ff;
                color: #007bff;
            }
            .nd-dropdown-menu .dd-item i.dd-icon {
                width: 16px;
                text-align: center;
                color: #888;
                font-size: 13px;
            }
            .nd-dropdown-menu .dd-item:hover i.dd-icon {
                color: #007bff;
            }
            /* Label grup */
            .nd-dropdown-menu .dd-label {
                font-size: 10px;
                font-weight: 700;
                color: #aaa;
                text-transform: uppercase;
                letter-spacing: .8px;
                padding: 10px 16px 4px;
                display: block;
            }
            .nd-dropdown-menu .dd-divider {
                border-top: 1px solid #f0f0f0;
                margin: 4px 0;
            }
            /* Has sub-menu arrow */
            .nd-dropdown-menu .dd-item.has-sub::after {
                content: '\f054';
                font-family: 'Font Awesome 6 Free';
                font-weight: 900;
                font-size: 10px;
                color: #ccc;
                margin-left: auto;
            }
            /* Sub-menu */
            .nd-dropdown-menu .dd-submenu {
                position: absolute;
                left: 100%;
                top: 0;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 180px;
                display: none;
                padding: 6px 0;
                z-index: 600;
            }
            .nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu {
                display: block;
                animation: dropFade .15s ease;
            }

            /* ── Desktop: sembunyikan sidebar, pakai top navbar ── */
            .desktop-sidebar { display: none !important; }

            .desktop-main {
                margin-left: 0 !important;
                padding: 24px !important;
                max-width: 100% !important;
                box-sizing: border-box;
            }

            /* Top navbar desktop: brand + menu + search + cart */
            .navbar-desktop {
                display: flex;
                align-items: center;
                background: #007bff;
                padding: 0 24px;
                height: 56px;
                position: sticky;
                top: 0;
                z-index: 200;
                gap: 20px;
            }
            .navbar-desktop .nd-brand {
                color: #fff;
                font-weight: 700;
                font-size: 17px;
                white-space: nowrap;
                text-decoration: none !important;
                display: flex;
                align-items: center;
                gap: 8px;
                flex-shrink: 0;
            }
            /* Menu links */
            .navbar-desktop .nd-menu {
                display: flex;
                align-items: center;
                gap: 4px;
                flex-shrink: 0;
            }
            .navbar-desktop .nd-link {
                color: rgba(255,255,255,0.82);
                font-size: 13px;
                font-weight: 500;
                padding: 6px 12px;
                border-radius: 6px;
                text-decoration: none !important;
                display: flex;
                align-items: center;
                gap: 6px;
                transition: background .15s, color .15s;
                white-space: nowrap;
            }
            .navbar-desktop .nd-link:hover {
                background: rgba(255,255,255,0.15);
                color: #fff;
            }
            .navbar-desktop .nd-link.active {
                background: rgba(255,255,255,0.22);
                color: #fff;
                font-weight: 700;
                border-radius: 6px;
            }
            /* Search */
            .navbar-desktop .nd-search {
                flex: 1;
                position: relative;
                max-width: 480px;
            }
            .navbar-desktop .nd-search input {
                width: 100%;
                padding: 7px 14px 7px 36px;
                border-radius: 20px;
                border: none;
                font-size: 13px;
                outline: none;
                background: rgba(255,255,255,0.95);
            }
            .navbar-desktop .nd-search .fa-search {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: #aaa;
                font-size: 13px;
            }
            /* Cart */
            .navbar-desktop .nd-cart {
                position: relative;
                color: #fff;
                flex-shrink: 0;
                text-decoration: none !important;
            }
            .navbar-desktop .nd-cart .notification-badge {
                position: absolute;
                top: -6px;
                right: -8px;
            }
            /* Divider */
            .navbar-desktop .nd-divider {
                width: 1px;
                height: 24px;
                background: rgba(255,255,255,0.3);
                flex-shrink: 0;
            }

        /* Spacing bawah agar konten tidak tertutup bottom nav (mobile) */
        @media (max-width: 991.98px) {
            .page-bottom-spacer {
                height: 70px;
            }
        }

        .flash-sale-timer {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: #fff;
    padding: 8px 16px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 12px;
    box-shadow: 0 3px 10px rgba(238, 90, 111, 0.3);
}
.flash-sale-timer i {
    font-size: 16px;
    animation: pulse 1.5s ease-in-out infinite;
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}
.timer-box {
    background: rgba(255,255,255,0.2);
    padding: 4px 8px;
    border-radius: 4px;
    min-width: 35px;
    text-align: center;
    font-weight: 700;
    font-size: 14px;
}
.timer-label {
    font-size: 9px;
    opacity: 0.9;
    font-weight: 500;
    display: block;
    margin-top: 2px;
}

/* ── Kategori Desktop: chip/pill style ── */
@media (min-width: 992px) {
    .category-scroll {
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        gap: 10px !important;
        padding-bottom: 8px;
    }
    .category-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 50px;
        border: 1.5px solid #e0e0e0;
        background: #fff;
        white-space: nowrap;
        font-size: 13px;
        font-weight: 500;
        color: #333;
        cursor: pointer;
        transition: border-color .15s, background .15s, color .15s;
        text-decoration: none !important;
        flex-shrink: 0;
    }
    .category-chip:hover {
        border-color: #007bff;
        color: #007bff;
        background: #f0f5ff;
    }
    .category-chip i {
        font-size: 16px;
    }
    /* Sembunyikan tampilan lingkaran di desktop */
    .category-scroll .category-circle {
        display: none;
    }
}

/* ── Kategori Mobile: tetap lingkaran seperti semula ── */
@media (max-width: 991.98px) {
    .category-chip {
        display: none;
    }
    .category-scroll .category-circle {
        display: block;
    }
}

/* ── Prevent horizontal scroll di mobile ── */
@media (max-width: 991.98px) {
    html, body {
        overflow-x: hidden !important;
        max-width: 100%;
    }
    .desktop-main {
        overflow-x: hidden !important;
        max-width: 100%;
    }
    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    /* Label diskon absolute tidak boleh keluar dari card */
    .product-card {
        overflow: hidden;
    }
}
    </style>
</head>
<body>

    <!-- Navbar Atas -->
    <nav class="navbar navbar-light bg-primary text-white sticky-top d-lg-none">
        <div class="container-fluid d-flex align-items-center justify-content-between px-3">
            <a class="navbar-brand text-white" href="#"><i class="fas fa-shopping-bag"></i> Marketplace</a>
            <div class="d-flex align-items-center flex-grow-1">
                <div class="search-container me-2 w-100">
                    <i class="fas fa-search"></i>
                    <input id="homeSearch" class="form-control" type="search" placeholder="Cari produk..." aria-label="Search" autocomplete="off">
                </div>
                <div class="icon-container">
                    <div style="position: relative;">
                        <a href="{{ url('marketplace/cart') }}">
                            <i class="fas fa-shopping-cart fa-lg text-white"></i>
                            <span class="notification-badge">0</span>
                        </a>                        
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Navbar Desktop (horizontal, hidden on mobile) -->
    <nav class="navbar-desktop d-none d-lg-flex">
        <a class="nd-brand" href="#">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
        <div class="nd-divider"></div>

        <!-- Menu kiri -->
        <div class="nd-menu">
            <a class="nd-link active" href="#"><i class="fas fa-home"></i> Beranda</a>
            <!-- Dropdown: Laporan -->
            <div class="nd-dropdown" id="dd-laporan">
                <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-laporan')">
                    <i class="fas fa-file-alt"></i> Kategori
                    <i class="fas fa-chevron-down nd-caret"></i>
                </span>
                <div class="nd-dropdown-menu">
                    <span class="dd-label">Keuangan</span>
                    <a class="dd-item" href="#">
                        <i class="fas fa-chart-bar dd-icon"></i> Laporan Penjualan
                    </a>
                    <a class="dd-item" href="#">
                        <i class="fas fa-wallet dd-icon"></i> Laporan Keuangan
                    </a>
                    <a class="dd-item" href="#">
                        <i class="fas fa-boxes dd-icon"></i> Laporan Stok
                    </a>
                    <!-- <div class="dd-divider"></div>
                    <span class="dd-label">Operasional</span>
                    <a class="dd-item" href="#">
                        <i class="fas fa-boxes dd-icon"></i> Laporan Stok
                    </a> -->
                    <!-- Sub-menu -->
                    <!-- <div class="dd-item has-sub">
                        <i class="fas fa-shopping-bag dd-icon"></i> Laporan Pesanan
                        <div class="dd-submenu">
                            <a class="dd-item" href="#">
                                <i class="fas fa-clock dd-icon"></i> Pesanan Pending
                            </a>
                            <a class="dd-item" href="#">
                                <i class="fas fa-check-circle dd-icon"></i> Pesanan Selesai
                            </a>
                            <a class="dd-item" href="#">
                                <i class="fas fa-times-circle dd-icon"></i> Pesanan Dibatalkan
                            </a>
                        </div>
                    </div> -->

                </div>
            </div>
            <a class="nd-link" href="#"><i class="fas fa-tasks"></i> Tentang Kami</a>
        </div>
        <!-- Spacer -->
        <div style="flex:0 0 10px;"></div>

        <!-- Search -->
        <div class="nd-search">
            <i class="fas fa-search"></i>
            <input id="homeSearchDesktop" type="search" placeholder="Cari produk..." autocomplete="off">
        </div>

        <div class="nd-divider"></div>

        @guest
    {{-- Belum login: tampilkan tombol Masuk & Daftar --}}
    <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
        <a href="{{ url('login') }}"
           style="
               color:#fff;
               font-size:13px;
               font-weight:600;
               padding:6px 16px;
               border-radius:20px;
               border:2px solid rgba(255,255,255,0.7);
               text-decoration:none !important;
               transition:background .15s, border-color .15s;
               white-space:nowrap;
           "
           onmouseover="this.style.background='rgba(255,255,255,0.15)'"
           onmouseout="this.style.background='transparent'">
            Masuk
        </a>
        <a href="{{ url('register') }}"
           style="
               color:#007bff;
               background:#fff;
               font-size:13px;
               font-weight:700;
               padding:6px 16px;
               border-radius:20px;
               border:2px solid #fff;
               text-decoration:none !important;
               transition:opacity .15s;
               white-space:nowrap;
           "
           onmouseover="this.style.opacity='0.85'"
           onmouseout="this.style.opacity='1'">
            Daftar
        </a>
    </div>
@endguest

@auth
        <!-- Profil dropdown (kanan, sebelah cart) -->
        <div class="nd-dropdown nd-dropdown-right" id="dd-profil">
            <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-profil')" style="gap:8px;">
                <span style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-user" style="font-size:13px;"></i>
                </span>
                <i class="fas fa-chevron-down nd-caret"></i>
            </span>
            <div class="nd-dropdown-menu" style="right:0;left:auto;min-width:180px;">
                <div style="padding:12px 16px 10px; border-bottom:1px solid #f0f0f0;">
                    <div style="font-weight:700;font-size:13px;color:#222;">Nama Pengguna</div>
                    <div style="font-size:11px;color:#aaa;">user@email.com</div>
                </div>
                <a class="dd-item" href="#">
                    <i class="fas fa-id-card dd-icon"></i> Data Diri
                </a>
                <a class="dd-item" href="#">
                    <i class="fas fa-lock dd-icon"></i> Ganti Password
                </a>
                <a class="dd-item" href="#">
                    <i class="fas fa-bell dd-icon"></i> Notifikasi
                </a>
                <div class="dd-divider"></div>
                <a class="dd-item" href="#" style="color:#dc3545;">
                    <i class="fas fa-sign-out-alt dd-icon" style="color:#dc3545;"></i> Logout
                </a>
            </div>
        </div>
        @endauth

        <!-- Cart -->
        <a class="nd-cart" href="{{ url('marketplace/cart') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            @php
                $cartCount = cart_count();
            @endphp
            @if($cartCount > 0)
                <span class="notification-badge">
                    {{ $cartCount }}
                </span>
            @endif
        </a>
    </nav>

    <!-- Desktop Layout Wrapper -->
    <div class="desktop-layout">

        <!-- Sidebar Desktop (tersembunyi di mobile otomatis lewat CSS) -->
        <aside class="desktop-sidebar d-none d-lg-block">
            <div class="sidebar-title">Menu</div>
            <a class="sidebar-link active" href="#">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a class="sidebar-link" href="#">
                <i class="fas fa-tasks"></i> Aktivitas
            </a>
            <a class="sidebar-link" href="#">
                <i class="fas fa-file-alt"></i> Laporan
            </a>
            <a class="sidebar-link" href="#">
                <i class="fas fa-user"></i> Profil
            </a>
            <hr class="mx-3">
            <a class="sidebar-link text-danger" href="#">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </aside>

        <!-- Konten Utama -->
        <main class="desktop-main w-100">

            <!-- Banner Promo -->
            <div class="mb-4">
                <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" id="carousel-items">
                        <!-- diisi jQuery -->
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <!-- Categories -->
            <div class="mb-4">
                <h5 class="section-title">Kategori</h5>
                <div class="category-scroll" id="category-list">
                    <!-- diisi jQuery -->
                </div>
            </div>

            <!-- Campaigns (dirender dinamis dari database) -->
            <div id="campaign-sections"></div>

            <!-- Spacer untuk bottom nav (mobile) -->
            <div class="page-bottom-spacer"></div>

        </main>
    </div>
<!-- Footer (desktop only) -->
            <footer class="desktop-footer d-none d-lg-block">
                <div class="footer-grid">
                    <!-- Kolom 1: Aplikasi & Sosial -->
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
                    <!-- Kolom 2: Tentang -->
                    <div>
                        <p class="footer-heading">MARKETPLACE</p>
                        <ul class="footer-links">
                            <li><a href="#">Tentang Kami</a></li>
                            <li><a href="#">Berita</a></li>
                            <li><a href="#">Akun</a></li>
                            <li><a href="#">Hubungi Kami</a></li>
                        </ul>
                    </div>
                    <!-- Kolom 3: Layanan -->
                    <div>
                        <p class="footer-heading">INFORMASI LAYANAN</p>
                        <ul class="footer-links">
                            <li><a href="#">Pengembalian Barang</a></li>
                            <li><a href="#">Syarat dan Ketentuan</a></li>
                            <li><a href="#">Kebijakan Privasi</a></li>
                            <li><a href="#">Lokasi Toko</a></li>
                        </ul>
                    </div>
                    <!-- Kolom 4: Kontak -->
                    <div>
                        <p class="footer-heading">CONTACT CENTER</p>
                        <ul class="footer-links">
                            <li><i class="fas fa-phone-alt"></i> (021) 2929-2828</li>
                            <li><i class="fab fa-whatsapp"></i> 0821-1252-9122</li>
                        </ul>

                        <p class="footer-heading mt-4">TEMUKAN KAMI DI</p>
                        <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                            <a href="#" title="Blibli">
                                <img src="{{ asset('assets/icon/Blibli_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="Tokopedia">
                                <img src="{{ asset('assets/icon/Tokopedia_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="Shopee">
                                <img src="{{ asset('assets/icon/Shopee_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="Lazada">
                                <img src="{{ asset('assets/icon/Lazada_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="TikTok Shop">
                                <img src="{{ asset('assets/icon/TikTok_Shop_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                        </div>
                    </div>

                </div>
                <div class="footer-bottom">
                    &copy; 2026 Marketplace. All rights reserved.
                </div>
            </footer>

    <!-- Bottom Navbar (mobile only — disembunyikan di desktop lewat CSS) -->
    <nav class="navbar-custom navbar-expand bg-primary">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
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
$(document).ready(function () {
    updateCartBadge();
    // ── Format Rupiah ────────────────────────────────────────
    function formatRupiah(angka) {
        if (!angka) return '0';
        return parseInt(angka).toLocaleString('id-ID');
    }

    // ── Render kartu produk ──────────────────────────────────
    function renderProductCard(item, priceClass) {
        const discount = item.discount_percent >= 5
            ? `<span style="
                background:#e53935; color:#fff; font-size:10px; font-weight:700;
                padding:2px 8px; border-radius:4px; margin-left:4px;
               ">-${item.discount_percent}%</span>`
            : '';

        const originalPrice = item.discount_percent >= 5
            ? `<p class="product-original-price">Rp ${formatRupiah(item.price)}</p>`
            : '';

        // ← TAMBAHAN: Render rating dari database
        const rating = parseFloat(item.rating) || 0;
        const starsHtml = renderStars(rating);
        const ratingText = rating > 0 ? rating.toFixed(1) : '0.0';

        return `
        <div class="col-6 col-md-3">
            <a href="{{ url('marketplace/detail') }}/${item.id}/${item.slug}">
                <div class="card product-card h-100">
                    <div style="position:relative;">
                        <img src="${item.cover}" class="card-img-top">
                        ${item.discount_percent >= 5 ? `
                        <div style="
                            position:absolute; top:10px; left:-4px;
                            background:#e53935; color:#fff;
                            font-size:11px; font-weight:700;
                            padding:4px 10px 4px 8px;
                            border-radius:0 4px 4px 0;
                            box-shadow:2px 2px 4px rgba(229,57,53,0.4);
                            line-height:1.2;
                        ">
                            DISKON<br>${item.discount_percent}%
                            <span style="
                                position:absolute; left:0; bottom:-4px;
                                border-width:4px 4px 0 0;
                                border-style:solid;
                                border-color:#b71c1c transparent transparent transparent;
                            "></span>
                        </div>` : ''}
                    </div>
                    <div class="card-body">
                        <p class="card-text mb-0">${item.name}</p>
                        ${originalPrice}
                        <p class="${priceClass} fw-bold mb-0">Rp ${formatRupiah(item.price_discount || item.price)}</p>
                        <div class="product-rating" style="color:#ffc107;">
                            ${starsHtml} <span style="color:#999;">${ratingText}</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        `;
    }

    // ── AJAX load semua data ─────────────────────────────────
    $.ajax({
        url: "{{ url('endpoint') }}",
        type: 'GET',
        success: function (res) {

            // ── Carousel ─────────────────────────────────────
            let carouselHtml = '';
            if (res.carousel.length > 0) {
                res.carousel.forEach(function (item, index) {
                    carouselHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <img src="${item.image_url}" class="d-block w-100" alt="Promo ${index + 1}"
                             style="border-radius:10px; max-height:200px; object-fit:cover;">
                    </div>`;
                });
            } else {
                carouselHtml = `<div class="carousel-item active">
                    <div style="height:150px;background:#e9ecef;border-radius:10px;
                                display:flex;align-items:center;justify-content:center;color:#aaa;">
                        Belum ada banner
                    </div>
                </div>`;
            }
            $('#carousel-items').html(carouselHtml);

            // ── Kategori ──────────────────────────────────────
let catHtml = '';
res.categories.forEach(function (cat) {
    const url = "{{ url('marketplace/search') }}?category=" + encodeURIComponent(cat.name);

    // Desktop: chip/pill
    catHtml += `
    <a href="${url}" class="category-chip">
        <i class="${cat.icon}"></i>
        ${cat.name}
    </a>`;

    // Mobile: lingkaran (seperti semula)
    catHtml += `
    <a href="${url}" class="category-circle" style="text-decoration:none; color:inherit;">
        <div class="text-center">
            <div class="category-icon">
                <i class="${cat.icon} fa-2x"></i>
            </div>
            <small>${cat.name}</small>
        </div>
    </a>`;
});
$('#category-list').html(catHtml);

// ── Render semua campaign secara dinamis ──────────────────
let sectionsHtml = '';
res.campaigns.forEach(function (campaign) {
    let products = [];
    let priceClass = 'text-primary';
    let icon = '';
    let extraHeader = '';

    if (campaign.type === 'flash_sale') {
        products = res.flash_sale;
        priceClass = 'text-danger';
        icon = '<i class="fas fa-bolt text-warning"></i>';
        extraHeader = `
            <div class="flash-sale-timer" id="flashSaleTimer" style="display:none;">
                <i class="fas fa-clock"></i>
                <span>Berakhir dalam</span>
                <div class="timer-box">
                    <span id="timerDays">00</span>
                    <span class="timer-label">Hari</span>
                </div>
                <div class="timer-box">
                    <span id="timerHours">00</span>
                    <span class="timer-label">Jam</span>
                </div>
                <div class="timer-box">
                    <span id="timerMinutes">00</span>
                    <span class="timer-label">Menit</span>
                </div>
                <div class="timer-box">
                    <span id="timerSeconds">00</span>
                    <span class="timer-label">Detik</span>
                </div>
            </div>`;
    } else if (campaign.type === 'popular') {
        products = res.popular;
        priceClass = 'text-primary';
        icon = '<i class="fas fa-fire text-orange" style="color:#ff6b35;"></i>';
    } else if (campaign.type === 'terlaris') {
        products = res.terlaris;
        priceClass = 'text-success';
        icon = '<i class="fas fa-trophy text-warning"></i>';
    }

    // ← Hanya render jika ada produk
    if (!products || products.length === 0) return;

    let productCards = '';
    products.forEach(function (item) {
        productCards += renderProductCard(item, priceClass);
    });

    sectionsHtml += `
        <div class="mb-5">
            <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                <h5 class="section-title mb-0">${campaign.name} ${icon}</h5>
                ${extraHeader}
            </div>
            <div class="row g-3">
                ${productCards}
            </div>
        </div>`;
});

$('#campaign-sections').html(sectionsHtml);

// Start timer flash sale jika ada
if (res.flash_sale && res.flash_sale.length > 0) {
    startCountdown(res.flash_sale_end);
} else {
    $('#flashSaleTimer').hide();
}



        },

        error: function () {
            $('#popular-products').html(`<div class="col-12 text-center text-danger py-3">Gagal memuat produk</div>`);
            $('#flash-sale-products').html(`<div class="col-12 text-center text-danger py-3">Gagal memuat produk</div>`);
        }
    });

    // ── Render bintang rating ────────────────────────────────
    function renderStars(rating) {
        rating = parseFloat(rating) || 0;
        let starsHtml = '';
        
        for (let i = 1; i <= 5; i++) {
            if (rating >= i) {
                // Bintang penuh
                starsHtml += '<i class="fas fa-star"></i>';
            } else if (rating >= i - 0.5) {
                // Bintang setengah
                starsHtml += '<i class="fas fa-star-half-alt"></i>';
            } else {
                // Bintang kosong
                starsHtml += '<i class="far fa-star"></i>';
            }
        }
        
        return starsHtml;
    }

    // ── Search dari home ke halaman search ───────────────────
    $(document).on('keypress', '#homeSearch, #homeSearchDesktop', function (e) {
        if (e.which === 13) {
            const keyword = $(this).val().trim();
            if (keyword !== '') {
                window.location.href = "{{ url('marketplace/search') }}?q=" + encodeURIComponent(keyword);
            }
        }
    });

});

function getGuestToken() {
    let token = localStorage.getItem('guest_token');
    if (!token) {
        token = 'guest_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('guest_token', token);
    }
    return token;
}

function updateCartBadge() {
    $.ajax({
        url: "{{ url('endpoint/cart/count') }}",
        type: 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        success: function (res) {
            if (res.count > 0) {
                $('.notification-badge').text(res.count).show();
            } else {
                $('.notification-badge').text('0');
            }
        }
    });
}

// ── Countdown Timer Flash Sale ──────────────────────────
let countdownInterval;

function startCountdown(endDate) {
    if (!endDate) {
        $('#flashSaleTimer').hide();
        return;
    }

    const endTime = new Date(endDate).getTime();
    
    function updateTimer() {
        const now = new Date().getTime();
        const distance = endTime - now;

        if (distance < 0) {
            clearInterval(countdownInterval);
            $('#flashSaleTimer').html('<span style="color:#ffc107;"><i class="fas fa-info-circle"></i> Flash Sale telah berakhir</span>');
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        $('#timerDays').text(String(days).padStart(2, '0'));
        $('#timerHours').text(String(hours).padStart(2, '0'));
        $('#timerMinutes').text(String(minutes).padStart(2, '0'));
        $('#timerSeconds').text(String(seconds).padStart(2, '0'));
        
        $('#flashSaleTimer').show();
    }

    updateTimer(); // Jalankan sekali langsung
    countdownInterval = setInterval(updateTimer, 1000);
}
</script>

<!-- Chat Kami floating (desktop only) -->
<div class="chat-float d-none d-lg-flex" id="chatFloat">
    <a href="https://wa.me/6289514760700?text=Hay%20kak%20saya%20mau%20order%20sesuatu"
       target="_blank"
       style="color:#fff; text-decoration:none; display:flex; align-items:center; gap:8px;">
        <i class="fab fa-whatsapp"></i>
        <span>Chat Kami</span>
    </a>
    <span class="close-chat" onclick="document.getElementById('chatFloat').style.display='none'">✕</span>
</div>

    <script>
    // ── Dropdown toggle (click-based, tutup klik di luar) ──
    function toggleDropdown(id) {
        var el = document.getElementById(id);
        var isOpen = el.classList.contains('open');
        // Tutup semua dropdown dulu
        document.querySelectorAll('.nd-dropdown').forEach(function(d) {
            d.classList.remove('open');
        });
        // Buka yang diklik kalau sebelumnya tertutup
        if (!isOpen) el.classList.add('open');
    }
    // Klik di luar = tutup semua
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
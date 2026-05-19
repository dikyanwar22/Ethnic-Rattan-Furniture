<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perjalanan Produk</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; padding-bottom: 80px; }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: #007bff; padding: 12px 16px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }

        /* ── Tab Navigation ── */
        .tab-nav {
            display: flex;
            background: #fff;
            border-bottom: 2px solid #e9ecef;
            overflow-x: auto;
            scrollbar-width: none;
            position: sticky;
            top: 56px;
            z-index: 90;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .tab-nav::-webkit-scrollbar { display: none; }
        .tab-btn {
            flex: 1;
            min-width: 100px;
            padding: 12px 8px 10px;
            border: none;
            background: transparent;
            font-size: 12px;
            font-weight: 600;
            color: #888;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: all .2s;
            white-space: nowrap;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }
        .tab-btn i { font-size: 16px; }
        .tab-btn.active { color: #007bff; border-bottom-color: #007bff; }
        .tab-btn .tab-count {
            background: #e8f0fe; color: #007bff;
            font-size: 10px; font-weight: 700;
            padding: 1px 7px; border-radius: 20px; min-width: 20px; text-align: center;
        }
        .tab-btn.active .tab-count { background: #007bff; color: #fff; }
        .tab-btn:hover:not(.active) { color: #555; background: #f8f9fa; }

        /* Tab khusus warna */
        .tab-btn[data-tab="dikemas"].active  { color: #f59e0b; border-bottom-color: #f59e0b; }
        .tab-btn[data-tab="dikemas"].active .tab-count { background: #f59e0b; color: #fff; }
        .tab-btn[data-tab="dikirim"].active  { color: #007bff; border-bottom-color: #007bff; }
        .tab-btn[data-tab="dikirim"].active .tab-count { background: #007bff; color: #fff; }
        .tab-btn[data-tab="diterima"].active { color: #28a745; border-bottom-color: #28a745; }
        .tab-btn[data-tab="diterima"].active .tab-count { background: #28a745; color: #fff; }
        .tab-btn[data-tab="dibatalkan"].active { color: #dc3545; border-bottom-color: #dc3545; }
        .tab-btn[data-tab="dibatalkan"].active .tab-count { background: #dc3545; color: #fff; }

        /* ── Tab Content ── */
        .tab-content-area { padding: 16px; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

        /* ── Order Card ── */
        .order-card {
            background: #fff;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            border: 1px solid #f0f0f0;
            transition: box-shadow .2s, transform .2s;
        }
        .order-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.11); transform: translateY(-2px); }

        .order-card .card-header-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #f5f5f5;
        }
        .order-card .order-code {
            font-size: 13px; font-weight: 700; color: #007bff; letter-spacing: .5px;
        }
        .order-card .order-date { font-size: 11px; color: #aaa; }

        /* Status badge */
        .status-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
        }
        .badge-dikemas  { background: #fff8e1; color: #f59e0b; }
        .badge-dikirim  { background: #e8f0fe; color: #007bff; }
        .badge-diterima { background: #e8f5e9; color: #28a745; }
        .badge-dibatalkan { background: #fde8e8; color: #dc3545; }

        /* Product list in card */
        .product-row {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 0; border-bottom: 1px solid #f8f8f8;
        }
        .product-row:last-child { border-bottom: none; }
        .product-row img {
            width: 52px; height: 52px; object-fit: cover;
            border-radius: 8px; border: 1px solid #eee; flex-shrink: 0;
        }
        .product-row .prod-name {
            font-size: 13px; font-weight: 600; color: #222;
            margin: 0 0 2px; line-height: 1.3;
        }
        .product-row .prod-qty { font-size: 11px; color: #888; margin: 0; }
        .product-row .prod-price { font-size: 13px; font-weight: 700; color: #007bff; margin-left: auto; white-space: nowrap; }

        /* Card footer */
        .card-footer-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 12px; padding-top: 12px; border-top: 1px solid #f5f5f5;
        }
        .total-label { font-size: 12px; color: #888; }
        .total-value { font-size: 15px; font-weight: 700; color: #222; }
        .btn-detail {
            background: #007bff; color: #fff; border: none; border-radius: 8px;
            padding: 7px 16px; font-size: 12px; font-weight: 700; cursor: pointer;
            transition: opacity .2s;
        }
        .btn-detail:hover { opacity: .85; }
        .btn-beli-lagi {
            background: #fff; color: #007bff; border: 1.5px solid #007bff; border-radius: 8px;
            padding: 7px 14px; font-size: 12px; font-weight: 700; cursor: pointer;
            transition: all .2s; margin-right: 8px;
        }
        .btn-beli-lagi:hover { background: #e8f0fe; }

        /* Courier info */
        .courier-info {
            display: flex; align-items: center; gap: 8px;
            background: #f8f9fa; border-radius: 8px; padding: 8px 12px;
            margin-bottom: 10px; font-size: 12px; color: #555;
        }
        .courier-info i { color: #007bff; font-size: 14px; }
        .courier-info strong { color: #222; }

        /* Empty state */
        .empty-state {
            text-align: center; padding: 50px 20px;
        }
        .empty-state .empty-icon {
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px; font-size: 32px;
        }
        .empty-state p { color: #aaa; font-size: 14px; margin-bottom: 16px; }

        /* Skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e8e8e8 50%, #f0f0f0 75%);
            background-size: 200% 100%; animation: shimmer 1.2s infinite; border-radius: 8px;
        }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom { position: fixed; bottom: 0; width: 100%; background-color: #007bff; padding: 0.2rem 0; z-index: 1000; }
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%); width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex; justify-content: center; align-items: center; color: white; font-size: 18px;
        }
        .report-button::before { content: ''; position: absolute; top: 50%; left: 50%; width: 70px; height: 70px; background-color: white; border-radius: 50%; transform: translate(-50%, -50%); z-index: -2; }
        .report-button::after  { content: ''; position: absolute; top: 50%; left: 50%; width: 58px; height: 58px; background-color: #32CD32; border-radius: 50%; transform: translate(-50%, -50%); z-index: -1; }

        @media (max-width: 991.98px) { .page-bottom-spacer { height: 80px; } }

        /* ══════════════════════════════════════
           DESKTOP (≥ 992px)
        ══════════════════════════════════════ */
        @media (min-width: 992px) {

            .top-navbar    { display: none !important; }
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            /* Navbar horizontal */
            .navbar-desktop {
                display: flex; align-items: center; background: #007bff;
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
            .navbar-desktop .nd-search .fa-search { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 13px; }
            .navbar-desktop .nd-cart { position: relative; color: #fff; flex-shrink: 0; text-decoration: none !important; }
            .navbar-desktop .nd-cart .notification-badge { position: absolute; top: -6px; right: -8px; }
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
            .nd-dropdown-menu .dd-item:hover { background: #f0f5ff; color: #007bff; }
            .nd-dropdown-menu .dd-item i.dd-icon { width: 16px; text-align: center; color: #888; font-size: 13px; }
            .nd-dropdown-menu .dd-item:hover i.dd-icon { color: #007bff; }
            .nd-dropdown-menu .dd-label { font-size: 10px; font-weight: 700; color: #aaa; text-transform: uppercase; letter-spacing: .8px; padding: 10px 16px 4px; display: block; }
            .nd-dropdown-menu .dd-divider { border-top: 1px solid #f0f0f0; margin: 4px 0; }
            .nd-dropdown-menu .dd-item.has-sub::after { content: '\f054'; font-family: 'Font Awesome 5 Free'; font-weight: 900; font-size: 10px; color: #ccc; margin-left: auto; }
            .nd-dropdown-menu .dd-submenu { position: absolute; left: 100%; top: 0; background: #fff; border-radius: 10px; box-shadow: 0 8px 28px rgba(0,0,0,0.14); min-width: 180px; display: none; padding: 6px 0; z-index: 600; }
            .nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu { display: block; animation: dropFade .15s ease; }

            /* Tab sticky di bawah navbar */
            .tab-nav { top: 56px; }

            /* Main layout */
            .desktop-main { padding: 24px; box-sizing: border-box; }

            /* Grid order cards: 2 kolom di desktop */
            .orders-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
                max-width: 1100px;
                margin: 0 auto;
            }

            /* Tab content area full */
            .tab-content-area { padding: 24px; }

            /* Card lebih lebar */
            .order-card { margin-bottom: 0; }

            /* Footer */
            .desktop-footer {
                width: 100%; background: #fff; padding: 32px 40px 0;
                border-top: 1px solid #e9ecef; margin-top: 40px;
            }
            .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; max-width: 1200px; margin: 0 auto 28px; }
            .footer-heading { font-size: 11px; font-weight: 700; color: #444; letter-spacing: 1px; margin-bottom: 12px; }
            .footer-links { list-style: none; padding: 0; margin: 0; }
            .footer-links li { font-size: 13px; color: #666; margin-bottom: 8px; }
            .footer-links a { font-size: 13px; color: #666 !important; text-decoration: none !important; transition: color .15s; }
            .footer-links a:hover { color: #007bff !important; }
            .footer-store-btn { display: inline-flex; align-items: center; gap: 10px; background: #111; color: #fff !important; border-radius: 8px; padding: 8px 14px; font-size: 13px; text-decoration: none !important; transition: opacity .2s; }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials { display: flex; gap: 14px; margin-top: 4px; }
            .footer-socials a { font-size: 20px; color: #444 !important; text-decoration: none !important; transition: color .15s; }
            .footer-socials a:hover { color: #007bff !important; }
            .footer-bottom { border-top: 1px solid #e9ecef; text-align: center; font-size: 12px; color: #aaa; padding: 16px 0 8px; margin: 0 -40px; padding-left: 40px; padding-right: 40px; }

            /* Chat float */
            .chat-float {
                position: fixed; bottom: 28px; right: 24px; z-index: 9999;
                display: flex; align-items: center; gap: 8px; background: #dc3545;
                color: #fff; border-radius: 50px; padding: 12px 20px;
                font-size: 14px; font-weight: 700; text-decoration: none !important;
                box-shadow: 0 4px 16px rgba(220,53,69,0.4); transition: opacity .2s, transform .2s;
            }
            .chat-float:hover { opacity: .9; transform: translateY(-2px); color: #fff; }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat { margin-left: 6px; font-size: 13px; opacity: .7; cursor: pointer; line-height: 1; }
            .chat-float .close-chat:hover { opacity: 1; }
        }
    </style>
</head>
<body>

    <!-- Top Navbar (mobile only) -->
    <div class="top-navbar d-lg-none">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Perjalanan Produk</span>
        <span style="width:24px;"></span>
    </div>

    <!-- Navbar Desktop -->
    <nav class="navbar-desktop d-none d-lg-flex">
        <a class="nd-brand" href="{{ url('marketplace') }}">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
        <div class="nd-divider"></div>
        <div class="nd-menu">
            <a class="nd-link" href="{{ url('marketplace') }}"><i class="fas fa-home"></i> Beranda</a>
            <a class="nd-link active" href="#"><i class="fas fa-truck"></i> Perjalanan Produk</a>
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
            <input type="search" placeholder="Cari produk..." autocomplete="off"
                   onkeypress="if(event.which==13&&this.value.trim()){window.location.href='{{ url('marketplace/search') }}?q='+encodeURIComponent(this.value.trim());}">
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
                <div style="padding:12px 16px 10px; border-bottom:1px solid #f0f0f0;">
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
        <a class="nd-cart" href="{{ url('marketplace/cart') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            <span class="notification-badge">0</span>
        </a>
    </nav>

    <!-- ── Tab Navigation ── -->
    <div class="tab-nav">
        <button class="tab-btn active" data-tab="dikemas">
            <i class="fas fa-box"></i>
            Dikemas
            <span class="tab-count" id="count-dikemas">0</span>
        </button>
        <button class="tab-btn" data-tab="dikirim">
            <i class="fas fa-truck"></i>
            Dikirim
            <span class="tab-count" id="count-dikirim">0</span>
        </button>
        <button class="tab-btn" data-tab="diterima">
            <i class="fas fa-check-circle"></i>
            Diterima
            <span class="tab-count" id="count-diterima">0</span>
        </button>
        <button class="tab-btn" data-tab="dibatalkan">
            <i class="fas fa-times-circle"></i>
            Dibatalkan
            <span class="tab-count" id="count-dibatalkan">0</span>
        </button>
    </div>

    <!-- ── Tab Content ── -->
    <main class="desktop-main">
        <div class="tab-content-area">

            <!-- Tab: Dikemas -->
            <div class="tab-pane active" id="pane-dikemas">
                <div class="orders-grid" id="list-dikemas">
                    <!-- skeleton -->
                    <div class="order-card skeleton" style="height:160px;"></div>
                    <div class="order-card skeleton" style="height:160px; opacity:.6;"></div>
                </div>
            </div>

            <!-- Tab: Dikirim -->
            <div class="tab-pane" id="pane-dikirim">
                <div class="orders-grid" id="list-dikirim"></div>
            </div>

            <!-- Tab: Diterima -->
            <div class="tab-pane" id="pane-diterima">
                <div class="orders-grid" id="list-diterima"></div>
            </div>

            <!-- Tab: Dibatalkan -->
            <div class="tab-pane" id="pane-dibatalkan">
                <div class="orders-grid" id="list-dibatalkan"></div>
            </div>

        </div>
        <div class="page-bottom-spacer"></div>
    </main>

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

    <!-- Bottom Navbar (mobile only) -->
    <nav class="navbar-custom navbar-expand bg-primary d-lg-none">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item"><a class="nav-link-custom" href="{{ url('marketplace') }}"><i class="fas fa-home fa-lg"></i><br><span>HOME</span></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-tasks fa-lg"></i><br><span>ACTIVITY</span></a></li>
            <li class="nav-item"><a class="nav-link-custom report-button" href="#"><i class="fas fa-file-alt fa-2x"></i></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-user fa-lg"></i><br><span>PROFILE</span></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-sign-out-alt fa-lg"></i><br><span>LOGOUT</span></a></li>
        </ul>
    </nav>

    <!-- Chat Kami floating (desktop only) -->
    <div class="chat-float d-none d-lg-flex" id="chatFloat">
        <i class="fab fa-whatsapp"></i>
        <span>Chat Kami</span>
        <span class="close-chat" onclick="document.getElementById('chatFloat').style.display='none'">✕</span>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

function getGuestToken() {
    let token = localStorage.getItem('guest_token');
    if (!token) {
        token = 'guest_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('guest_token', token);
    }
    return token;
}

function formatRupiah(angka) {
    if (!angka) return '0';
    return parseInt(angka).toLocaleString('id-ID');
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' });
}

// ══════════════════════════════════════════════
// RENDER KARTU PESANAN
// ══════════════════════════════════════════════
function renderOrderCard(order, tab) {

    const badgeMap = {
        dikemas  : '<span class="status-badge badge-dikemas"><i class="fas fa-box"></i> Dikemas</span>',
        dikirim  : '<span class="status-badge badge-dikirim"><i class="fas fa-truck"></i> Dikirim</span>',
        diterima : '<span class="status-badge badge-diterima"><i class="fas fa-check-circle"></i> Diterima</span>',
        dibatalkan:'<span class="status-badge badge-dibatalkan"><i class="fas fa-times-circle"></i> Dibatalkan</span>',
    };

    // Render max 2 produk, sisanya "+N lagi"
    let productsHtml = '';
    const showItems = order.items.slice(0, 2);
    showItems.forEach(function (item) {
        productsHtml += `
        <div class="product-row">
            <img src="${item.cover || 'https://placehold.co/52x52?text=Img'}" alt="${item.name}">
            <div style="flex:1; min-width:0;">
                <p class="prod-name">${item.name}</p>
                <p class="prod-qty">${item.quantity} barang</p>
            </div>
            <span class="prod-price">Rp ${formatRupiah(item.subtotal)}</span>
        </div>`;
    });
    if (order.items.length > 2) {
        productsHtml += `<p style="font-size:12px; color:#aaa; margin:6px 0 0; text-align:center;">+${order.items.length - 2} produk lainnya</p>`;
    }

    // Kurir info (jika ada)
    let courierHtml = '';
    if (order.courier_name) {
        courierHtml = `
        <div class="courier-info">
            <i class="fas fa-shipping-fast"></i>
            <span>${order.courier_name} <strong>${order.courier_service || ''}</strong></span>
            ${order.resi ? `<span style="margin-left:auto; font-weight:700; color:#007bff; font-size:11px;">${order.resi}</span>` : ''}
        </div>`;
    }

    // Tombol aksi sesuai tab
    let actionHtml = '';
    if (tab === 'dikemas') {
        actionHtml = `<button class="btn-detail" onclick="bukaDetail('${order.order_code}')">Lacak Pesanan</button>`;
    } else if (tab === 'dikirim') {
        actionHtml = `
            <button class="btn-beli-lagi" onclick="konfirmasiTerima('${order.order_code}')">Konfirmasi Terima</button>
            <button class="btn-detail" onclick="bukaDetail('${order.order_code}')">Lacak</button>`;
    } else if (tab === 'diterima') {
        actionHtml = `
            <button class="btn-beli-lagi">Beli Lagi</button>
            <button class="btn-detail" onclick="bukaDetail('${order.order_code}')">Detail</button>`;
    } else if (tab === 'dibatalkan') {
        actionHtml = `<button class="btn-detail" onclick="bukaDetail('${order.order_code}')">Lihat Detail</button>`;
    }

    return `
    <div class="order-card">
        <div class="card-header-row">
            <div>
                <div class="order-code">${order.order_code}</div>
                <div class="order-date"><i class="fas fa-calendar-alt" style="font-size:10px;"></i> ${formatDate(order.created_at)}</div>
            </div>
            ${badgeMap[tab] || ''}
        </div>
        ${courierHtml}
        <div>${productsHtml}</div>
        <div class="card-footer-row">
            <div>
                <div class="total-label">Total Pembayaran</div>
                <div class="total-value">Rp ${formatRupiah(order.total_price)}</div>
            </div>
            <div>${actionHtml}</div>
        </div>
    </div>`;
}

function bukaDetail(orderCode) {
    window.location.href = '{{ url("marketplace/track-order") }}?code=' + encodeURIComponent(orderCode);
}

// ══════════════════════════════════════════════
// EMPTY STATE
// ══════════════════════════════════════════════
const emptyConfig = {
    dikemas  : { icon:'📦', color:'#fff8e1', label:'Belum ada pesanan yang sedang dikemas' },
    dikirim  : { icon:'🚚', color:'#e8f0fe', label:'Belum ada pesanan yang sedang dikirim' },
    diterima : { icon:'✅', color:'#e8f5e9', label:'Belum ada pesanan yang sudah diterima' },
    dibatalkan:{ icon:'❌', color:'#fde8e8', label:'Belum ada pesanan yang dibatalkan' },
};

function renderEmpty(tab) {
    const cfg = emptyConfig[tab];
    return `
    <div style="grid-column:1/-1;">
        <div class="empty-state">
            <div class="empty-icon" style="background:${cfg.color}; font-size:36px;">${cfg.icon}</div>
            <p>${cfg.label}</p>
            <a href="{{ url('marketplace') }}" class="btn btn-primary btn-sm px-4">
                <i class="fas fa-store mr-1"></i> Mulai Belanja
            </a>
        </div>
    </div>`;
}

// ══════════════════════════════════════════════
// LOAD DATA PESANAN PER TAB
// ══════════════════════════════════════════════
const loaded = { dikemas: false, dikirim: false, diterima: false, dibatalkan: false };

const statusMap = {
    dikemas  : 'confirmed',
    dikirim  : 'shipping',
    diterima : 'delivered',
    dibatalkan:'cancelled',
};

function loadTab(tab) {
    if (loaded[tab]) return;
    loaded[tab] = true;

    const listEl = $('#list-' + tab);

    // Skeleton
    listEl.html(`
        <div class="order-card skeleton" style="height:160px;"></div>
        <div class="order-card skeleton" style="height:160px; opacity:.6;"></div>
    `);

    $.ajax({
        url : "{{ url('endpoint/my-orders') }}",
        type: 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        data: { status: statusMap[tab] },
        success: function (res) {
            const orders = res.data || [];
            $('#count-' + tab).text(orders.length);
            if (orders.length === 0) {
                listEl.html(renderEmpty(tab));
                return;
            }
            let html = '';
            orders.forEach(function (order) {
                html += renderOrderCard(order, tab);
            });
            listEl.html(html);
        },
        error: function () {
            listEl.html(`<div style="grid-column:1/-1;"><div class="empty-state"><p class="text-danger">Gagal memuat data. Coba refresh halaman.</p></div></div>`);
        }
    });
}

// ══════════════════════════════════════════════
// KONFIRMASI TERIMA
// ══════════════════════════════════════════════
function konfirmasiTerima(orderCode) {
    Swal.fire({
        icon:'question', title:'Konfirmasi Penerimaan',
        text:'Apakah pesanan sudah kamu terima dengan baik?',
        showCancelButton:true, confirmButtonText:'Ya, Sudah Diterima',
        cancelButtonText:'Belum', confirmButtonColor:'#28a745',
    }).then(function (result) {
        if (!result.isConfirmed) return;
        $.ajax({
            url : "{{ url('endpoint/order/confirm-received') }}",
            type: 'POST',
            headers: { 'X-Guest-Token': getGuestToken(), 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            data: { order_code: orderCode },
            success: function () {
                Swal.fire({ icon:'success', title:'Terima kasih!', text:'Pesanan telah dikonfirmasi diterima.', showConfirmButton:false, timer:1500 })
                .then(function () {
                    // Reload tab dikirim & diterima
                    loaded.dikirim  = false;
                    loaded.diterima = false;
                    loadTab('dikirim');
                    loadTab('diterima');
                });
            },
            error: function () {
                Swal.fire({ icon:'error', title:'Gagal', text:'Gagal konfirmasi. Coba lagi.' });
            }
        });
    });
}

$(document).ready(function () {

    // Load tab pertama (dikemas) langsung
    loadTab('dikemas');

    // Tab click
    $('.tab-btn').on('click', function () {
        const tab = $(this).data('tab');
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        $('.tab-pane').removeClass('active');
        $('#pane-' + tab).addClass('active');
        loadTab(tab);
    });

    // Cek URL param tab
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam  = urlParams.get('tab');
    if (tabParam && ['dikemas','dikirim','diterima','dibatalkan'].includes(tabParam)) {
        $('.tab-btn[data-tab="' + tabParam + '"]').trigger('click');
    }

// Auto-fetch jika ada ?code= di URL (tanpa perlu input no HP)
const urlCode = new URLSearchParams(window.location.search).get('code');
if (urlCode) {
    // Isi input order code
    $('.input-order-code').val(urlCode.toUpperCase());

    // Langsung hit endpoint tanpa phone
    const isMobile = $(window).width() < 992;
    const btn = isMobile ? $('.btn-track-mobile') : $('.btn-track-desktop');
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memuat...');

    $.ajax({
        url : "{{ url('endpoint/track-order') }}",
        type: 'GET',
        data: { order_code: urlCode },   // ← tanpa phone
        success: function (res) {
            if (!res.success) {
                Swal.fire({ icon:'error', title:'Tidak Ditemukan', text: res.message, confirmButtonColor:'#007bff' });
                return;
            }
            if (isMobile) {
                fillResult(res, '');
                $('#result-section').show();
                $('html,body').animate({ scrollTop: $('#result-section').offset().top - 80 }, 400);
            } else {
                fillResult(res, '-d');
                $('#result-section-desktop').show();
                $('html,body').animate({ scrollTop: $('#result-section-desktop').offset().top - 100 }, 400);
            }
        },
        error: function () {
            Swal.fire({ icon:'error', title:'Gagal', text:'Data pesanan tidak ditemukan.', confirmButtonColor:'#007bff' });
        },
        complete: function () {
            btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Lacak Pesanan');
        }
    });
}

});

// ── Dropdown navbar desktop ──────────────────
function toggleDropdown(id) {
    var el = document.getElementById(id);
    var isOpen = el.classList.contains('open');
    document.querySelectorAll('.nd-dropdown').forEach(function(d){ d.classList.remove('open'); });
    if (!isOpen) el.classList.add('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nd-dropdown')) {
        document.querySelectorAll('.nd-dropdown').forEach(function(d){ d.classList.remove('open'); });
    }
});
</script>
</body>
</html>
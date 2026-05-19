<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan</title>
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

        /* ── Mobile wrapper ── */
        .wrapper { max-width: 480px; margin: 0 auto; padding: 16px; padding-bottom: 70px; }

        /* ── Search Card ── */
        .search-card {
            background: #fff; border-radius: 16px; padding: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07); margin-bottom: 16px;
            border: 1px solid #f0f0f0;
        }
        .search-card .card-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .search-card .card-icon i { font-size: 24px; color: #fff; }
        .search-card h6 { text-align: center; font-weight: 700; color: #222; margin-bottom: 4px; }
        .search-card p { text-align: center; font-size: 12px; color: #888; margin-bottom: 16px; }

        .form-control { border-radius: 8px; font-size: 14px; border: 1.5px solid #e0e0e0; }
        .form-control:focus { border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1); }
        label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 4px; }

        .btn-track {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff; border: none; border-radius: 10px; padding: 12px;
            font-size: 14px; font-weight: 700; width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.25);
        }
        .btn-track:disabled { opacity: 0.6; }

        /* ── Section card ── */
        .section-card {
            background: #fff; border-radius: 12px; padding: 16px;
            margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border: 1px solid #f0f0f0;
        }
        .section-title {
            font-size: 12px; font-weight: 700; color: #888;
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;
        }

        /* ── Order code box ── */
        .order-code-box {
            background: #f0f8ff; border: 1.5px dashed #007bff;
            border-radius: 10px; padding: 10px 16px; text-align: center; margin-bottom: 14px;
        }
        .order-code-label { font-size: 11px; color: #888; margin: 0 0 2px; }
        .order-code-value { font-size: 18px; font-weight: 800; color: #007bff; letter-spacing: 1px; }

        /* ── Info row ── */
        .info-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px; color: #444; }
        .info-row .label { color: #888; }
        .info-row .value { font-weight: 600; text-align: right; max-width: 60%; }

        /* ── Timeline ── */
        .timeline { position: relative; padding: 8px 0; }
        .timeline-item { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 0; position: relative; }
        .timeline-item:not(:last-child)::after {
            content: ''; position: absolute; left: 19px; top: 40px;
            width: 2px; height: calc(100% - 10px); background: #e0e0e0; z-index: 0;
        }
        .timeline-item.done-step:not(:last-child)::after { background: #007bff; }
        .timeline-dot {
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 15px; position: relative; z-index: 1;
            border: 2px solid #e0e0e0; background: #f8f9fa; color: #ccc;
        }
        .timeline-dot.active { border-color: transparent; color: #fff; box-shadow: 0 3px 10px rgba(0,0,0,0.15); }
        .timeline-dot.passed { border-color: #007bff; background: #e8f4ff; color: #007bff; }
        .timeline-content { padding: 8px 0 20px; flex: 1; }
        .timeline-content .tl-label { font-size: 14px; font-weight: 700; color: #222; margin: 0 0 2px; }
        .timeline-content .tl-label.inactive { color: #bbb; font-weight: 500; }
        .timeline-content .tl-desc { font-size: 12px; color: #888; margin: 0; }
        .timeline-content .tl-badge {
            display: inline-block; padding: 2px 10px; border-radius: 20px;
            font-size: 10px; font-weight: 700; margin-top: 4px;
        }

        /* ── Order item ── */
        .order-item { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f0f0f0; }
        .order-item:last-child { border-bottom: none; }
        .order-item img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
        .order-item .item-name { font-size: 13px; font-weight: 600; color: #222; margin: 0 0 2px; }
        .order-item .item-qty { font-size: 11px; color: #888; margin: 0; }
        .order-item .item-price { font-size: 13px; font-weight: 700; color: #007bff; margin-left: auto; white-space: nowrap; }
        .total-row {
            display: flex; justify-content: space-between; font-size: 15px; font-weight: 700; color: #222;
            border-top: 1px solid #eee; padding-top: 10px; margin-top: 6px;
        }

        #result-section { display: none; }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom { position: fixed; bottom: 0; width: 100%; background-color: #007bff; padding: 0.2rem 0; z-index: 1000; }
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%); width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex; justify-content: center; align-items: center; color: white; font-size: 18px;
        }
        .report-button::before {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 70px; height: 70px; background-color: white; border-radius: 50%; transform: translate(-50%, -50%); z-index: -2;
        }
        .report-button::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 58px; height: 58px; background-color: #32CD32; border-radius: 50%; transform: translate(-50%, -50%); z-index: -1;
        }

        /* ── Mobile spacer ── */
        @media (max-width: 991.98px) { .page-bottom-spacer { height: 80px; } }

        /* ══════════════════════════════════════
           DESKTOP (≥ 992px)
        ══════════════════════════════════════ */
        @media (min-width: 992px) {

            .top-navbar    { display: none !important; }
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }
            .wrapper { display: none !important; }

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
            .navbar-desktop .nd-search .fa-search {
                position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 13px;
            }
            .navbar-desktop .nd-cart { position: relative; color: #fff; flex-shrink: 0; text-decoration: none !important; }
            .navbar-desktop .nd-cart .notification-badge { position: absolute; top: -6px; right: -8px; }
            .navbar-desktop .nd-divider { width: 1px; height: 24px; background: rgba(255,255,255,0.3); flex-shrink: 0; }
            .notification-badge {
                position: absolute; top: -5px; right: -5px; background: red; color: white;
                font-size: 12px; width: 18px; height: 18px; border-radius: 50%;
                display: flex; align-items: center; justify-content: center;
            }

            /* Dropdown */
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

            /* Desktop main */
            .desktop-main { padding: 24px; box-sizing: border-box; }

            /* Search card centered */
            .desktop-search-card { max-width: 520px; margin: 0 auto 24px; }

            /* Grid hasil dua kolom */
            .result-grid {
                display: grid; grid-template-columns: 1fr 1fr;
                gap: 20px; max-width: 900px; margin: 0 auto;
            }
            .result-grid .col-left { display: flex; flex-direction: column; gap: 12px; }
            .result-grid .col-right { display: flex; flex-direction: column; gap: 12px; }
            .result-grid .section-card { margin-bottom: 0; }
            .result-grid .full-col { grid-column: 1 / -1; }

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
            .footer-store-btn {
                display: inline-flex; align-items: center; gap: 10px; background: #111;
                color: #fff !important; border-radius: 8px; padding: 8px 14px;
                font-size: 13px; text-decoration: none !important; transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials { display: flex; gap: 14px; margin-top: 4px; }
            .footer-socials a { font-size: 20px; color: #444 !important; text-decoration: none !important; transition: color .15s; }
            .footer-socials a:hover { color: #007bff !important; }
            .footer-bottom {
                border-top: 1px solid #e9ecef; text-align: center; font-size: 12px; color: #aaa;
                padding: 16px 0 8px; margin: 0 -40px; padding-left: 40px; padding-right: 40px;
            }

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
        <span class="title">Lacak Pesanan</span>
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
            <a class="nd-link active" href="#"><i class="fas fa-search"></i> Lacak Pesanan</a>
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

    <!-- ══════════════════ MOBILE ══════════════════ -->
    <div class="wrapper d-lg-none">
        <div class="search-card">
            <div class="card-icon"><i class="fas fa-search"></i></div>
            <h6>Lacak Pesanan Kamu</h6>
            <p>Masukkan kode pesanan dan nomor HP yang digunakan saat checkout</p>
            <div class="form-group mb-3">
                <label>Kode Pesanan <span class="text-danger">*</span></label>
                <input type="text" class="form-control input-order-code" placeholder="Contoh: ORD-20260504-ABC12" style="text-transform:uppercase; letter-spacing:1px;">
            </div>
            <div class="form-group mb-3">
                <label>Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;"><i class="fas fa-phone"></i></span>
                    </div>
                    <input type="tel" class="form-control input-phone" placeholder="08xxxxxxxxxx" style="border-radius:0 8px 8px 0;">
                </div>
            </div>
            <button class="btn-track btn-track-mobile"><i class="fas fa-search mr-1"></i> Lacak Pesanan</button>
        </div>

        <div id="result-section">
            <div class="section-card">
                <div class="order-code-box">
                    <p class="order-code-label">Kode Pesanan</p>
                    <div class="order-code-value" id="res-order-code"></div>
                </div>
                <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>
                <div class="info-row"><span class="label">Nama</span><span class="value" id="res-name"></span></div>
                <div class="info-row"><span class="label">No. HP</span><span class="value" id="res-phone"></span></div>
                <div class="info-row"><span class="label">Alamat</span><span class="value" id="res-address"></span></div>
                <div id="res-notes-row" class="info-row" style="display:none;"><span class="label">Catatan</span><span class="value" id="res-notes"></span></div>
                <div class="info-row"><span class="label">Tanggal Order</span><span class="value" id="res-date"></span></div>
            </div>
            <div class="section-card">
                <div class="section-title"><i class="fas fa-shipping-fast mr-1"></i> Status Pengiriman</div>
                <div class="timeline" id="status-timeline"></div>
            </div>
            <div class="section-card">
                <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>
                <div id="res-items"></div>
                <div class="total-row"><span>Total Pembayaran</span><span style="color:#007bff;" id="res-total"></span></div>
            </div>
            <a href="{{ url('/') }}" class="d-block text-center text-decoration-none mb-2"
               style="background:linear-gradient(135deg,#007bff,#0056b3); color:#fff; border-radius:12px; padding:13px; font-size:14px; font-weight:700; box-shadow:0 4px 12px rgba(0,123,255,0.3);">
                <i class="fas fa-store mr-1"></i> Belanja Lagi
            </a>
        </div>
        <div class="page-bottom-spacer"></div>
    </div>

    <!-- ══════════════════ DESKTOP ══════════════════ -->
    <main class="desktop-main d-none d-lg-block">

        <div class="search-card desktop-search-card">
            <div class="card-icon"><i class="fas fa-search"></i></div>
            <h6>Lacak Pesanan Kamu</h6>
            <p>Masukkan kode pesanan dan nomor HP yang digunakan saat checkout</p>
            <div class="form-group mb-3">
                <label>Kode Pesanan <span class="text-danger">*</span></label>
                <input type="text" class="form-control input-order-code" placeholder="Contoh: ORD-20260504-ABC12" style="text-transform:uppercase; letter-spacing:1px;">
            </div>
            <div class="form-group mb-3">
                <label>Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;"><i class="fas fa-phone"></i></span>
                    </div>
                    <input type="tel" class="form-control input-phone" placeholder="08xxxxxxxxxx" style="border-radius:0 8px 8px 0;">
                </div>
            </div>
            <button class="btn-track btn-track-desktop"><i class="fas fa-search mr-1"></i> Lacak Pesanan</button>
        </div>

        <div id="result-section-desktop" style="display:none;">
            <div class="result-grid">
                <div class="col-left">
                    <div class="section-card">
                        <div class="order-code-box">
                            <p class="order-code-label">Kode Pesanan</p>
                            <div class="order-code-value" id="res-order-code-d"></div>
                        </div>
                        <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>
                        <div class="info-row"><span class="label">Nama</span><span class="value" id="res-name-d"></span></div>
                        <div class="info-row"><span class="label">No. HP</span><span class="value" id="res-phone-d"></span></div>
                        <div class="info-row"><span class="label">Alamat</span><span class="value" id="res-address-d"></span></div>
                        <div id="res-notes-row-d" class="info-row" style="display:none;"><span class="label">Catatan</span><span class="value" id="res-notes-d"></span></div>
                        <div class="info-row"><span class="label">Tanggal Order</span><span class="value" id="res-date-d"></span></div>
                    </div>
                    <div class="section-card">
                        <div class="section-title"><i class="fas fa-shipping-fast mr-1"></i> Status Pengiriman</div>
                        <div class="timeline" id="status-timeline-d"></div>
                    </div>
                </div>
                <div class="col-right">
                    <div class="section-card">
                        <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>
                        <div id="res-items-d"></div>
                        <div class="total-row"><span>Total Pembayaran</span><span style="color:#007bff;" id="res-total-d"></span></div>
                    </div>
                </div>
                <div class="full-col">
                    <a href="{{ url('/') }}" class="d-block text-center text-decoration-none"
                       style="background:linear-gradient(135deg,#007bff,#0056b3); color:#fff; border-radius:12px; padding:13px; font-size:14px; font-weight:700; box-shadow:0 4px 12px rgba(0,123,255,0.3);">
                        <i class="fas fa-store mr-1"></i> Belanja Lagi
                    </a>
                </div>
            </div>
        </div>

        <div class="page-bottom-spacer d-none"></div>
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

function formatRupiah(angka) {
    if (!angka) return '0';
    return parseInt(angka).toLocaleString('id-ID');
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric', hour:'2-digit', minute:'2-digit' });
}

function renderTimeline(order, trackings, allSteps, statusOrder, targetId) {
    const currentStatus = order.status;
    if (currentStatus === 'cancelled') {
        $('#' + targetId).html(`
            <div class="timeline-item">
                <div class="timeline-dot active" style="background:#dc3545;"><i class="fas fa-times-circle"></i></div>
                <div class="timeline-content">
                    <p class="tl-label">Pesanan Dibatalkan</p>
                    <p class="tl-desc">Pesanan ini telah dibatalkan oleh admin</p>
                    <span class="tl-badge" style="background:#fde8e8; color:#dc3545;">Dibatalkan</span>
                </div>
            </div>`);
        return;
    }
    const trackingMap = {};
    trackings.forEach(function (t) { trackingMap[t.status] = t; });
    const currentIdx = statusOrder.indexOf(currentStatus);
    let html = '';
    statusOrder.forEach(function (status, idx) {
        const step      = allSteps[status];
        const tracked   = trackingMap[status] || null;
        const isPassed  = idx < currentIdx;
        const isActive  = idx === currentIdx;
        const isInactive = idx > currentIdx;
        let dotClass = '', dotStyle = '', labelClass = '';
        if (isActive) { dotClass = 'active'; dotStyle = `background:${step.color};`; }
        else if (isPassed) { dotClass = 'passed'; }
        if (isInactive) labelClass = 'inactive';
        const itemClass = (isPassed || isActive) ? 'done-step' : '';
        let desc = 'Menunggu...', dateStr = '', actor = '';
        if (status === 'pending') {
            desc = 'Pesanan masuk dan menunggu konfirmasi dari penjual';
            dateStr = formatDate(order.created_at); actor = 'Sistem';
        } else if (tracked) {
            desc = tracked.description; dateStr = formatDate(tracked.created_at); actor = tracked.actor || 'Admin';
        }
        let badge = '';
        if (isActive) badge = `<span class="tl-badge" style="background:${step.color}22; color:${step.color};">● ${step.label}</span>`;
        else if (isPassed) badge = `<span class="tl-badge" style="background:#e8f4ff; color:#007bff;">✓ Selesai</span>`;
        let meta = '';
        if ((isActive || isPassed) && dateStr) {
            meta = `<small style="color:#aaa;font-size:11px;display:block;margin-top:3px;"><i class="fas fa-clock" style="font-size:10px;"></i> ${dateStr} &nbsp;·&nbsp; <i class="fas fa-user" style="font-size:10px;"></i> ${actor}</small>`;
        }
        html += `<div class="timeline-item ${itemClass}"><div class="timeline-dot ${dotClass}" style="${dotStyle}"><i class="${step.icon}"></i></div><div class="timeline-content"><p class="tl-label ${labelClass}">${step.label}</p><p class="tl-desc">${desc}</p>${badge}${meta}</div></div>`;
    });
    $('#' + targetId).html(html);
}

function fillResult(res, suffix) {
    const order = res.order, items = res.items;
    $('#res-order-code' + suffix).text(order.order_code);
    $('#res-name' + suffix).text(order.customer_name);
    $('#res-phone' + suffix).text(order.customer_phone);
    $('#res-address' + suffix).text(order.customer_address);
    $('#res-date' + suffix).text(formatDate(order.created_at));
    $('#res-total' + suffix).text('Rp ' + formatRupiah(order.total_price));
    if (order.notes) { $('#res-notes' + suffix).text(order.notes); $('#res-notes-row' + suffix).show(); }
    else { $('#res-notes-row' + suffix).hide(); }
    const timelineId = suffix === '-d' ? 'status-timeline-d' : 'status-timeline';
    renderTimeline(order, res.trackings, res.all_steps, res.status_order, timelineId);
    let itemsHtml = '';
    items.forEach(function (item) {
        const cover = item.product_cover || 'https://placehold.co/50x50?text=No+Img';
        itemsHtml += `<div class="order-item"><img src="${cover}" alt="${item.product_name}"><div style="flex:1;min-width:0;"><p class="item-name">${item.product_name}</p><p class="item-qty">${item.quantity} x Rp ${formatRupiah(item.price)}</p></div><span class="item-price">Rp ${formatRupiah(item.price * item.quantity)}</span></div>`;
    });
    $('#res-items' + suffix).html(itemsHtml);
}

function doTrack(btn, isMobile) {
    const orderCodeVal = isMobile ? $('.wrapper .input-order-code').val().trim() : $('.desktop-main .input-order-code').val().trim();
    const phone        = isMobile ? $('.wrapper .input-phone').val().trim()      : $('.desktop-main .input-phone').val().trim();
    if (!orderCodeVal) {
        Swal.fire({ icon:'warning', title:'Lengkapi Data', text:'Kode pesanan', confirmButtonColor:'#007bff' });
        return;
    }
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mencari...');
    $('#result-section').hide();
    $('#result-section-desktop').hide();
    $.ajax({
        url: "{{ url('endpoint/track-order') }}", type: 'GET',
        data: { order_code: orderCodeVal, phone: phone },
        success: function (res) {
            if (!res.success) {
                Swal.fire({ icon:'error', title:'Tidak Ditemukan', text:res.message, confirmButtonColor:'#007bff' });
                return;
            }
            if (isMobile) {
                fillResult(res, '');
                $('#result-section').show();
                $('html, body').animate({ scrollTop: $('#result-section').offset().top - 80 }, 400);
            } else {
                fillResult(res, '-d');
                $('#result-section-desktop').show();
                $('html, body').animate({ scrollTop: $('#result-section-desktop').offset().top - 100 }, 400);
            }
        },
        error: function (xhr) {
            let msg = 'Pesanan tidak ditemukan.';
            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            Swal.fire({ icon:'error', title:'Tidak Ditemukan', text:msg, confirmButtonColor:'#007bff' });
        },
        complete: function () { btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Lacak Pesanan'); }
    });
}

$(document).ready(function () {
    $(document).on('click', '.btn-track-mobile',  function () { doTrack($(this), true);  });
    $(document).on('click', '.btn-track-desktop', function () { doTrack($(this), false); });
    $(document).on('keypress', '.input-order-code, .input-phone', function (e) {
        if (e.which === 13) {
            const isMobile = $(this).closest('.wrapper').length > 0;
            doTrack(isMobile ? $('.btn-track-mobile') : $('.btn-track-desktop'), isMobile);
        }
    });
    $(document).on('input', '.input-order-code', function () { $(this).val($(this).val().toUpperCase()); });


    // ── AUTO FILL & FETCH jika ada ?code= di URL ──────────────────────
    const urlCode = new URLSearchParams(window.location.search).get('code');
    if (urlCode) {
        // Isi semua input order code (mobile & desktop sekaligus)
        $('.input-order-code').val(urlCode.toUpperCase());

        // Tentukan mobile/desktop lalu trigger fetch
        const isMobile = $(window).width() < 992;
        const btn = isMobile ? $('.btn-track-mobile') : $('.btn-track-desktop');
        doTrack(btn, isMobile);
    }
    // ──────────────────────────────────────────────────────────────────

});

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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Barang</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f6f9; padding-bottom: 80px; font-family: 'Segoe UI', sans-serif; }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: #007bff; padding: 12px 16px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }
        .top-navbar .action-btn {
            color: white; font-size: 12px; text-decoration: none;
            background: rgba(255,255,255,0.2); padding: 4px 10px;
            border-radius: 6px; font-weight: 500;
        }

        /* ── Filter Tabs ── */
        .filter-tabs {
            background: white; border-radius: 12px; padding: 8px;
            margin-bottom: 16px; display: flex; gap: 6px; overflow-x: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05); scrollbar-width: none;
        }
        .filter-tabs::-webkit-scrollbar { display: none; }
        .filter-tab {
            flex-shrink: 0; text-align: center; padding: 8px 14px;
            border-radius: 8px; font-size: 12px; font-weight: 600;
            color: #666; border: none; background: transparent;
            cursor: pointer; transition: all 0.2s; white-space: nowrap;
        }
        .filter-tab.active { background: #007bff; color: white; }
        .filter-tab:hover:not(.active) { background: #f0f0f0; }
        .filter-tab .badge {
            margin-left: 4px; font-size: 10px; padding: 2px 6px;
        }

        /* ── Return Card ── */
        .return-card {
            background: #fff; border-radius: 12px; padding: 14px;
            margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border-left: 4px solid transparent; position: relative;
            transition: all 0.2s;
        }
        .return-card.status-pending  { border-left-color: #ffc107; }
        .return-card.status-diproses { border-left-color: #17a2b8; }
        .return-card.status-disetujui{ border-left-color: #28a745; }
        .return-card.status-ditolak  { border-left-color: #dc3545; }
        .return-card.status-selesai  { border-left-color: #6c757d; }

        .return-card-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 10px;
        }
        .return-id { font-size: 12px; color: #999; }
        .return-date { font-size: 11px; color: #bbb; }

        .status-badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; font-weight: 700; padding: 4px 10px;
            border-radius: 20px; letter-spacing: 0.3px;
        }
        .status-badge.pending   { background: #fff3cd; color: #856404; }
        .status-badge.diproses  { background: #d1ecf1; color: #0c5460; }
        .status-badge.disetujui { background: #d4edda; color: #155724; }
        .status-badge.ditolak   { background: #f8d7da; color: #721c24; }
        .status-badge.selesai   { background: #e9ecef; color: #495057; }

        .return-product {
            display: flex; align-items: center; gap: 12px; margin-bottom: 10px;
        }
        .product-thumb {
            width: 56px; height: 56px; border-radius: 8px; object-fit: cover;
            background: #f0f0f0; flex-shrink: 0; display: flex;
            align-items: center; justify-content: center; color: #ccc; font-size: 22px;
        }
        .product-info { flex: 1; min-width: 0; }
        .product-name {
            font-size: 14px; font-weight: 600; color: #222;
            margin: 0 0 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .product-qty { font-size: 12px; color: #888; margin: 0 0 3px; }
        .product-price { font-size: 13px; font-weight: 700; color: #007bff; margin: 0; }

        .return-reason {
            font-size: 12px; color: #666; background: #f8f9fa;
            border-radius: 8px; padding: 8px 12px; margin-bottom: 10px;
            border-left: 3px solid #dee2e6; line-height: 1.5;
        }
        .return-reason strong { color: #444; }

        .return-actions {
            display: flex; gap: 8px; flex-wrap: wrap;
        }
        .btn-action {
            flex: 1; min-width: 100px; padding: 8px 12px; border-radius: 8px;
            font-size: 12px; font-weight: 600; border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            transition: all 0.2s;
        }
        .btn-detail  { background: #e9f3ff; color: #007bff; }
        .btn-detail:hover  { background: #007bff; color: white; }
        .btn-cancel  { background: #fce8e8; color: #dc3545; }
        .btn-cancel:hover  { background: #dc3545; color: white; }
        .btn-chat    { background: #e8f5e9; color: #28a745; }
        .btn-chat:hover    { background: #28a745; color: white; }
        .btn-track   { background: #fff3cd; color: #856404; }
        .btn-track:hover   { background: #ffc107; color: #856404; }

        /* ── Empty State ── */
        .empty-state {
            text-align: center; padding: 60px 20px;
            background: white; border-radius: 12px; margin-top: 20px;
        }
        .empty-state i { font-size: 64px; color: #ddd; margin-bottom: 16px; }
        .empty-state h5 { font-size: 16px; font-weight: 600; color: #666; margin-bottom: 8px; }
        .empty-state p  { font-size: 13px; color: #999; }

        /* ── FAB Button (mobile) ── */
        .fab-btn {
            position: fixed; bottom: 90px; right: 16px; z-index: 500;
            background: #007bff; color: white; border: none; border-radius: 50px;
            padding: 12px 20px; font-size: 14px; font-weight: 600;
            box-shadow: 0 4px 16px rgba(0,123,255,0.4);
            display: flex; align-items: center; gap: 8px; cursor: pointer;
            transition: all 0.2s;
        }
        .fab-btn:hover { background: #0069d9; transform: translateY(-2px); }

        /* ── Summary Banner ── */
        .summary-banner {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;
            margin-bottom: 16px;
        }
        .summary-item {
            background: white; border-radius: 12px; padding: 12px;
            text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .summary-item .sum-number { font-size: 22px; font-weight: 800; color: #222; line-height: 1; }
        .summary-item .sum-label  { font-size: 10px; color: #999; margin-top: 4px; font-weight: 500; }
        .summary-item.yellow .sum-number { color: #ffc107; }
        .summary-item.blue   .sum-number { color: #17a2b8; }
        .summary-item.green  .sum-number { color: #28a745; }

        /* ── Step Tracker ── */
        .step-tracker {
            display: flex; align-items: flex-start; gap: 0; margin: 12px 0 8px;
        }
        .step-item {
            flex: 1; display: flex; flex-direction: column; align-items: center;
            position: relative;
        }
        .step-item:not(:last-child)::after {
            content: ''; position: absolute; top: 10px; left: 50%;
            width: 100%; height: 2px; background: #dee2e6; z-index: 0;
        }
        .step-item.done:not(:last-child)::after { background: #007bff; }
        .step-dot {
            width: 20px; height: 20px; border-radius: 50%; border: 2px solid #dee2e6;
            background: white; display: flex; align-items: center; justify-content: center;
            font-size: 10px; z-index: 1; transition: all 0.3s;
        }
        .step-item.done .step-dot   { background: #007bff; border-color: #007bff; color: white; }
        .step-item.active .step-dot { background: #ffc107; border-color: #ffc107; color: white; }
        .step-label { font-size: 9px; color: #bbb; margin-top: 4px; text-align: center; line-height: 1.2; }
        .step-item.done .step-label   { color: #007bff; font-weight: 600; }
        .step-item.active .step-label { color: #ffc107; font-weight: 600; }

        /* ── Modal Form ── */
        .modal-form-group { margin-bottom: 14px; }
        .modal-form-group label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 6px; display: block; }
        .modal-form-group input,
        .modal-form-group select,
        .modal-form-group textarea {
            width: 100%; padding: 10px 12px; border: 1.5px solid #dee2e6;
            border-radius: 8px; font-size: 13px; color: #333;
            transition: border-color 0.2s; outline: none;
            font-family: 'Segoe UI', sans-serif;
        }
        .modal-form-group input:focus,
        .modal-form-group select:focus,
        .modal-form-group textarea:focus { border-color: #007bff; }
        .modal-form-group textarea { resize: vertical; min-height: 80px; }

        .upload-area {
            border: 2px dashed #dee2e6; border-radius: 10px; padding: 20px;
            text-align: center; cursor: pointer; transition: all 0.2s;
            background: #fafafa;
        }
        .upload-area:hover { border-color: #007bff; background: #f0f7ff; }
        .upload-area i { font-size: 28px; color: #ccc; margin-bottom: 8px; }
        .upload-area p { font-size: 12px; color: #999; margin: 0; }
        .upload-area small { font-size: 11px; color: #bbb; }

        .preview-images { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
        .preview-img {
            width: 64px; height: 64px; border-radius: 8px; object-fit: cover;
            border: 2px solid #dee2e6; position: relative;
        }
        .preview-img-wrap { position: relative; }
        .preview-img-wrap .remove-img {
            position: absolute; top: -6px; right: -6px; width: 18px; height: 18px;
            border-radius: 50%; background: #dc3545; color: white; border: none;
            font-size: 10px; display: flex; align-items: center; justify-content: center;
            cursor: pointer; padding: 0;
        }

        /* ── Bottom Navbar (mobile) ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0; z-index: 1000;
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
            body { padding-left: 10px; padding-right: 10px; }
        }

        /* ══════════════════════════════
           DESKTOP (≥ 992px)
        ══════════════════════════════ */
        @media (min-width: 992px) {
            .top-navbar    { display: none !important; }
            .navbar-custom { display: none !important; }
            .fab-btn       { bottom: 32px; right: 32px; }
            body { padding-bottom: 0 !important; }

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

            .desktop-main {
                padding: 20px; box-sizing: border-box;
                max-width: 860px; margin: 0 auto;
            }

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

            @media (max-width: 991.98px) {
                .page-bottom-spacer { height: 80px; }
            }
        }
    </style>
</head>
<body>

    <!-- Top Navbar (mobile only) -->
    <div class="top-navbar d-lg-none">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Pengembalian Barang</span>
        <a href="#" class="action-btn" onclick="openAjukanForm(event)">
            <i class="fas fa-plus"></i> Ajukan
        </a>
    </div>

    <!-- Navbar Desktop -->
    <nav class="navbar-desktop d-none d-lg-flex">
        <a class="nd-brand" href="#">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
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
        <a class="nd-cart" href="#">
            <i class="fas fa-shopping-cart fa-lg"></i>
            <span class="notification-badge">0</span>
        </a>
    </nav>

    <!-- Main Content -->
    <main class="desktop-main">

        <!-- Page Header (desktop only) -->
        <div class="d-none d-lg-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 style="font-weight:800;color:#222;margin:0;">Pengembalian Barang</h5>
                <p style="font-size:13px;color:#999;margin:0;">Kelola semua pengajuan pengembalian barang Anda</p>
            </div>
            <button class="btn btn-primary btn-sm" onclick="openAjukanForm(event)" style="border-radius:8px;font-weight:600;padding:8px 18px;">
                <i class="fas fa-plus mr-1"></i> Ajukan Pengembalian
            </button>
        </div>

        <!-- Summary Banner -->
        <div class="summary-banner">
            <div class="summary-item yellow">
                <div class="sum-number" id="sum-pending">0</div>
                <div class="sum-label">Menunggu</div>
            </div>
            <div class="summary-item blue">
                <div class="sum-number" id="sum-proses">0</div>
                <div class="sum-label">Diproses</div>
            </div>
            <div class="summary-item green">
                <div class="sum-number" id="sum-selesai">0</div>
                <div class="sum-label">Selesai</div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="semua">
                Semua <span class="badge badge-light" id="count-semua">0</span>
            </button>
            <button class="filter-tab" data-filter="pending">
                Menunggu <span class="badge badge-warning" id="count-pending">0</span>
            </button>
            <button class="filter-tab" data-filter="diproses">
                Diproses <span class="badge badge-info" id="count-diproses">0</span>
            </button>
            <button class="filter-tab" data-filter="disetujui">
                Disetujui <span class="badge badge-success" id="count-disetujui">0</span>
            </button>
            <button class="filter-tab" data-filter="ditolak">
                Ditolak <span class="badge badge-danger" id="count-ditolak">0</span>
            </button>
            <button class="filter-tab" data-filter="selesai">
                Selesai <span class="badge badge-secondary" id="count-selesai">0</span>
            </button>
        </div>

        <!-- Return List -->
        <div id="return-list"></div>

        <div class="page-bottom-spacer"></div>
    </main>

    <!-- FAB (mobile only) -->
    <button class="fab-btn d-lg-none" onclick="openAjukanForm(event)">
        <i class="fas fa-plus"></i> Ajukan
    </button>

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
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-home fa-lg"></i><br><span>HOME</span></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-tasks fa-lg"></i><br><span>ACTIVITY</span></a></li>
            <li class="nav-item"><a class="nav-link-custom report-button" href="#"><i class="fas fa-file-alt fa-2x"></i></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-user fa-lg"></i><br><span>PROFILE</span></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-sign-out-alt fa-lg"></i><br><span>LOGOUT</span></a></li>
        </ul>
    </nav>

    <!-- Chat Float (desktop only) -->
    <div class="chat-float d-none d-lg-flex" id="chatFloat">
        <i class="fab fa-whatsapp"></i>
        <span>Chat Kami</span>
        <span class="close-chat" onclick="document.getElementById('chatFloat').style.display='none'">✕</span>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

// ── Sample Data ──
let returnData = [
    {
        id: 'RTN-20260510-001',
        orderId: 'ORD-20260508-021',
        productName: 'Headphone Bluetooth Sony WH-1000XM5',
        productIcon: 'fas fa-headphones',
        qty: 1,
        price: 3500000,
        alasan: 'Produk tidak berfungsi',
        keterangan: 'Headphone tidak bisa menyala sama sekali sejak pertama kali diterima. Sudah dicoba charge tapi tidak ada respons.',
        status: 'pending',
        tanggal: '2026-05-10 10:22:00',
        jenisKembali: 'refund',
        buktiCount: 2
    },
    {
        id: 'RTN-20260509-003',
        orderId: 'ORD-20260505-088',
        productName: 'Sepatu Running Nike Air Max',
        productIcon: 'fas fa-shoe-prints',
        qty: 1,
        price: 1200000,
        alasan: 'Ukuran tidak sesuai',
        keterangan: 'Ukuran yang diterima adalah 42 namun saya memesan ukuran 41. Terdapat ketidaksesuaian pada label.',
        status: 'diproses',
        tanggal: '2026-05-09 14:05:30',
        jenisKembali: 'tukar_barang',
        buktiCount: 3
    },
    {
        id: 'RTN-20260507-002',
        orderId: 'ORD-20260502-055',
        productName: 'Tas Ransel Laptop Thule 30L',
        productIcon: 'fas fa-briefcase',
        qty: 1,
        price: 890000,
        alasan: 'Produk rusak/cacat',
        keterangan: 'Terdapat robekan pada bagian jahitan samping tas. Produk tidak layak digunakan.',
        status: 'disetujui',
        tanggal: '2026-05-07 09:14:15',
        jenisKembali: 'refund',
        buktiCount: 4
    },
    {
        id: 'RTN-20260506-004',
        orderId: 'ORD-20260501-034',
        productName: 'Smart Watch Xiaomi Mi Band 8',
        productIcon: 'fas fa-stopwatch',
        qty: 2,
        price: 560000,
        alasan: 'Produk tidak sesuai deskripsi',
        keterangan: 'Fitur GPS yang tertera di deskripsi produk tidak tersedia pada unit yang diterima.',
        status: 'ditolak',
        tanggal: '2026-05-06 16:40:22',
        jenisKembali: 'refund',
        buktiCount: 1,
        alasanTolak: 'Bukti foto kurang jelas dan tidak memenuhi syarat pengembalian. Silakan ajukan ulang dengan bukti yang lebih lengkap.'
    },
    {
        id: 'RTN-20260504-005',
        orderId: 'ORD-20260428-011',
        productName: 'Blender Philips HR2041',
        productIcon: 'fas fa-blender',
        qty: 1,
        price: 450000,
        alasan: 'Produk tidak berfungsi',
        keterangan: 'Motor blender mengeluarkan suara berisik dan berhenti bekerja setelah 5 menit digunakan.',
        status: 'selesai',
        tanggal: '2026-05-04 11:28:44',
        jenisKembali: 'refund',
        buktiCount: 3,
        danaKembali: 450000
    }
];

let currentFilter = 'semua';

const statusMap = {
    pending:   { label: 'Menunggu Review',  cls: 'pending',   icon: 'fas fa-clock' },
    diproses:  { label: 'Sedang Diproses',  cls: 'diproses',  icon: 'fas fa-spinner' },
    disetujui: { label: 'Disetujui',        cls: 'disetujui', icon: 'fas fa-check-circle' },
    ditolak:   { label: 'Ditolak',          cls: 'ditolak',   icon: 'fas fa-times-circle' },
    selesai:   { label: 'Selesai',          cls: 'selesai',   icon: 'fas fa-flag-checkered' }
};

const jenisMap = {
    refund:       'Pengembalian Dana',
    tukar_barang: 'Tukar Barang'
};

const stepsByStatus = {
    pending:   [true,  false, false, false],
    diproses:  [true,  true,  false, false],
    disetujui: [true,  true,  true,  false],
    selesai:   [true,  true,  true,  true ],
    ditolak:   [true,  false, false, false]
};

// ── Render ──
function renderList() {
    let list = returnData;
    if (currentFilter !== 'semua') {
        list = returnData.filter(r => r.status === currentFilter);
    }

    const container = $('#return-list');

    if (list.length === 0) {
        container.html(`
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h5>Tidak Ada Pengajuan</h5>
                <p>Belum ada pengajuan pengembalian barang${currentFilter !== 'semua' ? ' dengan status ini' : ''}.</p>
            </div>
        `);
        return;
    }

    let html = '';
    list.forEach(function(r) {
        const st = statusMap[r.status];
        const steps = stepsByStatus[r.status] || [true, false, false, false];
        const stepLabels = ['Ajukan', 'Review', 'Disetujui', 'Selesai'];

        let stepHtml = '<div class="step-tracker">';
        stepLabels.forEach(function(lbl, i) {
            let cls = '';
            if (steps[i]) {
                cls = (i === steps.lastIndexOf(true) && r.status !== 'selesai') ? 'active' : 'done';
            }
            stepHtml += `
                <div class="step-item ${cls}">
                    <div class="step-dot"><i class="fas fa-check" style="font-size:8px;"></i></div>
                    <div class="step-label">${lbl}</div>
                </div>
            `;
        });
        stepHtml += '</div>';

        let extraInfo = '';
        if (r.status === 'ditolak' && r.alasanTolak) {
            extraInfo = `<div class="return-reason" style="border-left-color:#dc3545;background:#fff5f5;">
                <strong><i class="fas fa-info-circle text-danger"></i> Alasan Penolakan:</strong> ${r.alasanTolak}
            </div>`;
        }
        if (r.status === 'selesai' && r.danaKembali) {
            extraInfo = `<div class="return-reason" style="border-left-color:#28a745;background:#f0fff4;">
                <strong><i class="fas fa-check-circle text-success"></i> Dana dikembalikan:</strong> Rp ${r.danaKembali.toLocaleString('id-ID')} telah masuk ke rekening Anda.
            </div>`;
        }

        let actionBtns = `<button class="btn-action btn-detail" onclick="viewDetail('${r.id}')">
            <i class="fas fa-eye"></i> Detail
        </button>`;
        if (r.status === 'pending') {
            actionBtns += `<button class="btn-action btn-cancel" onclick="batalPengajuan('${r.id}')">
                <i class="fas fa-times"></i> Batalkan
            </button>`;
        }
        if (r.status === 'disetujui') {
            actionBtns += `<button class="btn-action btn-track" onclick="trackPengiriman('${r.id}')">
                <i class="fas fa-shipping-fast"></i> Kirim Barang
            </button>`;
        }
        if (r.status === 'ditolak') {
            actionBtns += `<button class="btn-action btn-chat" onclick="openAjukanForm(null, '${r.id}')">
                <i class="fas fa-redo"></i> Ajukan Ulang
            </button>`;
        }

        html += `
            <div class="return-card status-${r.status}">
                <div class="return-card-header">
                    <div>
                        <div class="return-id"><i class="fas fa-undo-alt mr-1"></i>${r.id}</div>
                        <div style="font-size:11px;color:#bbb;">Pesanan: ${r.orderId}</div>
                    </div>
                    <div style="text-align:right;">
                        <span class="status-badge ${st.cls}"><i class="${st.icon}"></i> ${st.label}</span>
                        <div class="return-date"><i class="fas fa-calendar-alt mr-1"></i>${formatDate(r.tanggal)}</div>
                    </div>
                </div>

                <!-- Step Tracker -->
                ${r.status !== 'ditolak' ? stepHtml : ''}

                <!-- Product -->
                <div class="return-product">
                    <div class="product-thumb"><i class="${r.productIcon}"></i></div>
                    <div class="product-info">
                        <p class="product-name">${r.productName}</p>
                        <p class="product-qty">Qty: ${r.qty} &bull; ${jenisMap[r.jenisKembali]}</p>
                        <p class="product-price">Rp ${r.price.toLocaleString('id-ID')}</p>
                    </div>
                </div>

                <!-- Reason -->
                <div class="return-reason">
                    <strong>Alasan:</strong> ${r.alasan}<br>
                    <span style="color:#888;">${r.keterangan}</span>
                </div>

                <!-- Extra Info (rejection reason / refund success) -->
                ${extraInfo}

                <!-- Bukti Foto -->
                <div style="font-size:11px;color:#aaa;margin-bottom:10px;">
                    <i class="fas fa-image"></i> ${r.buktiCount} foto bukti dilampirkan
                </div>

                <!-- Actions -->
                <div class="return-actions">
                    ${actionBtns}
                </div>
            </div>
        `;
    });

    container.html(html);
    updateCounters();
}

function updateCounters() {
    const statuses = ['pending','diproses','disetujui','ditolak','selesai'];
    let sumPending = 0, sumProses = 0, sumSelesai = 0;
    statuses.forEach(function(s) {
        const cnt = returnData.filter(r => r.status === s).length;
        $(`#count-${s}`).text(cnt);
        if (s === 'pending') sumPending += cnt;
        if (s === 'diproses') sumProses += cnt;
        if (s === 'selesai') sumSelesai += cnt;
    });
    $('#count-semua').text(returnData.length);
    $('#sum-pending').text(sumPending);
    $('#sum-proses').text(sumProses);
    $('#sum-selesai').text(sumSelesai);
}

function formatDate(ts) {
    const d = new Date(ts);
    const day = String(d.getDate()).padStart(2,'0');
    const month = String(d.getMonth()+1).padStart(2,'0');
    const year = d.getFullYear();
    const hh = String(d.getHours()).padStart(2,'0');
    const mm = String(d.getMinutes()).padStart(2,'0');
    return `${day}/${month}/${year} ${hh}:${mm}`;
}

// ── View Detail ──
function viewDetail(id) {
    const r = returnData.find(x => x.id === id);
    if (!r) return;
    const st = statusMap[r.status];

    Swal.fire({
        title: `<span style="font-size:16px;font-weight:800;">${r.id}</span>`,
        html: `
            <div style="text-align:left;font-size:13px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <span style="color:#999;">Status</span>
                    <span class="status-badge ${st.cls}" style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;">
                        <i class="${st.icon}"></i> ${st.label}
                    </span>
                </div>
                <hr style="margin:8px 0;">
                <div style="margin-bottom:8px;"><span style="color:#999;display:block;font-size:11px;">Produk</span><strong>${r.productName}</strong></div>
                <div style="margin-bottom:8px;"><span style="color:#999;display:block;font-size:11px;">No. Pesanan</span>${r.orderId}</div>
                <div style="margin-bottom:8px;"><span style="color:#999;display:block;font-size:11px;">Qty &amp; Nilai</span>${r.qty} pcs — Rp ${r.price.toLocaleString('id-ID')}</div>
                <div style="margin-bottom:8px;"><span style="color:#999;display:block;font-size:11px;">Jenis Pengembalian</span>${jenisMap[r.jenisKembali]}</div>
                <div style="margin-bottom:8px;"><span style="color:#999;display:block;font-size:11px;">Alasan</span>${r.alasan}</div>
                <div style="margin-bottom:8px;"><span style="color:#999;display:block;font-size:11px;">Keterangan</span>${r.keterangan}</div>
                <div style="margin-bottom:8px;"><span style="color:#999;display:block;font-size:11px;">Bukti Foto</span>${r.buktiCount} foto dilampirkan</div>
                <div><span style="color:#999;display:block;font-size:11px;">Tanggal Pengajuan</span>${formatDate(r.tanggal)}</div>
                ${r.alasanTolak ? `<hr style="margin:10px 0;"><div style="background:#fff5f5;border-radius:8px;padding:10px;color:#721c24;font-size:12px;"><i class="fas fa-exclamation-triangle"></i> <strong>Alasan Ditolak:</strong> ${r.alasanTolak}</div>` : ''}
                ${r.danaKembali ? `<hr style="margin:10px 0;"><div style="background:#f0fff4;border-radius:8px;padding:10px;color:#155724;font-size:12px;"><i class="fas fa-check-circle"></i> Dana Rp ${r.danaKembali.toLocaleString('id-ID')} telah dikembalikan.</div>` : ''}
            </div>
        `,
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#007bff',
        width: '90%',
        customClass: { popup: 'text-left' }
    });
}

// ── Batalkan ──
function batalPengajuan(id) {
    Swal.fire({
        icon: 'warning',
        title: 'Batalkan Pengajuan?',
        text: 'Pengajuan pengembalian ini akan dibatalkan dan tidak dapat diproses.',
        showCancelButton: true,
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Tidak',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
    }).then(res => {
        if (res.isConfirmed) {
            returnData = returnData.filter(r => r.id !== id);
            renderList();
            Swal.fire({ icon: 'success', title: 'Dibatalkan!', text: 'Pengajuan pengembalian berhasil dibatalkan.', timer: 1500, showConfirmButton: false });
        }
    });
}

// ── Track Pengiriman ──
function trackPengiriman(id) {
    Swal.fire({
        icon: 'info',
        title: 'Kirim Barang Kembali',
        html: `
            <div style="text-align:left;font-size:13px;">
                <p style="color:#555;">Silakan kirim barang ke alamat berikut:</p>
                <div style="background:#f0f7ff;border-radius:10px;padding:14px;margin-bottom:12px;">
                    <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Gudang Marketplace</div>
                    <div style="color:#666;">Jl. Industri Raya No. 88, Kawasan Industri Pulogadung, Jakarta Timur 13920</div>
                    <div style="margin-top:8px;font-size:12px;color:#007bff;"><i class="fas fa-phone-alt"></i> (021) 2929-2828</div>
                </div>
                <p style="color:#888;font-size:12px;">Cantumkan ID pengembalian <strong>${id}</strong> pada paket Anda. Setelah mengirim, masukkan nomor resi di bawah ini.</p>
                <input id="resi-input" type="text" placeholder="Masukkan nomor resi pengiriman" style="width:100%;padding:10px 12px;border:1.5px solid #dee2e6;border-radius:8px;font-size:13px;outline:none;">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Simpan Resi',
        cancelButtonText: 'Nanti',
        confirmButtonColor: '#007bff',
        preConfirm: () => {
            const resi = document.getElementById('resi-input').value.trim();
            if (!resi) { Swal.showValidationMessage('Nomor resi wajib diisi'); return false; }
            return resi;
        }
    }).then(res => {
        if (res.isConfirmed) {
            const r = returnData.find(x => x.id === id);
            if (r) r.status = 'diproses';
            renderList();
            Swal.fire({ icon: 'success', title: 'Resi Disimpan!', text: `Nomor resi ${res.value} berhasil disimpan. Tim kami akan memproses pengembalian Anda.`, timer: 2000, showConfirmButton: false });
        }
    });
}

// ── Form Pengajuan ──
function openAjukanForm(event, prefillId) {
    if (event) event.preventDefault();

    let prefill = prefillId ? returnData.find(r => r.id === prefillId) : null;

    Swal.fire({
        title: '<span style="font-size:17px;font-weight:800;">Ajukan Pengembalian</span>',
        html: `
            <div style="text-align:left;">
                <div class="modal-form-group">
                    <label><i class="fas fa-shopping-bag" style="color:#007bff;"></i> Nomor Pesanan <span style="color:#dc3545;">*</span></label>
                    <input id="f-order" type="text" placeholder="Contoh: ORD-20260510-001" value="${prefill ? prefill.orderId : ''}">
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-box" style="color:#007bff;"></i> Nama Produk <span style="color:#dc3545;">*</span></label>
                    <input id="f-product" type="text" placeholder="Nama produk yang ingin dikembalikan" value="${prefill ? prefill.productName : ''}">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div class="modal-form-group">
                        <label><i class="fas fa-sort-numeric-up" style="color:#007bff;"></i> Jumlah</label>
                        <input id="f-qty" type="number" min="1" placeholder="1" value="${prefill ? prefill.qty : '1'}">
                    </div>
                    <div class="modal-form-group">
                        <label><i class="fas fa-exchange-alt" style="color:#007bff;"></i> Jenis Kembali <span style="color:#dc3545;">*</span></label>
                        <select id="f-jenis">
                            <option value="refund" ${prefill && prefill.jenisKembali==='refund' ? 'selected' : ''}>Pengembalian Dana</option>
                            <option value="tukar_barang" ${prefill && prefill.jenisKembali==='tukar_barang' ? 'selected' : ''}>Tukar Barang</option>
                        </select>
                    </div>
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-list" style="color:#007bff;"></i> Alasan Pengembalian <span style="color:#dc3545;">*</span></label>
                    <select id="f-alasan">
                        <option value="">-- Pilih Alasan --</option>
                        <option value="Produk tidak berfungsi" ${prefill && prefill.alasan==='Produk tidak berfungsi' ? 'selected' : ''}>Produk tidak berfungsi</option>
                        <option value="Produk rusak/cacat" ${prefill && prefill.alasan==='Produk rusak/cacat' ? 'selected' : ''}>Produk rusak/cacat</option>
                        <option value="Ukuran tidak sesuai" ${prefill && prefill.alasan==='Ukuran tidak sesuai' ? 'selected' : ''}>Ukuran tidak sesuai</option>
                        <option value="Produk tidak sesuai deskripsi" ${prefill && prefill.alasan==='Produk tidak sesuai deskripsi' ? 'selected' : ''}>Produk tidak sesuai deskripsi</option>
                        <option value="Produk tidak lengkap" ${prefill && prefill.alasan==='Produk tidak lengkap' ? 'selected' : ''}>Produk tidak lengkap/aksesori kurang</option>
                        <option value="Salah kirim" ${prefill && prefill.alasan==='Salah kirim' ? 'selected' : ''}>Salah kirim produk</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-align-left" style="color:#007bff;"></i> Keterangan Detail <span style="color:#dc3545;">*</span></label>
                    <textarea id="f-keterangan" rows="3" placeholder="Jelaskan masalah secara detail agar pengajuan lebih mudah diproses...">${prefill ? prefill.keterangan : ''}</textarea>
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-camera" style="color:#007bff;"></i> Foto Bukti <span style="color:#dc3545;">*</span></label>
                    <div class="upload-area" onclick="document.getElementById('f-foto').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Klik untuk unggah foto bukti</p>
                        <small>Format: JPG, PNG &bull; Maks 5MB per foto &bull; Maks 5 foto</small>
                    </div>
                    <input id="f-foto" type="file" accept="image/*" multiple style="display:none;" onchange="previewFotos(this)">
                    <div class="preview-images" id="preview-container"></div>
                </div>
                <div style="background:#fff3cd;border-radius:8px;padding:10px 12px;font-size:12px;color:#856404;">
                    <i class="fas fa-info-circle"></i> Pengajuan akan diproses dalam 1-3 hari kerja. Pastikan foto bukti jelas dan lengkap.
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-paper-plane"></i> Ajukan Sekarang',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#6c757d',
        width: '95%',
        didOpen: () => {
            // Style the SweetAlert inputs
            document.querySelectorAll('.swal2-popup input, .swal2-popup select, .swal2-popup textarea').forEach(el => {
                el.style.fontFamily = "'Segoe UI', sans-serif";
            });
        },
        preConfirm: () => {
            const order = document.getElementById('f-order').value.trim();
            const product = document.getElementById('f-product').value.trim();
            const alasan = document.getElementById('f-alasan').value;
            const keterangan = document.getElementById('f-keterangan').value.trim();

            if (!order)      { Swal.showValidationMessage('Nomor pesanan wajib diisi'); return false; }
            if (!product)    { Swal.showValidationMessage('Nama produk wajib diisi'); return false; }
            if (!alasan)     { Swal.showValidationMessage('Pilih alasan pengembalian'); return false; }
            if (!keterangan) { Swal.showValidationMessage('Keterangan detail wajib diisi'); return false; }

            return {
                orderId: order,
                productName: product,
                qty: parseInt(document.getElementById('f-qty').value) || 1,
                jenisKembali: document.getElementById('f-jenis').value,
                alasan,
                keterangan
            };
        }
    }).then(res => {
        if (res.isConfirmed) {
            const now = new Date();
            const pad = n => String(n).padStart(2,'0');
            const newId = `RTN-${now.getFullYear()}${pad(now.getMonth()+1)}${pad(now.getDate())}-${String(Math.floor(Math.random()*900)+100)}`;

            returnData.unshift({
                id: newId,
                orderId: res.value.orderId,
                productName: res.value.productName,
                productIcon: 'fas fa-box',
                qty: res.value.qty,
                price: 0,
                alasan: res.value.alasan,
                keterangan: res.value.keterangan,
                status: 'pending',
                tanggal: now.toISOString().slice(0,19).replace('T',' '),
                jenisKembali: res.value.jenisKembali,
                buktiCount: 0
            });

            currentFilter = 'semua';
            $('.filter-tab').removeClass('active');
            $('.filter-tab[data-filter="semua"]').addClass('active');
            renderList();

            Swal.fire({
                icon: 'success',
                title: 'Pengajuan Berhasil!',
                html: `ID Pengajuan Anda: <strong>${newId}</strong><br><span style="font-size:12px;color:#999;">Kami akan meninjau dalam 1-3 hari kerja.</span>`,
                confirmButtonColor: '#007bff'
            });
        }
    });
}

function previewFotos(input) {
    const container = document.getElementById('preview-container');
    container.innerHTML = '';
    Array.from(input.files).slice(0,5).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const wrap = document.createElement('div');
            wrap.className = 'preview-img-wrap';
            wrap.innerHTML = `<img src="${e.target.result}" class="preview-img"><button class="remove-img" onclick="this.parentNode.remove()">✕</button>`;
            container.appendChild(wrap);
        };
        reader.readAsDataURL(file);
    });
}

// ── Filters ──
$('.filter-tab').on('click', function() {
    $('.filter-tab').removeClass('active');
    $(this).addClass('active');
    currentFilter = $(this).data('filter');
    renderList();
});

// ── Dropdown ──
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

// ── Init ──
$(document).ready(function() {
    renderList();
});
</script>
</body>
</html>
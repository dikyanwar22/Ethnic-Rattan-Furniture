<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi</title>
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
        .top-navbar .mark-read-btn { 
            color: white; font-size: 12px; text-decoration: none;
            background: rgba(255,255,255,0.2); padding: 4px 10px;
            border-radius: 6px; font-weight: 500;
        }

        /* ── Notification Card ── */
        .notification-card {
            background: #fff; border-radius: 12px; padding: 14px;
            margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border-left: 4px solid transparent; position: relative;
            transition: all 0.2s; cursor: pointer;
        }
        .notification-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .notification-card.unread {
            background: #f0f7ff; border-left-color: #007bff;
        }
        .notification-card.unread::before {
            content: ''; position: absolute; top: 18px; right: 14px;
            width: 10px; height: 10px; border-radius: 50%;
            background: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.2);
        }

        .notif-header {
            display: flex; align-items: flex-start; gap: 12px;
            margin-bottom: 8px;
        }
        .notif-icon {
            width: 42px; height: 42px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 18px;
        }
        .notif-icon.success { background: #d4edda; color: #28a745; }
        .notif-icon.info { background: #d1ecf1; color: #17a2b8; }
        .notif-icon.warning { background: #fff3cd; color: #ffc107; }
        .notif-icon.danger { background: #f8d7da; color: #dc3545; }
        .notif-icon.primary { background: #cfe2ff; color: #007bff; }

        .notif-content {
            flex: 1; min-width: 0;
        }
        .notif-title {
            font-size: 14px; font-weight: 700; color: #222;
            margin: 0 0 4px; line-height: 1.3;
        }
        .notif-description {
            font-size: 13px; color: #666; margin: 0;
            line-height: 1.4; display: -webkit-box;
            -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden; text-overflow: ellipsis;
        }
        .notif-time {
            font-size: 11px; color: #999; margin-top: 6px;
            display: flex; align-items: center; gap: 4px;
        }
        .notif-time i { font-size: 10px; }

        /* ── Empty State ── */
        .empty-notif {
            text-align: center; padding: 60px 20px;
            background: white; border-radius: 12px; margin-top: 20px;
        }
        .empty-notif i {
            font-size: 64px; color: #ddd; margin-bottom: 16px;
        }
        .empty-notif h5 {
            font-size: 16px; font-weight: 600; color: #666; margin-bottom: 8px;
        }
        .empty-notif p {
            font-size: 13px; color: #999;
        }

        /* ── Filter Tabs ── */
        .filter-tabs {
            background: white; border-radius: 12px; padding: 8px;
            margin-bottom: 16px; display: flex; gap: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .filter-tab {
            flex: 1; text-align: center; padding: 8px 12px;
            border-radius: 8px; font-size: 13px; font-weight: 600;
            color: #666; border: none; background: transparent;
            cursor: pointer; transition: all 0.2s;
        }
        .filter-tab.active {
            background: #007bff; color: white;
        }
        .filter-tab:hover:not(.active) {
            background: #f0f0f0;
        }
        .filter-tab .badge {
            margin-left: 4px; font-size: 10px; padding: 2px 6px;
        }

        /* ── Bottom Navbar (mobile only) ── */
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

        /* ── Mobile spacer ── */
        @media (max-width: 991.98px) { 
            .page-bottom-spacer { height: 80px; }
            body { padding-left: 10px; padding-right: 10px; }
        }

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
            .desktop-main { 
                padding: 20px; box-sizing: border-box;
                max-width: 800px; margin: 0 auto;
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
        <span class="title">Notifikasi</span>
        <a href="#" class="mark-read-btn" onclick="markAllAsRead(event)">
            <i class="fas fa-check-double"></i> Tandai Semua
        </a>
    </div>

    <!-- Navbar Desktop -->
    <nav class="navbar-desktop d-none d-lg-flex">
        <a class="nd-brand" href="{{ url('marketplace') }}">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
        <div class="nd-divider"></div>
        <div class="nd-menu">
            <a class="nd-link" href="{{ url('marketplace') }}"><i class="fas fa-home"></i> Beranda</a>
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

    <!-- Konten Utama -->
    <main class="desktop-main">
        
        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="all">
                Semua <span class="badge badge-light" id="count-all">10</span>
            </button>
            <button class="filter-tab" data-filter="unread">
                Belum Dibaca <span class="badge badge-primary" id="count-unread">5</span>
            </button>
            <button class="filter-tab" data-filter="read">
                Sudah Dibaca <span class="badge badge-secondary" id="count-read">5</span>
            </button>
        </div>

        <!-- Notification List -->
        <div id="notification-list">
            <!-- Notifications will be loaded here -->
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
<script type="text/javascript">

// ── Sample Notification Data ──
const sampleNotifications = [
    {
        id: 1,
        icon: 'fas fa-check-circle',
        iconType: 'success',
        title: 'Pesanan Berhasil Diproses',
        description: 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.',
        timestamp: '2026-05-10 14:32:15',
        isRead: false
    },
    {
        id: 2,
        icon: 'fas fa-shipping-fast',
        iconType: 'info',
        title: 'Paket Dalam Pengiriman',
        description: 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.',
        timestamp: '2026-05-10 13:15:42',
        isRead: false
    },
    {
        id: 3,
        icon: 'fas fa-gift',
        iconType: 'warning',
        title: 'Promo Spesial untuk Anda!',
        description: 'Dapatkan diskon hingga 50% untuk semua produk elektronik. Promo berlaku hingga akhir bulan ini. Jangan lewatkan kesempatan emas ini!',
        timestamp: '2026-05-10 11:20:30',
        isRead: false
    },
    {
        id: 4,
        icon: 'fas fa-star',
        iconType: 'primary',
        title: 'Berikan Ulasan Produk',
        description: 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.',
        timestamp: '2026-05-10 09:45:12',
        isRead: true
    },
    {
        id: 5,
        icon: 'fas fa-exclamation-triangle',
        iconType: 'danger',
        title: 'Pembayaran Segera Berakhir',
        description: 'Pesanan #ORD-20260510-002 akan otomatis dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.',
        timestamp: '2026-05-10 08:30:55',
        isRead: false
    },
    {
        id: 6,
        icon: 'fas fa-money-bill-wave',
        iconType: 'success',
        title: 'Dana Dikembalikan',
        description: 'Pengembalian dana untuk pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.',
        timestamp: '2026-05-09 16:22:18',
        isRead: true
    },
    {
        id: 7,
        icon: 'fas fa-box',
        iconType: 'info',
        title: 'Paket Telah Tiba',
        description: 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!',
        timestamp: '2026-05-09 14:10:40',
        isRead: false
    },
    {
        id: 8,
        icon: 'fas fa-tag',
        iconType: 'warning',
        title: 'Flash Sale Malam Ini!',
        description: 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial. Set reminder Anda sekarang!',
        timestamp: '2026-05-09 12:05:27',
        isRead: true
    },
    {
        id: 9,
        icon: 'fas fa-comment-dots',
        iconType: 'primary',
        title: 'Pesan Baru dari Penjual',
        description: 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.',
        timestamp: '2026-05-09 10:18:33',
        isRead: true
    },
    {
        id: 10,
        icon: 'fas fa-trophy',
        iconType: 'success',
        title: 'Selamat! Anda Mendapat Voucher',
        description: 'Terima kasih telah menjadi pelanggan setia. Anda mendapatkan voucher belanja senilai Rp 50.000 yang dapat digunakan untuk pembelian berikutnya.',
        timestamp: '2026-05-08 18:45:09',
        isRead: true
    }
];

let currentFilter = 'all';

// ── Load Notifications ──
function loadNotifications() {
    let filteredNotifications = sampleNotifications;
    
    if (currentFilter === 'unread') {
        filteredNotifications = sampleNotifications.filter(n => !n.isRead);
    } else if (currentFilter === 'read') {
        filteredNotifications = sampleNotifications.filter(n => n.isRead);
    }
    
    const container = $('#notification-list');
    
    if (filteredNotifications.length === 0) {
        container.html(`
            <div class="empty-notif">
                <i class="fas fa-bell-slash"></i>
                <h5>Tidak Ada Notifikasi</h5>
                <p>Belum ada notifikasi ${currentFilter === 'unread' ? 'yang belum dibaca' : currentFilter === 'read' ? 'yang sudah dibaca' : ''}</p>
            </div>
        `);
        return;
    }
    
    let html = '';
    
    filteredNotifications.forEach(function(notif) {
        html += `
            <div class="notification-card ${notif.isRead ? '' : 'unread'}" onclick="viewNotification(${notif.id})">
                <div class="notif-header">
                    <div class="notif-icon ${notif.iconType}">
                        <i class="${notif.icon}"></i>
                    </div>
                    <div class="notif-content">
                        <h6 class="notif-title">${notif.title}</h6>
                        <p class="notif-description">${notif.description}</p>
                        <div class="notif-time">
                            <i class="fas fa-clock"></i>
                            ${formatDateTime(notif.timestamp)}
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.html(html);
    
    // Update counters
    updateCounters();
}

// ── Format DateTime ──
function formatDateTime(timestamp) {
    const date = new Date(timestamp);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000); // difference in seconds
    
    // Format: DD/MM/YYYY HH:MM:SS
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');
    
    const formattedDate = `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
    
    // Relative time
    if (diff < 60) {
        return `Baru saja • ${formattedDate}`;
    } else if (diff < 3600) {
        const mins = Math.floor(diff / 60);
        return `${mins} menit yang lalu • ${formattedDate}`;
    } else if (diff < 86400) {
        const hrs = Math.floor(diff / 3600);
        return `${hrs} jam yang lalu • ${formattedDate}`;
    } else if (diff < 172800) {
        return `Kemarin • ${formattedDate}`;
    } else {
        const days = Math.floor(diff / 86400);
        return `${days} hari yang lalu • ${formattedDate}`;
    }
}

// ── Update Counters ──
function updateCounters() {
    const allCount = sampleNotifications.length;
    const unreadCount = sampleNotifications.filter(n => !n.isRead).length;
    const readCount = sampleNotifications.filter(n => n.isRead).length;
    
    $('#count-all').text(allCount);
    $('#count-unread').text(unreadCount);
    $('#count-read').text(readCount);
}

// ── View Notification ──
function viewNotification(id) {
    const notif = sampleNotifications.find(n => n.id === id);
    
    if (!notif) return;
    
    // Mark as read
    notif.isRead = true;
    
    Swal.fire({
        icon: getIconType(notif.iconType),
        title: notif.title,
        html: `
            <p style="text-align:left; margin-bottom:12px;">${notif.description}</p>
            <small style="color:#999; font-size:12px;">
                <i class="fas fa-clock"></i> ${formatDateTime(notif.timestamp)}
            </small>
        `,
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#007bff'
    }).then(() => {
        // Reload notifications
        loadNotifications();
    });
}

function getIconType(type) {
    const iconMap = {
        'success': 'success',
        'info': 'info',
        'warning': 'warning',
        'danger': 'error',
        'primary': 'info'
    };
    return iconMap[type] || 'info';
}

// ── Mark All as Read ──
function markAllAsRead(event) {
    event.preventDefault();
    
    Swal.fire({
        icon: 'question',
        title: 'Tandai Semua Dibaca?',
        text: 'Semua notifikasi akan ditandai sebagai sudah dibaca',
        showCancelButton: true,
        confirmButtonText: 'Ya, Tandai',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            sampleNotifications.forEach(n => n.isRead = true);
            loadNotifications();
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Semua notifikasi telah ditandai sebagai sudah dibaca',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}

// ── Filter Tabs ──
$('.filter-tab').on('click', function() {
    $('.filter-tab').removeClass('active');
    $(this).addClass('active');
    
    currentFilter = $(this).data('filter');
    loadNotifications();
});

// ── Dropdown Toggle ──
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

// ── Load on Ready ──
$(document).ready(function() {
    loadNotifications();
});

</script>
</body>
</html>
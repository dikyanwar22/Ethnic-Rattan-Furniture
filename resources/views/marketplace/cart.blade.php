<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Saya</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f6f9; padding-bottom: 80px; font-family: 'Segoe UI', sans-serif; }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: #007bff;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }

        /* ── Mobile layout wrapper ── */
        .mobile-content {
            padding: 16px;
        }

        /* ── Cart Item ── */
        .cart-item {
            background: #fff;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            border: 1px solid #f0f0f0;
        }
        .cart-item img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
            flex-shrink: 0;
        }
        .cart-item .item-name {
            font-size: 14px;
            font-weight: 600;
            color: #222;
            margin: 0 0 3px;
            line-height: 1.3;
        }
        .cart-item .item-price {
            font-size: 15px;
            font-weight: 700;
            color: #007bff;
            margin: 0 0 6px;
        }
        .cart-item .item-original {
            font-size: 11px;
            color: #aaa;
            text-decoration: line-through;
            margin: 0 0 4px;
        }

        /* ── Quantity control ── */
        .qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .qty-control button {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1.5px solid #007bff;
            background: #fff;
            color: #007bff;
            font-size: 16px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            flex-shrink: 0;
        }
        .qty-control button:hover { background: #007bff; color: #fff; }
        .qty-control .qty-value {
            font-size: 15px;
            font-weight: 700;
            min-width: 26px;
            text-align: center;
        }

        /* ── Empty state ── */
        .empty-cart {
            text-align: center;
            padding: 60px 20px 20px;
        }
        .empty-cart img { width: 110px; opacity: 0.3; margin-bottom: 16px; }
        .empty-cart p { color: #aaa; font-size: 14px; margin-bottom: 16px; }

        /* ── Summary box ── */
        .summary-box {
            background: #fff;
            border-radius: 14px;
            padding: 16px;
            margin-top: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            border: 1px solid #f0f0f0;
        }
        .summary-box h6 {
            font-size: 14px;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 8px;
            color: #555;
        }
        .summary-row.total {
            font-size: 15px;
            font-weight: 700;
            color: #222;
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 4px;
            margin-bottom: 0;
        }

        /* ── Action buttons (mobile) ── */
        .action-bar {
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: 10px;
            margin-top: 14px;
        }
        .btn-clear { border-radius: 10px; font-size: 13px; font-weight: 600; padding: 10px; }
        .btn-checkout-m { border-radius: 10px; font-size: 13px; font-weight: 700; padding: 10px; }

        /* ── Skeleton ── */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e8e8e8 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.2s infinite;
            border-radius: 14px;
        }
        @keyframes shimmer {
            0%   { background-position: 200% 0; }
            100% { background-position: -200% 0; }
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
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%);
            width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex;
            justify-content: center; align-items: center;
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
                display: flex; align-items: center;
                background: #007bff; padding: 0 24px; height: 56px;
                position: sticky; top: 0; z-index: 200; gap: 16px;
            }
            .navbar-desktop .nd-brand {
                color: #fff; font-weight: 700; font-size: 17px;
                white-space: nowrap; text-decoration: none !important;
                display: flex; align-items: center; gap: 8px; flex-shrink: 0;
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
                position: absolute; left: 12px; top: 50%;
                transform: translateY(-50%); color: #aaa; font-size: 13px;
            }
            .navbar-desktop .nd-cart {
                position: relative; color: #fff; flex-shrink: 0; text-decoration: none !important;
            }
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
                background: #fff; border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14); min-width: 220px; z-index: 500; padding: 6px 0;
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
                font-size: 10px; font-weight: 700; color: #aaa;
                text-transform: uppercase; letter-spacing: .8px; padding: 10px 16px 4px; display: block;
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

            /* Desktop main layout */
            .desktop-main { padding: 24px; box-sizing: border-box; }
            .cart-grid {
                display: grid; grid-template-columns: 1fr 320px;
                gap: 24px; align-items: start; max-width: 1100px; margin: 0 auto;
            }
            .cart-item .item-name { white-space: normal; max-width: 100%; }
            .mobile-content { padding: 0; }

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
        <a href="#" onclick="window.history.back()" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <span class="title">Keranjang Saya</span>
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
            <a class="nd-link" href="#"><i class="fas fa-tasks"></i> Aktivitas</a>
            <div class="nd-dropdown" id="dd-laporan">
                <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-laporan')">
                    <i class="fas fa-file-alt"></i> Laporan
                    <i class="fas fa-chevron-down nd-caret"></i>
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
                <a class="dd-item" href="#" style="color:#dc3545;">
                    <i class="fas fa-sign-out-alt dd-icon" style="color:#dc3545;"></i> Logout
                </a>
            </div>
        </div>
        <a class="nd-cart" href="{{ url('marketplace/cart') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            <span class="notification-badge">0</span>
        </a>
    </nav>

    <!-- Konten Utama -->
    <main class="desktop-main">
        <div class="mobile-content">
            <div class="cart-grid">

                <!-- Kolom kiri: daftar item -->
                <div>
                    <div id="cart-list">
                        <div class="cart-item skeleton" style="height:100px;"></div>
                        <div class="cart-item skeleton" style="height:100px; opacity:0.6; margin-top:12px;"></div>
                    </div>

                    <!-- Tombol aksi mobile -->
                    <div id="action-buttons" style="display:none;" class="d-lg-none">
                        <div class="action-bar">
                            <button class="btn btn-outline-danger btn-clear" id="btn-clear-cart-mobile">
                                <i class="fas fa-trash"></i> Kosongkan
                            </button>
                            <button class="btn btn-success btn-checkout-m" id="btn-checkout-mobile">
                                <i class="fas fa-shopping-cart"></i> Checkout
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kolom kanan: summary -->
                <div id="sidebar-summary">
                    <div class="summary-box" id="summary-box" style="display:none;">
                        <h6>Ringkasan Belanja</h6>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="summary-subtotal">Rp 0</span>
                        </div>
                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <span style="color:#28a745; font-weight:600;">Gratis</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="summary-total">Rp 0</span>
                        </div>

                        <!-- Tombol desktop -->
                        <div id="action-buttons-desktop" style="display:none;" class="mt-3 d-none d-lg-block">
                            <button class="btn btn-outline-danger btn-block mb-2" id="btn-clear-cart-desktop">
                                <i class="fas fa-trash"></i> Kosongkan Keranjang
                            </button>
                            <button class="btn btn-success btn-block" id="btn-checkout-desktop">
                                <i class="fas fa-shopping-cart"></i> Checkout
                            </button>
                        </div>
                    </div>
                </div>

            </div><!-- /cart-grid -->

            <div class="page-bottom-spacer"></div>
        </div>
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
            <li class="nav-item">
                <a class="nav-link-custom" href="{{ url('marketplace') }}">
                    <i class="fas fa-home fa-lg"></i><br><span>HOME</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-tasks fa-lg"></i><br><span>ACTIVITY</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom report-button" href="#">
                    <i class="fas fa-file-alt fa-2x"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-user fa-lg"></i><br><span>PROFILE</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-sign-out-alt fa-lg"></i><br><span>LOGOUT</span>
                </a>
            </li>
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

function loadCart() {
    $.ajax({
        url: "{{ url('endpoint/cart/list') }}",
        type: 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        success: function (res) { renderCart(res); },
        error: function () {
            $('#cart-list').html('<div class="empty-cart"><p class="text-danger">Gagal memuat keranjang.</p></div>');
        }
    });
}

function renderCart(res) {
    const items = res.data;
    if (!items || items.length === 0) {
        $('#cart-list').html(`
            <div class="empty-cart">
                <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="empty">
                <p>Keranjang kamu masih kosong</p>
                <a href="{{ url('/') }}" class="btn btn-primary btn-sm px-4">
                    <i class="fas fa-store"></i> Mulai Belanja
                </a>
            </div>
        `);
        $('#summary-box').hide();
        $('#action-buttons').hide();
        $('#action-buttons-desktop').hide();
        return;
    }

    let html = '';
    items.forEach(function (item) {
        const originalPrice = (item.price_discount && item.price_discount < item.price)
            ? `<p class="item-original">Rp ${formatRupiah(item.price)}</p>` : '';

        html += `
        <div class="cart-item" data-id="${item.cart_id}">
            <div class="d-flex align-items-center gap-2" style="gap:12px;">
                <img src="${item.cover}" alt="${item.name}">
                <div class="flex-grow-1" style="min-width:0;">
                    <p class="item-name">${item.name}</p>
                    ${originalPrice}
                    <p class="item-price">Rp ${formatRupiah(item.final_price)}</p>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="qty-control">
                            <button class="btn-qty-minus" data-id="${item.cart_id}">−</button>
                            <span class="qty-value" id="qty-${item.cart_id}">${item.quantity}</span>
                            <button class="btn-qty-plus" data-id="${item.cart_id}">+</button>
                        </div>
                        <span style="font-size:12px; color:#888;">
                            Subtotal: <strong style="color:#007bff;" id="subtotal-${item.cart_id}">Rp ${formatRupiah(item.subtotal)}</strong>
                        </span>
                    </div>
                </div>
                <button class="btn btn-outline-danger btn-sm btn-remove flex-shrink-0"
                        data-id="${item.cart_id}" style="border-radius:8px; padding:6px 10px; align-self:flex-start;">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>`;
    });

    $('#cart-list').html(html);
    $('#summary-subtotal').text('Rp ' + formatRupiah(res.total));
    $('#summary-total').text('Rp ' + formatRupiah(res.total));
    $('#summary-box').show();
    $('#action-buttons').show();
    $('#action-buttons-desktop').show();
}

function updateQty(cartId, qty) {
    $.ajax({
        url: "{{ url('endpoint/cart/update') }}",
        type: 'POST',
        headers: { 'X-Guest-Token': getGuestToken(), 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        data: { cart_id: cartId, quantity: qty },
        success: function () { loadCart(); }
    });
}

function removeItem(cartId) {
    $.ajax({
        url: "{{ url('endpoint/cart/remove') }}/" + cartId,
        type: 'DELETE',
        headers: { 'X-Guest-Token': getGuestToken(), 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        success: function () {
            Swal.fire({ icon:'success', title:'Dihapus!', text:'Produk dihapus dari keranjang',
                showConfirmButton:false, timer:1000, timerProgressBar:true, toast:true, position:'top-end'
            }).then(function () { loadCart(); });
        },
        error: function () { Swal.fire({ icon:'error', title:'Gagal!', text:'Gagal menghapus produk.' }); }
    });
}

function clearCart() {
    Swal.fire({
        icon:'warning', title:'Kosongkan keranjang?', text:'Semua produk akan dihapus.',
        showCancelButton:true, confirmButtonText:'Ya, kosongkan', cancelButtonText:'Batal', confirmButtonColor:'#dc3545',
    }).then(function (result) {
        if (!result.isConfirmed) return;
        const cartIds = [];
        $('.cart-item').each(function () { cartIds.push($(this).data('id')); });
        let promises = cartIds.map(function (id) {
            return $.ajax({ url:"{{ url('endpoint/cart/remove') }}/"+id, type:'DELETE',
                headers:{'X-Guest-Token':getGuestToken(),'X-CSRF-TOKEN':'{{ csrf_token() }}'} });
        });
        $.when(...promises).then(function () {
            Swal.fire({ icon:'success', title:'Keranjang dikosongkan', showConfirmButton:false, timer:1200, timerProgressBar:true })
            .then(function () { loadCart(); });
        });
    });
}

$(document).ready(function () {
    loadCart();

    $(document).on('click', '.btn-qty-plus', function () {
        const cartId = $(this).data('id');
        updateQty(cartId, parseInt($('#qty-' + cartId).text()) + 1);
    });

    $(document).on('click', '.btn-qty-minus', function () {
        const cartId = $(this).data('id');
        const qty = parseInt($('#qty-' + cartId).text()) - 1;
        if (qty < 1) {
            Swal.fire({ icon:'warning', title:'Hapus produk?', text:'Quantity sudah minimum, hapus dari keranjang?',
                showCancelButton:true, confirmButtonText:'Ya, hapus', cancelButtonText:'Batal', confirmButtonColor:'#dc3545'
            }).then(function (r) { if (r.isConfirmed) removeItem(cartId); });
            return;
        }
        updateQty(cartId, qty);
    });

    $(document).on('click', '.btn-remove', function () {
        const cartId = $(this).data('id');
        Swal.fire({ icon:'warning', title:'Hapus produk?', text:'Produk ini akan dihapus dari keranjang.',
            showCancelButton:true, confirmButtonText:'Ya, hapus', cancelButtonText:'Batal', confirmButtonColor:'#dc3545'
        }).then(function (r) { if (r.isConfirmed) removeItem(cartId); });
    });

    $('#btn-clear-cart-mobile, #btn-clear-cart-desktop').on('click', function () { clearCart(); });
    $('#btn-checkout-mobile, #btn-checkout-desktop').on('click', function () {
        window.location.href = "{{ url('marketplace/checkout') }}";
    });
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
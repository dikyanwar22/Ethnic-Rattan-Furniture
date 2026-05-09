<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Akun</title>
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

        /* ── Section card ── */
        .section-card {
            background: #fff; border-radius: 14px; padding: 16px;
            margin-bottom: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            border: 1px solid #f0f0f0;
        }
        .section-title {
            font-size: 12px; font-weight: 700; color: #888;
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px;
        }

        /* ── Info Alert ── */
        .info-alert {
            background: #e7f3ff; border-left: 4px solid #007bff;
            padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;
            font-size: 13px; color: #004085;
        }
        .info-alert i { margin-right: 8px; color: #007bff; }

        /* ── Form ── */
        .form-control {
            border-radius: 8px; font-size: 14px; border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 4px; }

        /* ── Password Toggle ── */
        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%); cursor: pointer;
            color: #888; font-size: 14px; z-index: 10;
        }
        .password-toggle:hover { color: #007bff; }

        /* ── Password Strength Indicator ── */
        .password-strength {
            height: 4px; background: #e0e0e0; border-radius: 2px;
            margin-top: 6px; overflow: hidden; display: none;
        }
        .password-strength-bar {
            height: 100%; width: 0%; transition: all 0.3s;
            background: #dc3545;
        }
        .password-strength-text {
            font-size: 11px; margin-top: 4px; display: none;
        }

        /* ── Button Save ── */
        .btn-save-account {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff; border: none; border-radius: 12px; padding: 14px;
            font-size: 15px; font-weight: 700; width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3); transition: opacity 0.2s;
        }
        .btn-save-account:hover { opacity: 0.9; color: #fff; }
        .btn-save-account:disabled { opacity: 0.6; }

        /* ── Security Tips ── */
        .security-tips {
            background: #f8f9fa; border-radius: 10px; padding: 16px;
            margin-top: 16px;
        }
        .security-tips-title {
            font-size: 13px; font-weight: 700; color: #333;
            margin-bottom: 10px; display: flex; align-items: center; gap: 8px;
        }
        .security-tips-title i { color: #28a745; }
        .security-tips ul {
            margin: 0; padding-left: 20px; font-size: 12px; color: #666;
        }
        .security-tips ul li { margin-bottom: 4px; }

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
            .section-card { width: 100%; }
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
                max-width: 600px; margin: 0 auto;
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
        <span class="title">Update Akun</span>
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
            <span class="nd-link nd-dropdown-toggle active" onclick="toggleDropdown('dd-profil')" style="gap:8px;">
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
        
        <!-- Info Alert -->
        <div class="info-alert">
            <i class="fas fa-shield-alt"></i>
            Pastikan Anda menggunakan email yang valid dan password yang kuat untuk keamanan akun Anda.
        </div>

        <!-- Form Email -->
        <div class="section-card">
            <div class="section-title"><i class="fas fa-envelope mr-1"></i> Update Email</div>

            <div class="form-group mb-3">
                <label>Email Saat Ini</label>
                <input type="email" class="form-control" id="current_email" readonly style="background:#f8f9fa;">
            </div>

            <div class="form-group mb-0">
                <label>Email Baru <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;"><i class="fas fa-envelope"></i></span>
                    </div>
                    <input type="email" class="form-control" id="new_email" placeholder="email@example.com" style="border-radius:0 8px 8px 0;">
                </div>
                <small class="text-danger d-none" id="err_email">Email tidak valid</small>
                <small class="text-muted d-block mt-1"><i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengubah email</small>
            </div>
        </div>

        <!-- Form Password -->
        <div class="section-card">
            <div class="section-title"><i class="fas fa-lock mr-1"></i> Update Password</div>

            <div class="form-group mb-3">
                <label>Password Baru <span class="text-danger">*</span></label>
                <div class="password-wrapper">
                    <input type="password" class="form-control" id="new_password" placeholder="Minimal 8 karakter">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('new_password')"></i>
                </div>
                <div class="password-strength" id="password_strength">
                    <div class="password-strength-bar" id="password_strength_bar"></div>
                </div>
                <small class="password-strength-text" id="password_strength_text"></small>
                <small class="text-danger d-none" id="err_password">Password minimal 8 karakter</small>
                <small class="text-muted d-block mt-1"><i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengubah password</small>
            </div>

            <div class="form-group mb-0">
                <label>Konfirmasi Password Baru <span class="text-danger">*</span></label>
                <div class="password-wrapper">
                    <input type="password" class="form-control" id="confirm_password" placeholder="Ulangi password baru">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('confirm_password')"></i>
                </div>
                <small class="text-danger d-none" id="err_confirm">Password tidak cocok</small>
            </div>

            <!-- Security Tips -->
            <div class="security-tips">
                <div class="security-tips-title">
                    <i class="fas fa-shield-alt"></i>
                    Tips Password Aman
                </div>
                <ul>
                    <li>Gunakan minimal 8 karakter</li>
                    <li>Kombinasikan huruf besar, kecil, angka, dan simbol</li>
                    <li>Jangan gunakan informasi pribadi (nama, tanggal lahir)</li>
                    <li>Gunakan password yang unik untuk setiap akun</li>
                </ul>
            </div>
        </div>

        <!-- Button Simpan -->
        <div class="section-card">
            <button class="btn-save-account" id="btn-save">
                <i class="fas fa-save mr-1"></i> Simpan Perubahan
            </button>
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

// ── Toggle Password Visibility ──
function togglePassword(fieldId) {
    const field = $('#' + fieldId);
    const icon = field.siblings('.password-toggle');
    
    if (field.attr('type') === 'password') {
        field.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        field.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
}

// ── Password Strength Checker ──
$('#new_password').on('input', function() {
    const password = $(this).val();
    
    if (password.length === 0) {
        $('#password_strength').hide();
        $('#password_strength_text').hide();
        return;
    }
    
    let strength = 0;
    let strengthText = '';
    let strengthColor = '';
    
    // Check length
    if (password.length >= 8) strength += 25;
    if (password.length >= 12) strength += 25;
    
    // Check for lowercase
    if (/[a-z]/.test(password)) strength += 12;
    
    // Check for uppercase
    if (/[A-Z]/.test(password)) strength += 12;
    
    // Check for numbers
    if (/[0-9]/.test(password)) strength += 13;
    
    // Check for special characters
    if (/[^a-zA-Z0-9]/.test(password)) strength += 13;
    
    // Set strength level
    if (strength <= 30) {
        strengthText = 'Lemah';
        strengthColor = '#dc3545';
    } else if (strength <= 60) {
        strengthText = 'Sedang';
        strengthColor = '#ffc107';
    } else if (strength <= 85) {
        strengthText = 'Kuat';
        strengthColor = '#28a745';
    } else {
        strengthText = 'Sangat Kuat';
        strengthColor = '#007bff';
    }
    
    $('#password_strength').show();
    $('#password_strength_bar').css({
        'width': strength + '%',
        'background': strengthColor
    });
    
    $('#password_strength_text').show().html(
        `<span style="color:${strengthColor};font-weight:600;">${strengthText}</span>`
    );
});

// ── Email Validation ──
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// ── Load Current Email ──
function loadCurrentEmail() {
    $.ajax({
        url: '/api/account/current',
        type: 'GET',
        success: function(response) {
            if (response.data && response.data.email) {
                $('#current_email').val(response.data.email);
            }
        },
        error: function() {
            $('#current_email').val('email@example.com');
        }
    });
}

// ── Validasi & Simpan ──
$('#btn-save').on('click', function() {
    let valid = true;
    let hasChanges = false;
    
    // Reset error messages
    $('small[id^="err_"]').addClass('d-none');
    
    const newEmail = $('#new_email').val().trim();
    const newPassword = $('#new_password').val();
    const confirmPassword = $('#confirm_password').val();
    
    // Validasi Email (jika diisi)
    if (newEmail) {
        hasChanges = true;
        if (!isValidEmail(newEmail)) {
            $('#err_email').removeClass('d-none');
            valid = false;
        }
    }
    
    // Validasi Password (jika diisi)
    if (newPassword || confirmPassword) {
        hasChanges = true;
        
        if (newPassword.length > 0 && newPassword.length < 8) {
            $('#err_password').removeClass('d-none');
            valid = false;
        }
        
        if (newPassword !== confirmPassword) {
            $('#err_confirm').removeClass('d-none');
            valid = false;
        }
    }
    
    // Cek apakah ada perubahan
    if (!hasChanges) {
        Swal.fire({
            icon: 'info',
            title: 'Tidak Ada Perubahan',
            text: 'Silakan isi email baru atau password baru untuk update akun',
            confirmButtonColor: '#007bff'
        });
        return;
    }
    
    if (!valid) {
        Swal.fire({
            icon: 'warning',
            title: 'Data Tidak Valid',
            text: 'Mohon periksa kembali data yang Anda masukkan',
            confirmButtonColor: '#007bff'
        });
        return;
    }
    
    // Konfirmasi simpan
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi Perubahan',
        html: 'Apakah Anda yakin ingin menyimpan perubahan ini?<br><small class="text-muted">Pastikan email dan password yang Anda masukkan sudah benar</small>',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (!result.isConfirmed) return;
        
        // Disable button & loading
        const btn = $('#btn-save');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
        
        // Prepare data
        const updateData = {};
        
        if (newEmail) {
            updateData.email = newEmail;
        }
        
        if (newPassword) {
            updateData.password = newPassword;
            updateData.password_confirmation = confirmPassword;
        }
        
        // Ajax request
        $.ajax({
            url: '/api/account/update',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: updateData,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: 'Akun Anda berhasil diperbarui<br><small class="text-muted">Perubahan akan berlaku saat login berikutnya</small>',
                    confirmButtonColor: '#007bff'
                }).then(() => {
                    // Clear form
                    $('#new_email').val('');
                    $('#new_password').val('');
                    $('#confirm_password').val('');
                    $('#password_strength').hide();
                    $('#password_strength_text').hide();
                    
                    // Reload current email
                    loadCurrentEmail();
                    
                    // Jika email berubah, redirect ke login
                    if (newEmail) {
                        setTimeout(() => {
                            window.location.href = '{{ url("login") }}';
                        }, 1500);
                    }
                });
            },
            error: function(xhr) {
                let errorMsg = 'Terjadi kesalahan, silakan coba lagi';
                
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    
                    // Handle validation errors
                    if (xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        if (errors.email) {
                            $('#err_email').removeClass('d-none').text(errors.email[0]);
                        }
                        if (errors.password) {
                            $('#err_password').removeClass('d-none').text(errors.password[0]);
                        }
                    }
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMsg,
                    confirmButtonColor: '#007bff'
                });
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Perubahan');
            }
        });
    });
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

// ── Load Data on Ready ──
$(document).ready(function() {
    loadCurrentEmail();
});

</script>
</body>
</html>
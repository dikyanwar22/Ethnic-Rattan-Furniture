<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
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

        /* ── Avatar Upload ── */
        .avatar-upload-wrapper {
            display: flex; flex-direction: column; align-items: center;
            padding: 20px 0; margin-bottom: 10px;
        }
        .avatar-preview {
            width: 120px; height: 120px; border-radius: 50%;
            background: #f0f0f0; display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden; border: 3px solid #007bff;
            box-shadow: 0 4px 12px rgba(0,123,255,0.2);
        }
        .avatar-preview img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .avatar-preview i {
            font-size: 40px; color: #ccc;
        }
        .avatar-upload-btn {
            position: absolute; bottom: 0; right: 0;
            width: 36px; height: 36px; border-radius: 50%;
            background: #007bff; color: white; border: 3px solid white;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: opacity 0.2s;
        }
        .avatar-upload-btn:hover { opacity: 0.85; }
        .avatar-upload-btn i { font-size: 14px; }
        #avatar_input { display: none; }
        .avatar-info {
            text-align: center; margin-top: 12px; font-size: 12px; color: #888;
        }

        /* ── Form ── */
        .form-control {
            border-radius: 8px; font-size: 14px; border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 4px; }

        /* ── Gender Radio ── */
        .gender-options {
            display: flex; gap: 20px; padding: 8px 0;
        }
        .custom-control-label {
            font-size: 14px; color: #555; cursor: pointer;
        }

        /* ── Button Save ── */
        .btn-save-profile {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff; border: none; border-radius: 12px; padding: 14px;
            font-size: 15px; font-weight: 700; width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3); transition: opacity 0.2s;
        }
        .btn-save-profile:hover { opacity: 0.9; color: #fff; }
        .btn-save-profile:disabled { opacity: 0.6; }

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
        <span class="title">Edit Profil</span>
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
        <div style="flex:0 0 10px;"></div>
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
                <a class="dd-item btn-logout" href="javascript:void(0);" class="dd-item" href="#" style="color:#dc3545;"><i class="fas fa-sign-out-alt dd-icon" style="color:#dc3545;"></i> Logout</a>
            </div>
        </div>
        <a class="nd-cart" href="{{ url('marketplace/cart') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            <span class="notification-badge">0</span>
        </a>
    </nav>

    <!-- Konten Utama -->
    <main class="desktop-main">
        
        <div class="section-card">
            <div class="section-title"><i class="fas fa-user-circle mr-1"></i> Informasi Profil</div>

            <!-- Upload Avatar -->
            <div class="avatar-upload-wrapper">
                <div class="avatar-preview" id="avatarPreview">
                    <i class="fas fa-user-circle"></i>
                    <label for="avatar_input" class="avatar-upload-btn">
                        <i class="fas fa-camera"></i>
                    </label>
                </div>
                <input type="file" id="avatar_input" accept="image/*">
                <div class="avatar-info">
                    <i class="fas fa-info-circle"></i> Ukuran maksimal 2MB (JPG, PNG)
                </div>
            </div>

            <!-- Nama Lengkap -->
            <div class="form-group mb-3">
                <label>Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="full_name" placeholder="Masukkan nama lengkap">
                <small class="text-danger d-none" id="err_name">Nama wajib diisi</small>
            </div>

            <!-- Jenis Kelamin -->
            <div class="form-group mb-3">
                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                <div class="gender-options">
                    <div class="custom-control custom-radio">
                        <input type="radio" id="male" name="gender" class="custom-control-input" value="1">
                        <label class="custom-control-label" for="male">
                            <i class="fas fa-mars text-primary"></i> Laki-laki
                        </label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="female" name="gender" class="custom-control-input" value="2">
                        <label class="custom-control-label" for="female">
                            <i class="fas fa-venus text-danger"></i> Perempuan
                        </label>
                    </div>
                </div>
                <small class="text-danger d-none" id="err_gender">Pilih jenis kelamin</small>
            </div>

            <!-- Provinsi, Kota, Kecamatan, Desa -->
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="form-group mb-3">
                        <label>Provinsi <span class="text-danger">*</span></label>
                        <select class="form-control" id="province">
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <small class="text-danger d-none" id="err_province">Provinsi wajib dipilih</small>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="form-group mb-3">
                        <label>Kota / Kabupaten <span class="text-danger">*</span></label>
                        <select class="form-control" id="city">
                            <option value="">Pilih Kota</option>
                        </select>
                        <small class="text-danger d-none" id="err_city">Kota wajib dipilih</small>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="form-group mb-3">
                        <label>Kecamatan <span class="text-danger">*</span></label>
                        <select class="form-control" id="district">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        <small class="text-danger d-none" id="err_district">Kecamatan wajib dipilih</small>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="form-group mb-3">
                        <label>Kelurahan / Desa <span class="text-danger">*</span></label>
                        <select class="form-control" id="village">
                            <option value="">Pilih Kelurahan/Desa</option>
                        </select>
                        <small class="text-danger d-none" id="err_village">Kelurahan/Desa wajib dipilih</small>
                    </div>
                </div>
            </div>

            <!-- Setelah form Nama Lengkap -->
            <div class="form-group mb-3">
                <label>Nomor HP</label>
                <input type="tel" class="form-control" id="phone" placeholder="08xxxxxxxxxx">
            </div>

            <!-- Setelah field Village -->
            <div class="form-group mb-3">
                <label>Kode Pos</label>
                <input type="text" class="form-control" id="postal_code" placeholder="Contoh: 45155" maxlength="10">
            </div>

            <!-- Alamat Lengkap -->
            <div class="form-group mb-3">
                <label>Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea class="form-control" id="address" rows="3" placeholder="Contoh: Jl. Merdeka No. 123, RT 001/RW 002"></textarea>
                <small class="text-danger d-none" id="err_address">Alamat wajib diisi</small>
            </div>

            <!-- Button Simpan -->
            <button class="btn-save-profile" id="btn-save">
                <i class="fas fa-save mr-1"></i> Simpan Profil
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
            <li class="nav-item"><a class="nav-link-custom btn-logout" href="javascript:void(0);"></a><i class="fas fa-sign-out-alt fa-lg"></i><br><span>LOGOUT</span></a></li>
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

$(document).ready(function() {
    // Load provinsi dulu, setelah selesai baru load profile
    loadProvincesFirst();
});

function loadProvincesFirst() {
    $.get('/api/provinces', function(data) {
        let html = '<option value="">Pilih Provinsi</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#province').html(html);

        // Setelah provinsi selesai dimuat, baru load profil
        loadProfileData();

    }).fail(function() {
        console.log('Gagal load provinsi');
    });
}

function loadProfileData() {
    $.ajax({
        url: '{{ url("endpoint/profile") }}',
        type: 'GET',
        success: function(response) {
            if (!response.success) return;

            const data = response.data;

            console.log('Data profil:', data); // debug

            // Field teks langsung
            $('#full_name').val(data.name         || '');
            $('#phone').val(data.phone            || '');
            $('#postal_code').val(data.postal_code || '');
            $('#address').val(data.address || '');

            //Gender
            if (data.gender) {
                $('input[name="gender"][value="' + data.gender + '"]').prop('checked', true);
            }

            // Avatar
            if (data.avatar) {
                $('#avatarPreview').html(`
                    <img src="${data.avatar}" alt="Avatar">
                    <label for="avatar_input" class="avatar-upload-btn">
                        <i class="fas fa-camera"></i>
                    </label>
                `);
            }

            // Wilayah — chain: province → city → district → village
            if (data.province) {

                // Set province (sudah ada options-nya)
                $('#province').val(data.province);

                // Load kota
                $.get('/api/cities/' + data.province, function(cities) {
                    let html = '<option value="">Pilih Kota</option>';
                    cities.forEach(c => html += `<option value="${c.id}">${c.name}</option>`);
                    $('#city').html(html);

                    if (data.city) {
                        $('#city').val(data.city);

                        // Load kecamatan
                        $.get('/api/districts/' + data.city, function(districts) {
                            let html = '<option value="">Pilih Kecamatan</option>';
                            districts.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
                            $('#district').html(html);

                            if (data.district) {
                                $('#district').val(data.district);

                                // Load kelurahan
                                $.get('/api/villages/' + data.district, function(villages) {
                                    let html = '<option value="">Pilih Kelurahan/Desa</option>';
                                    villages.forEach(v => html += `<option value="${v.id}">${v.name}</option>`);
                                    $('#village').html(html);

                                    if (data.village) {
                                        $('#village').val(data.village);
                                    }
                                });
                            }
                        });
                    }
                });
            }
        },
        error: function(xhr) {
            console.log('Gagal load profil', xhr);
        }
    });
}

// ── Avatar Preview ──
$('#avatar_input').on('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    // Validasi ukuran (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        Swal.fire({
            icon: 'error',
            title: 'File Terlalu Besar',
            text: 'Ukuran file maksimal 2MB',
            confirmButtonColor: '#007bff'
        });
        $(this).val('');
        return;
    }

    // Validasi tipe file
    if (!file.type.match('image.*')) {
        Swal.fire({
            icon: 'error',
            title: 'Format Tidak Valid',
            text: 'File harus berupa gambar (JPG, PNG)',
            confirmButtonColor: '#007bff'
        });
        $(this).val('');
        return;
    }

    // Preview gambar
    const reader = new FileReader();
    reader.onload = function(e) {
        $('#avatarPreview').html(`
            <img src="${e.target.result}" alt="Avatar">
            <label for="avatar_input" class="avatar-upload-btn">
                <i class="fas fa-camera"></i>
            </label>
        `);
    }
    reader.readAsDataURL(file);
});

// ── Load Provinsi ──
function loadProvinces() {
    $.get('/api/provinces', function(data) {
        let html = '<option value="">Pilih Provinsi</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#province').html(html);
    }).fail(function() {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            text: 'Tidak dapat memuat data provinsi',
            confirmButtonColor: '#007bff'
        });
    });
}

// ── Load Kota ──
$('#province').on('change', function() {
    let id = $(this).val();
    if (!id) {
        $('#city').html('<option value="">Pilih Kota</option>');
        $('#district').html('<option value="">Pilih Kecamatan</option>');
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
        return;
    }

    $.get('/api/cities/' + id, function(data) {
        let html = '<option value="">Pilih Kota</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#city').html(html);
        $('#district').html('<option value="">Pilih Kecamatan</option>');
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
    });
});

// ── Load Kecamatan ──
$('#city').on('change', function() {
    let id = $(this).val();
    if (!id) {
        $('#district').html('<option value="">Pilih Kecamatan</option>');
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
        return;
    }

    $.get('/api/districts/' + id, function(data) {
        let html = '<option value="">Pilih Kecamatan</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#district').html(html);
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
    });
});

// ── Load Kelurahan/Desa ──
$('#district').on('change', function() {
    let id = $(this).val();
    if (!id) {
        $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
        return;
    }

    $.get('/api/villages/' + id, function(data) {
        let html = '<option value="">Pilih Kelurahan/Desa</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#village').html(html);
    });
});

// ── Validasi & Simpan ──
$('#btn-save').on('click', function() {
    let valid = true;

    // Reset error messages
    $('small[id^="err_"]').addClass('d-none');

    // Validasi nama
    const fullName = $('#full_name').val().trim();
    if (!fullName) {
        $('#err_name').removeClass('d-none');
        valid = false;
    }

    // Validasi jenis kelamin
    const gender = $('input[name="gender"]:checked').val();
    if (!gender) {
        $('#err_gender').removeClass('d-none');
        valid = false;
    }

    // Validasi provinsi
    const province = $('#province').val();
    if (!province) {
        $('#err_province').removeClass('d-none');
        valid = false;
    }

    // Validasi kota
    const city = $('#city').val();
    if (!city) {
        $('#err_city').removeClass('d-none');
        valid = false;
    }

    // Validasi kecamatan
    const district = $('#district').val();
    if (!district) {
        $('#err_district').removeClass('d-none');
        valid = false;
    }

    // Validasi kelurahan
    const village = $('#village').val();
    if (!village) {
        $('#err_village').removeClass('d-none');
        valid = false;
    }

    // Validasi alamat
    const address = $('#address').val().trim();
    if (!address) {
        $('#err_address').removeClass('d-none');
        valid = false;
    }

    if (!valid) {
        Swal.fire({
            icon: 'warning',
            title: 'Data Tidak Lengkap',
            text: 'Mohon lengkapi semua field yang wajib diisi',
            confirmButtonColor: '#007bff'
        });
        return;
    }

    // Konfirmasi simpan
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin ingin menyimpan perubahan profil?',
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

        // Prepare FormData
        const formData = new FormData();
        formData.append('name', fullName); 
        formData.append('gender', gender);
        formData.append('province', province);
        formData.append('city', city);
        formData.append('district', district);
        formData.append('village', village);
        formData.append('address', address);
        formData.append('phone', $('#phone').val());
        formData.append('postal_code', $('#postal_code').val());

        // Avatar (jika ada)
        const avatarFile = $('#avatar_input')[0].files[0];
        if (avatarFile) {
            formData.append('avatar', avatarFile);
        }

        // Ajax request
        $.ajax({
            url: '{{ url("endpoint/profile/update") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Profil Anda berhasil diperbarui',
                    confirmButtonColor: '#007bff'
                }).then(() => {
                    // Redirect atau reload
                    window.location.href = '{{ url("buyer_account") }}';
                });
            },
            error: function(xhr) {
                let errorMsg = 'Terjadi kesalahan, silakan coba lagi';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMsg,
                    confirmButtonColor: '#007bff'
                });
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Profil');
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

// ── Logout dengan SweetAlert2 ──
$(document).on('click', '.btn-logout', function(e) {
    e.preventDefault();

    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi Logout',
        html: 'Apakah Anda yakin ingin keluar dari akun Anda?',
        showCancelButton: true,
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        reverseButtons: true
    }).then((result) => {
        if (!result.isConfirmed) return;

        Swal.fire({
            title: 'Memproses...',
            text: 'Sedang logout dari sistem',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: '{{ url("buyer_account/logout") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Logout',
                    text: response.message || 'Anda telah keluar dari akun',
                    confirmButtonColor: '#007bff',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = '{{ url("login") }}';
                });
            },
            error: function(xhr) {
                let errorMsg = 'Terjadi kesalahan saat logout';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Logout Gagal',
                    text: errorMsg,
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    });
});
</script>
</body>
</html>
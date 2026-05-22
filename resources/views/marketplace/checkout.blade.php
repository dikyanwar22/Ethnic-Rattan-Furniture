<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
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

        /* ── Form ── */
        .form-control {
            border-radius: 8px; font-size: 14px; border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 4px; }

        /* ── Order item ── */
        .order-item {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 0; border-bottom: 1px solid #f0f0f0;
        }
        .order-item:last-child { border-bottom: none; }
        .order-item img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
        .order-item .item-name { font-size: 13px; font-weight: 600; color: #222; margin: 0 0 2px; }
        .order-item .item-qty { font-size: 11px; color: #888; margin: 0; }
        .order-item .item-price { font-size: 13px; font-weight: 700; color: #007bff; margin-left: auto; white-space: nowrap; }

        /* ── Summary ── */
        .summary-row {
            display: flex; justify-content: space-between;
            font-size: 13px; color: #555; margin-bottom: 8px;
        }
        .summary-row.total {
            font-size: 15px; font-weight: 700; color: #222;
            border-top: 1px solid #eee; padding-top: 10px; margin-top: 4px; margin-bottom: 0;
        }

        /* ── Button checkout ── */
        .btn-checkout-final {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff; border: none; border-radius: 12px; padding: 14px;
            font-size: 15px; font-weight: 700; width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3); transition: opacity 0.2s;
        }
        .btn-checkout-final:hover { opacity: 0.9; color: #fff; }
        .btn-checkout-final:disabled { opacity: 0.6; }

        /* ── Skeleton ── */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e8e8e8 50%, #f0f0f0 75%);
            background-size: 200% 100%; animation: shimmer 1.2s infinite; border-radius: 8px;
        }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

        /* ── Empty ── */
        .empty-box { text-align: center; padding: 40px 20px; }
        .empty-box img { width: 100px; opacity: 0.35; margin-bottom: 12px; }
        .empty-box p { color: #aaa; font-size: 14px; }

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
            .desktop-main { padding: 20px; box-sizing: border-box; }


/* 📱 FIX AGAR TIDAK NEMPEL KE SAMPING */
@media (max-width: 991.98px) {

body {
    padding-left: 10px;
    padding-right: 10px;
}

.checkout-grid {
        display: grid;
        grid-template-columns: 1fr; /* 🔥 ini kunci utama */
        gap: 16px;
    }

}

.section-card {
    width: 100%;
}
main.desktop-main {
    max-width: 100%;
    overflow-x: hidden;
}

.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 24px;
    align-items: start;
    width: 100%;
    max-width: 100%;
    margin: 0;
}
            .order-item .item-name { white-space: normal; max-width: 100%; }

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

        @media (max-width: 991.98px) {

.checkout-grid {
    grid-template-columns: 1fr !important;
    gap: 16px;
}

main.desktop-main {
    padding: 10px !important;
}

}
    </style>
</head>
<body>

    <!-- Top Navbar (mobile only) -->
    <div class="top-navbar d-lg-none">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Checkout</span>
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
        <div class="checkout-grid">

            <!-- Kolom kiri: form -->
            <div>
                <div class="section-card" id="form-section">
                    <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Data Pengiriman</div>

            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="form-group mb-3">
                        <label>Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="customer_name" placeholder="Masukkan nama lengkap">
                        <small class="text-danger d-none" id="err_name">Nama wajib diisi</small>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-group mb-3">
                        <label>Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="border-radius:8px 0 0 8px;"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="tel" class="form-control" id="customer_phone" placeholder="08xxx" style="border-radius:0 8px 8px 0;">
                        </div>
                        <small class="text-danger d-none" id="err_phone">Nomor HP wajib diisi</small>
                    </div>
                </div>
            </div>

                    <div class="row">
                        <div class="col-12 col-md-4">
                            <div class="form-group mb-3">
                                <label>Provinsi <span class="text-danger">*</span></label>
                                <select class="form-control" id="province"><option value="">Pilih Provinsi</option></select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group mb-3">
                                <label>Kota / Kabupaten <span class="text-danger">*</span></label>
                                <select class="form-control" id="city"><option value="">Pilih Kota</option></select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group mb-3">
                                <label>Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-control" id="district"><option value="">Pilih Kecamatan</option></select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group mb-3">
                                <label>Kelurahan / Desa <span class="text-danger">*</span></label>
                                <select class="form-control" id="village"><option value="">Pilih Kelurahan/Desa</option></select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group mb-3">
                                <label>Kode Pos <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="postal_code" placeholder="Kode Pos">
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="form-group mb-3">
                                <label>Pilih Kurir <span class="text-danger">*</span></label>
                                <select class="form-control" id="courier"><option value="">Pilih Kurir</option></select>
                            </div>
                        </div>
                    </div>

            <div class="row">
                <div class="col-12 col-md-4">
                <div class="form-group mb-3">
                                <label>Tipe Lokasi <span class="text-danger">*</span></label>
                                <select class="form-control" id="location_type" name="location_type" required>
                                    <option value="">Pilih Tipe Lokasi</option>

                                    <!-- Hunian -->
                                    <option value="Rumah">Rumah</option>
                                    <option value="Kost">Kost</option>
                                    <option value="Kontrakan">Kontrakan</option>
                                    <option value="Apartemen">Apartemen</option>
                                    <option value="Rusun">Rusun</option>
                                    <option value="Villa">Villa</option>
                                    <option value="Perumahan">Perumahan</option>
                                    <option value="Asrama">Asrama</option>
                                    <option value="Guest House">Guest House</option>
                                    <option value="Homestay">Homestay</option>

                                    <!-- Usaha -->
                                    <option value="Warung">Warung</option>
                                    <option value="Toko">Toko</option>
                                    <option value="Ruko">Ruko</option>
                                    <option value="Kios">Kios</option>
                                    <option value="Gudang">Gudang</option>
                                    <option value="Pabrik">Pabrik</option>
                                    <option value="Bengkel">Bengkel</option>
                                    <option value="Salon">Salon</option>
                                    <option value="Laundry">Laundry</option>
                                    <option value="Apotek">Apotek</option>

                                    <!-- Perkantoran -->
                                    <option value="Kantor">Kantor</option>
                                    <option value="Gedung">Gedung</option>
                                    <option value="Rukan">Rukan</option>
                                    <option value="Co-Working Space">Co-Working Space</option>

                                    <!-- Pendidikan -->
                                    <option value="Sekolah">Sekolah</option>
                                    <option value="Kampus">Kampus</option>
                                    <option value="Pesantren">Pesantren</option>

                                    <!-- Kesehatan -->
                                    <option value="Rumah Sakit">Rumah Sakit</option>
                                    <option value="Klinik">Klinik</option>
                                    <option value="Puskesmas">Puskesmas</option>

                                    <!-- Pariwisata -->
                                    <option value="Hotel">Hotel</option>
                                    <option value="Resort">Resort</option>
                                    <option value="Villa">Villa</option>
                                    <option value="Cottage">Cottage</option>

                                    <!-- Pemerintahan -->
                                    <option value="Instansi Pemerintah">Instansi Pemerintah</option>
                                    <option value="Kelurahan">Kelurahan</option>
                                    <option value="Kecamatan">Kecamatan</option>

                                    <!-- Keagamaan -->
                                    <option value="Masjid">Masjid</option>
                                    <option value="Gereja">Gereja</option>
                                    <option value="Pura">Pura</option>
                                    <option value="Vihara">Vihara</option>

                                    <!-- Lainnya -->
                                    <option value="Pos Security">Pos Security</option>
                                    <option value="Mess">Mess</option>
                                    <option value="Barak">Barak</option>
                                    <option value="Tempat Usaha">Tempat Usaha</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                <small class="text-danger d-none" id="err_location_type">Tipe Lokasi wajib diisi</small>
                            </div>
                </div>

                <div class="col-12 col-md-8">
                <div class="form-group mb-3">
                        <label>Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="customer_address" rows="3" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota..."></textarea>
                        <small class="text-danger d-none" id="err_address">Alamat wajib diisi</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-8">
                     <div class="form-group mb-3">
                        <label>Catatan <span class="text-muted" style="font-weight:400;">(opsional)</span></label>
                        <input type="text" class="form-control" id="notes" placeholder="Contoh: Warna merah, ukuran L">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-group mb-0">
                        <label>Metode Pembayaran <span class="text-danger">*</span></label>
                        <div class="custom-control custom-radio mt-1">
                            <input type="radio" id="cod" name="payment_method" class="custom-control-input" value="cod" checked>
                            <label class="custom-control-label" for="cod">COD (Bayar di Tempat)</label>
                        </div>
                        <div class="custom-control custom-radio mt-1">
                            <input type="radio" id="transfer" name="payment_method" class="custom-control-input" value="transfer">
                            <label class="custom-control-label" for="transfer">Transfer Bank</label>
                        </div>
                    </div>
                </div>
            </div>

                </div>
            </div>

            <!-- Kolom kanan: ringkasan + tombol -->
            <div>
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Ringkasan Pesanan</div>
                    <div id="order-items">
                        <div class="skeleton mb-2" style="height:50px;"></div>
                        <div class="skeleton mb-2" style="height:50px; opacity:0.6;"></div>
                    </div>
                </div>

                <div class="section-card" id="summary-section" style="display:none;">
                    <div class="section-title"><i class="fas fa-receipt mr-1"></i> Rincian Harga</div>
                    <div class="summary-row"><span>Subtotal</span><span id="summary-subtotal">Rp 0</span></div>
                    <div class="summary-row"><span>Ongkos Kirim</span><span id="shipping-cost">Rp 0</span></div>
                    <div class="summary-row total"><span>Total Pembayaran</span><span id="summary-total">Rp 0</span></div>
                </div>

                <div id="checkout-btn-wrapper" style="display:none;" class="mb-4">
                    <button class="btn-checkout-final" id="btn-complete">
                        <i class="fas fa-lock mr-1"></i> Buat Pesanan
                    </button>
                </div>
            </div>

        </div><!-- /checkout-grid -->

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

function loadProvinces() {
    $.get('/api/provinces', function(data){
        let html = '<option value="">Pilih Provinsi</option>';
        data.forEach(item => { html += `<option value="${item.id}">${item.name}</option>`; });
        $('#province').html(html);
    }).fail(function(){ alert('Gagal load provinsi'); });
}

$('#province').on('change', function(){
    let id = $(this).val();
    $.get('/api/cities/' + id, function(data){
        let html = '<option value="">Pilih Kota</option>';
        data.forEach(item => { html += `<option value="${item.id}">${item.name}</option>`; });
        $('#city').html(html);
    });
});

$('#city').on('change', function(){
    let city_id = $(this).val();
    if (!city_id) return;

    // 🔥 LOAD KECAMATAN
    $.get('/api/districts/' + city_id, function(data){
        let html = '<option value="">Pilih Kecamatan</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#district').html(html);
    });

    // reset kelurahan
    $('#village').html('<option value="">Pilih Kelurahan</option>');

    // 🔥 LOAD ONGKIR DARI API RAJAONGKIR
    $('#courier').html('<option>⏳ Mengecek ongkir...</option>');
    
    $.ajax({
        url: '/api/ongkir',
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Guest-Token': getGuestToken()
        },
        data: { 
            destination: city_id 
        },
        success: function(res){
            if (!res || res.length === 0) {
                $('#courier').html('<option value="">Tidak ada layanan kurir tersedia</option>');
                return;
            }

            let html = '<option value="">Pilih Kurir</option>';
            
            res.forEach(courier => {
                if (courier.costs && courier.costs.length > 0) {
                    courier.costs.forEach(service => {
                        let cost = service.cost[0].value;
                        let etd = service.cost[0].etd || 'N/A';
                        
                        html += `<option value="${courier.code}|${service.service}|${cost}">
                            ${courier.name.toUpperCase()} - ${service.service} (${etd} hari) - Rp ${formatRupiah(cost)}
                        </option>`;
                    });
                }
            });
            
            $('#courier').html(html);
        },
        error: function(xhr, status, error) {
            console.error('Error loading ongkir:', error);
            $('#courier').html('<option value="">❌ Gagal memuat ongkir, coba lagi</option>');
            
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memuat Ongkir',
                text: 'Terjadi kesalahan saat mengecek ongkos kirim. Silakan refresh halaman.',
                confirmButtonColor: '#007bff'
            });
        }
    });
});

$('#district').on('change', function(){
    let id = $(this).val();
    $.get('/api/villages/' + id, function(data){
        let html = '<option value="">Pilih Kelurahan</option>';
        data.forEach(item => { html += `<option value="${item.id}">${item.name}</option>`; });
        $('#village').html(html);
    });
});

$('#courier').on('change', function(){
    let val = $(this).val();
    if (!val) return;

    let parts = val.split('|');
    let ongkir = parseInt(parts[2]);

    let subtotal = parseInt($('#summary-subtotal').text().replace(/\D/g, ''));
    let total = subtotal + ongkir;

    $('#summary-total').text('Rp ' + formatRupiah(total));
    $('.summary-row:nth-child(2) span:last').text('Rp ' + formatRupiah(ongkir));

    loadOrderSummary();
});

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

function loadOrderSummary() {
    let ongkir = 0;

    let courierVal = $('#courier').val();
    if (courierVal) {
        let parts = courierVal.split('|');
        ongkir = parseInt(parts[2]) || 0;
    }

    $.ajax({
        url: "{{ url('endpoint/cart/list') }}", type: 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        success: function (res) {
            if (!res.data || res.data.length === 0) {
                $('#order-items').html(`<div class="empty-box"><img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="empty"><p>Keranjang kosong</p><a href="{{ url('marketplace') }}" class="btn btn-primary btn-sm"><i class="fas fa-store"></i> Belanja Sekarang</a></div>`);
                return;
            }

            let html = '';
            res.data.forEach(function (item) {
                html += `<div class="order-item"><img src="${item.cover}" alt="${item.name}"><div style="flex:1;min-width:0;"><p class="item-name">${item.name}</p><p class="item-qty">${item.quantity} x Rp ${formatRupiah(item.final_price)}</p></div><span class="item-price">Rp ${formatRupiah(item.subtotal)}</span></div>`;
            });

            $('#order-items').html(html);
            $('#summary-subtotal').text('Rp ' + formatRupiah(res.total));

            $('#shipping-cost').text('Rp ' + formatRupiah(ongkir));
            $('#summary-total').text('Rp ' + formatRupiah(res.total + ongkir));

            $('#summary-section').show();
            $('#checkout-btn-wrapper').show();
        },
        error: function () {
            $('#order-items').html('<p class="text-danger text-center">Gagal memuat data.</p>');
        }
    });
}

$(document).ready(function () {
    loadOrderSummary();
    loadProvinces();

    $('#btn-complete').on('click', function () {
        const name    = $('#customer_name').val().trim();
        const phone   = $('#customer_phone').val().trim();
        const address = $('#customer_address').val().trim();
        const location_type = $('#location_type').val().trim();
        const notes   = $('#notes').val().trim();
        let valid = true;

        if (!name) { $('#err_name').removeClass('d-none'); valid = false; } else { $('#err_name').addClass('d-none'); }
        if (!phone) { $('#err_phone').removeClass('d-none'); valid = false; } else { $('#err_phone').addClass('d-none'); }
        if (!address) { $('#err_address').removeClass('d-none'); valid = false; } else { $('#err_address').addClass('d-none'); }
        if (!location_type) { $('#err_location_type').removeClass('d-none'); valid = false; } else { $('#err_location_type').addClass('d-none'); }

        if (!valid) {
            Swal.fire({ icon:'warning', title:'Lengkapi Data', text:'Mohon isi semua field yang wajib diisi.', confirmButtonColor:'#007bff' });
            return;
        }

        Swal.fire({
            icon:'question', title:'Konfirmasi Pesanan',
            html:`Pesanan akan dikirim ke:<br><strong>${address}</strong><br><br>Lanjutkan?`,
            showCancelButton:true, confirmButtonText:'Ya, Pesan Sekarang', cancelButtonText:'Cek Lagi', confirmButtonColor:'#007bff',
        }).then(function (result) {
            if (!result.isConfirmed) return;
            let courierVal = ($('#courier').val() || '||').split('|');
            const btn = $('#btn-complete');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
            $.ajax({
                url: "{{ url('endpoint/checkout/process') }}", type: 'POST',
                headers: { 'X-Guest-Token': getGuestToken(), 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                data: {
                    customer_name: name, customer_phone: phone, location_type: location_type, customer_address: address, notes: notes,
                    province: $('#province').val(), city: $('#city').val(), district: $('#district').val(),
                    village: $('#village').val(), postal_code: $('#postal_code').val(),
                    courier: courierVal[0], courier_service: courierVal[1], shipping_cost: courierVal[2],
                },
                success: function (res) {
                    if (res.success) {
                        Swal.fire({
                            icon:'success', title:'Pesanan Berhasil! 🎉',
                            html:`Kode pesanan Anda:<br><strong style="font-size:1.4rem;color:#007bff;letter-spacing:1px;">${res.order_code}</strong><br><small style="color:#888;">Simpan kode ini untuk melacak pesanan</small>`,
                            confirmButtonText:'Lihat Detail Pesanan', confirmButtonColor:'#007bff', allowOutsideClick:false,
                        }).then(function () { window.location.href = "{{ url('marketplace/order-success') }}/" + res.order_code; });
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-lock mr-1"></i> Buat Pesanan');
                    let msg = 'Terjadi kesalahan, coba lagi.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    Swal.fire({ icon:'error', title:'Gagal!', text:msg, confirmButtonColor:'#007bff' });
                }
            });
        });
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --ink: #007bff;
            --ink-soft: #0056b3;
            --gold: #C99A3D;
            --gold-soft: #F3E6C9;
            --bg: #F6F7FB;
            --surface: #FFFFFF;
            --border: #E7E9F2;
            --text-body: #333B58;
            --text-muted: #6B7280;
            --success: #1F9D55;
            --danger: #D64550;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--bg);
            padding-bottom: 84px;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: var(--text-body);
        }

        h1, h2, h3, .section-title, .mc-name, .btn-save-profile {
            font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
        }

        .mono { font-family: 'IBM Plex Mono', monospace; }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: var(--ink); padding: 14px 16px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 12px rgba(27,37,89,0.25);
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: 600; font-size: 15px; letter-spacing: .3px; }

        /* ── Member Card (signature element) ── */
        .member-card {
            background: linear-gradient(135deg, var(--ink) 0%, #339dff 60%, var(--ink-soft) 100%);
            border-radius: 18px;
            padding: 22px 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(27,37,89,0.28);
            margin: 16px 10px 14px;
        }
        .member-card::before {
            /* perforated ticket-stub notch, left edge */
            content: '';
            position: absolute; left: -10px; top: 50%; transform: translateY(-50%);
            width: 20px; height: 20px; background: var(--bg);
            border-radius: 50%;
        }
        .member-card::after {
            content: '';
            position: absolute; right: -10px; top: 50%; transform: translateY(-50%);
            width: 20px; height: 20px; background: var(--bg);
            border-radius: 50%;
        }
        .mc-row { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 14px; position: relative; z-index: 2; }
        .mc-ring-wrap { position: relative; width: 128px; height: 128px; flex-shrink: 0; }
        .mc-ring-wrap svg { width: 128px; height: 128px; transform: rotate(-90deg); }
        .mc-ring-track { stroke: rgba(255,255,255,0.18); }
        .mc-ring-progress { stroke: var(--gold); stroke-linecap: round; transition: stroke-dashoffset .5s ease; }
        .mc-avatar {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
            width: 104px; height: 104px; border-radius: 50%;
            background: #3395ff; display: flex; align-items: center; justify-content: center;
            overflow: hidden; border: 3px solid #fff;
        }
        .mc-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .mc-avatar i { font-size: 38px; color: rgba(255,255,255,0.55); }
        .mc-avatar-btn {
            position: absolute; bottom: 2px; right: 2px;
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--gold); color: var(--ink); border: 3px solid var(--ink);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 13px; z-index: 3;
        }
        .mc-info { min-width: 0; width: 100%; }
        .mc-name { font-size: 19px; font-weight: 700; margin: 0 0 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .mc-sub { font-size: 11.5px; color: rgba(255,255,255,0.6); margin: 0 0 9px; letter-spacing: .3px; }
        .mc-pct { font-size: 11.5px; font-weight: 600; color: var(--gold); transition: color .2s; }
        .mc-pct.is-complete { color: #F4F1EA; font-weight: 800; }
        .mc-id-row {
            margin-top: 16px; padding-top: 14px;
            border-top: 1px dashed rgba(255,255,255,0.22);
            display: flex; align-items: center; justify-content: center; gap: 10px;
            position: relative; z-index: 2; text-align: center;
        }
        .mc-id-label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.45); }
        .mc-id-value { font-size: 13px; font-weight: 600; letter-spacing: .5px; }
        #avatar_input { display: none; }

        /* ── Section card ── */
        .section-card {
            background: var(--surface); border-radius: 16px; padding: 20px 18px;
            margin: 0 10px 14px; box-shadow: 0 2px 14px rgba(27,37,89,0.06);
            border: 1px solid var(--border);
        }
        .section-title {
            font-size: 15px; font-weight: 600; color: var(--ink);
            margin-bottom: 4px; display: flex; align-items: center; gap: 8px;
        }
        .section-title i { color: var(--gold); font-size: 14px; }
        .section-desc { font-size: 12.5px; color: var(--text-muted); margin-bottom: 16px; }

        /* ── Form ── */
        .form-control {
            border-radius: 10px; font-size: 14px; border: 1.5px solid var(--border);
            padding: 10px 12px; height: auto; color: var(--text-body);
        }
        .form-control:focus {
            border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,154,61,0.15);
        }
        label { font-size: 12.5px; font-weight: 600; color: var(--ink-soft); margin-bottom: 5px; letter-spacing: .2px; }
        .avatar-info { text-align: center; margin-top: 10px; font-size: 11.5px; color: var(--text-muted); }

        /* ── Gender pill toggle (radios kept functional, visually hidden) ── */
        .gender-options { display: flex; gap: 10px; padding: 4px 0 2px; }
        .gender-pill { position: relative; flex: 1; }
        .gender-pill input { position: absolute; opacity: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
        .gender-pill label {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            border: 1.5px solid var(--border); border-radius: 10px; padding: 10px 8px;
            font-size: 13.5px; font-weight: 600; color: var(--text-muted); margin: 0;
            transition: all .15s; cursor: pointer;
        }
        .gender-pill input:checked + label {
            border-color: var(--gold); background: var(--gold-soft); color: var(--ink);
        }
        .gender-pill label i { font-size: 15px; }

        /* ── Button Save ── */
        .btn-save-profile {
            background: linear-gradient(135deg, var(--ink), var(--ink-soft));
            color: #fff; border: none; border-radius: 12px; padding: 14px;
            font-size: 14.5px; font-weight: 700; width: 100%; letter-spacing: .2px;
            box-shadow: 0 6px 16px rgba(27,37,89,0.25); transition: opacity .2s, transform .15s;
        }
        .btn-save-profile:hover { opacity: 0.92; color: #fff; transform: translateY(-1px); }
        .btn-save-profile:disabled { opacity: 0.6; transform: none; }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: var(--ink); padding: 0.2rem 0; z-index: 1000;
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
        }

        /* ══════════════════════════════════════
           DESKTOP (≥ 992px)
        ══════════════════════════════════════ */
        @media (min-width: 992px) {

            .top-navbar    { display: none !important; }
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            .navbar-desktop {
                display: flex; align-items: center; background: var(--ink);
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
            .navbar-desktop .nd-link.active { background: rgba(255,255,255,0.22); color: #fff; font-weight: 700; border-radius: 6px; }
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
                position: absolute; top: -5px; right: -5px; background: var(--danger); color: white;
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
            .nd-dropdown-menu .dd-item:hover { background: var(--gold-soft); color: var(--ink); }
            .nd-dropdown-menu .dd-item i.dd-icon { width: 16px; text-align: center; color: #888; font-size: 13px; }
            .nd-dropdown-menu .dd-item:hover i.dd-icon { color: var(--ink); }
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

            /* Desktop main: two-column layout, member card sticky left */
            .desktop-main {
                max-width: 980px !important;
                margin: 32px auto !important;
                padding: 0 20px !important;
                display: grid;
                grid-template-columns: 300px 1fr;
                align-items: start;
                gap: 24px;
            }
            .profile-sidebar { position: sticky; top: 76px; }
            .member-card { margin: 0 0 16px; padding: 26px 22px; }
            .profile-content .section-card { margin: 0 0 18px; padding: 26px 26px; }
            .mc-name { font-size: 19px; }

            .desktop-footer {
                width: 100%; background: #fff; padding: 32px 40px 0;
                border-top: 1px solid var(--border); margin-top: 40px;
            }
            .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; max-width: 1200px; margin: 0 auto 28px; }
            .footer-heading { font-size: 11px; font-weight: 700; color: #444; letter-spacing: 1px; margin-bottom: 12px; }
            .footer-links { list-style: none; padding: 0; margin: 0; }
            .footer-links li { font-size: 13px; color: #666; margin-bottom: 8px; }
            .footer-links a { font-size: 13px; color: #666 !important; text-decoration: none !important; transition: color .15s; }
            .footer-links a:hover { color: var(--ink) !important; }
            .footer-store-btn {
                display: inline-flex; align-items: center; gap: 10px; background: #111;
                color: #fff !important; border-radius: 8px; padding: 8px 14px;
                font-size: 13px; text-decoration: none !important; transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials { display: flex; gap: 14px; margin-top: 4px; }
            .footer-socials a { font-size: 20px; color: #444 !important; text-decoration: none !important; transition: color .15s; }
            .footer-socials a:hover { color: var(--ink) !important; }
            .footer-bottom {
                border-top: 1px solid var(--border); text-align: center; font-size: 12px; color: #aaa;
                padding: 16px 0 8px; margin: 0 -40px; padding-left: 40px; padding-right: 40px;
            }

            .chat-float {
                position: fixed; bottom: 28px; right: 24px; z-index: 9999;
                display: flex; align-items: center; gap: 8px; background: #25D366;
                color: #fff; border-radius: 50px; padding: 12px 20px;
                font-size: 14px; font-weight: 700; text-decoration: none !important;
                box-shadow: 0 4px 16px rgba(37,211,102,0.4); transition: opacity .2s, transform .2s;
            }
            .chat-float:hover { opacity: .9; transform: translateY(-2px); color: #fff; }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat { margin-left: 6px; font-size: 13px; opacity: .7; cursor: pointer; line-height: 1; }
            .chat-float .close-chat:hover { opacity: 1; }
        }

        @media (max-width: 991.98px) {
            body { padding-left: 0; padding-right: 0; }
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

    @include('marketplace.navbar')

    <!-- Konten Utama -->
    <main class="desktop-main">

        <!-- ── Member Card (signature element) ── -->
        <div class="profile-sidebar">
            <div class="member-card">
                <div class="mc-row">
                    <div class="mc-ring-wrap">
                        <svg viewBox="0 0 128 128">
                            <circle class="mc-ring-track" cx="64" cy="64" r="58" fill="none" stroke-width="6"></circle>
                            <circle id="mcRingProgress" class="mc-ring-progress" cx="64" cy="64" r="58" fill="none" stroke-width="6"
                                stroke-dasharray="364" stroke-dashoffset="364"></circle>
                        </svg>
                        <div class="mc-avatar" id="avatarPreview">
                            <i class="fas fa-user"></i>
                        </div>
                        <label for="avatar_input" class="mc-avatar-btn">
                            <i class="fas fa-camera"></i>
                        </label>
                    </div>
                    <div class="mc-info">
                        <p class="mc-name" id="mcName">Pembeli</p>
                        <p class="mc-sub">Akun Marketplace</p>
                        <span class="mc-pct"><span id="mcPct">0</span>% profil lengkap</span>
                    </div>
                </div>
                <div class="mc-id-row">
                    <div>
                        <div class="mc-id-label">Bergabung sejak</div>
                        <div class="mc-id-value mono" id="mcJoined">—</div>
                    </div>
                    <i class="fas fa-shield-alt" style="color: var(--gold); font-size: 18px;"></i>
                </div>
            </div>
            <input type="file" id="avatar_input" accept="image/*">
            <div class="avatar-info d-none d-lg-block">
                <i class="fas fa-info-circle"></i> Ukuran maksimal 2MB (JPG, PNG)
            </div>
        </div>

        <div class="profile-content">

            <div class="section-card">
                <div class="section-title"><i class="fas fa-id-card"></i> Informasi Pribadi</div>
                <div class="section-desc">Data ini digunakan untuk sapaan dan komunikasi terkait pesanan Anda.</div>

                <div class="avatar-info d-lg-none" style="margin-bottom: 14px;">
                    <i class="fas fa-info-circle"></i> Ukuran foto maksimal 2MB (JPG, PNG)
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
                        <div class="gender-pill">
                            <input type="radio" id="male" name="gender" value="1">
                            <label for="male"><i class="fas fa-mars"></i> Laki-laki</label>
                        </div>
                        <div class="gender-pill">
                            <input type="radio" id="female" name="gender" value="2">
                            <label for="female"><i class="fas fa-venus"></i> Perempuan</label>
                        </div>
                    </div>
                    <small class="text-danger d-none" id="err_gender">Pilih jenis kelamin</small>
                </div>

                <!-- Nomor HP -->
                <div class="form-group mb-3">
                    <label>Nomor HP</label>
                    <input type="tel" class="form-control" id="phone" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div class="section-card">
                <div class="section-title"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</div>
                <div class="section-desc">Pastikan alamat sesuai agar pesanan sampai tanpa kendala.</div>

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
                    <div class="col-12 col-md-6">
                        <div class="form-group mb-3">
                            <label>Kode Pos</label>
                            <input type="text" class="form-control mono" id="postal_code" placeholder="Contoh: 45155" maxlength="10">
                        </div>
                    </div>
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

        </div>

        <div class="page-bottom-spacer"></div>
    </main>

    @include('marketplace.footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {
    // Load provinsi dulu, setelah selesai baru load profile
    loadProvincesFirst();
    bindCompletenessListeners();
});

/* ── Member card: profile completeness ring ── */
const RING_CIRCUMFERENCE = 2 * Math.PI * 58; // r=58

function updateCompleteness() {
    const fields = [
        $('#full_name').val(),
        $('input[name="gender"]:checked').val(),
        $('#phone').val(),
        $('#province').val(),
        $('#city').val(),
        $('#district').val(),
        $('#village').val(),
        $('#postal_code').val(),
        $('#address').val(),
        ($('#avatarPreview img').length ? 'x' : '')
    ];
    const filled = fields.filter(v => v && String(v).trim() !== '').length;
    const pct = Math.round((filled / fields.length) * 100);

    $('#mcPct').text(pct);
    $('.mc-pct').toggleClass('is-complete', pct === 100);
    const offset = RING_CIRCUMFERENCE - (pct / 100) * RING_CIRCUMFERENCE;
    $('#mcRingProgress').attr('stroke-dasharray', RING_CIRCUMFERENCE).css('stroke-dashoffset', offset);
}

function bindCompletenessListeners() {
    $('#full_name, #phone, #postal_code, #address').on('input', updateCompleteness);
    $('#province, #city, #district, #village').on('change', updateCompleteness);
    $('input[name="gender"]').on('change', updateCompleteness);
}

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

            // Member card
            $('#mcName').text(data.name || 'Pembeli');
            if (data.created_at) {
                $('#mcJoined').text(data.created_at);
            }

            //Gender
            if (data.gender) {
                $('input[name="gender"][value="' + data.gender + '"]').prop('checked', true);
            }

            // Avatar
            if (data.avatar) {
                $('#avatarPreview').html(`<img src="${data.avatar}" alt="Avatar">`);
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

                                    updateCompleteness();
                                });
                            } else {
                                updateCompleteness();
                            }
                        });
                    } else {
                        updateCompleteness();
                    }
                });
            } else {
                updateCompleteness();
            }

            updateCompleteness();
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
        $('#avatarPreview').html(`<img src="${e.target.result}" alt="Avatar">`);
        updateCompleteness();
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
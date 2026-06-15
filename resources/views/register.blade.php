<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Marketplace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f4f6fb;
        }

        /* ── Kiri: Desktop Panel ── */
        .left-panel {
            width: 52%;
            background: linear-gradient(145deg, #0062e6 0%, #007bff 55%, #38b6ff 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 48px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
            top: -100px; right: -120px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            bottom: -80px; left: -80px;
        }

        .main-illustration {
            width: 320px;
            max-width: 100%;
            margin-bottom: 36px;
            filter: drop-shadow(0 24px 40px rgba(0,0,0,0.18));
            animation: floatUp 3s ease-in-out infinite alternate;
        }
        @keyframes floatUp {
            from { transform: translateY(0); }
            to   { transform: translateY(-14px); }
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(6px);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
            margin-bottom: 28px;
            border: 1px solid rgba(255,255,255,0.25);
        }

        .left-panel h2 {
            color: #fff;
            font-size: 26px;
            font-weight: 800;
            text-align: center;
            line-height: 1.35;
            margin-bottom: 12px;
        }
        .left-panel p {
            color: rgba(255,255,255,0.78);
            font-size: 14px;
            text-align: center;
            line-height: 1.6;
            max-width: 300px;
        }

        /* Keuntungan list di desktop */
        .benefit-list {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            max-width: 300px;
        }
        .benefit-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            padding: 10px 14px;
        }
        .benefit-icon {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #fff;
            flex-shrink: 0;
        }
        .benefit-text {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            line-height: 1.3;
        }
        .benefit-text span {
            font-size: 11px;
            font-weight: 400;
            color: rgba(255,255,255,0.65);
            display: block;
        }

        /* ── Mobile Header ── */
        .mobile-header {
            display: none;
            width: 100%;
            background: linear-gradient(145deg, #0062e6 0%, #007bff 60%, #38b6ff 100%);
            padding: 32px 24px 28px;
            position: relative;
            overflow: hidden;
            flex-direction: column;
            align-items: center;
        }
        .mobile-header::before {
            content: '';
            position: absolute;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
            top: -80px; right: -80px;
        }
        .mobile-header::after {
            content: '';
            position: absolute;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            bottom: -50px; left: -40px;
        }

        .mobile-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            z-index: 1;
        }
        .mobile-logo-icon {
            width: 46px; height: 46px;
            background: rgba(255,255,255,0.2);
            border: 1.5px solid rgba(255,255,255,0.35);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
        }
        .mobile-logo-text {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }
        .mobile-logo-text span {
            font-size: 11px;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            display: block;
            letter-spacing: 0;
            margin-top: -2px;
        }

        /* Ilustrasi SVG register untuk mobile — tema daftar/bergabung */
        .mobile-illustration-wrap {
            position: relative;
            width: 100%;
            max-width: 300px;
            z-index: 1;
            margin-bottom: 20px;
        }
        .mobile-svg-main {
            width: 100%;
            animation: floatUp 3s ease-in-out infinite alternate;
        }

        .mobile-notif {
            position: absolute;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 10px;
            padding: 7px 10px;
            display: flex;
            align-items: center;
            gap: 7px;
            backdrop-filter: blur(6px);
            z-index: 2;
        }
        .mobile-notif.left {
            left: -8px;
            top: 20px;
            animation: floatUp 3s 0.5s ease-in-out infinite alternate;
        }
        .mobile-notif.right {
            right: -8px;
            bottom: 10px;
            animation: floatUp 3s 1s ease-in-out infinite alternate;
        }
        .mobile-notif-dot {
            width: 28px; height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }
        .mobile-notif-dot.green  { background: rgba(0,200,100,0.4); }
        .mobile-notif-dot.purple { background: rgba(130,80,255,0.45); }
        .mobile-notif-line1 { width: 62px; height: 7px; background: rgba(255,255,255,0.45); border-radius: 4px; margin-bottom: 4px; }
        .mobile-notif-line2 { width: 42px; height: 5px; background: rgba(255,255,255,0.25); border-radius: 3px; }

        .mobile-welcome {
            text-align: center;
            z-index: 1;
            margin-bottom: 18px;
        }
        .mobile-welcome h2 {
            color: #fff;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 5px;
            line-height: 1.3;
        }
        .mobile-welcome p {
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            line-height: 1.5;
            max-width: 260px;
            margin: 0 auto;
        }

        /* Benefit pills di mobile */
        .mobile-benefits {
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 1;
            width: 100%;
            max-width: 290px;
        }
        .mobile-benefit-row {
            display: flex;
            gap: 8px;
        }
        .mobile-benefit-pill {
            flex: 1;
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.22);
            border-radius: 50px;
            padding: 7px 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .mobile-benefit-pill i {
            font-size: 12px;
            color: rgba(255,255,255,0.85);
        }
        .mobile-benefit-pill span {
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
        }

        /* ── Kanan: Form ── */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
        }

        .form-box {
            width: 100%;
            max-width: 420px;
        }

        .form-box .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
            font-weight: 800;
            color: #007bff;
            margin-bottom: 28px;
        }
        .form-box .logo i { font-size: 22px; }

        .form-box h1 {
            font-size: 26px;
            font-weight: 800;
            color: #111;
            margin-bottom: 4px;
        }
        .form-box .subtitle {
            font-size: 14px;
            color: #888;
            margin-bottom: 28px;
        }
        .form-box .subtitle a {
            color: #007bff;
            font-weight: 600;
            text-decoration: none;
        }
        .form-box .subtitle a:hover { text-decoration: underline; }

        /* Input */
        .input-wrap {
            position: relative;
            margin-bottom: 16px;
        }
        .input-wrap label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            letter-spacing: .3px;
        }
        .input-wrap .input-field {
            width: 100%;
            padding: 11px 16px 11px 44px;
            border: 1.5px solid #e0e5ef;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            color: #222;
            background: #fff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .input-wrap .input-field:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.12);
        }
        .input-wrap .input-field.is-invalid {
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231,76,60,0.1);
        }
        .input-wrap .input-icon {
            position: absolute;
            left: 14px;
            bottom: 20px;
            color: #aab;
            font-size: 15px;
            pointer-events: none;
        }
        .input-wrap .toggle-pw {
            position: absolute;
            right: 14px;
            bottom: 20px;
            color: #aab;
            font-size: 15px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            transition: color .15s;
        }
        .input-wrap .toggle-pw:hover { color: #007bff; }

        .err-msg {
            font-size: 11px;
            color: #e74c3c;
            margin-top: 4px;
            display: none;
        }
        .err-msg.show { display: block; }

        /* Dua kolom untuk nama + HP */
        .row-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Password strength bar */
        .pw-strength {
            margin-top: 6px;
            height: 4px;
            border-radius: 2px;
            background: #e8ecf3;
            overflow: hidden;
        }
        .pw-strength-bar {
            height: 100%;
            border-radius: 2px;
            width: 0%;
            transition: width .3s, background .3s;
        }

        /* Submit */
        .btn-daftar {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #007bff 0%, #0056d6 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: opacity .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 16px rgba(0,123,255,0.30);
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 4px;
        }
        .btn-daftar:hover { opacity: .92; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(0,123,255,0.35); }
        .btn-daftar:active { transform: translateY(0); }
        .btn-daftar:disabled { opacity: .65; cursor: not-allowed; transform: none; }

        .or-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 18px 0;
            color: #ccc;
            font-size: 12px;
        }
        .or-divider::before, .or-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e8ecf3;
        }

        .login-link {
            text-align: center;
            font-size: 14px;
            color: #888;
        }
        .login-link a {
            color: #007bff;
            font-weight: 700;
            text-decoration: none;
        }
        .login-link a:hover { text-decoration: underline; }

        /* Syarat & ketentuan */
        .tnc-check {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 16px;
            font-size: 12px;
            color: #666;
        }
        .tnc-check input[type="checkbox"] {
            margin-top: 2px;
            accent-color: #007bff;
            cursor: pointer;
            flex-shrink: 0;
        }
        .tnc-check a { color: #007bff; font-weight: 600; text-decoration: none; }
        .tnc-check a:hover { text-decoration: underline; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            body { flex-direction: column !important; }
            .left-panel { display: none !important; }
            .mobile-header { display: flex !important; width: 100% !important; }
            .right-panel {
                flex: none !important;
                width: 100% !important;
                padding: 24px 20px 48px;
                align-items: flex-start;
            }
            .form-box .logo { display: none; }
            .form-box h1 { font-size: 22px; }
            .form-box .subtitle { margin-bottom: 20px; }
            .row-2col { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>

  <!-- ── Mobile Header ── -->
  <div class="mobile-header">

    <div class="mobile-logo">
      <div class="mobile-logo-icon">
        <i class="fas fa-shopping-bag"></i>
      </div>
      <div class="mobile-logo-text">
        Marketplace
        <span>Daftar gratis sekarang</span>
      </div>
    </div>

    <!-- Ilustrasi SVG tema daftar/bergabung -->
    <div class="mobile-illustration-wrap">

      <!-- Notif kiri atas -->
      <div class="mobile-notif left">
        <div class="mobile-notif-dot green">✓</div>
        <div>
          <div class="mobile-notif-line1"></div>
          <div class="mobile-notif-line2"></div>
        </div>
      </div>

      <svg class="mobile-svg-main" viewBox="0 0 280 170" fill="none" xmlns="http://www.w3.org/2000/svg">

        <!-- Panel latar -->
        <rect x="16" y="14" width="248" height="142" rx="16" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.25)" stroke-width="1.2"/>

        <!-- Header panel -->
        <rect x="16" y="14" width="248" height="30" rx="16" fill="rgba(255,255,255,0.2)"/>
        <rect x="16" y="32" width="248" height="12" fill="rgba(255,255,255,0.2)"/>
        <!-- Ikon user besar di tengah header -->
        <circle cx="140" cy="29" r="10" fill="rgba(255,255,255,0.35)"/>
        <circle cx="140" cy="26" r="4" fill="rgba(255,255,255,0.7)"/>
        <path d="M132 36 Q140 31 148 36" stroke="rgba(255,255,255,0.7)" stroke-width="1.5" fill="none" stroke-linecap="round"/>

        <!-- Form fields dalam ilustrasi -->
        <!-- Field 1: Nama -->
        <rect x="28" y="54" width="224" height="18" rx="6" fill="rgba(255,255,255,0.15)"/>
        <circle cx="41" cy="63" r="4" fill="rgba(255,255,255,0.4)"/>
        <rect x="52" y="59" width="80" height="8" rx="4" fill="rgba(255,255,255,0.35)"/>
        <!-- checkmark -->
        <circle cx="238" cy="63" r="7" fill="rgba(0,210,100,0.45)"/>
        <text x="238" y="67" text-anchor="middle" font-size="8" fill="#fff">✓</text>

        <!-- Field 2: Email -->
        <rect x="28" y="80" width="224" height="18" rx="6" fill="rgba(255,255,255,0.15)"/>
        <circle cx="41" cy="89" r="4" fill="rgba(255,255,255,0.4)"/>
        <rect x="52" y="85" width="100" height="8" rx="4" fill="rgba(255,255,255,0.3)"/>
        <circle cx="238" cy="89" r="7" fill="rgba(0,210,100,0.45)"/>
        <text x="238" y="93" text-anchor="middle" font-size="8" fill="#fff">✓</text>

        <!-- Field 3: Password (aktif / fokus) -->
        <rect x="28" y="106" width="224" height="18" rx="6" fill="rgba(255,255,255,0.22)" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
        <circle cx="41" cy="115" r="4" fill="rgba(255,255,255,0.5)"/>
        <!-- Password dots -->
        <circle cx="58" cy="115" r="3" fill="rgba(255,255,255,0.6)"/>
        <circle cx="68" cy="115" r="3" fill="rgba(255,255,255,0.6)"/>
        <circle cx="78" cy="115" r="3" fill="rgba(255,255,255,0.6)"/>
        <circle cx="88" cy="115" r="3" fill="rgba(255,255,255,0.6)"/>
        <!-- Kursor berkedip -->
        <rect x="96" y="110" width="2" height="10" rx="1" fill="rgba(255,255,255,0.8)"/>

        <!-- Tombol Daftar -->
        <rect x="28" y="132" width="224" height="18" rx="9" fill="rgba(255,255,255,0.25)"/>
        <text x="140" y="145" text-anchor="middle" font-size="9" font-weight="700" fill="#fff">Daftar Sekarang →</text>

        <!-- Dekorasi -->
        <circle cx="22" cy="160" r="4" fill="rgba(255,255,255,0.18)"/>
        <circle cx="262" cy="18" r="4" fill="rgba(255,255,255,0.2)"/>
        <circle cx="268" cy="150" r="3" fill="rgba(255,255,255,0.15)"/>
      </svg>

      <!-- Notif kanan bawah -->
      <div class="mobile-notif right">
        <div class="mobile-notif-dot purple">🎉</div>
        <div>
          <div class="mobile-notif-line1"></div>
          <div class="mobile-notif-line2"></div>
        </div>
      </div>
    </div>

    <!-- Teks sambutan -->
    <div class="mobile-welcome">
      <h2>Bergabung Sekarang, Gratis!</h2>
      <p>Buat akun dan nikmati ribuan produk pilihan dengan harga terbaik.</p>
    </div>

    <!-- Benefit pills -->
    <div class="mobile-benefits">
      <div class="mobile-benefit-row">
        <div class="mobile-benefit-pill">
          <i class="fas fa-shield-alt"></i>
          <span>Aman &amp; Terpercaya</span>
        </div>
        <div class="mobile-benefit-pill">
          <i class="fas fa-bolt"></i>
          <span>Daftar Cepat</span>
        </div>
      </div>
      <div class="mobile-benefit-row">
        <div class="mobile-benefit-pill">
          <i class="fas fa-tag"></i>
          <span>Harga Terbaik</span>
        </div>
        <div class="mobile-benefit-pill">
          <i class="fas fa-gift"></i>
          <span>Bonus Member</span>
        </div>
      </div>
    </div>

  </div>

  <!-- ── Kiri: Desktop Panel ── -->
  <div class="left-panel d-none d-md-flex flex-column align-items-center justify-content-center">

    <div class="badge-pill">
      <i class="fas fa-user-plus"></i> Daftar Gratis Sekarang
    </div>

    <!-- Ilustrasi SVG desktop -->
    <svg class="main-illustration" viewBox="0 0 360 280" fill="none" xmlns="http://www.w3.org/2000/svg">

      <!-- Panel form besar -->
      <rect x="50" y="20" width="260" height="220" rx="18" fill="rgba(255,255,255,0.14)" stroke="rgba(255,255,255,0.28)" stroke-width="1.5"/>

      <!-- Header panel -->
      <rect x="50" y="20" width="260" height="40" rx="18" fill="rgba(255,255,255,0.22)"/>
      <rect x="50" y="46" width="260" height="14" fill="rgba(255,255,255,0.22)"/>
      <circle cx="180" cy="40" r="14" fill="rgba(255,255,255,0.3)"/>
      <circle cx="180" cy="36" r="5.5" fill="rgba(255,255,255,0.7)"/>
      <path d="M170 50 Q180 44 190 50" stroke="rgba(255,255,255,0.7)" stroke-width="2" fill="none" stroke-linecap="round"/>
      <text x="180" y="74" text-anchor="middle" font-size="11" font-weight="700" fill="rgba(255,255,255,0.6)">Buat Akun Baru</text>

      <!-- Field Nama -->
      <rect x="66" y="84" width="228" height="22" rx="7" fill="rgba(255,255,255,0.15)"/>
      <circle cx="80" cy="95" r="5" fill="rgba(255,255,255,0.4)"/>
      <rect x="92" y="90" width="90" height="10" rx="5" fill="rgba(255,255,255,0.35)"/>
      <circle cx="282" cy="95" r="8" fill="rgba(0,210,100,0.5)"/>
      <text x="282" y="99" text-anchor="middle" font-size="10" fill="#fff">✓</text>

      <!-- Field Email -->
      <rect x="66" y="114" width="228" height="22" rx="7" fill="rgba(255,255,255,0.15)"/>
      <circle cx="80" cy="125" r="5" fill="rgba(255,255,255,0.4)"/>
      <rect x="92" y="120" width="110" height="10" rx="5" fill="rgba(255,255,255,0.3)"/>
      <circle cx="282" cy="125" r="8" fill="rgba(0,210,100,0.5)"/>
      <text x="282" y="129" text-anchor="middle" font-size="10" fill="#fff">✓</text>

      <!-- Field HP -->
      <rect x="66" y="144" width="108" height="22" rx="7" fill="rgba(255,255,255,0.15)"/>
      <circle cx="80" cy="155" r="5" fill="rgba(255,255,255,0.4)"/>
      <rect x="92" y="150" width="60" height="10" rx="5" fill="rgba(255,255,255,0.28)"/>

      <!-- Field Password (fokus) -->
      <rect x="182" y="144" width="112" height="22" rx="7" fill="rgba(255,255,255,0.22)" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
      <circle cx="194" cy="155" r="5" fill="rgba(255,255,255,0.5)"/>
      <circle cx="206" cy="155" r="3.5" fill="rgba(255,255,255,0.65)"/>
      <circle cx="215" cy="155" r="3.5" fill="rgba(255,255,255,0.65)"/>
      <circle cx="224" cy="155" r="3.5" fill="rgba(255,255,255,0.65)"/>
      <rect x="230" y="149" width="2" height="12" rx="1" fill="rgba(255,255,255,0.8)"/>

      <!-- Password strength bar -->
      <rect x="66" y="172" width="228" height="4" rx="2" fill="rgba(255,255,255,0.15)"/>
      <rect x="66" y="172" width="160" height="4" rx="2" fill="rgba(100,220,130,0.65)"/>

      <!-- Checkbox syarat -->
      <rect x="66" y="184" width="12" height="12" rx="3" fill="rgba(255,255,255,0.3)" stroke="rgba(255,255,255,0.4)" stroke-width="1"/>
      <text x="72" y="193" text-anchor="middle" font-size="9" fill="#fff">✓</text>
      <rect x="84" y="187" width="130" height="6" rx="3" fill="rgba(255,255,255,0.25)"/>

      <!-- Tombol daftar -->
      <rect x="66" y="202" width="228" height="26" rx="13" fill="rgba(255,255,255,0.28)"/>
      <text x="180" y="219" text-anchor="middle" font-size="12" font-weight="700" fill="#fff">Daftar Sekarang →</text>

      <!-- Dekorasi floating -->
      <g transform="translate(10,80)">
        <rect width="96" height="40" rx="10" fill="rgba(255,255,255,0.16)" stroke="rgba(255,255,255,0.28)" stroke-width="1"/>
        <circle cx="20" cy="20" r="11" fill="rgba(255,180,0,0.45)"/>
        <text x="20" y="24" text-anchor="middle" font-size="12" fill="#fff">🎁</text>
        <rect x="38" y="11" width="46" height="7" rx="3.5" fill="rgba(255,255,255,0.4)"/>
        <rect x="38" y="22" width="32" height="6" rx="3" fill="rgba(255,255,255,0.22)"/>
      </g>

      <g transform="translate(258,224)">
        <rect width="96" height="40" rx="10" fill="rgba(255,255,255,0.16)" stroke="rgba(255,255,255,0.28)" stroke-width="1"/>
        <circle cx="20" cy="20" r="11" fill="rgba(130,80,255,0.45)"/>
        <text x="20" y="24" text-anchor="middle" font-size="12" fill="#fff">⭐</text>
        <rect x="38" y="11" width="46" height="7" rx="3.5" fill="rgba(255,255,255,0.4)"/>
        <rect x="38" y="22" width="32" height="6" rx="3" fill="rgba(255,255,255,0.22)"/>
      </g>

      <!-- Titik dekor -->
      <circle cx="36" cy="40" r="5" fill="rgba(255,255,255,0.25)"/>
      <circle cx="328" cy="80" r="4" fill="rgba(255,255,255,0.2)"/>
      <circle cx="320" cy="210" r="6" fill="rgba(255,255,255,0.15)"/>
    </svg>

    <h2>Bergabung Bersama Kami!</h2>
    <p>Daftar gratis dan nikmati pengalaman belanja terbaik dengan ribuan produk pilihan.</p>

    <!-- Benefit list desktop -->
    <div class="benefit-list">
      <div class="benefit-item">
        <div class="benefit-icon"><i class="fas fa-shield-alt"></i></div>
        <div class="benefit-text">
          Aman &amp; Terpercaya
          <span>Data Anda selalu terlindungi</span>
        </div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon"><i class="fas fa-tag"></i></div>
        <div class="benefit-text">
          Harga Terbaik
          <span>Penawaran eksklusif tiap hari</span>
        </div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon"><i class="fas fa-gift"></i></div>
        <div class="benefit-text">
          Bonus Member Baru
          <span>Voucher sambutan untuk Anda</span>
        </div>
      </div>
    </div>

  </div>

  <!-- ── Kanan: Form ── -->
  <div class="right-panel">
    <div class="form-box">

      <div class="logo">
        <i class="fas fa-shopping-bag"></i> Marketplace
      </div>

      <h1>Buat Akun</h1>
      <p class="subtitle">Sudah punya akun? <a href="{{ url('sign') }}">Masuk di sini</a></p>

      <!-- Nama & HP sejajar di desktop -->
      <div class="row-2col">
        <div class="input-wrap">
          <label>Nama Lengkap</label>
          <i class="fas fa-user input-icon"></i>
          <input type="text" id="name" class="input-field" placeholder="Nama lengkap Anda">
          <div class="err-msg" id="err_name">Nama wajib diisi</div>
        </div>
        <div class="input-wrap">
          <label>Nomor HP</label>
          <i class="fas fa-phone input-icon"></i>
          <input type="tel" id="phone" class="input-field" placeholder="08xxxxxxxxxx">
          <div class="err-msg" id="err_phone">Nomor HP wajib diisi</div>
        </div>
      </div>

      <!-- Email -->
      <div class="input-wrap">
        <label>Email</label>
        <i class="fas fa-envelope input-icon"></i>
        <input type="email" id="email" class="input-field" placeholder="Masukkan email Anda">
        <div class="err-msg" id="err_email">Email wajib diisi</div>
      </div>

      <!-- Password -->
      <div class="input-wrap">
        <label>Password</label>
        <i class="fas fa-lock input-icon"></i>
        <input type="password" id="password" class="input-field" placeholder="Minimal 6 karakter" style="padding-right:44px;">
        <button type="button" class="toggle-pw" id="togglePw1"><i class="fas fa-eye"></i></button>
        <div class="pw-strength"><div class="pw-strength-bar" id="pwBar"></div></div>
        <div class="err-msg" id="err_password">Password minimal 6 karakter</div>
      </div>

      <!-- Konfirmasi Password -->
      <div class="input-wrap">
        <label>Konfirmasi Password</label>
        <i class="fas fa-lock input-icon"></i>
        <input type="password" id="confirm_password" class="input-field" placeholder="Ulangi password" style="padding-right:44px;">
        <button type="button" class="toggle-pw" id="togglePw2"><i class="fas fa-eye"></i></button>
        <div class="err-msg" id="err_confirm">Password tidak sama</div>
      </div>

      <!-- Syarat & Ketentuan -->
      <div class="tnc-check">
        <input type="checkbox" id="tnc">
        <label for="tnc" style="cursor:pointer; margin:0;">
          Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> Marketplace
        </label>
      </div>
      <div class="err-msg" id="err_tnc" style="margin-top:-10px; margin-bottom:12px;">Harap setujui syarat &amp; ketentuan</div>

      <button class="btn-daftar" id="btn-register">
        <i class="fas fa-user-plus"></i> Daftar Sekarang
      </button>

      <div class="or-divider">atau</div>

      <div class="login-link">
        Sudah punya akun? <a href="{{ url('sign') }}">Masuk sekarang</a>
      </div>

    </div>
  </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Toggle password
  function makeToggle(btnId, inputId) {
    document.getElementById(btnId).addEventListener('click', function() {
      const input = document.getElementById(inputId);
      const icon  = this.querySelector('i');
      const hide  = input.type === 'password';
      input.type  = hide ? 'text' : 'password';
      icon.className = hide ? 'fas fa-eye-slash' : 'fas fa-eye';
    });
  }
  makeToggle('togglePw1', 'password');
  makeToggle('togglePw2', 'confirm_password');

  // Password strength
  document.getElementById('password').addEventListener('input', function() {
    const val = this.value;
    const bar = document.getElementById('pwBar');
    let w = 0, color = '#e74c3c';
    if (val.length >= 3) { w = 33; color = '#e67e22'; }
    if (val.length >= 6) { w = 66; color = '#f1c40f'; }
    if (val.length >= 8 && /[A-Z]/.test(val) && /[0-9]/.test(val)) { w = 100; color = '#2ecc71'; }
    bar.style.width = w + '%';
    bar.style.background = color;
  });

  // Show / hide error helper
  function showErr(id, show) {
    const el = document.getElementById(id);
    el.classList.toggle('show', show);
  }
  function markField(inputId, invalid) {
    const el = document.getElementById(inputId);
    el.classList.toggle('is-invalid', invalid);
  }

  $('#btn-register').click(function() {
    const name    = $('#name').val().trim();
    const email   = $('#email').val().trim();
    const phone   = $('#phone').val().trim();
    const pw      = $('#password').val();
    const confirm = $('#confirm_password').val();
    const tnc     = $('#tnc').is(':checked');

    let valid = true;

    showErr('err_name', !name);    markField('name', !name);    if(!name)    valid=false;
    showErr('err_email', !email);  markField('email', !email);  if(!email)   valid=false;
    showErr('err_phone', !phone);  markField('phone', !phone);  if(!phone)   valid=false;

    const pwBad = !pw || pw.length < 6;
    showErr('err_password', pwBad); markField('password', pwBad); if(pwBad) valid=false;

    const confirmBad = pw !== confirm;
    showErr('err_confirm', confirmBad); markField('confirm_password', confirmBad); if(confirmBad) valid=false;

    showErr('err_tnc', !tnc); if(!tnc) valid=false;

    if (!valid) return;

    const btn = $(this);
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');

    $.ajax({
      url: "{{ url('endpoint/register') }}",
      type: "POST",
      data: {
        name: name,
        email: email,
        phone: phone,
        password: pw,
        password_confirmation: confirm,
        _token: "{{ csrf_token() }}"
      },
      success: function(res) {
        if (res.success) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil Daftar 🎉',
            text: 'Akun Anda sudah aktif. Silakan login!',
            confirmButtonText: 'Login Sekarang',
            confirmButtonColor: '#007bff'
          }).then(() => {
            window.location.href = "{{ url('sign') }}";
          });
        }
      },
      error: function(xhr) {
        btn.prop('disabled', false).html('<i class="fas fa-user-plus"></i> Daftar Sekarang');
        let msg = 'Gagal mendaftar. Coba lagi.';
        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
      }
    });
  });
</script>

</body>
</html>
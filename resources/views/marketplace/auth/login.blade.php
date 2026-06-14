<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Marketplace</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      background: #f4f6fb;
    }

    /* ── Kiri: ilustrasi / branding ── */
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
      margin-bottom: 40px;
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

    .stats-row {
      display: flex;
      gap: 28px;
      margin-top: 32px;
    }
    .stat-item {
      text-align: center;
    }
    .stat-item .stat-num {
      font-size: 20px;
      font-weight: 800;
      color: #fff;
    }
    .stat-item .stat-label {
      font-size: 11px;
      color: rgba(255,255,255,0.65);
      margin-top: 2px;
    }
    .stat-divider {
      width: 1px;
      background: rgba(255,255,255,0.2);
      align-self: stretch;
    }

    /* ── Mobile Header ── */
    .mobile-header {
      display: none;
      background: linear-gradient(145deg, #0062e6 0%, #007bff 60%, #38b6ff 100%);
      padding: 36px 24px 32px;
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

    /* Logo area mobile */
    .mobile-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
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

    /* Ilustrasi SVG mini untuk mobile */
    .mobile-illustration-wrap {
      position: relative;
      width: 100%;
      max-width: 320px;
      z-index: 1;
      margin-bottom: 22px;
    }

    .mobile-svg-main {
      width: 100%;
      animation: floatUp 3s ease-in-out infinite alternate;
    }

    /* Floating badge notif kiri */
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
      top: 28px;
      animation: floatUp 3s 0.5s ease-in-out infinite alternate;
    }
    .mobile-notif.right {
      right: -8px;
      bottom: 12px;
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
    .mobile-notif-dot.green { background: rgba(0,200,100,0.4); }
    .mobile-notif-dot.yellow { background: rgba(255,190,0,0.4); }
    .mobile-notif-lines {}
    .mobile-notif-line1 {
      width: 62px; height: 7px;
      background: rgba(255,255,255,0.45);
      border-radius: 4px;
      margin-bottom: 4px;
    }
    .mobile-notif-line2 {
      width: 42px; height: 5px;
      background: rgba(255,255,255,0.25);
      border-radius: 3px;
    }

    /* Teks willkommen mobile */
    .mobile-welcome {
      text-align: center;
      z-index: 1;
      margin-bottom: 20px;
    }
    .mobile-welcome h2 {
      color: #fff;
      font-size: 20px;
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

    /* Stats pills di mobile */
    .mobile-stats {
      display: flex;
      gap: 8px;
      z-index: 1;
    }
    .mobile-stat-pill {
      background: rgba(255,255,255,0.15);
      border: 1px solid rgba(255,255,255,0.22);
      border-radius: 50px;
      padding: 6px 14px;
      text-align: center;
    }
    .mobile-stat-pill .s-num {
      font-size: 14px;
      font-weight: 800;
      color: #fff;
      line-height: 1;
    }
    .mobile-stat-pill .s-lbl {
      font-size: 10px;
      color: rgba(255,255,255,0.65);
      margin-top: 2px;
    }

    /* ── Kanan: form ── */
    .right-panel {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 32px;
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
      margin-bottom: 32px;
    }
    .form-box .logo i { font-size: 22px; }

    .form-box h1 {
      font-size: 28px;
      font-weight: 800;
      color: #111;
      margin-bottom: 6px;
    }
    .form-box .subtitle {
      font-size: 14px;
      color: #888;
      margin-bottom: 32px;
    }
    .form-box .subtitle a {
      color: #007bff;
      font-weight: 600;
      text-decoration: none;
    }
    .form-box .subtitle a:hover { text-decoration: underline; }

    .alert-box {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 16px;
      border-radius: 10px;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 20px;
      animation: fadeIn .3s ease;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
    .alert-danger-box  { background: #fff0f0; border: 1px solid #fcc; color: #c0392b; }
    .alert-success-box { background: #f0fff6; border: 1px solid #b2f0ce; color: #1a7a45; }
    .alert-warning-box { background: #fffbf0; border: 1px solid #fde68a; color: #92610a; }

    .input-wrap {
      position: relative;
      margin-bottom: 18px;
    }
    .input-wrap label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: #555;
      margin-bottom: 6px;
      letter-spacing: .3px;
    }
    .input-wrap .input-field {
      width: 100%;
      padding: 12px 16px 12px 44px;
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
    .input-wrap .input-icon {
      position: absolute;
      left: 14px;
      bottom: 13px;
      color: #aab;
      font-size: 15px;
      pointer-events: none;
    }
    .input-wrap .toggle-pw {
      position: absolute;
      right: 14px;
      bottom: 13px;
      color: #aab;
      font-size: 15px;
      cursor: pointer;
      transition: color .15s;
      background: none;
      border: none;
      padding: 0;
    }
    .input-wrap .toggle-pw:hover { color: #007bff; }

    .form-extras {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      margin-top: -4px;
    }
    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: #666;
      cursor: pointer;
    }
    .remember-me input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: #007bff;
      cursor: pointer;
    }
    .forgot-link {
      font-size: 13px;
      color: #007bff;
      font-weight: 600;
      text-decoration: none;
    }
    .forgot-link:hover { text-decoration: underline; }

    .btn-masuk {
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
    }
    .btn-masuk:hover {
      opacity: .92;
      transform: translateY(-1px);
      box-shadow: 0 8px 24px rgba(0,123,255,0.35);
    }
    .btn-masuk:active { transform: translateY(0); }

    .or-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 20px 0;
      color: #ccc;
      font-size: 12px;
    }
    .or-divider::before,
    .or-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e8ecf3;
    }

    .register-link {
      text-align: center;
      font-size: 14px;
      color: #888;
    }
    .register-link a {
      color: #007bff;
      font-weight: 700;
      text-decoration: none;
    }
    .register-link a:hover { text-decoration: underline; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
        background: #f4f6fb;
      }

      /* Sembunyikan panel desktop, tampilkan mobile header */
      .left-panel { display: none !important; }
      .mobile-header { display: flex; }

      .right-panel {
        flex: none;
        padding: 28px 20px 48px;
        align-items: flex-start;
      }

      .form-box .logo { display: none; } /* sudah ada di mobile header */
      .form-box h1 { font-size: 22px; }
      .form-box .subtitle { margin-bottom: 24px; }
    }
  </style>
</head>
<body>

  <!-- ── Mobile Header (hanya tampil di HP) ── -->
  <div class="mobile-header">

    <!-- Logo -->
    <div class="mobile-logo">
      <div class="mobile-logo-icon">
        <i class="fas fa-shopping-bag"></i>
      </div>
      <div class="mobile-logo-text">
        Marketplace
        <span>Belanja mudah &amp; aman</span>
      </div>
    </div>

    <!-- Ilustrasi SVG + notifikasi mengambang -->
    <div class="mobile-illustration-wrap">

      <!-- Notif kiri atas -->
      <div class="mobile-notif left">
        <div class="mobile-notif-dot green">✓</div>
        <div class="mobile-notif-lines">
          <div class="mobile-notif-line1"></div>
          <div class="mobile-notif-line2"></div>
        </div>
      </div>

      <!-- SVG ilustrasi toko -->
      <svg class="mobile-svg-main" viewBox="0 0 280 180" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Bodi toko / panel utama -->
        <rect x="20" y="20" width="240" height="145" rx="16" fill="rgba(255,255,255,0.13)" stroke="rgba(255,255,255,0.28)" stroke-width="1.2"/>

        <!-- Navbar toko dalam layar -->
        <rect x="20" y="20" width="240" height="28" rx="16" fill="rgba(255,255,255,0.22)"/>
        <rect x="20" y="36" width="240" height="12" fill="rgba(255,255,255,0.22)"/>
        <circle cx="38" cy="34" r="6" fill="rgba(255,255,255,0.5)"/>
        <rect x="52" y="30" width="60" height="8" rx="4" fill="rgba(255,255,255,0.35)"/>
        <rect x="196" y="30" width="52" height="8" rx="4" fill="rgba(255,255,255,0.22)"/>

        <!-- Kartu produk 1 -->
        <rect x="32" y="58" width="64" height="80" rx="8" fill="rgba(255,255,255,0.16)"/>
        <rect x="38" y="63" width="52" height="42" rx="5" fill="rgba(255,255,255,0.18)"/>
        <text x="64" y="90" text-anchor="middle" font-size="22" fill="rgba(255,255,255,0.75)">👕</text>
        <rect x="38" y="110" width="34" height="7" rx="3.5" fill="rgba(255,255,255,0.32)"/>
        <rect x="38" y="121" width="22" height="6" rx="3" fill="rgba(255,210,0,0.55)"/>

        <!-- Kartu produk 2 (highlight/featured) -->
        <rect x="108" y="52" width="64" height="90" rx="8" fill="rgba(255,255,255,0.22)" stroke="rgba(255,255,255,0.4)" stroke-width="1"/>
        <rect x="114" y="57" width="52" height="46" rx="5" fill="rgba(255,255,255,0.2)"/>
        <text x="140" y="87" text-anchor="middle" font-size="22" fill="rgba(255,255,255,0.8)">👟</text>
        <!-- Badge "Terlaris" -->
        <rect x="112" y="56" width="34" height="13" rx="6" fill="rgba(255,180,0,0.6)"/>
        <text x="129" y="66" text-anchor="middle" font-size="7" fill="#fff" font-weight="700">TERLARIS</text>
        <rect x="114" y="108" width="34" height="7" rx="3.5" fill="rgba(255,255,255,0.38)"/>
        <rect x="114" y="119" width="22" height="6" rx="3" fill="rgba(255,210,0,0.55)"/>
        <!-- Harga coret -->
        <rect x="114" y="129" width="30" height="5" rx="2.5" fill="rgba(255,100,100,0.4)"/>

        <!-- Kartu produk 3 -->
        <rect x="184" y="58" width="64" height="80" rx="8" fill="rgba(255,255,255,0.16)"/>
        <rect x="190" y="63" width="52" height="42" rx="5" fill="rgba(255,255,255,0.18)"/>
        <text x="216" y="90" text-anchor="middle" font-size="22" fill="rgba(255,255,255,0.75)">🎒</text>
        <rect x="190" y="110" width="34" height="7" rx="3.5" fill="rgba(255,255,255,0.32)"/>
        <rect x="190" y="121" width="22" height="6" rx="3" fill="rgba(255,210,0,0.55)"/>

        <!-- Search bar bawah -->
        <rect x="32" y="148" width="152" height="10" rx="5" fill="rgba(255,255,255,0.12)"/>
        <rect x="36" y="150" width="80" height="6" rx="3" fill="rgba(255,255,255,0.25)"/>
        <!-- Tombol beli -->
        <rect x="192" y="145" width="56" height="16" rx="8" fill="rgba(0,210,100,0.5)"/>
        <text x="220" y="157" text-anchor="middle" font-size="8" fill="#fff" font-weight="700">Beli Sekarang</text>

        <!-- Dekorasi titik -->
        <circle cx="24" cy="175" r="4" fill="rgba(255,255,255,0.18)"/>
        <circle cx="260" cy="22" r="4" fill="rgba(255,255,255,0.2)"/>
      </svg>

      <!-- Notif kanan bawah -->
      <div class="mobile-notif right">
        <div class="mobile-notif-dot yellow">★</div>
        <div class="mobile-notif-lines">
          <div class="mobile-notif-line1"></div>
          <div class="mobile-notif-line2"></div>
        </div>
      </div>
    </div>

    <!-- Teks sambutan -->
    <div class="mobile-welcome">
      <h2>Selamat Datang Kembali!</h2>
      <p>Masuk dan lanjutkan pengalaman belanja menyenangkan Anda.</p>
    </div>

    <!-- Stats pills -->
    <div class="mobile-stats">
      <div class="mobile-stat-pill">
        <div class="s-num">10rb+</div>
        <div class="s-lbl">Produk</div>
      </div>
      <div class="mobile-stat-pill">
        <div class="s-num">50rb+</div>
        <div class="s-lbl">Pembeli</div>
      </div>
      <div class="mobile-stat-pill">
        <div class="s-num">4.9★</div>
        <div class="s-lbl">Rating</div>
      </div>
    </div>

  </div>

  <!-- ── Kiri: Branding Desktop ── -->
  <div class="left-panel d-none d-md-flex flex-column align-items-center justify-content-center">

    <div class="badge-pill">
      <i class="fas fa-shield-alt"></i> Login Aman &amp; Terpercaya
    </div>

    <svg class="main-illustration" viewBox="0 0 360 300" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect x="60" y="30" width="240" height="180" rx="14" fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"/>
      <rect x="72" y="42" width="216" height="156" rx="8" fill="rgba(255,255,255,0.08)"/>
      <rect x="72" y="42" width="216" height="24" rx="8" fill="rgba(0,123,255,0.6)"/>
      <circle cx="88" cy="54" r="5" fill="rgba(255,255,255,0.5)"/>
      <rect x="100" y="49" width="50" height="10" rx="5" fill="rgba(255,255,255,0.3)"/>
      <rect x="240" y="49" width="36" height="10" rx="5" fill="rgba(255,255,255,0.25)"/>
      <rect x="84" y="76" width="58" height="70" rx="6" fill="rgba(255,255,255,0.18)"/>
      <rect x="89" y="81" width="48" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
      <text x="113" y="105" text-anchor="middle" font-size="18" fill="rgba(255,255,255,0.6)">👕</text>
      <rect x="89" y="125" width="30" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
      <rect x="89" y="134" width="20" height="5" rx="2.5" fill="rgba(255,200,0,0.5)"/>
      <rect x="151" y="76" width="58" height="70" rx="6" fill="rgba(255,255,255,0.18)"/>
      <rect x="156" y="81" width="48" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
      <text x="180" y="105" text-anchor="middle" font-size="18" fill="rgba(255,255,255,0.6)">👟</text>
      <rect x="156" y="125" width="30" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
      <rect x="156" y="134" width="20" height="5" rx="2.5" fill="rgba(255,200,0,0.5)"/>
      <rect x="218" y="76" width="58" height="70" rx="6" fill="rgba(255,255,255,0.18)"/>
      <rect x="223" y="81" width="48" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
      <text x="247" y="105" text-anchor="middle" font-size="18" fill="rgba(255,255,255,0.6)">🎒</text>
      <rect x="223" y="125" width="30" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
      <rect x="223" y="134" width="20" height="5" rx="2.5" fill="rgba(255,200,0,0.5)"/>
      <rect x="84" y="158" width="192" height="28" rx="6" fill="rgba(255,255,255,0.1)"/>
      <rect x="92" y="164" width="120" height="16" rx="8" fill="rgba(255,255,255,0.2)"/>
      <rect x="218" y="164" width="50" height="16" rx="8" fill="rgba(0,200,100,0.4)"/>
      <path d="M140 210 L120 230 L240 230 L220 210Z" fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.2)" stroke-width="1"/>
      <rect x="100" y="228" width="160" height="8" rx="4" fill="rgba(255,255,255,0.2)"/>
      <g transform="translate(20,100)">
        <rect width="110" height="44" rx="10" fill="rgba(255,255,255,0.18)" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
        <circle cx="22" cy="22" r="12" fill="rgba(0,200,100,0.5)"/>
        <text x="22" y="27" text-anchor="middle" font-size="13" fill="#fff">✓</text>
        <rect x="42" y="12" width="54" height="8" rx="4" fill="rgba(255,255,255,0.4)"/>
        <rect x="42" y="24" width="38" height="6" rx="3" fill="rgba(255,255,255,0.2)"/>
      </g>
      <g transform="translate(234,230)">
        <rect width="106" height="44" rx="10" fill="rgba(255,255,255,0.18)" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
        <circle cx="22" cy="22" r="12" fill="rgba(255,180,0,0.5)"/>
        <text x="22" y="27" text-anchor="middle" font-size="13" fill="#fff">★</text>
        <rect x="42" y="12" width="50" height="8" rx="4" fill="rgba(255,255,255,0.4)"/>
        <rect x="42" y="24" width="34" height="6" rx="3" fill="rgba(255,255,255,0.2)"/>
      </g>
      <circle cx="42" cy="55" r="5" fill="rgba(255,255,255,0.3)"/>
      <circle cx="320" cy="90" r="4" fill="rgba(255,255,255,0.25)"/>
      <circle cx="310" cy="200" r="6" fill="rgba(255,255,255,0.15)"/>
      <circle cx="30" cy="230" r="4" fill="rgba(255,255,255,0.2)"/>
    </svg>

    <h2>Selamat Datang Kembali!</h2>
    <p>Masuk ke akun Anda dan lanjutkan pengalaman belanja yang menyenangkan bersama kami.</p>

    <div class="stats-row">
      <div class="stat-item">
        <div class="stat-num">10rb+</div>
        <div class="stat-label">Produk</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-num">50rb+</div>
        <div class="stat-label">Pembeli</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-num">4.9★</div>
        <div class="stat-label">Rating</div>
      </div>
    </div>

  </div>

  <!-- ── Kanan: Form ── -->
  <div class="right-panel">
    <div class="form-box">

      <a href="{{ url('/') }}" class="btn btn-primary btn-xs mb-4">
          <i class="fas fa-arrow-left"></i> Kembali ke Beranda
      </a>

      <div class="logo">
        <i class="fas fa-shopping-bag"></i> Marketplace
      </div>

      <h1>Masuk</h1>
      <p class="subtitle">Belum punya akun? <a href="{{ url('register') }}">Daftar gratis</a></p>

      {{-- Alert session --}}
      @if(session()->has('success'))
      <div class="alert-box alert-success-box">
        <i class="fas fa-check-circle"></i>
        <span>{!! session('success') !!}</span>
      </div>
      @endif

      @if(session()->has('failed'))
      <div class="alert-box alert-warning-box">
        <i class="fas fa-exclamation-triangle"></i>
        <span>{!! session('failed') !!}</span>
      </div>
      @endif

      @if(session()->has('error'))
      <div class="alert-box alert-danger-box">
        <i class="fas fa-times-circle"></i>
        <span>{!! session('error') !!}</span>
      </div>
      @endif

      <form action="{{ url('sign_action') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="input-wrap">
          <label for="email">Email</label>
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" id="email" name="email" class="input-field"
                 placeholder="Masukkan email Anda" required autocomplete="email">
        </div>

        <div class="input-wrap">
          <label for="password">Password</label>
          <i class="fas fa-lock input-icon"></i>
          <input type="password" id="password" name="password" class="input-field"
                 placeholder="Masukkan password" required autocomplete="current-password"
                 style="padding-right:44px;">
          <button type="button" class="toggle-pw" id="togglePw">
            <i class="fas fa-eye"></i>
          </button>
        </div>

        <div class="form-extras">
          <label class="remember-me">
            <input type="checkbox" name="remember"> Ingat saya
          </label>
          <a href="#" class="forgot-link">Lupa password?</a>
        </div>

        <button type="submit" class="btn-masuk">
          <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
        </button>
      </form>

      <div class="or-divider">atau</div>

      <div class="register-link">
        Baru di sini? <a href="{{ url('register') }}">Buat akun gratis</a>
      </div>

    </div>
  </div>

  <script>
    document.getElementById('togglePw').addEventListener('click', function () {
      const pw   = document.getElementById('password');
      const icon = this.querySelector('i');
      const isHidden = pw.type === 'password';
      pw.type = isHidden ? 'text' : 'password';
      icon.classList.toggle('fa-eye',       !isHidden);
      icon.classList.toggle('fa-eye-slash',  isHidden);
    });
  </script>

</body>
</html>
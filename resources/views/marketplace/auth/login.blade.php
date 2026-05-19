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

    /* Kartu belanja mengambang */
    .floating-cards {
      position: relative;
      width: 320px;
      height: 280px;
      margin-bottom: 40px;
    }

    /* Ilustrasi utama */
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

    /* Stats kecil di bawah teks */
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

    /* Alert */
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

    /* Input group */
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

    /* Remember + Forgot */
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

    /* Submit button */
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

    /* Divider atau */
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
      body { flex-direction: column; }
      .left-panel {
        width: 100%;
        padding: 36px 24px 28px;
        min-height: auto;
      }
      .main-illustration { width: 180px; margin-bottom: 20px; }
      .left-panel h2 { font-size: 18px; }
      .stats-row { gap: 20px; margin-top: 20px; }
      .stat-item .stat-num { font-size: 16px; }
      .right-panel { padding: 32px 20px 48px; }
    }
  </style>
</head>
<body>

  <!-- ── Kiri: Branding ── -->
  <div class="left-panel d-none d-md-flex flex-column align-items-center justify-content-center">

    <div class="badge-pill">
      <i class="fas fa-shield-alt"></i> Login Aman & Terpercaya
    </div>

    <!-- Ilustrasi SVG belanja online -->
    <svg class="main-illustration" viewBox="0 0 360 300" fill="none" xmlns="http://www.w3.org/2000/svg">

      <!-- Monitor / laptop layar -->
      <rect x="60" y="30" width="240" height="180" rx="14" fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"/>
      <rect x="72" y="42" width="216" height="156" rx="8" fill="rgba(255,255,255,0.08)"/>

      <!-- Konten layar: navbar toko -->
      <rect x="72" y="42" width="216" height="24" rx="8" fill="rgba(0,123,255,0.6)"/>
      <circle cx="88" cy="54" r="5" fill="rgba(255,255,255,0.5)"/>
      <rect x="100" y="49" width="50" height="10" rx="5" fill="rgba(255,255,255,0.3)"/>
      <rect x="240" y="49" width="36" height="10" rx="5" fill="rgba(255,255,255,0.25)"/>

      <!-- Produk kartu 1 -->
      <rect x="84" y="76" width="58" height="70" rx="6" fill="rgba(255,255,255,0.18)"/>
      <rect x="89" y="81" width="48" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
      <!-- Icon produk -->
      <text x="113" y="105" text-anchor="middle" font-size="18" fill="rgba(255,255,255,0.6)">👕</text>
      <rect x="89" y="125" width="30" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
      <rect x="89" y="134" width="20" height="5" rx="2.5" fill="rgba(255,200,0,0.5)"/>

      <!-- Produk kartu 2 -->
      <rect x="151" y="76" width="58" height="70" rx="6" fill="rgba(255,255,255,0.18)"/>
      <rect x="156" y="81" width="48" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
      <text x="180" y="105" text-anchor="middle" font-size="18" fill="rgba(255,255,255,0.6)">👟</text>
      <rect x="156" y="125" width="30" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
      <rect x="156" y="134" width="20" height="5" rx="2.5" fill="rgba(255,200,0,0.5)"/>

      <!-- Produk kartu 3 -->
      <rect x="218" y="76" width="58" height="70" rx="6" fill="rgba(255,255,255,0.18)"/>
      <rect x="223" y="81" width="48" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
      <text x="247" y="105" text-anchor="middle" font-size="18" fill="rgba(255,255,255,0.6)">🎒</text>
      <rect x="223" y="125" width="30" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
      <rect x="223" y="134" width="20" height="5" rx="2.5" fill="rgba(255,200,0,0.5)"/>

      <!-- Bar progress / search bawah layar -->
      <rect x="84" y="158" width="192" height="28" rx="6" fill="rgba(255,255,255,0.1)"/>
      <rect x="92" y="164" width="120" height="16" rx="8" fill="rgba(255,255,255,0.2)"/>
      <rect x="218" y="164" width="50" height="16" rx="8" fill="rgba(0,200,100,0.4)"/>

      <!-- Kaki laptop -->
      <path d="M140 210 L120 230 L240 230 L220 210Z" fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.2)" stroke-width="1"/>
      <rect x="100" y="228" width="160" height="8" rx="4" fill="rgba(255,255,255,0.2)"/>

      <!-- Notifikasi mengambang kiri -->
      <g transform="translate(20,100)" style="animation: floatUp 3s 1s ease-in-out infinite alternate;">
        <rect width="110" height="44" rx="10" fill="rgba(255,255,255,0.18)" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
        <circle cx="22" cy="22" r="12" fill="rgba(0,200,100,0.5)"/>
        <text x="22" y="27" text-anchor="middle" font-size="13" fill="#fff">✓</text>
        <rect x="42" y="12" width="54" height="8" rx="4" fill="rgba(255,255,255,0.4)"/>
        <rect x="42" y="24" width="38" height="6" rx="3" fill="rgba(255,255,255,0.2)"/>
      </g>

      <!-- Notifikasi mengambang kanan -->
      <g transform="translate(234,230)">
        <rect width="106" height="44" rx="10" fill="rgba(255,255,255,0.18)" stroke="rgba(255,255,255,0.3)" stroke-width="1"/>
        <circle cx="22" cy="22" r="12" fill="rgba(255,180,0,0.5)"/>
        <text x="22" y="27" text-anchor="middle" font-size="13" fill="#fff">★</text>
        <rect x="42" y="12" width="50" height="8" rx="4" fill="rgba(255,255,255,0.4)"/>
        <rect x="42" y="24" width="34" height="6" rx="3" fill="rgba(255,255,255,0.2)"/>
      </g>

      <!-- Dekorasi titik -->
      <circle cx="42" cy="55" r="5" fill="rgba(255,255,255,0.3)"/>
      <circle cx="320" cy="90" r="4" fill="rgba(255,255,255,0.25)"/>
      <circle cx="310" cy="200" r="6" fill="rgba(255,255,255,0.15)"/>
      <circle cx="30" cy="230" r="4" fill="rgba(255,255,255,0.2)"/>
    </svg>

    <h2>Selamat Datang Kembali!</h2>
    <p>Masuk ke akun Anda dan lanjutkan pengalaman belanja yang menyenangkan bersama kami.</p>

    <!-- Stats -->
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

        <!-- Email -->
        <div class="input-wrap">
          <label for="email">Email</label>
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" id="email" name="email" class="input-field"
                 placeholder="Masukkan email Anda" required autocomplete="email">
        </div>

        <!-- Password -->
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

        <!-- Remember + Forgot -->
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
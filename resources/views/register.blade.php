<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar — Marketplace</title>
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

    /* Dekorasi lingkaran blur */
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

    /* SVG ilustrasi toko */
    .illustration {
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

    /* Pill badge di atas ilustrasi */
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

    /* Input group custom */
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
    /* Toggle password */
    .input-wrap .toggle-pw {
      position: absolute;
      right: 14px;
      bottom: 13px;
      color: #aab;
      font-size: 15px;
      cursor: pointer;
      transition: color .15s;
    }
    .input-wrap .toggle-pw:hover { color: #007bff; }

    /* Submit button */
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
      margin-top: 4px;
      font-family: inherit;
    }
    .btn-daftar:hover {
      opacity: .92;
      transform: translateY(-1px);
      box-shadow: 0 8px 24px rgba(0,123,255,0.35);
    }
    .btn-daftar:active { transform: translateY(0); }

    .tos {
      font-size: 12px;
      color: #aaa;
      text-align: center;
      margin-top: 16px;
      line-height: 1.6;
    }
    .tos a { color: #007bff; font-weight: 600; text-decoration: none; }
    .tos a:hover { text-decoration: underline; }

    /* ── Responsive: mobile satu kolom ── */
    @media (max-width: 768px) {
      body { flex-direction: column; }
      .left-panel {
        width: 100%;
        padding: 40px 24px 32px;
        min-height: auto;
      }
      .illustration { width: 200px; margin-bottom: 24px; }
      .left-panel h2 { font-size: 20px; }
      .right-panel { padding: 32px 20px 48px; }
    }
  </style>
</head>
<body>

  <!-- ── Kiri: Branding ── -->
  <div class="left-panel d-none d-md-flex">
    <div class="badge-pill">
      <i class="fas fa-shopping-bag"></i> Marketplace Terpercaya
    </div>

    <!-- Ilustrasi SVG toko -->
    <svg class="illustration" viewBox="0 0 400 340" fill="none" xmlns="http://www.w3.org/2000/svg">
      <!-- Gedung latar -->
      <rect x="20" y="120" width="60" height="180" rx="4" fill="rgba(255,255,255,0.12)"/>
      <rect x="30" y="130" width="12" height="16" rx="2" fill="rgba(255,255,255,0.25)"/>
      <rect x="50" y="130" width="12" height="16" rx="2" fill="rgba(255,255,255,0.25)"/>
      <rect x="30" y="158" width="12" height="16" rx="2" fill="rgba(255,255,255,0.25)"/>
      <rect x="50" y="158" width="12" height="16" rx="2" fill="rgba(255,255,255,0.25)"/>
      <rect x="310" y="140" width="70" height="160" rx="4" fill="rgba(255,255,255,0.10)"/>
      <rect x="318" y="150" width="14" height="18" rx="2" fill="rgba(255,255,255,0.20)"/>
      <rect x="340" y="150" width="14" height="18" rx="2" fill="rgba(255,255,255,0.20)"/>
      <rect x="318" y="180" width="14" height="18" rx="2" fill="rgba(255,255,255,0.20)"/>
      <rect x="340" y="180" width="14" height="18" rx="2" fill="rgba(255,255,255,0.20)"/>

      <!-- Toko utama -->
      <!-- Badan toko -->
      <rect x="100" y="160" width="200" height="140" rx="6" fill="#fff" fill-opacity=".95"/>
      <!-- Atap merah-putih -->
      <path d="M85 160 L200 110 L315 160 Z" fill="#ff4444"/>
      <path d="M85 160 L113 160 L200 122 L287 160 L315 160 L200 110 Z" fill="#fff" fill-opacity=".6"/>
      <!-- Stripe atap -->
      <path d="M113 160 L151 131 L151 160Z" fill="#ff4444" fill-opacity=".5"/>
      <path d="M175 160 L200 142 L225 160Z" fill="#ff4444" fill-opacity=".5"/>
      <path d="M249 160 L287 160 L249 131Z" fill="#ff4444" fill-opacity=".5"/>

      <!-- Pintu -->
      <rect x="168" y="220" width="64" height="80" rx="4" fill="#90caf9"/>
      <circle cx="225" cy="262" r="4" fill="#1565c0"/>

      <!-- Jendela kiri -->
      <rect x="112" y="185" width="44" height="36" rx="4" fill="#90caf9"/>
      <line x1="134" y1="185" x2="134" y2="221" stroke="#1565c0" stroke-width="1.5"/>
      <line x1="112" y1="203" x2="156" y2="203" stroke="#1565c0" stroke-width="1.5"/>

      <!-- Jendela kanan -->
      <rect x="244" y="185" width="44" height="36" rx="4" fill="#90caf9"/>
      <line x1="266" y1="185" x2="266" y2="221" stroke="#1565c0" stroke-width="1.5"/>
      <line x1="244" y1="203" x2="288" y2="203" stroke="#1565c0" stroke-width="1.5"/>

      <!-- Papan nama toko -->
      <rect x="130" y="162" width="140" height="22" rx="3" fill="#fff3"/>
      <text x="200" y="177" text-anchor="middle" font-size="11" fill="#fff" font-weight="700" font-family="sans-serif">MARKETPLACE</text>

      <!-- Tangga -->
      <rect x="155" y="296" width="90" height="6" rx="2" fill="rgba(255,255,255,0.4)"/>
      <rect x="148" y="302" width="104" height="6" rx="2" fill="rgba(255,255,255,0.3)"/>

      <!-- Karton di depan kiri -->
      <rect x="96" y="260" width="38" height="32" rx="3" fill="#ffcc80"/>
      <rect x="96" y="260" width="38" height="10" rx="3" fill="#ffa726"/>
      <line x1="115" y1="260" x2="115" y2="292" stroke="#ffa726" stroke-width="1.5"/>

      <!-- Karton di depan kanan -->
      <rect x="266" y="272" width="32" height="26" rx="3" fill="#ffcc80"/>
      <rect x="266" y="272" width="32" height="9" rx="3" fill="#ffa726"/>

      <!-- Balon udara kiri atas -->
      <ellipse cx="80" cy="60" rx="22" ry="28" fill="#69f0ae"/>
      <path d="M68 86 L72 100 L88 100 L92 86" fill="#69f0ae"/>
      <rect x="73" y="98" width="14" height="8" rx="2" fill="#ffd54f"/>
      <!-- Tali balon -->
      <line x1="76" y1="88" x2="74" y2="98" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
      <line x1="84" y1="88" x2="86" y2="98" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
      <!-- Stripe balon -->
      <path d="M60 58 Q80 50 100 58" stroke="rgba(255,255,255,0.4)" stroke-width="2" fill="none"/>

      <!-- Balon udara kanan atas -->
      <ellipse cx="310" cy="45" rx="18" ry="22" fill="#ff8a65"/>
      <path d="M300 65 L303 76 L317 76 L320 65" fill="#ff8a65"/>
      <rect x="304" y="74" width="12" height="7" rx="2" fill="#ffd54f"/>
      <line x1="307" y1="67" x2="305" y2="74" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
      <line x1="313" y1="67" x2="315" y2="74" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>

      <!-- Bintang dekorasi -->
      <circle cx="145" cy="55" r="4" fill="rgba(255,255,255,0.5)"/>
      <circle cx="260" cy="85" r="3" fill="rgba(255,255,255,0.4)"/>
      <circle cx="330" cy="110" r="5" fill="rgba(255,255,255,0.3)"/>
      <circle cx="70" cy="140" r="3" fill="rgba(255,255,255,0.35)"/>

      <!-- Tanah -->
      <rect x="0" y="298" width="400" height="42" rx="0" fill="rgba(255,255,255,0.08)"/>
    </svg>

    <h2>Jual Beli Mudah &amp; Aman<br>Hanya di Marketplace</h2>
    <p>Gabung sekarang dan rasakan kemudahan berbelanja serta berjualan online bersama jutaan pengguna.</p>
  </div>

  <!-- ── Kanan: Form ── -->
  <div class="right-panel">
    <div class="form-box">

      <div class="logo">
        <i class="fas fa-shopping-bag"></i> Marketplace
      </div>

      <h1>Daftar Sekarang</h1>
      <p class="subtitle">Sudah punya akun? <a href="{{ url('sign') }}">Masuk di sini</a></p>

      <form action="{{ url('register_action') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Nama Lengkap -->
        <div class="input-wrap">
          <label for="name">Nama Lengkap</label>
          <i class="fas fa-user input-icon"></i>
          <input type="text" id="name" name="name" class="input-field"
                 placeholder="Masukkan nama lengkap" required autocomplete="name">
        </div>

        <!-- Email -->
        <div class="input-wrap">
          <label for="email">Email</label>
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" id="email" name="email" class="input-field"
                 placeholder="Masukkan email" required autocomplete="email">
        </div>

        <!-- Password -->
        <div class="input-wrap">
          <label for="password">Password</label>
          <i class="fas fa-lock input-icon"></i>
          <input type="password" id="password" name="password" class="input-field"
                 placeholder="Buat password" required autocomplete="new-password" style="padding-right:42px;">
          <i class="fas fa-eye toggle-pw" id="togglePw" title="Lihat password"></i>
        </div>

        <button type="submit" class="btn-daftar">
          Daftar Sekarang
        </button>
      </form>

      <p class="tos">
        Dengan mendaftar, saya menyetujui<br>
        <a href="{{ url('syarat_ketentuan') }}">Syarat &amp; Ketentuan</a> serta <a href="{{ url('kebijakan_privasi') }}">Kebijakan Privasi</a> Marketplace.
      </p>

    </div>
  </div>

  <script>
    // Toggle show/hide password
    document.getElementById('togglePw').addEventListener('click', function () {
      const pw = document.getElementById('password');
      const isHidden = pw.type === 'password';
      pw.type = isHidden ? 'text' : 'password';
      this.classList.toggle('fa-eye', !isHidden);
      this.classList.toggle('fa-eye-slash', isHidden);
    });
  </script>

</body>
</html>
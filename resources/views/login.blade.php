<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title; ?> — {{ setting('site_name') }}</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@300;400;500&display=swap">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome-free/css/all.min.css') }}">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --dark:    #0d0f14;
      --dark2:   #161920;
      --dark3:   #1e2229;
      --border:  rgba(255,255,255,0.07);
      --gold:    #c9a84c;
      --gold2:   #e8c97a;
      --text:    #e8e9ec;
      --muted:   #6b7280;
      --danger:  #e05c5c;
      --success: #4caf82;
      --warning: #e0a050;
    }

    html, body {
      height: 100%;
      font-family: 'DM Sans', sans-serif;
      background: var(--dark);
      color: var(--text);
      overflow: hidden;
    }

    /* BACKGROUND */
    .bg-scene {
      position: fixed;
      inset: 0;
      z-index: 0;
      background:
        radial-gradient(ellipse 80% 60% at 70% 20%, rgba(201,168,76,0.08) 0%, transparent 60%),
        radial-gradient(ellipse 60% 80% at 10% 80%, rgba(201,168,76,0.05) 0%, transparent 50%),
        linear-gradient(160deg, #0d0f14 0%, #111318 50%, #0a0c10 100%);
    }

    .bg-grid {
      position: fixed;
      inset: 0;
      z-index: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
      background-size: 40px 40px;
    }

    .bg-orb {
      position: fixed;
      border-radius: 50%;
      filter: blur(80px);
      z-index: 0;
      animation: float 8s ease-in-out infinite;
    }
    .bg-orb-1 {
      width: 400px; height: 400px;
      background: rgba(201,168,76,0.06);
      top: -100px; right: -100px;
      animation-delay: 0s;
    }
    .bg-orb-2 {
      width: 300px; height: 300px;
      background: rgba(201,168,76,0.04);
      bottom: -80px; left: -80px;
      animation-delay: 4s;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) scale(1); }
      50%       { transform: translateY(-20px) scale(1.05); }
    }

    /* WRAPPER */
    .login-wrapper {
      position: relative;
      z-index: 1;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    /* CARD */
    .login-card {
      width: 100%;
      max-width: 420px;
      background: var(--dark2);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 2.5rem;
      box-shadow:
        0 0 0 1px rgba(201,168,76,0.05),
        0 40px 80px rgba(0,0,0,0.6),
        0 0 60px rgba(201,168,76,0.04);
      animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* LOGO */
    .login-logo {
      text-align: center;
      margin-bottom: 2rem;
    }

    .logo-icon {
      width: 56px; height: 56px;
      background: linear-gradient(135deg, var(--gold), var(--gold2));
      border-radius: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      box-shadow: 0 8px 24px rgba(201,168,76,0.3);
    }

    .logo-icon i {
      font-size: 1.4rem;
      color: #0d0f14;
    }

    .login-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
      font-weight: 600;
      color: var(--text);
      letter-spacing: -0.02em;
    }

    .login-subtitle {
      font-size: 0.82rem;
      color: var(--muted);
      margin-top: 0.3rem;
      font-weight: 300;
    }

    /* DIVIDER */
    .divider {
      height: 1px;
      background: var(--border);
      margin: 1.5rem 0;
    }

    /* ALERT */
    .alert-custom {
      padding: 0.7rem 1rem;
      border-radius: 10px;
      font-size: 0.82rem;
      margin-bottom: 1.2rem;
      display: flex;
      align-items: center;
      gap: 0.6rem;
      animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    .alert-success-custom { background: rgba(76,175,130,0.1); border: 1px solid rgba(76,175,130,0.2); color: var(--success); }
    .alert-danger-custom  { background: rgba(224,92,92,0.1);  border: 1px solid rgba(224,92,92,0.2);  color: var(--danger); }
    .alert-warning-custom { background: rgba(224,160,80,0.1); border: 1px solid rgba(224,160,80,0.2); color: var(--warning); }

    /* FORM */
    .form-label {
      display: block;
      font-size: 0.78rem;
      font-weight: 500;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 0.5rem;
    }

    .input-wrap {
      position: relative;
      margin-bottom: 1.2rem;
    }

    .input-wrap i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: 0.85rem;
      transition: color 0.2s;
    }

    .input-wrap input {
      width: 100%;
      background: var(--dark3);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      padding: 0.75rem 1rem 0.75rem 2.6rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .input-wrap input::placeholder { color: rgba(255,255,255,0.2); }

    .input-wrap input:focus {
      border-color: rgba(201,168,76,0.4);
      box-shadow: 0 0 0 3px rgba(201,168,76,0.08);
    }

    .input-wrap input:focus + i,
    .input-wrap:focus-within i {
      color: var(--gold);
    }

    /* FIX: icon position with focus-within */
    .input-wrap input:focus ~ i { color: var(--gold); }

    /* PASSWORD TOGGLE */
    .toggle-pass {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: var(--muted);
      font-size: 0.85rem;
      transition: color 0.2s;
      background: none;
      border: none;
      padding: 0;
    }
    .toggle-pass:hover { color: var(--gold); }

    /* BUTTON */
    .btn-login {
      width: 100%;
      padding: 0.85rem;
      background: linear-gradient(135deg, var(--gold), var(--gold2));
      border: none;
      border-radius: 10px;
      color: #0d0f14;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      font-weight: 600;
      letter-spacing: 0.03em;
      cursor: pointer;
      margin-top: 0.5rem;
      position: relative;
      overflow: hidden;
      transition: transform 0.2s, box-shadow 0.2s;
      box-shadow: 0 4px 20px rgba(201,168,76,0.25);
    }

    .btn-login:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 30px rgba(201,168,76,0.35);
    }

    .btn-login:active { transform: translateY(0); }

    .btn-login::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(rgba(255,255,255,0.15), transparent);
      pointer-events: none;
    }

    /* LINKS */
    .login-links {
      display: flex;
      justify-content: space-between;
      margin-top: 1.5rem;
    }

    .login-links a {
      font-size: 0.8rem;
      color: var(--muted);
      text-decoration: none;
      transition: color 0.2s;
    }

    .login-links a:hover { color: var(--gold); }

    /* FOOTER */
    .login-footer {
      text-align: center;
      margin-top: 2rem;
      font-size: 0.75rem;
      color: rgba(255,255,255,0.1);
      letter-spacing: 0.05em;
    }
  </style>
</head>
<body>

<div class="bg-scene"></div>
<div class="bg-grid"></div>
<div class="bg-orb bg-orb-1"></div>
<div class="bg-orb bg-orb-2"></div>

<div class="login-wrapper">
  <div class="login-card">

    {{-- LOGO --}}
    <div class="login-logo">
      <div class="logo-icon">
        <i class="fas fa-couch"></i>
      </div>
      <div class="login-title">{{ setting('site_name') }}</div>
      <div class="login-subtitle">Masuk ke panel admin</div>
    </div>

    <div class="divider"></div>

    {{-- ALERTS --}}
    @if(session()->has('success'))
    <div class="alert-custom alert-success-custom">
      <i class="fas fa-check-circle"></i>
      <span>{!! session('success') !!}</span>
    </div>
    @endif

    @if(session()->has('failed'))
    <div class="alert-custom alert-warning-custom">
      <i class="fas fa-exclamation-triangle"></i>
      <span>{!! session('failed') !!}</span>
    </div>
    @endif

    @if(session()->has('error'))
    <div class="alert-custom alert-danger-custom">
      <i class="fas fa-times-circle"></i>
      <span>{!! session('error') !!}</span>
    </div>
    @endif

    {{-- FORM --}}
    <form action="{{ url('login_action') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div>
        <label class="form-label">Email Address</label>
        <div class="input-wrap">
          <input type="email" name="email" placeholder="you@example.com" required>
          <i class="fas fa-envelope"></i>
        </div>
      </div>

      <div>
        <label class="form-label">Password</label>
        <div class="input-wrap">
          <input type="password" name="password" id="passwordInput" placeholder="••••••••" required>
          <i class="fas fa-lock"></i>
          <button type="button" class="toggle-pass" onclick="togglePassword()">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login">
        Sign In &nbsp;<i class="fas fa-arrow-right"></i>
      </button>
    </form>

    <div class="login-links">
      <a href="#"><i class="fas fa-key mr-1"></i> Forgot password?</a>
      <a href="#"><i class="fas fa-user-plus mr-1"></i> Register</a>
    </div>

    <div class="login-footer">Single Online Store &copy; {{ date('Y') }}</div>

  </div>
</div>

<script src="{{ asset('assets/admin/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/admin/dist/js/adminlte.min.js') }}"></script>
<script>
function togglePassword() {
    var input = document.getElementById('passwordInput');
    var icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>

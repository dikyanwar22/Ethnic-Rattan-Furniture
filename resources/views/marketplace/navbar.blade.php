<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style type="text/css">
/* Scroll khusus dropdown Kategori (desktop) supaya tidak menutupi konten lain */
#dd-kategori .nd-dropdown-menu {
    max-height: 360px;      /* atur sesuai kebutuhan, misal tinggi ~7-8 item */
    overflow-y: auto;
    overflow-x: hidden;
}

/* Opsional: styling scrollbar biar rapi */
#dd-kategori .nd-dropdown-menu::-webkit-scrollbar {
    width: 6px;
}
#dd-kategori .nd-dropdown-menu::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}
#dd-kategori .nd-dropdown-menu::-webkit-scrollbar-track {
    background: transparent;
}
/* Scroll khusus dropdown Kategori (desktop) supaya tidak menutupi konten lain */

/* ══════════════════════════════════════════════════════════════
   RESET & BASE STYLES
   ══════════════════════════════════════════════════════════════ */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    overflow-x: hidden;
}

/* ══════════════════════════════════════════════════════════════
   CHAT KAMI FLOATING BUTTON (Desktop Only)
   ══════════════════════════════════════════════════════════════ */
.chat-float {
    position: fixed;
    bottom: 28px;
    right: 24px;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 8px;
    background: #dc3545;
    color: #fff;
    border-radius: 50px;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none !important;
    box-shadow: 0 4px 16px rgba(220, 53, 69, 0.4);
    transition: opacity .2s, transform .2s;
}

.chat-float:hover {
    opacity: .9;
    transform: translateY(-2px);
    color: #fff;
}

.chat-float i {
    font-size: 20px;
}

.chat-float .close-chat {
    margin-left: 6px;
    font-size: 13px;
    opacity: .7;
    cursor: pointer;
    line-height: 1;
}

.chat-float .close-chat:hover {
    opacity: 1;
}

/* ══════════════════════════════════════════════════════════════
   DROPDOWN MENU SYSTEM
   ══════════════════════════════════════════════════════════════ */
.nd-dropdown {
    position: relative;
}

.nd-dropdown-toggle {
    cursor: pointer;
    user-select: none;
}

.nd-dropdown-toggle .nd-caret {
    font-size: 10px;
    margin-left: 3px;
    opacity: .7;
    transition: transform .2s;
}

.nd-dropdown.open .nd-caret {
    transform: rotate(180deg);
}

.nd-dropdown-menu {
    display: none;
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.14);
    min-width: 220px;
    z-index: 500;
    padding: 6px 0;
}

.nd-dropdown.open .nd-dropdown-menu {
    display: block;
    animation: dropFade .15s ease;
}

@keyframes dropFade {
    from {
        opacity: 0;
        transform: translateY(-6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.nd-dropdown-menu .dd-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 16px;
    font-size: 13px;
    color: #333;
    text-decoration: none !important;
    transition: background .12s, color .12s;
    position: relative;
    cursor: pointer;
}

.nd-dropdown-menu .dd-item:hover {
    background: #f0f5ff;
    color: #007bff;
}

.nd-dropdown-menu .dd-item i.dd-icon {
    width: 16px;
    text-align: center;
    color: #888;
    font-size: 13px;
}

.nd-dropdown-menu .dd-item:hover i.dd-icon {
    color: #007bff;
}

/* Label grup */
.nd-dropdown-menu .dd-label {
    font-size: 10px;
    font-weight: 700;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: .8px;
    padding: 10px 16px 4px;
    display: block;
}

.nd-dropdown-menu .dd-divider {
    border-top: 1px solid #f0f0f0;
    margin: 4px 0;
}

/* Has sub-menu arrow */
.nd-dropdown-menu .dd-item.has-sub::after {
    content: '\f054';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    font-size: 10px;
    color: #ccc;
    margin-left: auto;
}

/* Sub-menu */
.nd-dropdown-menu .dd-submenu {
    position: absolute;
    left: 100%;
    top: 0;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.14);
    min-width: 180px;
    display: none;
    padding: 6px 0;
    z-index: 600;
}

.nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu {
    display: block;
    animation: dropFade .15s ease;
}

/* ══════════════════════════════════════════════════════════════
   DESKTOP LAYOUT
   ══════════════════════════════════════════════════════════════ */
.desktop-sidebar {
    display: none !important;
}

.desktop-main {
    margin-left: 0 !important;
    padding: 24px !important;
    max-width: 100% !important;
    box-sizing: border-box;
}

/* ══════════════════════════════════════════════════════════════
   NAVBAR DESKTOP (Horizontal)
   ══════════════════════════════════════════════════════════════ */
.navbar-desktop {
    display: flex;
    align-items: center;
    background: #007bff;
    padding: 0 24px;
    height: 56px;
    position: sticky;
    top: 0;
    z-index: 200;
    gap: 20px;
}

.navbar-desktop .nd-brand {
    color: #fff;
    font-weight: 700;
    font-size: 17px;
    white-space: nowrap;
    text-decoration: none !important;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

/* Menu links */
.navbar-desktop .nd-menu {
    display: flex;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
}

.navbar-desktop .nd-link {
    color: rgba(255, 255, 255, 0.82);
    font-size: 13px;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none !important;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: background .15s, color .15s;
    white-space: nowrap;
}

.navbar-desktop .nd-link:hover {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
}

.navbar-desktop .nd-link.active {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
    font-weight: 700;
    border-radius: 6px;
}

/* Search */
.navbar-desktop .nd-search {
    flex: 1;
    position: relative;
    max-width: 480px;
}

.navbar-desktop .nd-search input {
    width: 100%;
    padding: 7px 14px 7px 36px;
    border-radius: 20px;
    border: none;
    font-size: 13px;
    outline: none;
    background: rgba(255, 255, 255, 0.95);
}

.navbar-desktop .nd-search .fa-search {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #aaa;
    font-size: 13px;
}

/* Cart */
.navbar-desktop .nd-cart {
    position: relative;
    color: #fff;
    flex-shrink: 0;
    text-decoration: none !important;
}

.navbar-desktop .nd-cart .notification-badge {
    position: absolute;
    top: -6px;
    right: -8px;
}

/* Divider */
.navbar-desktop .nd-divider {
    width: 1px;
    height: 24px;
    background: rgba(255,255,255,0.3);
    flex-shrink: 0;
}
/* ── Notifikasi Bell Elegan (desktop selalu tampil jika login) ── */
.nd-notif {
    position: relative; color: #fff; width: 38px; height: 38px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 50%; background: rgba(255,255,255,0.14);
    text-decoration: none !important; transition: background .18s, transform .18s;
    flex-shrink: 0;
}
.nd-notif:hover { background: rgba(255,255,255,0.24); transform: translateY(-1px); color: #fff; }
.nd-notif i { font-size: 16px; }
.nd-notif .notif-badge {
    position: absolute; top: -4px; right: -4px;
    background: #ef4444; color: #fff; border: 2px solid #007bff;
    min-width: 20px; height: 20px; border-radius: 999px;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px; font-weight: 800; line-height: 1; padding: 0 5px;
    box-shadow: 0 2px 6px rgba(239,68,68,0.35);
}
.nd-notif.has-unread { animation: bellRing 1.6s ease infinite; }
@keyframes bellRing { 0%,100% { transform: rotate(0); } 10% { transform: rotate(8deg); } 20% { transform: rotate(-8deg); } 30% { transform: rotate(5deg); } 40% { transform: rotate(0); } }

/* ══════════════════════════════════════════════════════════════
   SWEETALERT2 CUSTOM STYLES
   ══════════════════════════════════════════════════════════════ */
.swal2-popup {
    border-radius: 12px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.swal2-title {
    font-size: 20px;
    font-weight: 700;
    color: #222;
    padding: 10px 0;
}

.swal2-html-container {
    margin: 0;
    padding: 10px 20px;
}

.swal2-icon.swal2-question {
    border-color: #ffc107;
    color: #ffc107;
}

.swal2-confirm, .swal2-cancel {
    font-weight: 600 !important;
    padding: 10px 28px !important;
    border-radius: 6px !important;
    font-size: 14px !important;
}

/* ══════════════════════════════════════════════════════════════
   MOBILE RESPONSIVE - AGGRESSIVE RESET
   ══════════════════════════════════════════════════════════════ */
@media (max-width: 991px) {
    /* Sembunyikan navbar desktop & chat float */
    .navbar-desktop {
        display: none !important;
    }
    
    .chat-float {
        display: none !important;
    }
    
    /* Body full width - NO PADDING */
    html {
        padding: 0 !important;
        margin: 0 !important;
    }
    
    body {
        padding: 0 !important;
        margin: 0 !important;
        width: 100vw !important;
        max-width: 100vw !important;
        overflow-x: hidden !important;
    }
    
    /* Semua container level tertinggi - FULL WIDTH */
    .container,
    .container-fluid,
    .container-sm,
    .container-md,
    .container-lg,
    .container-xl {
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    
    /* Main/wrapper - FULL WIDTH */
    .desktop-main,
    main,
    .main-content,
    .content-wrapper,
    .page-wrapper,
    .app-content {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    
    /* Row - hilangkan negative margin */
    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    
    /* Column - hilangkan padding */
    [class*="col-"],
    [class^="col-"] {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    
    /* ═══════════════════════════════════════════════════════════
       KONTEN CARDS - BERI SPACING AGAR ELEGAN
       ═══════════════════════════════════════════════════════════ */
    
    /* Semua elemen card/konten - beri margin samping */
    .card,
    .list-group,
    .alert,
    .panel,
    .box,
    div[class*="notification"],
    div[class*="item"],
    .content-block,
    .widget {
        margin-left: 15px !important;
        margin-right: 15px !important;
    }
    
    /* List group item individual */
    .list-group-item {
        border-left: 0 !important;
        border-right: 0 !important;
    }
    
    /* Tab buttons / Nav pills */
    .nav-tabs,
    .nav-pills,
    .btn-group,
    .button-group,
    div[class*="tab"] {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    
    /* Header dengan background biru - full width tapi text punya padding */
    header,
    .page-header,
    .section-header,
    .header-bar,
    div[style*="background"] > div {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    
    /* Form elements */
    form,
    .form-group {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    
    /* Table */
    .table-responsive {
        margin-left: 15px !important;
        margin-right: 15px !important;
    }
}

/* ══════════════════════════════════════════════════════════════
   TABLET RESPONSIVE (768px - 991px)
   ══════════════════════════════════════════════════════════════ */
@media (min-width: 768px) and (max-width: 991px) {
    .navbar-desktop {
        padding: 0 16px;
        gap: 12px;
    }
    
    .navbar-desktop .nd-search {
        max-width: 300px;
    }
    
    .navbar-desktop .nd-menu {
        gap: 2px;
    }
    
    .navbar-desktop .nd-link {
        padding: 6px 8px;
        font-size: 12px;
    }
}

/* ══════════════════════════════════════════════════════════════
   SMALL MOBILE - Spacing lebih kecil (Max 576px)
   ══════════════════════════════════════════════════════════════ */
@media (max-width: 576px) {
    html, body {
        max-width: 100vw !important;
        overflow-x: hidden !important;
    }
    
    /* Konten - padding lebih kecil di layar kecil */
    .card,
    .list-group,
    .alert,
    .panel,
    .box,
    div[class*="notification"],
    div[class*="item"],
    .content-block,
    .widget {
        margin-left: 12px !important;
        margin-right: 12px !important;
    }
    
    .nav-tabs,
    .nav-pills,
    .btn-group,
    .button-group,
    div[class*="tab"] {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
    
    header,
    .page-header,
    .section-header,
    .header-bar {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
    
    form,
    .form-group {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
    
    .table-responsive {
        margin-left: 12px !important;
        margin-right: 12px !important;
    }
}

/* ══════════════════════════════════════════════════════════════
   NOTIFICATION BADGE
   ══════════════════════════════════════════════════════════════ */
.notification-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #dc3545;
    color: #fff;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 5px;
    border: 2px solid #007bff;
}

/* menu aktif */
.nd-dropdown-menu .dd-item.active {
    background: #e8f0fe;
    color: #007bff;
    font-weight: 600;
}
.nd-dropdown-menu .dd-item.active i.dd-icon {
    color: #007bff;
}

.nd-dropdown-toggle.profile-active {
    background: rgba(255,255,255,0.22) !important;
    border-radius: 6px;
}

/* css untuk icon gambar */
.nd-dropdown-menu .dd-item-icon {
    width: 20px;
    height: 20px;
    object-fit: cover;
    border-radius: 50%;
    flex-shrink: 0;
    display: block;
    background: #f0f0f0;
}
</style>

    <!-- Navbar Desktop (horizontal, hidden on mobile) -->
    <nav class="navbar-desktop d-none d-lg-flex">
        <a class="nd-brand" href="{{ url('/') }}">
            <i class="fas fa-shopping-bag"></i> {{ mystore()->nama_toko }}
        </a>
        <div class="nd-divider"></div>

        <div class="nd-menu">
            {{-- Beranda --}}
            <a class="nd-link {{ request()->is('/') || request()->is('') ? 'active' : '' }}" 
            href="{{ url('/') }}">
                <i class="fas fa-home"></i> Beranda
            </a>

            {{-- Kategori --}}
            <div class="nd-dropdown {{ request()->is('marketplace/search*') ? 'active' : '' }}" id="dd-kategori">
                <span class="nd-link nd-dropdown-toggle {{ request()->is('marketplace/search*') ? 'active' : '' }}" 
                    onclick="toggleDropdown('dd-kategori')">
                    <i class="fas fa-th-large"></i> Kategori
                    <i class="fas fa-chevron-down nd-caret"></i>
                </span>
                <div class="nd-dropdown-menu">
                    <span class="dd-label">Semua Kategori</span>
                    @forelse (getMarketplaceCategories() as $category)
                        <a class="dd-item {{ request()->is('marketplace/search*') && request()->get('category') == $category->slug ? 'active' : '' }}" 
                        href="{{ url('/marketplace/search?category=' . urlencode($category->slug)) }}" 
                        title="{{ $category->name }}">
                            
                            <img src="{{ asset($category->icon) }}" alt="{{ $category->name }}" class="dd-item-icon" loading="lazy">
                            {{ $category->name }}
                         </a>
                    @empty
                        <div class="dd-item text-muted">
                            <i class="fas fa-info-circle dd-icon"></i>
                            Belum ada kategori
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Tentang Kami --}}
            <a class="nd-link {{ request()->is('about_us') ? 'active' : '' }}" 
            href="{{ url('about_us') }}">
                <i class="fas fa-info-circle"></i> Tentang Kami
            </a>
        </div>

        <div style="flex:0 0 10px;"></div>
        
        <div class="nd-search">
            <i class="fas fa-search"></i>
            <input id="homeSearchDesktop" type="search" placeholder="Cari produk..." autocomplete="off">
        </div>

        <div class="nd-divider"></div>
@guest
    <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
        <a href="{{ url('sign') }}"
           style="
               color:#fff;
               font-size:13px;
               font-weight:600;
               padding:6px 16px;
               border-radius:20px;
               border:2px solid rgba(255,255,255,0.7);
               text-decoration:none !important;
               transition:background .15s, border-color .15s;
               white-space:nowrap;
           "
           onmouseover="this.style.background='rgba(255,255,255,0.15)'"
           onmouseout="this.style.background='transparent'">
            Masuk
        </a>
        <a href="{{ url('register') }}"
           style="
               color:#007bff;
               background:#fff;
               font-size:13px;
               font-weight:700;
               padding:6px 16px;
               border-radius:20px;
               border:2px solid #fff;
               text-decoration:none !important;
               transition:opacity .15s;
               white-space:nowrap;
           "
           onmouseover="this.style.opacity='0.85'"
           onmouseout="this.style.opacity='1'">
            Daftar
        </a>
    </div>
@endguest

@auth
        <div class="nd-dropdown nd-dropdown-right" id="dd-profil">
            <span class="nd-link nd-dropdown-toggle 
                {{ request()->is('buyer_account*') || request()->is('marketplace/status_product*') ? 'profile-active' : '' }}" 
                onclick="toggleDropdown('dd-profil')" style="gap:8px;">
                <span style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-user" style="font-size:13px;"></i>
                </span>
                <i class="fas fa-chevron-down nd-caret"></i>
            </span>

            <div class="nd-dropdown-menu" style="right:0;left:auto;min-width:180px;">
                <div style="padding:12px 16px 10px; border-bottom:1px solid #f0f0f0;">
                    <div style="font-weight:700;font-size:13px;color:#222;">{{ auth()->user()->name }}</div>
                    <div style="font-size:11px;color:#aaa;">{{ auth()->user()->email }}</div>
                </div>

                <a class="dd-item {{ request()->is('marketplace/status_product*') ? 'active' : '' }}" 
                href="{{ url('marketplace/status_product') }}">
                    <i class="fas fa-shopping-bag dd-icon"></i> Pesanan Saya
                </a>
                <a class="dd-item {{ request()->is('buyer_account') ? 'active' : '' }}" 
                href="{{ url('buyer_account') }}">
                    <i class="fas fa-id-card dd-icon"></i> Data Diri
                </a>
                <a class="dd-item {{ request()->is('buyer_account/akun') ? 'active' : '' }}" 
                href="{{ url('buyer_account/akun') }}">
                    <i class="fas fa-lock dd-icon"></i> Ganti Password
                </a>
                <a class="dd-item {{ request()->is('buyer_account/notifikasi') ? 'active' : '' }}" 
                href="{{ url('buyer_account/notifikasi') }}">
                    <i class="fas fa-bell dd-icon"></i> Notifikasi
                </a>

                <div class="dd-divider"></div>
                <a class="dd-item" href="javascript:void(0);" id="btn-logout" style="color:#dc3545;">
                    <i class="fas fa-sign-out-alt dd-icon" style="color:#dc3545;"></i> Logout
                </a>
            </div>
            
        </div>
        @endauth

        <!-- Notifikasi Desktop — selalu tampil jika login (elegan) -->
        @auth
        <a href="{{ url('buyer_account/notifikasi') }}" class="nd-notif" title="Notifikasi" aria-label="Notifikasi">
            <i class="fas fa-bell"></i>
            <span class="notif-badge" id="notif-badge-desktop" style="display:none;">0</span>
        </a>
        @endauth

        <!-- Cart -->
        <a class="nd-cart" href="{{ url('buyer_account/cart') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            @php
                $cartCount = cart_count();
            @endphp
            <span class="notification-badge cart-count-badge" 
                style="{{ $cartCount > 0 ? '' : 'display:none;' }}">
                {{ $cartCount }}
            </span>
        </a>

    </nav>

<script>
function updateNotifBadge(count) {
    const el = document.getElementById('notif-badge-desktop');
    if (!el) return;
    const parent = el.closest('.nd-notif');
    if (count > 0) {
        el.textContent = count > 99 ? '99+' : count;
        el.style.display = 'flex';
        if (parent) parent.classList.add('has-unread');
    } else {
        el.style.display = 'none';
        if (parent) parent.classList.remove('has-unread');
    }
}
function refreshNotifCount() {
    const hasBadge = document.getElementById('notif-badge-desktop');
    if (!hasBadge) return;
    fetch("{{ url('buyer_account/notifikasi/unread-count') }}", { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.ok ? r.json() : {count:0})
        .then(d => updateNotifBadge(d.count || 0))
        .catch(() => {});
}
document.addEventListener('DOMContentLoaded', refreshNotifCount);
setInterval(refreshNotifCount, 30000);
window.addEventListener('pageshow', e => { if (e.persisted) refreshNotifCount(); });

function updateCartBadge(count) {
    const badges = document.querySelectorAll('.cart-count-badge');
    badges.forEach(badge => {
        if (count > 0) {
            badge.textContent = count;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    });
}

function refreshCartCount() {
    fetch("{{ url('cart/count') }}", {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => updateCartBadge(data.count))
    .catch(err => console.error('Gagal refresh cart count:', err));
}

window.addEventListener('cart:updated', function () {
    refreshCartCount();
});
</script>
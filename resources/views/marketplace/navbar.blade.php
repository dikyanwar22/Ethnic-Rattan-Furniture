<style type="text/css">
            /* ── Chat Kami floating button (desktop only) ── */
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
                box-shadow: 0 4px 16px rgba(220,53,69,0.4);
                transition: opacity .2s, transform .2s;
            }
            .chat-float:hover {
                opacity: .9;
                transform: translateY(-2px);
                color: #fff;
            }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat {
                margin-left: 6px;
                font-size: 13px;
                opacity: .7;
                cursor: pointer;
                line-height: 1;
            }
            .chat-float .close-chat:hover { opacity: 1; }

 /* ── Dropdown menu ── */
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
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 220px;
                z-index: 500;
                padding: 6px 0;
            }
            .nd-dropdown.open .nd-dropdown-menu {
                display: block;
                animation: dropFade .15s ease;
            }
            @keyframes dropFade {
                from { opacity:0; transform:translateY(-6px); }
                to   { opacity:1; transform:translateY(0); }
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
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 180px;
                display: none;
                padding: 6px 0;
                z-index: 600;
            }
            .nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu {
                display: block;
                animation: dropFade .15s ease;
            }

            /* ── Desktop: sembunyikan sidebar, pakai top navbar ── */
            .desktop-sidebar { display: none !important; }

            .desktop-main {
                margin-left: 0 !important;
                padding: 24px !important;
                max-width: 100% !important;
                box-sizing: border-box;
            }

            /* Top navbar desktop: brand + menu + search + cart */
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
                color: rgba(255,255,255,0.82);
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
                background: rgba(255,255,255,0.15);
                color: #fff;
            }
            .navbar-desktop .nd-link.active {
                background: rgba(255,255,255,0.22);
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
                background: rgba(255,255,255,0.95);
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
</style>

<nav class="navbar navbar-light bg-primary text-white sticky-top d-lg-none">
        <div class="container-fluid d-flex align-items-center justify-content-between px-3">
            <a class="navbar-brand text-white" href="#"><i class="fas fa-shopping-bag"></i> Marketplace</a>
            <div class="d-flex align-items-center flex-grow-1">
                <div class="search-container me-2 w-100">
                    <i class="fas fa-search"></i>
                    <input id="homeSearch" class="form-control" type="search" placeholder="Cari produk..." aria-label="Search" autocomplete="off">
                </div>
                <div class="icon-container">
                    <div style="position: relative;">
                        <a href="{{ url('marketplace/cart') }}">
                            <i class="fas fa-shopping-cart fa-lg text-white"></i>
                            <span class="notification-badge">0</span>
                        </a>                        
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Navbar Desktop (horizontal, hidden on mobile) -->
    <nav class="navbar-desktop d-none d-lg-flex">
        <a class="nd-brand" href="{{ url('/') }}">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
        <div class="nd-divider"></div>

        <!-- Menu kiri -->
        <div class="nd-menu">
            <a class="nd-link active" href="{{ url('/') }}"><i class="fas fa-home"></i> Beranda</a>
            <!-- Kategori-->
            <div class="nd-dropdown" id="dd-kategori">
            <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-kategori')">
                <i class="fas fa-th-large"></i> Kategori
                <i class="fas fa-chevron-down nd-caret"></i>
            </span>

            <div class="nd-dropdown-menu">
                <span class="dd-label">Semua Kategori</span>

                @forelse (getMarketplaceCategories() as $category)
                    <a
                        class="dd-item"
                        href="{{ url('/marketplace/search?category=' . urlencode($category->slug)) }}"
                        title="{{ $category->name }}"
                    >
                        <i class="{{ $category->icon ?: 'fas fa-folder' }} dd-icon"></i>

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
            <a class="nd-link" href="{{ url('about_us') }}"><i class="fas fa-info-circle"></i> Tentang Kami</a>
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
        <!-- Profil dropdown (kanan, sebelah cart) -->
        <div class="nd-dropdown nd-dropdown-right" id="dd-profil">
            <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-profil')" style="gap:8px;">
                <span style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-user" style="font-size:13px;"></i>
                </span>
                <i class="fas fa-chevron-down nd-caret"></i>
            </span>
            <div class="nd-dropdown-menu" style="right:0;left:auto;min-width:180px;">
                <div style="padding:12px 16px 10px; border-bottom:1px solid #f0f0f0;">
                    <div style="font-weight:700;font-size:13px;color:#222;"><?= auth()->user()->name; ?></div>
                    <div style="font-size:11px;color:#aaa;"><?= auth()->user()->email; ?></div>
                </div>
                <a class="dd-item" href="{{ url('marketplace/status_product') }}">
                    <i class="fas fa-shopping-bag dd-icon"></i> Pesanan Saya
                </a>
                <a class="dd-item" href="{{ url('buyer_account') }}">
                    <i class="fas fa-id-card dd-icon"></i> Data Diri
                </a>
                <a class="dd-item" href="{{ url('buyer_account/akun') }}">
                    <i class="fas fa-lock dd-icon"></i> Ganti Password
                </a>
                <a class="dd-item" href="{{ url('buyer_account/notifikasi') }}">
                    <i class="fas fa-bell dd-icon"></i> Notifikasi
                </a>
                <div class="dd-divider"></div>
                <a class="dd-item" href="javascript:void(0);" id="btn-logout" style="color:#dc3545; cursor:pointer;">
                    <i class="fas fa-sign-out-alt dd-icon" style="color:#dc3545;"></i> Logout
                </a>
            </div>
        </div>
        @endauth

        <!-- Cart -->
        <a class="nd-cart" href="{{ url('buyer_account/cart') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            @php
                $cartCount = cart_count();
            @endphp
            @if($cartCount > 0)
                <span class="notification-badge">
                    {{ $cartCount }}
                </span>
            @endif
        </a>
    </nav>

@auth
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    function handleLogout(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (typeof Swal === 'undefined') {
            console.error('SweetAlert2 belum loaded!');
            if (confirm('Apakah Anda yakin ingin logout?')) {
                doLogout();
            }
            return false;
        }
        
        Swal.fire({
            title: 'Konfirmasi Logout',
            html: '<p style="font-size:14px; color:#666; margin:10px 0;">Apakah Anda yakin ingin keluar dari akun Anda?</p>',
            icon: 'question',
            iconColor: '#ffc107',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Ya, Logout',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            reverseButtons: true,
            focusCancel: true,
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Logging out...',
                    html: '<div style="padding:20px;"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false
                });
                setTimeout(doLogout, 500);
            }
        });
        
        return false;
    }
    
    function doLogout() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ url("sign_out") }}';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        form.appendChild(csrfInput);
        document.body.appendChild(form);
        form.submit();
    }
    
    const logoutBtnDesktop = document.getElementById('btn-logout');
    const logoutBtnMobile = document.getElementById('btn-logout-mobile');
    
    if (logoutBtnDesktop) {
        logoutBtnDesktop.addEventListener('click', handleLogout);
    }
    
    if (logoutBtnMobile) {
        logoutBtnMobile.addEventListener('click', handleLogout);
    }
    
});
</script>

<style>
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
</style>
@endauth
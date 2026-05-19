<!-- Navbar Atas -->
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
        <!-- Spacer -->
        <div style="flex:0 0 10px;"></div>

        <!-- Search -->
        <div class="nd-search">
            <i class="fas fa-search"></i>
            <input id="homeSearchDesktop" type="search" placeholder="Cari produk..." autocomplete="off">
        </div>

        <div class="nd-divider"></div>

        @guest
    {{-- Belum login: tampilkan tombol Masuk & Daftar --}}
    <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
        <a href="{{ url('login') }}"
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
                    <div style="font-weight:700;font-size:13px;color:#222;">Nama Pengguna</div>
                    <div style="font-size:11px;color:#aaa;">user@email.com</div>
                </div>
                <a class="dd-item" href="#">
                    <i class="fas fa-shopping-bag dd-icon"></i> Pesanan Saya
                </a>
                <a class="dd-item" href="#">
                    <i class="fas fa-id-card dd-icon"></i> Data Diri
                </a>
                <a class="dd-item" href="#">
                    <i class="fas fa-lock dd-icon"></i> Ganti Password
                </a>
                <a class="dd-item" href="#">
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
        <a class="nd-cart" href="{{ url('marketplace/cart') }}">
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
        form.action = '{{ url("logout") }}';
        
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
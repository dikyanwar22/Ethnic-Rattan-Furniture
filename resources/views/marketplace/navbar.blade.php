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
        <a class="nd-brand" href="#">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
        <div class="nd-divider"></div>

        <!-- Menu kiri -->
        <div class="nd-menu">
            <a class="nd-link active" href="#"><i class="fas fa-home"></i> Beranda</a>
            <!-- Dropdown: Laporan -->
            <div class="nd-dropdown" id="dd-laporan">
                <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-laporan')">
                    <i class="fas fa-file-alt"></i> Kategori
                    <i class="fas fa-chevron-down nd-caret"></i>
                </span>
                <div class="nd-dropdown-menu">
                    <span class="dd-label">Keuangan</span>
                    <a class="dd-item" href="#">
                        <i class="fas fa-chart-bar dd-icon"></i> Laporan Penjualan
                    </a>
                    <a class="dd-item" href="#">
                        <i class="fas fa-wallet dd-icon"></i> Laporan Keuangan
                    </a>
                    <a class="dd-item" href="#">
                        <i class="fas fa-boxes dd-icon"></i> Laporan Stok
                    </a>
                    <!-- <div class="dd-divider"></div>
                    <span class="dd-label">Operasional</span>
                    <a class="dd-item" href="#">
                        <i class="fas fa-boxes dd-icon"></i> Laporan Stok
                    </a> -->
                    <!-- Sub-menu -->
                    <!-- <div class="dd-item has-sub">
                        <i class="fas fa-shopping-bag dd-icon"></i> Laporan Pesanan
                        <div class="dd-submenu">
                            <a class="dd-item" href="#">
                                <i class="fas fa-clock dd-icon"></i> Pesanan Pending
                            </a>
                            <a class="dd-item" href="#">
                                <i class="fas fa-check-circle dd-icon"></i> Pesanan Selesai
                            </a>
                            <a class="dd-item" href="#">
                                <i class="fas fa-times-circle dd-icon"></i> Pesanan Dibatalkan
                            </a>
                        </div>
                    </div> -->

                </div>
            </div>
            <a class="nd-link" href="#"><i class="fas fa-tasks"></i> Tentang Kami</a>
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
                    <i class="fas fa-id-card dd-icon"></i> Pesanan Saya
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
                <a class="dd-item" href="#" style="color:#dc3545;">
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
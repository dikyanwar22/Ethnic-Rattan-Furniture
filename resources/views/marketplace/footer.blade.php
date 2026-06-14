<style type="text/css">
    /* ── Footer full width di desktop ── */
    .desktop-footer {
        margin-left: 0 !important;
        width: 100%;
        background: #fff;
        padding: 32px 40px 0;
        border-top: 1px solid #e9ecef;
        margin-top: 0;
    }
    .desktop-footer .footer-grid {
        max-width: 1200px;
        margin: 0 auto 28px;
    }
    .desktop-footer .footer-bottom {
        max-width: 100%;
        margin: 0 -40px;
        padding: 16px 40px;
    }
            /* ── Desktop footer (override) ── */
            .desktop-footer-x {
                margin-top: 40px;
                border-top: 1px solid #e9ecef;
                padding-top: 32px;
            }
            .footer-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 32px;
                margin-bottom: 28px;
            }
            .footer-heading {
                font-size: 11px;
                font-weight: 700;
                color: #444;
                letter-spacing: 1px;
                margin-bottom: 12px;
            }
            .footer-links {
                list-style: none;
                padding: 0; margin: 0;
            }
            .footer-links li {
                font-size: 13px;
                color: #666;
                margin-bottom: 8px;
            }
            .footer-links a {
                font-size: 13px;
                color: #666 !important;
                text-decoration: none !important;
                transition: color .15s;
            }
            .footer-links a:hover { color: #007bff !important; }
            .footer-store-btn {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: #111;
                color: #fff !important;
                border-radius: 8px;
                padding: 8px 14px;
                font-size: 13px;
                text-decoration: none !important;
                transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials {
                display: flex;
                gap: 14px;
                margin-top: 4px;
            }
            .footer-socials a {
                font-size: 20px;
                color: #444 !important;
                text-decoration: none !important;
                transition: color .15s;
            }
            .footer-socials a:hover { color: #007bff !important; }
            .footer-bottom {
                border-top: 1px solid #e9ecef;
                padding-top: 16px;
                text-align: center;
                font-size: 12px;
                color: #aaa;
                padding-bottom: 8px;
            }

            /* warna orange pada bottom */
            .navbar-custom .nav-link-custom.nav-active i {
                color: #fbbf24 !important;
            }

            .navbar-custom .nav-link-custom.nav-active span {
                color: #fbbf24 !important;
                font-weight: 700 !important;
            }
</style>

<footer class="desktop-footer d-none d-lg-block">
                <div class="footer-grid">
                    <!-- Kolom 1: Aplikasi & Sosial -->
                    <div>
                        <p class="footer-heading">APLIKASI</p>
                        <a href="#" class="footer-store-btn">
                            <i class="fab fa-google-play"></i>
                            <span><small>Temukan di</small><br><strong>Google Play</strong></span>
                        </a>
                        <p class="footer-heading mt-4">LET'S GET SOCIAL</p>
                        <div class="footer-socials">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-x-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <!-- Kolom 2: Tentang -->
                    <div>
                        <p class="footer-heading">MARKETPLACE</p>
                        <ul class="footer-links">
                            <li><a href="{{ url('about_us') }}">Tentang Kami</a></li>
                            <li><a href="{{ url('buyer_account') }}">Akun</a></li>
                            <li><a href="{{ url('contact_us') }}">Hubungi Kami</a></li>
                        </ul>
                    </div>
                    <!-- Kolom 3: Layanan -->
                    <div>
                        <p class="footer-heading">INFORMASI LAYANAN</p>
                        <ul class="footer-links">
                            <li><a href="{{ url('return') }}">Pengembalian Barang</a></li>
                            <li><a href="{{ url('syarat_ketentuan') }}">Syarat dan Ketentuan</a></li>
                            <li><a href="{{ url('kebijakan_privasi') }}">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                    <!-- Kolom 4: Kontak -->
                    <div>
                        <p class="footer-heading">CONTACT CENTER</p>
                        <ul class="footer-links">
                            <li><i class="fas fa-phone-alt"></i> {{ mystore()->telp_toko }}</li>
                            <li><i class="fab fa-whatsapp"></i> {{ mystore()->hp_toko }}</li>
                        </ul>

                        <p class="footer-heading mt-4">TEMUKAN KAMI DI</p>
                        <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                            <a href="#" title="Blibli">
                                <img src="{{ asset('assets/icon/Blibli_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="Tokopedia">
                                <img src="{{ asset('assets/icon/Tokopedia_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="Shopee">
                                <img src="{{ asset('assets/icon/Shopee_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="Lazada">
                                <img src="{{ asset('assets/icon/Lazada_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                            <a href="#" title="TikTok Shop">
                                <img src="{{ asset('assets/icon/TikTok_Shop_Footer.png') }}"
                                    style="height:32px; border-radius:6px; border:1px solid #eee; padding:3px 6px; background:#fff;">
                            </a>
                        </div>
                    </div>

                </div>
                <div class="footer-bottom">
                    &copy; 2026 Marketplace. All rights reserved.
                </div>
            </footer>

            <nav class="navbar-custom navbar-expand bg-primary">
                <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->is('marketplace/status_product*') ? 'nav-active' : '' }}" 
                        href="{{ url('marketplace/status_product') }}">
                            <i class="fas fa-shopping-bag fa-lg"></i><br>
                            <span>ORDER</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->is('buyer_account/notifikasi') ? 'nav-active' : '' }}" 
                        href="{{ url('buyer_account/notifikasi') }}">
                            <i class="fas fa-bell fa-lg"></i><br>
                            <span>NOTIFY</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom report-button {{ request()->is('/') || request()->is('') ? 'nav-active' : '' }}" 
                        href="{{ url('/') }}">
                            <i class="fas fa-home fa-2x"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->is('buyer_account') && !request()->is('buyer_account/*') ? 'nav-active' : '' }}" 
                        href="{{ url('buyer_account') }}">
                            <i class="fas fa-user fa-lg"></i><br>
                            <span>PROFILE</span>
                        </a>
                    </li>
                    <li class="nav-item">
                    @auth
                    <a class="nav-link-custom" href="javascript:void(0);" id="btn-logout-mobile">
                        <i class="fas fa-sign-out-alt fa-lg"></i><br>
                        <span>LOGOUT</span>
                    </a>
                    @else
                    <a class="nav-link-custom" href="{{ url('sign') }}">
                        <i class="fas fa-sign-out-alt fa-lg"></i><br>
                        <span>LOGIN</span>
                    </a>
                    @endauth
                    </li>
                </ul>
            </nav>

<div class="chat-float d-none d-lg-flex" id="chatFloat">
    <a href="https://wa.me/{{ '62' . ltrim(mystore()->hp_toko, '0') }}?text=Hay%20kak%20saya%20mau%20order%20sesuatu"
       target="_blank"
       style="color:#fff; text-decoration:none; display:flex; align-items:center; gap:8px;">
        <i class="fab fa-whatsapp"></i>
        <span>Chat Kami</span>
    </a>
    <span class="close-chat" onclick="document.getElementById('chatFloat').style.display='none'">✕</span>
</div>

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
@endauth
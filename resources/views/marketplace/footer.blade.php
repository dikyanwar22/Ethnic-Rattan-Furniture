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
                            <li><i class="fas fa-phone-alt"></i> (021) 2929-2828</li>
                            <li><i class="fab fa-whatsapp"></i> 0821-1252-9122</li>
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

    <!-- Bottom Navbar (mobile only — disembunyikan di desktop lewat CSS) -->
    <nav class="navbar-custom navbar-expand bg-primary">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-home fa-lg"></i><br>
                    <span>HOME</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-tasks fa-lg"></i><br>
                    <span>ACTIVITY</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom report-button" href="#">
                    <i class="fas fa-file-alt fa-2x"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-user fa-lg"></i><br>
                    <span>PROFILE</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-sign-out-alt fa-lg"></i><br>
                    <span>LOGOUT</span>
                </a>
            </li>
        </ul>
    </nav>

<!-- Chat Kami floating -->
<div class="chat-float d-none d-lg-flex" id="chatFloat">
    <a href="https://wa.me/6289514760700?text=Hay%20kak%20saya%20mau%20order%20sesuatu"
       target="_blank"
       style="color:#fff; text-decoration:none; display:flex; align-items:center; gap:8px;">
        <i class="fab fa-whatsapp"></i>
        <span>Chat Kami</span>
    </a>
    <span class="close-chat" onclick="document.getElementById('chatFloat').style.display='none'">✕</span>
</div>
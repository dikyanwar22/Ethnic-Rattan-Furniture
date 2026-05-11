<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: #f4f6f9; 
            padding-bottom: 80px; 
            font-family: 'Segoe UI', sans-serif; 
            margin: 0;
        }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: #007bff; padding: 12px 16px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }

        /* ── Header Section ── */
        .header-section {
            background: linear-gradient(135deg, #007bff, #0056b3);
            padding: 30px 20px;
            text-align: center;
            color: white;
            margin: 0 10px 16px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 12px rgba(0,123,255,0.2);
        }
        .header-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            backdrop-filter: blur(10px);
        }
        .header-icon i {
            font-size: 32px;
            color: white;
        }
        .header-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .header-subtitle {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 0;
        }

        /* ── Info Alert ── */
        .info-alert {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 14px 16px;
            border-radius: 8px;
            margin: 0 10px 16px;
            font-size: 13px;
            color: #004085;
            line-height: 1.6;
        }
        .info-alert i {
            margin-right: 8px;
            color: #007bff;
        }

        /* ── Content Card ── */
        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin: 0 10px 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #222;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i {
            font-size: 18px;
            color: #007bff;
        }
        .section-title .number {
            width: 28px;
            height: 28px;
            background: #007bff;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .content-text {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 12px;
            text-align: justify;
        }
        .content-text:last-child {
            margin-bottom: 0;
        }
        .content-text strong {
            color: #333;
        }

        /* ── List Style ── */
        .privacy-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .privacy-list li {
            padding-left: 24px;
            margin-bottom: 10px;
            position: relative;
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }
        .privacy-list li::before {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #28a745;
            font-size: 12px;
        }

        /* ── Highlight Box ── */
        .highlight-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 14px 16px;
            border-radius: 8px;
            margin: 12px 0;
        }
        .highlight-box i {
            color: #ffc107;
            margin-right: 8px;
        }
        .highlight-box p {
            margin: 0;
            font-size: 13px;
            color: #856404;
            line-height: 1.6;
        }

        /* ── Table of Contents ── */
        .toc-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 16px;
            margin: 0 10px 16px;
        }
        .toc-title {
            font-size: 14px;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .toc-title i {
            color: #007bff;
        }
        .toc-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .toc-item {
            padding: 8px 12px;
            margin-bottom: 6px;
            background: white;
            border-radius: 8px;
            font-size: 13px;
            color: #007bff;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .toc-item:hover {
            background: #007bff;
            color: white;
            transform: translateX(5px);
        }
        .toc-item .number {
            width: 24px;
            height: 24px;
            background: #e7f3ff;
            color: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .toc-item:hover .number {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        /* ── Contact Box ── */
        .contact-box {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border-radius: 12px;
            padding: 20px;
            margin: 0 10px 16px;
            color: white;
            text-align: center;
        }
        .contact-box-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .contact-box-text {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 16px;
            line-height: 1.5;
        }
        .contact-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            color: #007bff;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .contact-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            color: #007bff;
            text-decoration: none;
        }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0; z-index: 1000;
        }
        .nav-link-custom { 
            color: white; text-align: center; 
            padding: 0.5rem; text-decoration: none; 
        }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%);
            width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex; 
            justify-content: center; align-items: center;
            color: white; font-size: 18px;
        }
        .report-button::before {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 70px; height: 70px; background-color: white;
            border-radius: 50%; transform: translate(-50%, -50%); z-index: -2;
        }
        .report-button::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 58px; height: 58px; background-color: #32CD32;
            border-radius: 50%; transform: translate(-50%, -50%); z-index: -1;
        }

        /* ── Mobile spacer ── */
        .page-bottom-spacer { height: 80px; }

        /* ── Scroll Margin for Smooth Navigation ── */
        .content-card[id] {
            scroll-margin-top: 80px;
        }
    </style>
</head>
<body>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Kebijakan Privasi</span>
        <span style="width:24px;"></span>
    </div>

    <!-- Header Section -->
    <div class="header-section">
        <div class="header-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h1 class="header-title">Kebijakan Privasi</h1>
        <p class="header-subtitle">Terakhir diperbarui: 10 Mei 2026</p>
    </div>

    <!-- Info Alert -->
    <div class="info-alert">
        <i class="fas fa-info-circle"></i>
        <strong>Marketplace</strong> berkomitmen untuk melindungi privasi dan keamanan data pribadi Anda. Kebijakan ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi Anda.
    </div>

    <!-- Table of Contents -->
    <div class="toc-card">
        <div class="toc-title">
            <i class="fas fa-list"></i>
            Daftar Isi
        </div>
        <ul class="toc-list">
            <li class="toc-item" onclick="scrollToSection('section-1')">
                <span class="number">1</span>
                Informasi yang Kami Kumpulkan
            </li>
            <li class="toc-item" onclick="scrollToSection('section-2')">
                <span class="number">2</span>
                Bagaimana Kami Menggunakan Informasi
            </li>
            <li class="toc-item" onclick="scrollToSection('section-3')">
                <span class="number">3</span>
                Keamanan Data Anda
            </li>
            <li class="toc-item" onclick="scrollToSection('section-4')">
                <span class="number">4</span>
                Berbagi Informasi dengan Pihak Ketiga
            </li>
            <li class="toc-item" onclick="scrollToSection('section-5')">
                <span class="number">5</span>
                Hak Anda sebagai Pengguna
            </li>
            <li class="toc-item" onclick="scrollToSection('section-6')">
                <span class="number">6</span>
                Cookie dan Teknologi Pelacakan
            </li>
            <li class="toc-item" onclick="scrollToSection('section-7')">
                <span class="number">7</span>
                Perubahan Kebijakan Privasi
            </li>
            <li class="toc-item" onclick="scrollToSection('section-8')">
                <span class="number">8</span>
                Hubungi Kami
            </li>
        </ul>
    </div>

    <!-- Section 1 -->
    <div class="content-card" id="section-1">
        <h3 class="section-title">
            <span class="number">1</span>
            Informasi yang Kami Kumpulkan
        </h3>
        <p class="content-text">
            Kami mengumpulkan berbagai jenis informasi untuk memberikan layanan terbaik kepada Anda:
        </p>
        <ul class="privacy-list">
            <li><strong>Informasi Pribadi:</strong> Nama, alamat email, nomor telepon, alamat pengiriman, dan tanggal lahir</li>
            <li><strong>Informasi Akun:</strong> Username, password (terenkripsi), dan preferensi akun</li>
            <li><strong>Informasi Transaksi:</strong> Riwayat pembelian, metode pembayaran, dan detail pesanan</li>
            <li><strong>Informasi Teknis:</strong> Alamat IP, jenis perangkat, browser, dan sistem operasi</li>
            <li><strong>Informasi Lokasi:</strong> Lokasi geografis untuk pengiriman dan layanan lokal</li>
            <li><strong>Komunikasi:</strong> Email, chat, dan komunikasi lain dengan customer service</li>
        </ul>
    </div>

    <!-- Section 2 -->
    <div class="content-card" id="section-2">
        <h3 class="section-title">
            <span class="number">2</span>
            Bagaimana Kami Menggunakan Informasi
        </h3>
        <p class="content-text">
            Informasi yang kami kumpulkan digunakan untuk tujuan berikut:
        </p>
        <ul class="privacy-list">
            <li>Memproses dan mengelola pesanan serta pengiriman produk</li>
            <li>Memberikan layanan customer support yang responsif</li>
            <li>Mengirimkan notifikasi tentang status pesanan dan promosi</li>
            <li>Meningkatkan pengalaman pengguna dan personalisasi konten</li>
            <li>Mencegah penipuan dan aktivitas yang mencurigakan</li>
            <li>Mematuhi kewajiban hukum dan peraturan yang berlaku</li>
            <li>Melakukan analisis data untuk pengembangan layanan</li>
            <li>Mengirimkan newsletter dan penawaran khusus (dengan persetujuan Anda)</li>
        </ul>
        
        <div class="highlight-box">
            <i class="fas fa-exclamation-triangle"></i>
            <p><strong>Penting:</strong> Kami tidak akan pernah menjual atau menyewakan informasi pribadi Anda kepada pihak ketiga untuk tujuan pemasaran tanpa persetujuan eksplisit Anda.</p>
        </div>
    </div>

    <!-- Section 3 -->
    <div class="content-card" id="section-3">
        <h3 class="section-title">
            <span class="number">3</span>
            Keamanan Data Anda
        </h3>
        <p class="content-text">
            Keamanan data Anda adalah prioritas utama kami. Kami menerapkan berbagai langkah keamanan teknis dan organisasi:
        </p>
        <ul class="privacy-list">
            <li><strong>Enkripsi SSL/TLS:</strong> Semua data yang ditransmisikan dienkripsi dengan standar industri</li>
            <li><strong>Firewall dan Proteksi DDoS:</strong> Sistem keamanan berlapis untuk melindungi server</li>
            <li><strong>Autentikasi Dua Faktor:</strong> Opsi keamanan tambahan untuk akun Anda</li>
            <li><strong>Pemantauan 24/7:</strong> Sistem monitoring untuk mendeteksi aktivitas mencurigakan</li>
            <li><strong>Backup Berkala:</strong> Data dicadangkan secara rutin untuk mencegah kehilangan</li>
            <li><strong>Akses Terbatas:</strong> Hanya karyawan tertentu yang dapat mengakses data sensitif</li>
            <li><strong>Audit Keamanan:</strong> Pemeriksaan keamanan rutin oleh pihak ketiga independen</li>
        </ul>
        <p class="content-text">
            Meskipun kami menerapkan langkah-langkah keamanan yang ketat, tidak ada sistem yang 100% aman. Kami mendorong Anda untuk menggunakan password yang kuat dan unik.
        </p>
    </div>

    <!-- Section 4 -->
    <div class="content-card" id="section-4">
        <h3 class="section-title">
            <span class="number">4</span>
            Berbagi Informasi dengan Pihak Ketiga
        </h3>
        <p class="content-text">
            Kami dapat membagikan informasi Anda kepada pihak ketiga dalam kondisi terbatas berikut:
        </p>
        <ul class="privacy-list">
            <li><strong>Mitra Pengiriman:</strong> Untuk memproses dan mengirimkan pesanan Anda (JNE, J&T, SiCepat, dll)</li>
            <li><strong>Payment Gateway:</strong> Untuk memproses pembayaran Anda dengan aman</li>
            <li><strong>Penyedia Layanan Cloud:</strong> Untuk hosting dan penyimpanan data</li>
            <li><strong>Analitik:</strong> Google Analytics dan layanan sejenis untuk analisis penggunaan</li>
            <li><strong>Kewajiban Hukum:</strong> Jika diwajibkan oleh hukum atau proses pengadilan</li>
            <li><strong>Merger atau Akuisisi:</strong> Dalam kasus perubahan kepemilikan perusahaan</li>
        </ul>
        <p class="content-text">
            Semua pihak ketiga yang kami ajak bekerja sama diwajibkan untuk menjaga kerahasiaan data Anda dan hanya menggunakannya untuk tujuan yang telah ditentukan.
        </p>
    </div>

    <!-- Section 5 -->
    <div class="content-card" id="section-5">
        <h3 class="section-title">
            <span class="number">5</span>
            Hak Anda sebagai Pengguna
        </h3>
        <p class="content-text">
            Sebagai pengguna Marketplace, Anda memiliki hak-hak berikut terkait data pribadi Anda:
        </p>
        <ul class="privacy-list">
            <li><strong>Hak Akses:</strong> Meminta salinan data pribadi yang kami simpan tentang Anda</li>
            <li><strong>Hak Koreksi:</strong> Memperbarui atau memperbaiki data yang tidak akurat</li>
            <li><strong>Hak Penghapusan:</strong> Meminta penghapusan data pribadi Anda (dengan ketentuan tertentu)</li>
            <li><strong>Hak Pembatasan:</strong> Membatasi pemrosesan data Anda dalam kondisi tertentu</li>
            <li><strong>Hak Portabilitas:</strong> Menerima data Anda dalam format yang dapat dibaca mesin</li>
            <li><strong>Hak Menolak:</strong> Menolak pemrosesan data untuk tujuan pemasaran</li>
            <li><strong>Hak Penarikan Persetujuan:</strong> Menarik persetujuan kapan saja</li>
        </ul>
        
        <div class="highlight-box">
            <i class="fas fa-info-circle"></i>
            <p>Untuk menggunakan hak-hak Anda, silakan hubungi kami melalui email di <strong>privacy@marketplace.com</strong> atau melalui halaman kontak kami.</p>
        </div>
    </div>

    <!-- Section 6 -->
    <div class="content-card" id="section-6">
        <h3 class="section-title">
            <span class="number">6</span>
            Cookie dan Teknologi Pelacakan
        </h3>
        <p class="content-text">
            Kami menggunakan cookie dan teknologi serupa untuk meningkatkan pengalaman Anda:
        </p>
        <p class="content-text">
            <strong>Jenis Cookie yang Kami Gunakan:</strong>
        </p>
        <ul class="privacy-list">
            <li><strong>Cookie Esensial:</strong> Diperlukan untuk fungsi dasar website (login, keranjang belanja)</li>
            <li><strong>Cookie Performa:</strong> Membantu kami memahami bagaimana pengunjung menggunakan website</li>
            <li><strong>Cookie Fungsional:</strong> Mengingat preferensi dan pilihan Anda</li>
            <li><strong>Cookie Pemasaran:</strong> Menampilkan iklan yang relevan dengan minat Anda</li>
        </ul>
        <p class="content-text">
            Anda dapat mengatur browser Anda untuk menolak cookie, namun beberapa fitur website mungkin tidak berfungsi dengan baik. Anda dapat mengelola preferensi cookie di pengaturan akun Anda.
        </p>
    </div>

    <!-- Section 7 -->
    <div class="content-card" id="section-7">
        <h3 class="section-title">
            <span class="number">7</span>
            Perubahan Kebijakan Privasi
        </h3>
        <p class="content-text">
            Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu untuk mencerminkan perubahan dalam praktik kami atau untuk alasan hukum dan regulasi lainnya.
        </p>
        <p class="content-text">
            Setiap perubahan signifikan akan kami informasikan melalui:
        </p>
        <ul class="privacy-list">
            <li>Notifikasi email ke alamat email terdaftar Anda</li>
            <li>Pemberitahuan di halaman utama website</li>
            <li>Notifikasi push melalui aplikasi mobile</li>
        </ul>
        <p class="content-text">
            Kami mendorong Anda untuk meninjau Kebijakan Privasi ini secara berkala. Tanggal "Terakhir Diperbarui" di bagian atas halaman menunjukkan kapan kebijakan ini terakhir direvisi.
        </p>
    </div>

    <!-- Section 8 -->
    <div class="content-card" id="section-8">
        <h3 class="section-title">
            <span class="number">8</span>
            Hubungi Kami
        </h3>
        <p class="content-text">
            Jika Anda memiliki pertanyaan, kekhawatiran, atau permintaan terkait Kebijakan Privasi ini atau praktik privasi kami, silakan hubungi kami:
        </p>
        <p class="content-text">
            <strong>Data Protection Officer (DPO)</strong><br>
            PT Marketplace Indonesia<br>
            Jl. Sudirman No. 123, Jakarta Pusat 10110<br>
            Email: <strong>privacy@marketplace.com</strong><br>
            Telepon: <strong>(021) 2929-2828</strong><br>
            WhatsApp: <strong>0821-1252-9122</strong>
        </p>
        <p class="content-text">
            Kami akan merespons pertanyaan Anda dalam waktu maksimal <strong>7 hari kerja</strong>.
        </p>
    </div>

    <!-- Contact Box -->
    <div class="contact-box">
        <div class="contact-box-title">Ada Pertanyaan tentang Privasi Anda?</div>
        <p class="contact-box-text">
            Tim kami siap membantu Anda memahami dan melindungi hak privasi Anda.
        </p>
        <a href="mailto:privacy@marketplace.com" class="contact-btn">
            <i class="fas fa-envelope"></i>
            Hubungi Tim Privasi
        </a>
    </div>

    <div class="page-bottom-spacer"></div>

    <!-- Bottom Navbar -->
    <nav class="navbar-custom navbar-expand bg-primary">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item">
                <a class="nav-link-custom" href="{{ url('marketplace') }}">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
// Smooth scroll to section
function scrollToSection(sectionId) {
    const element = document.getElementById(sectionId);
    if (element) {
        const offset = 70; // Navbar height
        const elementPosition = element.getBoundingClientRect().top + window.pageYOffset;
        const offsetPosition = elementPosition - offset;

        window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
        });
    }
}

// Highlight active section on scroll
$(window).on('scroll', function() {
    const scrollPos = $(window).scrollTop() + 100;
    
    $('.content-card[id]').each(function() {
        const currentSection = $(this);
        const sectionTop = currentSection.offset().top;
        const sectionBottom = sectionTop + currentSection.outerHeight();
        const sectionId = currentSection.attr('id');
        
        if (scrollPos >= sectionTop && scrollPos < sectionBottom) {
            $('.toc-item').css({
                'background': 'white',
                'color': '#007bff'
            });
            
            const activeItem = $(`.toc-item[onclick*="${sectionId}"]`);
            activeItem.css({
                'background': '#007bff',
                'color': 'white'
            });
            
            activeItem.find('.number').css({
                'background': 'rgba(255,255,255,0.2)',
                'color': 'white'
            });
        }
    });
});

console.log('Privacy Policy page loaded');
</script>
</body>
</html>
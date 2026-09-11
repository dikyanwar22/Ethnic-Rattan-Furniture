<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f6f9; padding-bottom: 80px; font-family: 'Segoe UI', sans-serif; }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: #007bff; padding: 12px 16px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }
        .top-navbar .mark-read-btn { 
            color: white; font-size: 12px; text-decoration: none;
            background: rgba(255,255,255,0.2); padding: 4px 10px;
            border-radius: 6px; font-weight: 500;
        }

        /* ── Notification Card ── */
        .notification-card {
            background: #fff; border-radius: 12px; padding: 14px;
            margin-bottom: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border-left: 4px solid transparent; position: relative;
            transition: all 0.2s; cursor: pointer;
        }
        .notification-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .notification-card.unread {
            background: #f0f7ff; border-left-color: #007bff;
        }
        .notification-card.unread::before {
            content: ''; position: absolute; top: 18px; right: 14px;
            width: 10px; height: 10px; border-radius: 50%;
            background: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.2);
        }

        .notif-header {
            display: flex; align-items: flex-start; gap: 12px;
            margin-bottom: 8px;
        }
        .notif-icon {
            width: 42px; height: 42px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 18px;
        }
        .notif-icon.success { background: #d4edda; color: #28a745; }
        .notif-icon.info { background: #d1ecf1; color: #17a2b8; }
        .notif-icon.warning { background: #fff3cd; color: #ffc107; }
        .notif-icon.danger { background: #f8d7da; color: #dc3545; }
        .notif-icon.primary { background: #cfe2ff; color: #007bff; }

        .notif-content {
            flex: 1; min-width: 0;
        }
        .notif-title {
            font-size: 14px; font-weight: 700; color: #222;
            margin: 0 0 4px; line-height: 1.3;
        }
        .notif-description {
            font-size: 13px; color: #666; margin: 0;
            line-height: 1.4; display: -webkit-box;
            -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden; text-overflow: ellipsis;
        }
        .notif-time {
            font-size: 11px; color: #999; margin-top: 6px;
            display: flex; align-items: center; gap: 4px;
        }
        .notif-time i { font-size: 10px; }

        /* ── Empty State ── */
        .empty-notif {
            text-align: center; padding: 60px 20px;
            background: white; border-radius: 12px; margin-top: 20px;
        }
        .empty-notif i {
            font-size: 64px; color: #ddd; margin-bottom: 16px;
        }
        .empty-notif h5 {
            font-size: 16px; font-weight: 600; color: #666; margin-bottom: 8px;
        }
        .empty-notif p {
            font-size: 13px; color: #999;
        }

        /* ── Filter Tabs ── */
        .filter-tabs {
            background: white; border-radius: 12px; padding: 8px;
            margin-bottom: 16px; display: flex; gap: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .filter-tab {
            flex: 1; text-align: center; padding: 8px 12px;
            border-radius: 8px; font-size: 13px; font-weight: 600;
            color: #666; border: none; background: transparent;
            cursor: pointer; transition: all 0.2s;
        }
        .filter-tab.active {
            background: #007bff; color: white;
        }
        .filter-tab:hover:not(.active) {
            background: #f0f0f0;
        }
        .filter-tab .badge {
            margin-left: 4px; font-size: 10px; padding: 2px 6px;
        }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0; z-index: 1000;
        }
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%);
            width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex; justify-content: center; align-items: center;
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
        @media (max-width: 991.98px) { 
            .page-bottom-spacer { height: 80px; }
            body { padding-left: 10px; padding-right: 10px; }
        }

        /* ══════════════════════════════════════
           DESKTOP (≥ 992px)
        ══════════════════════════════════════ */
        @media (min-width: 992px) {

            .top-navbar    { display: none !important; }
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            /* Navbar horizontal */
            .navbar-desktop {
                display: flex; align-items: center; background: #007bff;
                padding: 0 24px; height: 56px; position: sticky; top: 0; z-index: 200; gap: 16px;
            }
            .navbar-desktop .nd-brand {
                color: #fff; font-weight: 700; font-size: 17px; white-space: nowrap;
                text-decoration: none !important; display: flex; align-items: center; gap: 8px; flex-shrink: 0;
            }
            .navbar-desktop .nd-menu { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
            .navbar-desktop .nd-link {
                color: rgba(255,255,255,0.82); font-size: 13px; font-weight: 500;
                padding: 6px 12px; border-radius: 6px; text-decoration: none !important;
                display: flex; align-items: center; gap: 6px;
                transition: background .15s, color .15s; white-space: nowrap; cursor: pointer;
            }
            .navbar-desktop .nd-link:hover { background: rgba(255,255,255,0.15); color: #fff; }
            .navbar-desktop .nd-link.active {
                background: rgba(255,255,255,0.22);
                color: #fff;
                font-weight: 700;
                border-radius: 6px;
            }
            .navbar-desktop .nd-search { flex: 1; position: relative; max-width: 480px; }
            .navbar-desktop .nd-search input {
                width: 100%; padding: 7px 14px 7px 36px; border-radius: 20px;
                border: none; font-size: 13px; outline: none; background: rgba(255,255,255,0.95);
            }
            .navbar-desktop .nd-search .fa-search {
                position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 13px;
            }
            .navbar-desktop .nd-cart { position: relative; color: #fff; flex-shrink: 0; text-decoration: none !important; }
            .navbar-desktop .nd-cart .notification-badge { position: absolute; top: -6px; right: -8px; }
            .navbar-desktop .nd-divider { width: 1px; height: 24px; background: rgba(255,255,255,0.3); flex-shrink: 0; }
            .notification-badge {
                position: absolute; top: -5px; right: -5px; background: red; color: white;
                font-size: 12px; width: 18px; height: 18px; border-radius: 50%;
                display: flex; align-items: center; justify-content: center;
            }

            /* Dropdown */
            .nd-dropdown { position: relative; }
            .nd-dropdown-toggle { cursor: pointer; user-select: none; }
            .nd-dropdown-toggle .nd-caret { font-size: 10px; margin-left: 3px; opacity: .7; transition: transform .2s; }
            .nd-dropdown.open .nd-caret { transform: rotate(180deg); }
            .nd-dropdown-menu {
                display: none; position: absolute; top: calc(100% + 8px); left: 0;
                background: #fff; border-radius: 10px; box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 220px; z-index: 500; padding: 6px 0;
            }
            .nd-dropdown.open .nd-dropdown-menu { display: block; animation: dropFade .15s ease; }
            @keyframes dropFade { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
            .nd-dropdown-menu .dd-item {
                display: flex; align-items: center; gap: 10px; padding: 9px 16px;
                font-size: 13px; color: #333; text-decoration: none !important;
                transition: background .12s, color .12s; position: relative; cursor: pointer;
            }
            .nd-dropdown-menu .dd-item:hover { background: #f0f5ff; color: #007bff; }
            .nd-dropdown-menu .dd-item i.dd-icon { width: 16px; text-align: center; color: #888; font-size: 13px; }
            .nd-dropdown-menu .dd-item:hover i.dd-icon { color: #007bff; }
            .nd-dropdown-menu .dd-label {
                font-size: 10px; font-weight: 700; color: #aaa; text-transform: uppercase;
                letter-spacing: .8px; padding: 10px 16px 4px; display: block;
            }
            .nd-dropdown-menu .dd-divider { border-top: 1px solid #f0f0f0; margin: 4px 0; }
            .nd-dropdown-menu .dd-item.has-sub::after {
                content: '\f054'; font-family: 'Font Awesome 5 Free'; font-weight: 900; font-size: 10px; color: #ccc; margin-left: auto;
            }
            .nd-dropdown-menu .dd-submenu {
                position: absolute; left: 100%; top: 0; background: #fff; border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14); min-width: 180px; display: none; padding: 6px 0; z-index: 600;
            }
            .nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu { display: block; animation: dropFade .15s ease; }

            /* Desktop main */
            .desktop-main { 
                padding: 20px; box-sizing: border-box;
                max-width: 800px; margin: 0 auto;
            }

            /* Footer */
            .desktop-footer {
                width: 100%; background: #fff; padding: 32px 40px 0;
                border-top: 1px solid #e9ecef; margin-top: 40px;
            }
            .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; max-width: 1200px; margin: 0 auto 28px; }
            .footer-heading { font-size: 11px; font-weight: 700; color: #444; letter-spacing: 1px; margin-bottom: 12px; }
            .footer-links { list-style: none; padding: 0; margin: 0; }
            .footer-links li { font-size: 13px; color: #666; margin-bottom: 8px; }
            .footer-links a { font-size: 13px; color: #666 !important; text-decoration: none !important; transition: color .15s; }
            .footer-links a:hover { color: #007bff !important; }
            .footer-store-btn {
                display: inline-flex; align-items: center; gap: 10px; background: #111;
                color: #fff !important; border-radius: 8px; padding: 8px 14px;
                font-size: 13px; text-decoration: none !important; transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials { display: flex; gap: 14px; margin-top: 4px; }
            .footer-socials a { font-size: 20px; color: #444 !important; text-decoration: none !important; transition: color .15s; }
            .footer-socials a:hover { color: #007bff !important; }
            .footer-bottom {
                border-top: 1px solid #e9ecef; text-align: center; font-size: 12px; color: #aaa;
                padding: 16px 0 8px; margin: 0 -40px; padding-left: 40px; padding-right: 40px;
            }

            /* Chat float */
            .chat-float {
                position: fixed; bottom: 28px; right: 24px; z-index: 9999;
                display: flex; align-items: center; gap: 8px; background: #dc3545;
                color: #fff; border-radius: 50px; padding: 12px 20px;
                font-size: 14px; font-weight: 700; text-decoration: none !important;
                box-shadow: 0 4px 16px rgba(220,53,69,0.4); transition: opacity .2s, transform .2s;
            }
            .chat-float:hover { opacity: .9; transform: translateY(-2px); color: #fff; }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat { margin-left: 6px; font-size: 13px; opacity: .7; cursor: pointer; line-height: 1; }
            .chat-float .close-chat:hover { opacity: 1; }
        }
    </style>
</head>
<body>

    <!-- Top Navbar (mobile only) -->
    <div class="top-navbar d-lg-none">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Notifikasi</span>
        <a href="#" class="mark-read-btn" onclick="markAllAsRead(event)">
            <i class="fas fa-check-double"></i> Tandai Semua
        </a>
    </div>

    @include('marketplace.navbar')

    <!-- Konten Utama -->
    <main class="desktop-main">
        
        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="all">
                Semua <span class="badge badge-light" id="count-all">10</span>
            </button>
            <button class="filter-tab" data-filter="unread">
                Belum Dibaca <span class="badge badge-primary" id="count-unread">5</span>
            </button>
            <button class="filter-tab" data-filter="read">
                Sudah Dibaca <span class="badge badge-secondary" id="count-read">5</span>
            </button>
        </div>

        <!-- Notification List -->
        <div id="notification-list">
            <!-- Notifications will be loaded here -->
        </div>

        <div class="page-bottom-spacer"></div>
    </main>

    @include('marketplace.footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

let currentFilter = 'all';
let currentPage = 1;
const perPage = 30;

// ── Load Notifications dari DB (JSON pagination 30/halaman) ──
function loadNotifications(page = 1) {
    currentPage = page;
    $('#notification-list').html(`
        <div class="text-center py-5">
            <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
            <p class="mt-2 text-muted" style="font-size:13px;">Memuat notifikasi...</p>
        </div>
    `);
    $('#notif-pagination').remove();

    $.ajax({
        url: "{{ url('buyer_account/notifikasi/list') }}",
        type: 'GET',
        data: { filter: currentFilter, page: currentPage, per_page: perPage },
        success: function(res) {
            // Update counter tabs
            $('#count-all').text(res.counts.all);
            $('#count-unread').text(res.counts.unread);
            $('#count-read').text(res.counts.read);

            if (res.data.length === 0) {
                $('#notification-list').html(`
                    <div class="empty-notif">
                        <i class="fas fa-bell-slash"></i>
                        <h5>Tidak Ada Notifikasi</h5>
                        <p>Belum ada notifikasi ${currentFilter === 'unread' ? 'yang belum dibaca' : currentFilter === 'read' ? 'yang sudah dibaca' : ''}</p>
                    </div>
                `);
                return;
            }

            let html = '';
            res.data.forEach(function(notif) {
                html += `
                    <div class="notification-card ${notif.is_read ? '' : 'unread'}"
                         onclick="viewNotification(${notif.id}, '${notif.icon_type}', \`${notif.title}\`, \`${notif.description}\`, '${notif.created_at}', ${notif.is_read})">
                        <div class="notif-header">
                            <div class="notif-icon ${notif.icon_type}">
                                <i class="${notif.icon}"></i>
                            </div>
                            <div class="notif-content">
                                <h6 class="notif-title">${notif.title}</h6>
                                <p class="notif-description">${notif.description}</p>
                                <div class="notif-time">
                                    <i class="fas fa-clock"></i>
                                    ${formatDateTime(notif.created_at)}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            $('#notification-list').html(html);

            // Pagination JSON: 30/halaman
            if (res.pagination && res.pagination.last_page > 1) {
                let p = res.pagination;
                let pagHtml = `<div id="notif-pagination" class="d-flex justify-content-between align-items-center mt-3" style="background:#fff; border-radius:10px; padding:10px 14px; box-shadow:0 2px 6px rgba(0,0,0,0.05);">
                    <small class="text-muted">Hal ${p.current_page} dari ${p.last_page} • ${p.total} notifikasi</small>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" ${p.current_page<=1?'disabled':''} onclick="loadNotifications(${p.current_page-1})"><i class="fas fa-chevron-left"></i></button>
                        <button class="btn btn-outline-primary" ${p.current_page>=p.last_page?'disabled':''} onclick="loadNotifications(${p.current_page+1})"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>`;
                $('#notification-list').after(pagHtml);
            }
        },
        error: function() {
            $('#notification-list').html(`
                <div class="empty-notif">
                    <i class="fas fa-exclamation-circle text-danger" style="font-size:48px;"></i>
                    <h5 class="mt-3">Gagal Memuat</h5>
                    <p>Terjadi kesalahan, silakan refresh halaman.</p>
                </div>
            `);
        }
    });
}

// ── Format DateTime ──
function formatDateTime(timestamp) {
    const date = new Date(timestamp);
    const now  = new Date();
    const diff = Math.floor((now - date) / 1000);

    const day     = String(date.getDate()).padStart(2, '0');
    const month   = String(date.getMonth() + 1).padStart(2, '0');
    const year    = date.getFullYear();
    const hours   = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const formatted = `${day}/${month}/${year} ${hours}:${minutes}`;

    if (diff < 60)          return `Baru saja • ${formatted}`;
    if (diff < 3600)        return `${Math.floor(diff / 60)} menit lalu • ${formatted}`;
    if (diff < 86400)       return `${Math.floor(diff / 3600)} jam lalu • ${formatted}`;
    if (diff < 172800)      return `Kemarin • ${formatted}`;
    return `${Math.floor(diff / 86400)} hari lalu • ${formatted}`;
}

// ── View & Mark Read ──
function viewNotification(id, iconType, title, description, timestamp, isRead) {
    // Kalau belum dibaca, tandai dulu
    if (!isRead) {
        $.ajax({
            url: "{{ url('buyer_account/notifikasi/mark-read') }}/" + id,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        });
    }

    const iconMap = { success:'success', info:'info', warning:'warning', danger:'error', primary:'info' };

    Swal.fire({
        icon: iconMap[iconType] || 'info',
        title: title,
        html: `
            <p style="text-align:left; margin-bottom:12px;">${description}</p>
            <small style="color:#999; font-size:12px;">
                <i class="fas fa-clock"></i> ${formatDateTime(timestamp)}
            </small>
        `,
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#007bff'
    }).then(() => {
        loadNotifications(currentPage);
    });
}

// ── Mark All Read ──
function markAllAsRead(event) {
    event.preventDefault();

    Swal.fire({
        icon: 'question',
        title: 'Tandai Semua Dibaca?',
        text: 'Semua notifikasi akan ditandai sebagai sudah dibaca',
        showCancelButton: true,
        confirmButtonText: 'Ya, Tandai',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.ajax({
            url: "{{ url('buyer_account/notifikasi/mark-all-read') }}",
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function() {
                loadNotifications(1);
                Swal.fire({
                    icon: 'success', title: 'Berhasil!',
                    text: 'Semua notifikasi telah ditandai sebagai sudah dibaca.',
                    timer: 1500, showConfirmButton: false
                });
            }
        });
    });
}

// ── Filter Tabs ──
$('.filter-tab').on('click', function() {
    $('.filter-tab').removeClass('active');
    $(this).addClass('active');
    currentFilter = $(this).data('filter');
    loadNotifications(1);
});

// ── Dropdown Toggle ──
function toggleDropdown(id) {
    var el = document.getElementById(id);
    var isOpen = el.classList.contains('open');
    document.querySelectorAll('.nd-dropdown').forEach(function(d) { d.classList.remove('open'); });
    if (!isOpen) el.classList.add('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nd-dropdown')) {
        document.querySelectorAll('.nd-dropdown').forEach(function(d) { d.classList.remove('open'); });
    }
});

// ── Init ──
$(document).ready(function() {
    loadNotifications();
});

</script>
</body>
</html>
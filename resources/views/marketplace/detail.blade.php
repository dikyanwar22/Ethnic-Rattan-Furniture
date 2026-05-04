<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- utuk menambahkan icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style type="text/css">
        .pimg-wrapper {
    position: relative;
    max-width: 420px;
    margin: 16px auto 0;
    padding: 0 15px;
}
.pimg-frame {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    border: 1.5px solid #d0d8e8;
    background: #fff;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}
.product-image {
    width: 100%;
    aspect-ratio: 1/1;
    object-fit: cover;
    display: block;
    cursor: zoom-in;
    transition: transform 0.4s ease;
}
.pimg-frame:hover .product-image { transform: scale(1.03); }
.pimg-ribbon {
    position: absolute;
    top: 18px;
    left: -4px;
    background: #e53935;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px 6px 12px;
    border-radius: 0 4px 4px 0;
    z-index: 10;
    line-height: 1.2;
    box-shadow: 2px 2px 6px rgba(229,57,53,0.35);
}
.pimg-ribbon::after {
    content: '';
    position: absolute;
    left: 0; bottom: -5px;
    border-width: 5px 4px 0 0;
    border-style: solid;
    border-color: #b71c1c transparent transparent transparent;
}
        .product-info .row.mt-4 {
            margin-bottom: 50px;
        }
        .icon-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            font-size: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .top-navbar {
            background: #007bff;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .top-navbar .back-btn {
            color: white;
            font-size: 18px;
            text-decoration: none;
        }
        .top-navbar .title {
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        /* Default (HP & Tablet tetap seperti sekarang) */
        .product-image {
            max-width: 100%;
            height: auto;
        }

        /* KHUSUS LAPTOP / DESKTOP */
        @media (min-width: 992px) {
            .product-image {
                max-width: 500px; /* kamu bisa ubah: 400px / 450px / 600px */
                width: 100%;
                display: block;
                margin: 0 auto; /* biar tetap di tengah */
            }
        }

        .product-info {
            padding: 15px;
        }

        .product-title {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .product-price {
            font-size: 1.25rem;
            color: #007bff;
        }

        .product-description {
            margin-top: 15px;
        }

        .buy-now-btn, .add-to-cart-btn, .buy-btn {
            width: 100%;
        }

        .thumbnail {
            cursor: pointer;
            transition: transform 0.2s;
        }

        .thumbnail:hover {
            transform: scale(1.05);
        }

        .modal-img {
            max-width: 100%;
            height: auto;
        }

        .carousel-container {
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .carousel-images {
            display: flex;
            transition: transform 0.5s ease;
        }

        .carousel-images img {
            width: 100px; /* Adjust this width as needed */
            margin: 0 5px;
        }

        .carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            z-index: 1;
        }

        .carousel-arrow-left {
            left: 0;
        }

        .carousel-arrow-right {
            right: 0;
        }
    
        /* Bottom Navbar */
        .navbar-custom {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #007bff;
            padding: 0.2rem 0;
        }
        .nav-link-custom {
            color: white;
            text-align: center;
            padding: 0.5rem;
            text-decoration: none;
        }
        .nav-link-custom span {
            display: block;
            font-size: 10px;
        }
        .report-button {
            position: relative;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #32CD32;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 18px;
        }
        .report-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 70px;
            height: 70px;
            background-color: white;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -2;
        }
        .report-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 58px;
            height: 58px;
            background-color: #32CD32;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body style="padding-bottom: 70px;">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Detail Produk</span>
        <div class="icon-container">
            <a href="{{ url('marketplace/cart') }}">
                <div style="position: relative; color: white;">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span class="notification-badge">0</span>
                </div>
            </a>
        </div>
    </div>

    <div class="container">
        <!-- Product Image -->
        <div class="pimg-wrapper mt-4">
    <div class="pimg-frame">
        <div class="pimg-ribbon" id="badge-ribbon" style="display:none;">
            DISKON<br><span id="badge-discount-pct">0</span>%
        </div>
        <img class="product-image"
             data-bs-toggle="modal"
             data-bs-target="#imageModal">
    </div>
</div>

        <!-- Thumbnail Images with Carousel -->
        <div class="text-center mt-4">
            <!-- <h3>More Images</h3> -->
            <div class="carousel-container">
                <button class="carousel-arrow carousel-arrow-left" id="prevBtn">&#10094;</button>
                <div class="carousel-images">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal">
                </div>
                <button class="carousel-arrow carousel-arrow-right" id="nextBtn">&#10095;</button>
            </div>
        </div>

        <!-- Product Info -->
        <div class="product-info">
            <h1 class="product-title">Product Name</h1>
            
            <!-- Harga dengan coret -->
            <div class="mb-1">
                <span class="product-price-discount" style="font-size:1.25rem; color:#007bff; font-weight:bold;"></span>
                <span class="product-price-original" style="font-size:0.95rem; color:#aaa; text-decoration:line-through; margin-left:8px;"></span>
            </div>

            <!-- Rating bintang -->
            <div class="mb-2">
                <span style="color:#ffc107; font-size:1.1rem;">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </span>
                <span style="font-size:0.85rem; color:#888; margin-left:4px;">4.5 / 5</span>
            </div>
           
            <!-- Additional Details (Optional) -->
            <ul class="list-group list-group-flush mt-3">
                <li class="list-group-item"><strong>Qty:</strong></li>
                <li class="list-group-item"><strong>Category:</strong></li>            
            </ul>

            <!-- Collapsible Description -->
            <div class="mt-3">
                <div class="d-flex justify-content-between align-items-center"
                     data-bs-toggle="collapse" data-bs-target="#descCollapse"
                     style="cursor:pointer; background:#f8f9fa; padding:10px 12px; border-radius:8px; border:1px solid #dee2e6;">
                    <strong>Deskripsi Produk</strong>
                    <i class="fas fa-chevron-down" id="descIcon" style="transition: transform 0.3s;"></i>
                </div>
                <div class="collapse" id="descCollapse">
                    <div style="padding:12px; border:1px solid #dee2e6; border-top:none; border-radius:0 0 8px 8px; background:#fff;">
                        <p class="product-description"></p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="row mt-4">
                <div class="col-6">
                    <button class="btn btn-warning add-to-cart-btn">
                    <i class="bi bi-cart-plus"></i> Add to Cart</button>
                </div>
                <div class="col-6">
                    <button class="btn btn-success buy-btn">
                    <i class="bi bi-bag-check"></i> Buy</button>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Zoom</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" alt="Zoomed Image" class="modal-img" id="modalImage">
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navbar -->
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ══════════════════════════════════════════════
// CAROUSEL THUMBNAIL
// ══════════════════════════════════════════════
document.querySelectorAll('.thumbnail, .product-image').forEach(item => {
    item.addEventListener('click', function() {
        const imageUrl = this.getAttribute('data-bs-image');
        document.getElementById('modalImage').src = imageUrl;
    });
});

const carouselImages = document.querySelector('.carousel-images');
let currentIndex = 0;

document.getElementById('nextBtn').addEventListener('click', () => {
    const images = carouselImages.querySelectorAll('img');
    if (currentIndex < images.length - 1) {
        currentIndex++;
        const offset = -currentIndex * (images[0].offsetWidth + 10);
        carouselImages.style.transform = `translateX(${offset}px)`;
    }
});

document.getElementById('prevBtn').addEventListener('click', () => {
    const images = carouselImages.querySelectorAll('img');
    if (currentIndex > 0) {
        currentIndex--;
        const offset = -currentIndex * (images[0].offsetWidth + 10);
        carouselImages.style.transform = `translateX(${offset}px)`;
    }
});

// Rotate chevron icon on collapse toggle
const descCollapse = document.getElementById('descCollapse');
const descIcon     = document.getElementById('descIcon');
descCollapse.addEventListener('show.bs.collapse', () => {
    descIcon.style.transform = 'rotate(180deg)';
});
descCollapse.addEventListener('hide.bs.collapse', () => {
    descIcon.style.transform = 'rotate(0deg)';
});
</script>

<script>
var baseUrl = '{{ asset("") }}';

// ══════════════════════════════════════════════
// GUEST TOKEN
// ══════════════════════════════════════════════
function getGuestToken() {
    let token = localStorage.getItem('guest_token');
    if (!token) {
        token = 'guest_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('guest_token', token);
    }
    return token;
}

// ══════════════════════════════════════════════
// UPDATE BADGE CART DI NAVBAR
// ══════════════════════════════════════════════
function updateCartBadge() {
    $.ajax({
        url: "{{ url('endpoint/cart/count') }}",
        type: 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        success: function (res) {
            if (res.count > 0) {
                $('.notification-badge').text(res.count).show();
            } else {
                $('.notification-badge').text('0');
            }
        }
    });
}

$(document).ready(function () {

    function formatRupiah(angka) {
        if (!angka) return 0;
        return parseInt(angka).toLocaleString('id-ID');
    }

    const path = window.location.pathname.split('/');
    const id   = path[3];

    // ══════════════════════════════════════════════
    // LOAD DATA PRODUK
    // ══════════════════════════════════════════════
    $.ajax({
        url: "{{ url('endpoint/detail_product') }}",
        type: 'GET',
        data: { id: id },
        success: function (res) {

            let product = res.product;
            let images  = res.images || [];

            // Badge diskon
            if (product.price_discount && product.price_discount < product.price) {
                let pct = Math.round((1 - product.price_discount / product.price) * 100);
                $('#badge-discount-pct').text(pct);
                $('#badge-ribbon').show();
            }

            // Info produk
            $('.product-title').text(product.name);
            $('.product-price-discount').text('Rp ' + formatRupiah(product.price_discount || product.price));

            if (product.price_discount && product.price_discount < product.price) {
                $('.product-price-original').text('Rp ' + formatRupiah(product.price));
            } else {
                $('.product-price-original').text('');
            }

            $('.product-description').html(product.description);

            let Qty = product.is_preorder ? 'Pre Order' : product.stock;
            $('li:contains("Category")').html('<strong>Category:</strong> ' + (product.category_name || '-'));
            $('li:contains("Qty")').html('<strong>Qty:</strong> ' + Qty);

            // Gambar utama
            let primary = images.find(img => img.is_primary == 1);
            if (primary) {
                let src = baseUrl + primary.image_url;
                $('.product-image').attr('src', src).attr('data-bs-image', src);
            }

            // Thumbnail
            let thumbHtml = '';
            images.forEach(function (img) {
                let src = baseUrl + img.image_url;
                thumbHtml += `
                    <img src="${src}"
                         class="thumbnail"
                         data-bs-toggle="modal"
                         data-bs-target="#imageModal"
                         data-bs-image="${src}">
                `;
            });
            $('.carousel-images').html(thumbHtml);
        }
    });

    // Update badge saat halaman dibuka
    updateCartBadge();

    // ══════════════════════════════════════════════
    // KLIK THUMBNAIL — update modal image
    // ══════════════════════════════════════════════
    $(document).on('click', '.thumbnail, .product-image', function () {
        const imageUrl = $(this).data('bs-image');
        $('#modalImage').attr('src', imageUrl);
    });

    // ══════════════════════════════════════════════
    // TOMBOL ADD TO CART
    // ══════════════════════════════════════════════
    $('.add-to-cart-btn').on('click', function () {

        const productId = window.location.pathname.split('/')[3];
        const btn       = $(this);

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: "{{ url('endpoint/cart/add') }}",
            type: 'POST',
            headers: {
                'X-Guest-Token': getGuestToken(),
                'X-CSRF-TOKEN' : '{{ csrf_token() }}'
            },
            data: { product_id: productId, quantity: 1 },
            success: function (res) {
                if (res.success) {
                    $('.notification-badge').text(res.count);

                    Swal.fire({
                        icon             : 'success',
                        title            : 'Berhasil!',
                        text             : 'Produk ditambahkan ke keranjang',
                        showConfirmButton: false,
                        timer            : 1500,
                        timerProgressBar : true,
                        toast            : true,
                        position         : 'top-end',
                    });

                    btn.prop('disabled', false).html('<i class="bi bi-cart-plus"></i> Add to Cart');
                }
            },
            error: function () {
                btn.prop('disabled', false).html('<i class="bi bi-cart-plus"></i> Add to Cart');

                Swal.fire({
                    icon             : 'error',
                    title            : 'Gagal!',
                    text             : 'Gagal menambahkan ke keranjang, coba lagi.',
                    confirmButtonColor: '#007bff',
                });
            }
        });
    });

    // ══════════════════════════════════════════════
    // TOMBOL BUY — langsung ke checkout
    // ══════════════════════════════════════════════
    $('.buy-btn').on('click', function () {

        const productId = window.location.pathname.split('/')[3];
        const btn       = $(this);

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: "{{ url('endpoint/cart/add') }}",
            type: 'POST',
            headers: {
                'X-Guest-Token': getGuestToken(),
                'X-CSRF-TOKEN' : '{{ csrf_token() }}'
            },
            data: { product_id: productId, quantity: 1 },
            success: function (res) {
                if (res.success) {
                    Swal.fire({
                        icon             : 'success',
                        title            : 'Siap!',
                        text             : 'Mengarahkan ke halaman checkout...',
                        showConfirmButton : false,
                        timer            : 1200,
                        timerProgressBar : true,
                    }).then(function () {
                        window.location.href = "{{ url('marketplace/checkout') }}";
                    });
                }
            },
            error: function () {
                btn.prop('disabled', false).html('<i class="bi bi-bag-check"></i> Buy');

                Swal.fire({
                    icon             : 'error',
                    title            : 'Gagal!',
                    text             : 'Terjadi kesalahan, coba lagi.',
                    confirmButtonColor: '#007bff',
                });
            }
        });
    });

});
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style type="text/css">
        a {
            text-decoration: none !important;
            color: inherit;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .category-icon {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .product-card img {
            border-radius: 10px;
        }
        @media (min-width: 768px) {
            .product-card img {
                height: 200px;
                object-fit: cover;
            }
        }
        .banner img {
            width: 100%;
            border-radius: 10px;
        }

        .category-scroll {
            display: flex;
            overflow-x: auto;
            gap: 15px;
            padding-bottom: 10px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .category-scroll::-webkit-scrollbar {
            display: none;
        }

        .search-container {
            position: relative;
            flex-grow: 1;
            max-width: 85%;
        }
        .search-container input {
            padding-left: 40px;
            padding-right: 10px;
            width: 100%;
        }
        .search-container .fa-search {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }

        .icon-container {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }
        .product-rating {
            font-size: 11px;
            color: #f5a623;
            margin: 2px 0 0;
        }
        .product-rating span {
            color: #999;
            font-size: 10px;
        }
        .product-original-price {
            font-size: 11px;
            color: #aaa;
            text-decoration: line-through;
            margin: 0;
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

        /* Bottom Navbar dari Kode B */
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
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-light bg-primary text-white">
        <div class="container-fluid d-flex align-items-center justify-content-between px-3">
            <a class="navbar-brand text-white" href="#"><i class="fas fa-shopping-bag"></i> Marketplace</a>
            <div class="d-flex align-items-center flex-grow-1">
                <div class="search-container me-2 w-100">
                    <i class="fas fa-search"></i>
                    <input id="homeSearch" class="form-control" type="search" placeholder="Cari produk..." aria-label="Search" autocomplete="off">
                </div>
                <div class="icon-container">
                    <!-- <div style="position: relative;">
                        <i class="fas fa-bell fa-lg"></i>
                        <span class="notification-badge">15</span>
                    </div> -->
                    <div style="position: relative;">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="notification-badge">99</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Banner Promo -->
    <div class="container mt-3">
        <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://img.freepik.com/free-vector/bank-customer-getting-loan-online-man-wheeling-cart-with-cash-from-gadget-screen-woman-flat-vector-illustration_74855-10543.jpg" class="d-block w-100" alt="Promo 1">
                </div>
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-vector/bank-customer-getting-loan-online-man-wheeling-cart-with-cash-from-gadget-screen-woman-flat-vector-illustration_74855-10543.jpg" class="d-block w-100" alt="Promo 2">
                </div>
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-vector/bank-customer-getting-loan-online-man-wheeling-cart-with-cash-from-gadget-screen-woman-flat-vector-illustration_74855-10543.jpg" class="d-block w-100" alt="Promo 3">
                </div>
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-vector/bank-customer-getting-loan-online-man-wheeling-cart-with-cash-from-gadget-screen-woman-flat-vector-illustration_74855-10543.jpg" class="d-block w-100" alt="Promo 4">
                </div>
                <div class="carousel-item">
                    <img src="https://img.freepik.com/free-vector/bank-customer-getting-loan-online-man-wheeling-cart-with-cash-from-gadget-screen-woman-flat-vector-illustration_74855-10543.jpg" class="d-block w-100" alt="Promo 5">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <!-- Categories -->
    <div class="container mt-3">
        <h5>Kategori</h5>
        <div class="category-scroll">
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-tshirt fa-2x"></i></div>
                <small>Pakaian</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-laptop fa-2x"></i></div>
                <small>Elektronik</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-home fa-2x"></i></div>
                <small>Rumah</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-car fa-2x"></i></div>
                <small>Otomotif</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-utensils fa-2x"></i></div>
                <small>Makanan</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
            <div class="text-center">
                <div class="category-icon"><i class="fas fa-gamepad fa-2x"></i></div>
                <small>Game</small>
            </div>
        </div>
    </div>

    <!-- Produk Populer -->
    <div class="container mt-3">
        <h5>Produk Populer</h5>
        <div class="row" id="popular-products"></div>
    </div>

    <!-- Flash Sale -->
    <div class="container mt-3 mb-5 pb-5">
        <h5>Flash Sale <i class="fas fa-bolt text-warning"></i></h5>
        <div class="row" id="flash-sale-products"></div>
    </div>

    <!-- Bottom Navbar dari Kode B -->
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    $.ajax({
        url: "{{ url('endpoint') }}",
        type: 'GET',
        success: function(res){

            // =========================
            // ⭐ POPULER
            // =========================
            let popularHtml = '';

            res.popular.forEach(function(item){

                popularHtml += `
                <div class="col-6">
                    <a href="{{ url('marketplace/detail') }}/${item.id}/${item.slug}">
                    <div class="card product-card">
                        <img src="${item.cover}" class="card-img-top">
                        <div class="card-body">
                            <p class="card-text mb-0">${item.name}</p>
                            <p class="product-original-price">Rp ${formatRupiah(item.price)}</p>
                            <p class="text-primary fw-bold mb-0">Rp ${formatRupiah(item.price_discount)}</p>
                            <div class="product-rating">★★★★★ <span>(0)</span></div>
                        </div>
                    </div>
                    </a>
                </div>
                `;
            });

            $('#popular-products').html(popularHtml);


            // =========================
            // 🔥 FLASH SALE
            // =========================
            let flashHtml = '';

            res.flash_sale.forEach(function(item){

                flashHtml += `
                <div class="col-6">
                    <a href="{{ url('marketplace/detail') }}/${item.id}/${item.slug}">
                    <div class="card product-card">
                        <img src="${item.cover}" class="card-img-top">
                        <div class="card-body">
                            <p class="card-text mb-0">${item.name}</p>
                            <p class="product-original-price">Rp ${formatRupiah(item.price)}</p>
                            <p class="text-danger fw-bold mb-0">Rp ${formatRupiah(item.price_discount)}</p>
                            <div class="product-rating">★★★★★ <span>(0)</span></div>
                        </div>
                    </div>
                    </a>
                </div>
                `;
            });

            $('#flash-sale-products').html(flashHtml);

        }
    });

    function formatRupiah(angka){
        if(!angka) return 0;
        return parseInt(angka).toLocaleString('id-ID');
    }

});

$('#homeSearch').on('keypress', function(e) {
    if (e.which === 13) {
        const keyword = $(this).val().trim();
        if (keyword !== '') {
            window.location.href = "{{ url('marketplace/search') }}?q=" + encodeURIComponent(keyword);
        }
    }
});
</script>
</body>
</html>

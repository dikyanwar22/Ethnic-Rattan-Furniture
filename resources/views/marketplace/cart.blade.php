<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>List Cart Screen</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
  .cart-item {
    border-bottom: 1px solid #ddd;
    padding: 10px 0;
  }
  .cart-item img {
    max-width: 80px;
    max-height: 80px;
    object-fit: cover;
  }
  .cart-item .item-info {
    flex: 1;
    margin-left: 10px;
  }
  .cart-item .item-info h5 {
    margin: 0;
    font-size: 16px;
  }
  .cart-item .item-info p {
    margin: 0;
    font-size: 14px;
    color: #555;
  }
  .quantity-input {
    width: 60px;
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
    </style>
</head>
<body style="padding-bottom: 70px;">
<div class="top-navbar">
    <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
    <span class="title">Keranjang Saya</span>
</div>

  <div class="container mt-4">
    <div class="list-group">

      <div class="cart-item">
        <p class="mb-1">Title Product</p>
        <div class="d-flex align-items-center">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0Peq4260pZrsbtCAqtuAI3sk3LJZtAQQDiw&s">
          <div class="item-info">
            <h5>Category Product</h5>
            <p>$10.00</p>
            <select name="size">
              <option value="">XL</option>
              <option value="">L</option>
              <option value="">M</option>
              <option value="">S</option>
            </select>
          </div>
          <input type="number" class="form-control quantity-input" value="1" min="1">
          <button class="btn btn-primary btn-sm ml-2">
            <i class="fas fa-save"></i>
          </button>
          <button class="btn btn-danger btn-sm ml-2">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      </div>

      <div class="cart-item">
        <p class="mb-1">Title Product</p>
        <div class="d-flex align-items-center">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0Peq4260pZrsbtCAqtuAI3sk3LJZtAQQDiw&s">
          <div class="item-info">
            <h5>Category Product</h5>
            <p>$15.00</p>
            <select name="size">
              <option value="">XL</option>
              <option value="">L</option>
              <option value="">M</option>
              <option value="">S</option>
            </select>
          </div>
          <input type="number" class="form-control quantity-input" value="1" min="1">
          <button class="btn btn-primary btn-sm ml-2">
            <i class="fas fa-save"></i>
          </button>
          <button class="btn btn-danger btn-sm ml-2">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      </div>

    </div>

    <div class="d-flex justify-content-center mt-4">
      <button class="btn btn-danger mr-2">
        <i class="fas fa-times"></i> Cancel
      </button>
      <button class="btn btn-success">
        <i class="fas fa-shopping-cart"></i> Checkout
      </button>
    </div>

  </div>

  <!-- Bootstrap JS and dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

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
</body>
</html>

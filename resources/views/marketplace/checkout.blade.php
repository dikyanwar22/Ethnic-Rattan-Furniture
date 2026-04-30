<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout Screen</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    .checkout-header {
      text-align: center;
      margin-bottom: 20px;
    }
    .checkout-card {
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
    }
    .total-price {
      font-size: 1.5em;
      font-weight: bold;
    }
    .payment-method {
      margin-top: 15px;
    }
    .complete-purchase-btn {
      margin-top: 20px; /* Adds space between button and previous content */
      margin-bottom: 20px; /* Adds space between button and bottom of viewport */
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
    <span class="title">Checkout</span>
</div>

  <div class="container">
    <div class="checkout-header">
    </div>

    <div class="card checkout-card">
      <div class="card-body">
        <h5 class="card-title">Order Summary</h5>
        <div class="d-flex justify-content-between">
          <span>Item 1</span>
          <span>$10.00</span>
        </div>
        <div class="d-flex justify-content-between">
          <span>Item 2</span>
          <span>$15.00</span>
        </div>
        <hr>
        <div class="d-flex justify-content-between">
          <span class="total-price">Total</span>
          <span class="total-price">$25.00</span>
        </div>
      </div>
    </div>

    <button type="button" class="btn btn-primary btn-block complete-purchase-btn">Complete Purchase</button>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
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

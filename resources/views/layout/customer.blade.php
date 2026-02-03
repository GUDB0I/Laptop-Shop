<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laptop Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --taskbar-color: #000000; /* Màu đen cho header */
      --button-color: #2171B5;
      --logout-color: #DC2525;
      --text-color: #000000;
      --white: #FFFFFF;
    }

    body {
      background-color: var(--white);
      color: var(--text-color);
    }

    .navbar {
      background-color: var(--taskbar-color);
    }

    .navbar-brand {
      color: var(--white);
      font-family: "Lobster", cursive;
      font-size: 1.5rem;
      text-decoration: none;
    }

    /* Bỏ hover cho Laptop Shop */
    .navbar-brand:hover {
      color: var(--white);
    }

    .btn-logout {
      background-color: var(--logout-color);
      color: var(--white);
      border: none;
    }

    .btn-logout:hover {
      background-color: #b51f1f;
      color: var(--white);
    }
    .menu-bar {
    background-color: #222; /* đen nhẹ hơn header để tách lớp */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
  }

  .menu-link {
    color: #fff;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s ease, border-bottom 0.2s ease;
    padding-bottom: 2px;
  }

  .menu-link:hover {
    color: #1D8BCD;
    border-bottom: 2px solid #1D8BCD;
  }

  .menu-link.active {
    color: #1D8BCD;
    border-bottom: 2px solid #1D8BCD;
  }
  </style>
</head>

<body>

  <!-- Thanh taskbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <a class="navbar-brand" href="{{ route('homecustomer') }}">Laptop Shop</a>
      <div class="d-flex align-items-center gap-3">
        <a href="{{ route('customer.profile')}}" class="text-decoration-none fw-bold"><span class="text-white">{{ auth()->guard('customer')->user()->name ?? 'Chưa đăng nhập' }}</span></a>
        <form action="{{ route('customer.logout') }}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="btn btn-logout px-3 py-1">Logout</button>
        </form>
      </div>
    </div>
  </nav>
<!-- MENU NGAY DƯỚI HEADER -->
<nav class="menu-bar">
  <div class="container d-flex justify-content-center flex-wrap gap-4 py-2">
    <a href="{{ route('homecustomer') }}" class="menu-link">🏠 Trang chủ</a>
    <a href="{{ route('contact') }}" class="menu-link ">📞 Liên hệ</a>
    <a href="{{ route('customer.orders') }}" class="menu-link ">🛒 Đơn hàng</a>
  </div>
</nav>
  <!-- Nội dung chính -->
  <div class="container py-4">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
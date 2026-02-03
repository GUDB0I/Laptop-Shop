<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laptop Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --taskbar-color: #1D8BCD;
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
    }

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
  </style>
</head>

<body>

  <!-- Thanh taskbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <a class="navbar-brand" href="{{ route('home')}}">Laptop Shop</a>
      <div class="d-flex align-items-center gap-3">
        <span class="text-white">{{ auth()->user()->name ?? 'Chưa đăng nhập' }}</span>
        <form action="{{ route('logout')}}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="btn btn-logout px-3 py-1">Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- Nội dung chính -->
  <div class="container py-4">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
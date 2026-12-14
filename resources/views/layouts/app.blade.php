
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Velora Restaurant</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff8f3;
            color: #59413f;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #fff;
            box-shadow: 0 2px 10px #00000010;
        }

        .brand {
            color: #bd7882;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .nav-link {
            color: #59413f;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: #bd7882;
        }

        .footer {
            background: #654b4b;
            color: white;
        }

        .btn-velora {
            background: #bd7882;
            color: white;
            border-radius: 25px;
            padding: 10px 25px;
        }

        .btn-velora:hover {
            background: #a45f6a;
            color: white;
        }
    </style>

    @yield('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container py-2">

        <a class="navbar-brand brand" href="{{ route('home') }}">
            VELORA
            <small style="display:block;font-size:10px;letter-spacing:5px">
                RESTAURANT
            </small>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('menu') }}">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Admin</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<footer class="footer py-4 mt-5">
    <div class="container text-center">
        <h3 class="fw-bold">VELORA RESTAURANT</h3>
        <p class="small">A Taste of Elegance</p>
        <hr>
        <p class="small mb-2">
            © 2026 Velora Restaurant. All Rights Reserved.
        </p>
        <a href="{{ route('login') }}" class="text-white small">
            Login Admin
        </a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

</body>
</html>

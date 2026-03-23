<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- Bootstrap JS (Include before closing </body>) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Elegant Pink-inspired Fragrance Theme */
        :root {
            --primary-dark: #B8005C;    /* Dark pink background */
            --primary-medium: #FF69B4;  /* Medium pink */
            --primary-light: #FFF0F6;   /* Very light pink */
            --accent-dark: #7A003C;     /* Deep magenta */
            --accent-light: #FFB6D5;    /* Light pink */
            --text-light: #FFFFFF;      /* White text */
            --text-dark: #B8005C;       /* Dark pink text */
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--primary-light);
            color: var(--text-dark);
        }
        
        .navbar-light {
            background: linear-gradient(to right, var(--primary-dark), var(--accent-dark));
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(255, 182, 213, 0.2);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            color: var(--text-light);
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: 0.5px;
        }
        
        .navbar-brand i {
            color: var(--accent-light);
            margin-right: 0.5rem;
        }

        .container {
            max-width: 95%;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .navbar-nav .nav-item {
            margin-right: 1rem;
        }
        
        .navbar-nav .nav-link {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.5rem 0.8rem;
            transition: all 0.2s ease-in-out;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--primary-medium);
        }
        
        .navbar-toggler {
            border-color: var(--accent-light);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.7%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .d-flex.me-3 {
            margin-right: 1rem !important;
        }

        .form-control.me-2 {
            border: 1px solid var(--primary-medium);
            border-radius: 20px;
            font-size: 0.9rem;
            background-color: #FFF0F6;
        }
        
        .form-control.me-2:focus {
            box-shadow: 0 0 0 0.15rem rgba(255, 105, 180, 0.25);
            border-color: var(--primary-medium);
        }

        .btn-sm {
            padding: 0.35rem 0.8rem;
            font-size: 0.8rem;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .dropdown-toggle {
            padding: 0.3rem 0.5rem;
        }

        .btn-outline-light {
            color: var(--text-light);
            border-color: var(--primary-medium);
            background-color: transparent;
        }

        .btn-outline-light:hover {
            background-color: var(--primary-medium);
            color: var(--text-light);
            border-color: var(--primary-medium);
        }

        .btn-outline-success {
            color: var(--primary-dark);
            border-color: var(--primary-medium);
            border-radius: 20px;
            background-color: transparent;
        }

        .btn-outline-success:hover {
            background-color: var(--primary-medium);
            color: var(--text-light);
            border-color: var(--primary-medium);
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.08);
            border-radius: 10px;
            background-color: var(--primary-dark);
        }
        
        .dropdown-item {
            color: var(--text-light);
            font-size: 0.9rem;
            padding: 0.6rem 1rem;
        }
        
        .dropdown-item:hover {
            background-color: var(--accent-dark);
            color: var(--accent-light);
        }
        
        .badge {
            background-color: var(--primary-medium) !important;
            color: var(--text-light) !important;
        }
        
        .rounded-circle {
            border: 2px solid var(--primary-medium);
        }
        
        main {
            background-color: var(--primary-light);
        }
        
        /* Hero section for homepage */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-medium), var(--primary-dark));
            color: var(--text-light);
            padding: 5rem 0;
            border-radius: 0 0 50px 50px;
            margin-bottom: 2rem;
        }
        
        .hero-section h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
        }
        
        .hero-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
        }
        
        /* Product cards */
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.08);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-title {
            font-family: 'Playfair Display', serif;
            color: var(--primary-dark);
        }
        
        /* Footer */
        footer {
            background: linear-gradient(to right, var(--primary-dark), var(--accent-dark));
            color: var(--text-light);
            padding: 3rem 0 2rem;
            margin-top: 3rem;
        }
        
        footer h5 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1.5rem;
        }
        
        footer a {
            color: var(--primary-medium);
            text-decoration: none;
        }
        
        footer a:hover {
            color: var(--text-light);
        }
        
        /* Collection banner */
        .collection-banner {
            background-color: var(--accent-dark);
            color: var(--text-light);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .collection-banner h2 {
            font-family: 'Playfair Display', serif;
        }
        
        /* Custom button styling */
        .btn-teal {
            background-color: var(--primary-medium);
            color: var(--text-light);
            border: none;
            border-radius: 20px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .btn-teal:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="bi bi-droplet-fill"></i> Zephoria Fragrance
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('getCart') }}">
                                Cart
                                <span class="badge bg-warning text-dark">
                                    {{ session()->has('cart') ? count(session()->get('cart')->items) : 0 }}
                                </span>
                            </a>
                        </li>
                        @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.my') }}">My Orders</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reviews.index') }}">My Reviews</a>
                        </li>
                        @endauth
                    </ul>
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Search Form -->
                        <form class="d-flex me-3" action="{{ route('search') }}" method="GET">
                            <input class="form-control me-2" type="search" name="term" placeholder="Search fragrances..." aria-label="Search">
                            <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i></button>
                        </form>

                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light btn-sm mx-2" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light btn-sm" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                        @endif
                        @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ Auth::user()->profile_image ? asset('storage/' . Auth::user()->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=random' }}"
                                     alt="Profile Image" class="rounded-circle" width="40" height="40">
                                <span class="ms-2">{{ Auth::user()->name }}</span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person-circle"></i> Profile
                                </a>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            <!-- Hero Banner for Extra O Collection -->
            @yield('content')
            @yield('body')
        </main>
        
        <!-- Footer -->
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <h5>Zephoria Fragrance</h5>
                        <p>Discover the art of fragrance with our exquisite collections crafted with passion and precision.</p>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h5>Shop</h5>
                        <ul class="list-unstyled">
                            <li><a href="#">New Arrivals</a></li>
                            <li><a href="#">Bestsellers</a></li>
                            <li><a href="#">Collections</a></li>
                            <li><a href="#">Gift Sets</a></li>
                        </ul>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h5>Help</h5>
                        <ul class="list-unstyled">
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Shipping</a></li>
                            <li><a href="#">Returns</a></li>
                            <li><a href="#">Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 mb-4">
                        <h5>Stay Connected</h5>
                        <p>Subscribe to receive updates, access to exclusive deals, and more.</p>
                        <form>
                            <div class="input-group mb-3">
                                <input type="email" class="form-control" placeholder="Your email" aria-label="Email" aria-describedby="subscribe-btn">
                                <button class="btn btn-teal" type="button" id="subscribe-btn">Subscribe</button>
                            </div>
                        </form>
                        <div class="mt-3">
                            <a href="#" class="me-3"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="me-3"><i class="bi bi-twitter"></i></a>
                            <a href="#"><i class="bi bi-pinterest"></i></a>
                        </div>
                    </div>
                </div>
                <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <p class="mb-0">&copy; 2026 Zephoria Fragrance. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#" class="me-3">Privacy Policy</a>
                        <a href="#" class="me-3">Terms of Service</a>
                        <a href="#">Sitemap</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
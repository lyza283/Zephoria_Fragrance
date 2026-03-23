<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Zephoria') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Playfair+Display:400,700|Montserrat:300,400,500,600" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- Bootstrap JS (Include before closing </body>) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --white: #fff;
            --light-bg: #FFF0F6;
            --pink-medium: #FF69B4;
            --pink-dark: #B8005C;
            --pink-accent: #FFB6D5;
            --dark-accent: #B8005C;
            --gold: #D0B78B;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-accent);
        }

        .navbar-light {
            background: linear-gradient(90deg, var(--pink-dark), var(--pink-medium));
            padding: 0.7rem 0;
            border-bottom: 1px solid var(--pink-accent);
        }

        .navbar-brand {
            color: var(--white) !important;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        .container {
            max-width: 95%;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .navbar-nav .nav-item {
            margin-right: 0.8rem;
        }

        .nav-link {
            color: var(--white) !important;
            font-weight: 400;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--pink-medium) !important;
        }

        .d-flex.me-3 {
            margin-right: 1rem !important;
        }

        .form-control.me-2 {
            margin-right: 0.5rem !important;
            border-radius: 0;
            border: 1px solid var(--teal-medium);
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--white);
        }

        .form-control.me-2::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .btn {
            border-radius: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-outline-light {
            color: var(--white);
            border-color: var(--teal-medium);
            padding: 0.5rem 1rem;
        }

        .btn-outline-light:hover {
            background-color: var(--teal-medium);
            color: var(--white);
            border-color: var(--teal-medium);
        }

        .btn-outline-success {
            color: var(--white);
            border-color: var(--teal-medium);
            padding: 0.5rem 1rem;
        }

        .btn-outline-success:hover {
            background-color: var(--teal-medium);
            color: var(--white);
            border-color: var(--teal-medium);
        }

        .dropdown-menu {
            background-color: var(--navy);
            border: 1px solid var(--teal-medium);
            border-radius: 0;
            padding: 0.5rem 0;
        }

        .dropdown-item {
            color: var(--white);
            font-size: 0.85rem;
            padding: 0.5rem 1.5rem;
            letter-spacing: 0.5px;
        }

        .dropdown-item:hover {
            background-color: rgba(92, 124, 137, 0.2);
            color: var(--teal-medium);
        }

        .dropdown-divider {
            border-top: 1px solid rgba(92, 124, 137, 0.3);
            margin: 0.3rem 0;
        }

        .badge {
            background-color: var(--teal-medium) !important;
            color: var(--white) !important;
            font-weight: 600;
        }

        .navbar-toggler {
            border-color: var(--teal-medium);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(92, 124, 137, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        main {
            background-color: var(--light-bg);
        }

        /* Hero section styling */
        .hero {
            background-color: var(--teal-dark);
            color: var(--white);
            padding: 6rem 0;
            position: relative;
            text-align: center;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .hero-btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: transparent;
            color: var(--white);
            border: 1px solid var(--white);
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            text-decoration: none;
        }

        .hero-btn:hover {
            background-color: var(--white);
            color: var(--teal-dark);
        }

        /* Collection section */
        .collection {
            padding: 4rem 0;
        }

        .collection-heading {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            margin-bottom: 2rem;
            text-align: center;
        }

        /* Profile image styling */
        .rounded-circle {
            border: 2px solid var(--teal-medium);
        }

        /* Footer styling */
        footer {
            background-color: var(--navy);
            color: var(--white);
            padding: 3rem 0;
        }

        .footer-heading {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1.5rem;
            color: var(--teal-medium);
        }

        .footer-link {
            color: var(--white);
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: var(--teal-medium);
        }

        .social-icon {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: var(--white);
            transition: color 0.3s ease;
        }

        .social-icon:hover {
            color: var(--teal-medium);
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="bi bi-droplet"></i> ZEPHORIA
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">COLLECTIONS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('getCart') }}">
                                 CART
                                <span class="badge">
                                    {{ session()->has('cart') ? count(session()->get('cart')->items) : 0 }}
                                </span>
                            </a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light mx-2" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light" href="{{ route('register') }}">{{ __('Register') }}</a>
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
                                    <i class="bi bi-person"></i> Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="bi bi-heart"></i> Favorites
                                </a>
                                @if (Auth::user()->role === 'Admin')
                                <a class="dropdown-item" href="{{ route('admin.orders') }}">
                                    <i class="bi bi-card-list"></i> Orders
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.users') }}">
                                    <i class="bi bi-people"></i> Users
                                </a>
                                <hr class="dropdown-divider">
                                @endif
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

        <!-- Hero Section for home page -->
        @if(request()->is('/'))
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>The Extra O collection is now available!</h1>
                    <a href="#" class="hero-btn">Discover the collection</a>
                </div>
            </div>
        </section>
        @endif

        <main class="py-4">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <h5 class="footer-heading">ZEPHORIA</h5>
                        <p>Exquisite fragrances crafted with passion and precision. Discover your signature scent.</p>
                        <div class="mt-3">
                            <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-icon"><i class="bi bi-twitter"></i></a>
                        </div>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h5 class="footer-heading">Shop</h5>
                        <a href="#" class="footer-link">Collections</a>
                        <a href="#" class="footer-link">Fragrances</a>
                        <a href="#" class="footer-link">Gift Sets</a>
                        <a href="#" class="footer-link">New Arrivals</a>
                    </div>
                    <div class="col-md-2 mb-4">
                        <h5 class="footer-heading">Company</h5>
                        <a href="#" class="footer-link">About Us</a>
                        <a href="#" class="footer-link">Our Story</a>
                        <a href="#" class="footer-link">Contact</a>
                        <a href="#" class="footer-link">Careers</a>
                    </div>
                    <div class="col-md-4 mb-4">
                        <h5 class="footer-heading">Newsletter</h5>
                        <p>Subscribe to receive updates on new collections and exclusive offers.</p>
                        <form class="mt-3">
                            <div class="input-group mb-3">
                                <input type="email" class="form-control" placeholder="Your email" aria-label="Your email">
                                <button class="btn btn-outline-light" type="button">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <p class="mb-0">&copy; 2026 Zephoria. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --primary-color: #B8005C; /* Dark pink */
            --secondary-color: #FF69B4; /* Medium pink */
            --accent-color: #fff; /* White text for contrast */
            --background-color: #FFF0F6; /* Light pink background */
            --light-accent: #FFB6D5; /* Light pink for highlights */
            --dark-accent: #B8005C; /* Dark pink for text */
            --neutral-color: #FFD1EC; /* Very light pink for cards */
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--background-color);
            color: var(--primary-color);
            padding-top: 120px; /* Adjusted for double navbar height */
        }

        /* Top Navbar Styling */
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            color: var(--accent-color);
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
            position: relative;
            left: 0;
            right: 0;
            text-align: center;
        }

        .navbar-dark {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border-bottom: 1px solid var(--light-accent);
            box-shadow: 0 2px 10px rgba(184, 0, 92, 0.08);
        }

        .navbar-dark .navbar-brand {
            color: var(--accent-color);
        }

        .navbar-dark .navbar-brand i {
            color: var(--light-accent);
            margin-right: 0.5rem;
        }

        .navbar-dark .navbar-brand:hover {
            color: var(--secondary-color);
        }

        .navbar-dark .nav-link {
            color: var(--accent-color);
            font-weight: 500;
        }

        .navbar-dark .nav-link:hover {
            color: var(--secondary-color);
        }

        /* Top Menu Styling */
        .top-nav {
            background-color: var(--secondary-color);
            position: fixed;
            top: 56px; /* Height of top navbar */
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .top-nav .nav-item .nav-link {
            color: var(--accent-color);
            padding: 12px 20px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            border-bottom: 3px solid transparent;
        }

        .top-nav .nav-item .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            border-bottom-color: var(--accent-color);
            color: var(--light-accent);
        }

        .top-nav .nav-item .nav-link i {
            color: var(--light-accent);
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Avatar Styling */
        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--light-accent);
            color: var(--primary-color);
            font-weight: 600;
            text-align: center;
            border-radius: 50%;
            line-height: 40px;
            border: 2px solid var(--accent-color);
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border: none;
            background-color: var(--neutral-color);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        
        .dropdown-item {
            color: var(--primary-color);
            font-size: 0.9rem;
            padding: 0.6rem 1rem;
        }
        
        .dropdown-item:hover {
            background-color: var(--light-accent);
            color: var(--primary-color);
        }
        
        .dropdown-item i {
            color: var(--secondary-color);
            margin-right: 8px;
            width: 18px;
            text-align: center;
        }

        /* Main Content Area */
        main {
            padding: 30px;
            min-height: calc(100vh - 120px);
            background-color: var(--background-color);
        }
        
        /* Card Styling for Admin */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            background-color: var(--neutral-color);
            overflow: hidden;
        }
        
        .card-header {
            background-color: var(--light-accent);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-family: 'Playfair Display', serif;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        /* Button Styling */
        .btn-primary {
            background-color: #FF69B4;
            border-color: #FF69B4;
            color: #fff;
        }
        
        .btn-primary:hover, .btn-primary:focus {
            background-color: #B8005C;
            border-color: #B8005C;
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: var(--accent-color);
        }
        
        /* Table Styling */
        .table {
            color: var(--primary-color);
        }
        
        .table thead {
            background-color: var(--light-accent);
        }
        
        .table thead th {
            border-bottom: 2px solid var(--secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }
        
        .rounded-circle {
            border: 2px solid var(--light-accent);
        }

        /* Dark Mode Elements - using dark gray instead of black */
        .text-dark {
            color: var(--dark-accent) !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            body {
                padding-top: 56px;
            }

            .top-nav {
                position: static;
                margin-bottom: 20px;
            }

            .navbar-collapse {
                background-color: var(--secondary-color);
            }

            main {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Top Brand Navbar -->
    <nav class="navbar navbar-dark fixed-top px-3">
        <div class="container-fluid position-relative">
            <div class="position-absolute start-0 d-flex align-items-center" style="height: 100%;">
                <div class="dropdown">
                    <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ Auth::user()->profile_image ? asset('storage/' . Auth::user()->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=random' }}"
                             alt="Profile Image" class="rounded-circle" width="40" height="40">
                        <span class="ms-2">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-circle"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="d-flex justify-content-center w-100">
                <a class="navbar-brand mx-auto" href="#">
                    Zephoria Fragrance Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Top Menu Navbar -->
    <nav class="navbar navbar-expand-lg top-nav">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" 
                    aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard.index') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.orders') }}">
                            <i class="bi bi-bag-check"></i> Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users') }}">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.categories') }}">
                            <i class="bi bi-tags"></i> Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.items') }}">
                            <i class="fa-solid fa-spray-can-sparkles"></i> Fragrances
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.reviews') }}">
                            <i class="bi bi-star"></i> Reviews
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
        @yield('body')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>
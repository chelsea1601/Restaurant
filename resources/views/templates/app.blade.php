<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Restaurant</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- Custom Styling --}}
    <style>
        :root {
            --primary-red: #dc3545; /* Merah kuat */
            --secondary-dark: #343a40; /* Abu-abu gelap/Hitam */
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa; /* Latar belakang terang */
        }
        /* Navbar Styling */
        .navbar {
            height: 80px; /* Tinggi navbar yang lebih ramping */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Shadow ringan */
            transition: all 0.3s;
        }
        .navbar-brand img {
            height: 45px !important;
            width: auto;
        }
        .nav-link {
            font-weight: 500;
            color: var(--secondary-dark) !important;
            transition: color 0.2s;
            margin: 0 10px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        .nav-link:hover {
            color: var(--primary-red) !important;
        }

        /* Dropdown Admin */
        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .dropdown-item:hover {
            background-color: #ffeaea; /* Merah sangat terang untuk hover */
            color: var(--primary-red);
        }

        /* Button Styling */
        .btn-danger, .btn-outline-danger {
            font-weight: 600;
            text-transform: uppercase;
            border-radius: 50px; /* Rounded pill */
            padding: 8px 20px;
            transition: all 0.3s;
        }
        .btn-danger {
            background-color: var(--primary-red) !important;
            border-color: var(--primary-red) !important;
        }
        .btn-outline-danger {
            color: var(--primary-red) !important;
            border-color: var(--primary-red) !important;
        }
        .btn-outline-danger:hover {
            background-color: var(--primary-red) !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container">
            <a class="navbar-brand me-2" href="{{ route('home') ?? '#' }}">
                {{-- Menggunakan logo yang lebih besar --}}
                <img
                    src="https://files.kfcku.com/uploads/media/logo-red.png"
                    alt="Restaurant Logo"
                    loading="lazy"
                    style="height: 45px; width: auto;"
                />
            </a>

            <button
                data-mdb-collapse-init
                class="navbar-toggler"
                type="button"
                data-mdb-target="#navbarButtonsExample"
                aria-controls="navbarButtonsExample"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarButtonsExample">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    {{-- Navigasi Admin --}}
                    @if (Auth::check() && Auth::user()->role =='admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard')}}">
                                <i class="fas fa-tachometer-alt me-1"></i> DASHBOARD
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a
                                data-mdb-dropdown-init
                                class="nav-link dropdown-toggle"
                                href="#"
                                id="navbarDropdownMenuLink"
                                role="button"
                                aria-expanded="false"
                            >
                                <i class="fas fa-database me-1"></i> DATA MASTER
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.stores.index') }}">Data Store</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.menus.index') }}">Data Menu</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.orders.index') }}">Data Order</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.promos.index') }}">Data Promo</a>
                                </li>
                            </ul>
                        </li>
                    {{-- Navigasi User --}}
                    @elseif(Auth::check() && Auth::user()->role =='user')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home')}}">BERANDA</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home.menus.all') }}">MENU</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('stores.list') }}">Store</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('carts.index') }}">Keranjang Anda</a>
                        </li>
                    @endif
                </ul>
                <div class="d-flex align-items-center">
                    @if (Auth::check())
                        <a href="{{ route('logout')}}" class="btn btn-danger rounded-pill">
                            <i class="fas fa-sign-out-alt me-1"></i> LOGOUT
                        </a>
                    @else
                        <a href="{{ route('login')}}">
                            <button data-mdb-ripple-init type="button" class="btn btn-outline-danger me-2">
                                LOGIN
                            </button>
                        </a>
                        <a href="{{ route('signup')}}">
                            <button data-mdb-ripple-init type="button" class="btn btn-danger">
                                SIGN UP
                            </button>
                        </a>
                    @endif
                </div>
            </div>
            </div>
        </nav>
    {{-- Konten Dinamis --}}
    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Bootstrap & MDB JS --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script
        type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"
    ></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS
        AOS.init({
            duration: 1000, // Durasi animasi (ms)
            once: true, // Animasi hanya terjadi sekali saat scroll ke bawah
            offset: 50, // Mulai animasi 50px sebelum elemen muncul
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- konten dinamis JS --}}
    @stack('script')
</body>
</html>

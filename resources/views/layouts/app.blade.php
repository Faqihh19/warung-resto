<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Sistem Kasir Restoran</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #00880F;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.08);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 12px 20px;
            margin: 4px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            background-color: #fff;
            color: #00880F;
            font-weight: 600;
        }

        .main-content {
            padding: 25px;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #00880F !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #fff !important;
        }

        .dropdown-menu {
            background: #fff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: #00880F;
            color: #fff;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            background: #fff;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background-color: #00880F;
            border-bottom: none;
            font-weight: 600;
            color: #fff;
            padding: 15px 20px;
            font-size: 1.05rem;
        }

        .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background-color: #00880F;
        }

        .btn-primary:hover {
            background-color: #006b0c;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 136, 15, 0.3);
        }

        .btn-success {
            background-color: #00AA13;
        }

        .btn-success:hover {
            background-color: #008810;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 170, 19, 0.3);
        }

        .btn-warning {
            background-color: #f59e0b;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #d97706;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(245, 158, 11, 0.3);
        }

        .btn-danger {
            background-color: #ef4444;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
        }

        .table {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        .table thead th {
            background-color: #00880F;
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 14px;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(0, 136, 15, 0.04);
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #00880F;
            box-shadow: 0 0 0 0.2rem rgba(0, 136, 15, 0.15);
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
    </style>

</head>

<body>
    <div id="app">
        @if (Auth::check())
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{{ route('dashboard') }}">
                        Warung Babe
                    </a>

                    <div class="navbar-nav ms-auto">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown">
                                {{ Auth::user()->namauser }} ({{ ucfirst(Auth::user()->role) }})
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"
                                        onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        Keluar</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid">
                <div class="row">
                    <!-- Sidebar -->
                    <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                    href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                            @if (in_array(Auth::user()->role, ['admin']))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('mejas.*') ? 'active' : '' }}"
                                        href="{{ route('mejas.index') }}">
                                        Meja
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}"
                                        href="{{ route('menus.index') }}">
                                        Menu
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'kasir')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('transaksis.*') ? 'active' : '' }}"
                                        href="{{ route('transaksis.index') }}">
                                        Transaksi
                                    </a>
                                </li>
                            @endif

                            @if (in_array(Auth::user()->role, ['waiter']))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}"
                                        href="{{ route('menus.index') }}">
                                        Menu
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pesanans.*') ? 'active' : '' }}"
                                        href="{{ route('pesanans.index') }}">
                                        Pesanan
                                    </a>
                                </li>
                            @endif

                            @if (in_array(Auth::user()->role, ['waiter', 'kasir', 'owner']))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}"
                                        href="{{ route('laporan.index') }}">
                                        Laporan
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </nav>

                    <!-- Konten Utama -->
                    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                        @yield('content')
                    </main>
                </div>
            </div>
        @else
            @yield('content')
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</body>

</html>

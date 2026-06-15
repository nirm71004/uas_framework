<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚗 Rental Mobil - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --pink-light: #fce4ec;
            --pink-medium: #f48fb1;
            --pink-dark: #e91e63;
            --pink-darker: #c2185b;
            --pink-gradient: linear-gradient(135deg, #f48fb1, #e91e63, #ad1457);
            --pink-soft: linear-gradient(135deg, #fce4ec, #f8bbd0, #f48fb1);
        }

        body {
            background: var(--pink-soft);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            background: var(--pink-gradient);
            min-height: 100vh;
            padding: 0;
            box-shadow: 4px 0 15px rgba(233, 30, 99, 0.3);
        }

        .sidebar .brand {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar .brand h4 {
            color: white;
            font-weight: bold;
            margin: 0;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 12px 25px;
            border-radius: 0;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left: 4px solid white;
        }

        .sidebar .nav-link i {
            width: 25px;
            margin-right: 10px;
        }

        .main-content {
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(233, 30, 99, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .stat-card {
            background: white;
            border-left: 5px solid var(--pink-dark);
        }

        .stat-card .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--pink-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .btn-pink {
            background: var(--pink-gradient);
            border: none;
            color: white;
            border-radius: 8px;
            padding: 8px 20px;
            transition: all 0.3s;
        }

        .btn-pink:hover {
            background: linear-gradient(135deg, #e91e63, #ad1457);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.4);
        }

        .table thead {
            background: var(--pink-gradient);
            color: white;
        }

        .table thead th {
            border: none;
            padding: 12px 15px;
        }

        .badge-tersedia { background-color: #4caf50; }
        .badge-disewa { background-color: #ff9800; }
        .badge-maintenance { background-color: #f44336; }
        .badge-aktif { background-color: #2196f3; }
        .badge-selesai { background-color: #4caf50; }
        .badge-batal { background-color: #9e9e9e; }

        .navbar-top {
            background: white;
            box-shadow: 0 2px 10px rgba(233, 30, 99, 0.1);
            padding: 15px 30px;
            border-radius: 0 0 15px 15px;
            margin-bottom: 20px;
        }

        .page-title {
            color: var(--pink-darker);
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="brand">
                    <h4>🚗 RentalKu</h4>
                    <small class="text-white-50">Sistem Rental Mobil</small>
                </div>
                <nav class="nav flex-column mt-3">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->is('mobil*') ? 'active' : '' }}" href="{{ route('mobil.index') }}">
                        <i class="fas fa-car"></i> Data Mobil
                    </a>
                    <a class="nav-link {{ request()->is('pelanggan*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                        <i class="fas fa-users"></i> Data Pelanggan
                    </a>
                    <a class="nav-link {{ request()->is('rental*') ? 'active' : '' }}" href="{{ route('rental.index') }}">
                        <i class="fas fa-file-contract"></i> Data Rental
                    </a>
                    <a class="nav-link {{ request()->is('pengembalian*') ? 'active' : '' }}" href="{{ route('pengembalian.index') }}">
                        <i class="fas fa-undo-alt"></i> Pengembalian
                    </a>
                    <hr class="text-white mx-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link text-start border-0 bg-transparent w-100">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="navbar-top d-flex justify-content-between align-items-center">
                    <h4 class="page-title mb-0">@yield('title')</h4>
                    <div>
                        <span class="text-muted">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </span>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

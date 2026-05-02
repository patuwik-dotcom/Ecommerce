<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — AbbieGail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>

    <style>
        :root {
            --ink: #1a1410;
            --paper: #faf8f4;
            --cream: #f2ede3;
            --warm: #e8dfc8;
            --accent: #c8502a;
            --serif: 'Playfair Display', serif;
            --sans: 'DM Sans', sans-serif;
        }

        body {
            font-family: var(--sans);
            background: var(--paper);
            color: var(--ink);
        }

        /* NAVBAR */
        .navbar-noble {
            background: var(--ink);
        }

        .navbar-brand {
            font-family: var(--serif);
            color: #fff !important;
        }

        .nav-link-custom {
            color: #c8bfb0 !important;
            font-size: 0.85rem;
        }

        .nav-link-custom:hover {
            color: #fff !important;
        }

        .dropdown-menu-custom {
            background: var(--ink);
            border: 1px solid #3d342c;
        }

        .dropdown-item-custom {
            color: #c8bfb0;
        }

        .dropdown-item-custom:hover {
            background: #2d2620;
            color: #fff;
        }

        .btn-logout {
            border: 1px solid #3d342c;
            background: transparent;
            color: #c8bfb0;
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 14px;
            text-decoration: none;
        }

        .btn-logout:hover {
            color: #fff;
            border-color: var(--accent);
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: white;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.blue {
            background: #e8f0fe;
            color: #1e3a8a;
        }

        .stat-icon.green {
            background: #e6f4ea;
            color: #1e7e34;
        }

        .stat-icon.orange {
            background: #fff3e0;
            color: var(--accent);
        }

        .stat-icon.purple {
            background: #f3e8ff;
            color: #6b21a5;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            font-family: var(--serif);
        }

        /* Tables */
        .table-custom {
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-custom thead {
            background: var(--ink);
            color: #c8bfb0;
        }

        .table-custom tbody tr:hover {
            background: var(--cream);
        }

        .badge-admin {
            background: #e8f0fe;
            color: #1e3a8a;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .badge-user {
            background: #f0f0f0;
            color: #666;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .btn-action {
            background: var(--ink);
            color: #fff;
            border-radius: 20px;
            padding: 5px 15px;
            font-size: 0.8rem;
            text-decoration: none;
        }

        .btn-action:hover {
            background: var(--accent);
            color: #fff;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-noble py-2">
    <div class="container">
        <a class="navbar-brand" href="/">AbbieGail.</a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list" style="color: #fff;"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-3 me-auto gap-1">
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('admin.products.index') }}">Products</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Orders</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Customers</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button class="btn-logout dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-custom">
                        <li><a class="dropdown-item dropdown-item-custom" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item dropdown-item-custom">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container py-5">
    <!-- Welcome Section -->
    <div class="mb-5">
        <h2 style="font-family: var(--serif);">Admin Dashboard</h2>
        <p class="text-muted">Welcome back, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Users</p>
                        <p class="stat-value mb-0">{{ \App\Models\User::count() }}</p>
                    </div>
                    <div class="stat-icon blue">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Products</p>
                        <p class="stat-value mb-0">{{ \App\Models\Product::count() }}</p>
                    </div>
                    <div class="stat-icon green">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Admin Users</p>
                        <p class="stat-value mb-0">{{ \App\Models\User::where('role', 'admin')->count() }}</p>
                    </div>
                    <div class="stat-icon orange">
                        <i class="bi bi-shield-lock fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Orders</p>
                        <p class="stat-value mb-0">0</p>
                    </div>
                    <div class="stat-icon purple">
                        <i class="bi bi-cart-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3" style="font-family: var(--serif);">Quick Actions</h5>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('admin.products.create') }}" class="btn-action">
                            + Add New Product
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="btn-action" style="background: #2d2620;">
                            Manage Products
                        </a>
                        <a href="#" class="btn-action" style="background: #2d2620;">
                            View Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Users Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4" style="font-family: var(--serif);">Recent Users</h5>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::latest()->take(10)->get() as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="{{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->diffForHumans() }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" onclick="alert('Edit user feature coming soon')">
                                    Edit
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

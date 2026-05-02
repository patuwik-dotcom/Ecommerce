<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products — AbbieGail Admin</title>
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

        /* Buttons */
        .btn-create {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-create:hover {
            background: #b04525;
            color: #fff;
        }

        .btn-edit {
            background: var(--ink);
            color: #fff;
            border: none;
            padding: 5px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.8rem;
        }

        .btn-edit:hover {
            background: var(--accent);
            color: #fff;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .btn-delete:hover {
            background: #c82333;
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

        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        .badge-active {
            background: #e6f4ea;
            color: #1e7e34;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .badge-inactive {
            background: #fce8e6;
            color: #dc3545;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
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
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 style="font-family: var(--serif);">Manage Products</h2>
            <p class="text-muted">View and manage all your products</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-create">
            <i class="bi bi-plus-lg"></i> Add New Product
        </a>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Products Table -->
    @if(isset($products) && $products->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->featured_image)
                                        <img src="{{ asset('storage/' . $product->featured_image) }}" class="product-image" alt="{{ $product->name }}">
                                    @else
                                        <div class="product-image bg-light d-flex align-items-center justify-content-center text-muted">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->sku }}</td>
                                <td>${{ number_format($product->price, 2) }}</td>
                                <td>{{ $product->stock_quantity }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge-active">Active</span>
                                    @else
                                        <span class="badge-inactive">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit me-2">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(method_exists($products, 'links'))
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-box-seam" style="font-size: 64px; color: #c8bfb0;"></i>
                <h4 class="mt-3 text-muted">No products found</h4>
                <p class="text-muted">Get started by creating your first product.</p>
                <a href="{{ route('admin.products.create') }}" class="btn-create mt-2 d-inline-flex">
                    <i class="bi bi-plus-lg"></i> Add New Product
                </a>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

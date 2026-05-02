<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbbieGail — Fantastic Goods</title>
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

        .search-input-nav {
            background: #2d2620;
            border: none;
            border-radius: 20px;
            padding: 6px 14px;
            color: #c8bfb0;
            font-size: 0.8rem;
            outline: none;
        }

        .btn-login {
            border: 1px solid #3d342c;
            background: transparent;
            color: #c8bfb0;
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 14px;
            text-decoration: none;
        }

        .btn-signup {
            background: var(--accent);
            color: #fff;
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 14px;
            text-decoration: none;
        }

        .btn-cart {
            background: #3d342c;
            color: #c8bfb0;
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 14px;
            text-decoration: none;
        }

        .btn-login:hover,
        .btn-cart:hover {
            color: #fff;
        }

        .btn-signup:hover {
            opacity: 0.9;
            color: #fff;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-family: var(--serif);
            font-size: 2.8rem;
        }

        .hero p {
            color: #6c5f4d;
        }

        /* Product Card */
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .product-price {
            color: var(--accent);
            font-weight: 600;
        }

        .btn-dark-custom {
            background: var(--ink);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-dark-custom:hover {
            background: var(--accent);
        }

        .btn-outline-custom {
            border: 1px solid var(--ink);
            background: transparent;
            color: var(--ink);
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: var(--ink);
            color: #fff;
        }

        .pagination-custom .page-link {
            color: var(--ink);
            border: none;
            background: transparent;
        }

        .pagination-custom .page-item.active .page-link {
            background: var(--accent);
            color: #fff;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-noble py-2">
    <div class="container">
        <a class="navbar-brand" href="/">AbbieGail.</a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-3 me-auto gap-1">
                <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('user.products.index') }}">Shop</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Collections</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Sale</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="#">About</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('user.products.index') }}" method="GET">
                    <input class="search-input-nav" type="text" name="search" placeholder="Search products…" value="{{ request('search') }}"/>
                </form>

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-login">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Log In</a>
                    <a href="{{ route('register') }}" class="btn-signup">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- PRODUCT CATALOG SECTION -->
<div class="container py-5">
    <h2 class="mb-4" style="font-family: var(--serif);">
        Product Catalog
        @if(request('search'))
            <small class="text-muted">- Search results for "{{ request('search') }}"</small>
        @endif
    </h2>

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 product-card h-100">
                        <a href="{{ route('user.products.show', $product->id) }}">
                            @if($product->featured_image)
                                <img src="{{ asset('storage/' . $product->featured_image) }}"
                                     class="card-img-top"
                                     alt="{{ $product->name }}"
                                     style="height: 300px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x300"
                                     class="card-img-top"
                                     alt="placeholder"
                                     style="height: 300px; object-fit: cover;">
                            @endif
                        </a>

                        <div class="card-body">
                            <a href="{{ route('user.products.show', $product->id) }}" style="text-decoration: none; color: inherit;">
                                <h5 class="card-title">{{ $product->name }}</h5>
                            </a>

                            @if($product->sale_price && $product->sale_price < $product->price)
                                <p class="product-price">
                                    <span class="text-muted text-decoration-line-through">₱{{ number_format($product->price, 2) }}</span>
                                    <span class="ms-2">₱{{ number_format($product->sale_price, 2) }}</span>
                                </p>
                            @else
                                <p class="product-price">₱{{ number_format($product->price, 2) }}</p>
                            @endif

                            <p class="text-muted small">{{ Str::limit($product->description, 80) }}</p>

                            @if($product->stock_quantity > 0)
                                <span class="badge bg-success mb-2">In Stock ({{ $product->stock_quantity }})</span>
                            @else
                                <span class="badge bg-danger mb-2">Out of Stock</span>
                            @endif

                            <div class="d-flex gap-2 mt-3">
                                <button class="btn btn-dark-custom w-50" onclick="addToCart({{ $product->id }})">
                                    Add to Cart
                                </button>
                                <a href="{{ route('user.products.show', $product->id) }}" class="btn btn-outline-custom w-50 text-center">
                                    Buy Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5">
            <h3 class="text-muted">No products found</h3>
            <p class="text-muted">Check back later for new products!</p>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function addToCart(productId) {
        alert('Product ' + productId + ' added to cart!');
        // You can implement actual cart functionality here
    }
</script>
</body>
</html>

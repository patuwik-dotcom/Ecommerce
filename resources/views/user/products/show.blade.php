<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — AbbieGail</title>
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

        .btn-login {
            border: 1px solid #3d342c;
            background: transparent;
            color: #c8bfb0;
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 14px;
            text-decoration: none;
        }

        .btn-cart {
            background: var(--accent);
            color: #fff;
            border-radius: 20px;
            font-size: 0.8rem;
            padding: 5px 20px;
            text-decoration: none;
        }

        .product-detail-img {
            border-radius: 10px;
            width: 100%;
        }

        .price {
            color: var(--accent);
            font-size: 2rem;
            font-weight: bold;
        }

        .btn-add-to-cart {
            background: var(--ink);
            color: #fff;
            padding: 12px 30px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-add-to-cart:hover {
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
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-login">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Log In</a>
                    <a href="{{ route('register') }}" class="btn-login">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- PRODUCT DETAIL -->
<div class="container py-5">
    <a href="{{ route('user.products.index') }}" class="text-muted text-decoration-none mb-3 d-inline-block">
        ← Back to Products
    </a>

    <div class="row">
        <div class="col-md-6">
            @if($product->featured_image)
                <img src="{{ asset('storage/' . $product->featured_image) }}"
                     class="product-detail-img"
                     alt="{{ $product->name }}">
            @else
                <img src="https://via.placeholder.com/600x400" class="product-detail-img" alt="placeholder">
            @endif
        </div>

        <div class="col-md-6">
            <h1 style="font-family: var(--serif);">{{ $product->name }}</h1>
            <p class="text-muted">SKU: {{ $product->sku }}</p>

            @if($product->sale_price && $product->sale_price < $product->price)
                <p class="price">
                    <span class="text-muted text-decoration-line-through fs-5">₱{{ number_format($product->price, 2) }}</span>
                    <span>₱{{ number_format($product->sale_price, 2) }}</span>
                </p>
            @else
                <p class="price">₱{{ number_format($product->price, 2) }}</p>
            @endif

            @if($product->stock_quantity > 0)
                <span class="badge bg-success mb-3">In Stock ({{ $product->stock_quantity }} available)</span>
            @else
                <span class="badge bg-danger mb-3">Out of Stock</span>
            @endif

            <h5 style="font-family: var(--serif); margin-top: 20px;">Description</h5>
            <p class="text-muted">{{ $product->description }}</p>

            <h5 style="font-family: var(--serif);">Category</h5>
            <p class="text-muted">{{ $product->category }}</p>

            @if($product->tags && count($product->tags) > 0)
                <h5 style="font-family: var(--serif);">Tags</h5>
                @foreach($product->tags as $tag)
                    <span class="badge bg-secondary me-1">#{{ $tag }}</span>
                @endforeach
            @endif

            <div class="mt-4">
                @if($product->stock_quantity > 0)
                    <button class="btn-add-to-cart" onclick="addToCart({{ $product->id }})">
                        Add to Cart
                    </button>
                @else
                    <button class="btn-add-to-cart" disabled style="opacity: 0.5; cursor: not-allowed;">
                        Out of Stock
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function addToCart(productId) {
        alert('Product ' + productId + ' added to cart!');
        // Implement cart functionality here
    }
</script>
</body>
</html>

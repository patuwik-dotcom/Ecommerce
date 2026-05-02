<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbbieGail — Fantastic Goods</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
</head>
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
  </style>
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
        <li class="nav-item"><a class="nav-link nav-link-custom" href="/products">Shop</a></li>
        <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Collections</a></li>
        <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Sale</a></li>
        <li class="nav-item"><a class="nav-link nav-link-custom" href="#">About</a></li>
      </ul>

      <div class="d-flex align-items-center gap-2">

        <input class="search-input-nav" type="text" placeholder="Search products…"/>

       @auth
    <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn-login">
            Logout
        </button>
    </form>
@else
    <a href="{{ route('login') }}" class="btn-login">Log In</a>
    <a href="{{ route('register') }}" class="btn-signup">Sign Up</a>
@endauth
      </div>
    </div>
  </div>
</nav>
<div class="container py-5">

    <h2 class="mb-4" style="font-family: var(--serif);">
        Product Catalog
    </h2>

    <div class="row g-4">

        <!-- PRODUCT 1 -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="product">

                <div class="card-body">
                    <h5 class="card-title">Elegant Dress</h5>
                    <p class="text-muted">₱1,299.00</p>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-dark w-50">
                            Add to Cart
                        </button>

                        <button class="btn btn-sm btn-outline-dark w-50">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCT 2 -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="product">

                <div class="card-body">
                    <h5 class="card-title">Luxury Bag</h5>
                    <p class="text-muted">₱2,499.00</p>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-dark w-50">
                            Add to Cart
                        </button>

                        <button class="btn btn-sm btn-outline-dark w-50">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCT 3 -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="product">

                <div class="card-body">
                    <h5 class="card-title">Minimal Shoes</h5>
                    <p class="text-muted">₱1,899.00</p>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-dark w-50">
                            Add to Cart
                        </button>

                        <button class="btn btn-sm btn-outline-dark w-50">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="product">

                <div class="card-body">
                    <h5 class="card-title">Minimal Shoes</h5>
                    <p class="text-muted">₱1,899.00</p>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-dark w-50">
                            Add to Cart
                        </button>

                        <button class="btn btn-sm btn-outline-dark w-50">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="product">

                <div class="card-body">
                    <h5 class="card-title">Minimal Shoes</h5>
                    <p class="text-muted">₱1,899.00</p>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-dark w-50">
                            Add to Cart
                        </button>

                        <button class="btn btn-sm btn-outline-dark w-50">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="product">

                <div class="card-body">
                    <h5 class="card-title">Minimal Shoes</h5>
                    <p class="text-muted">₱1,899.00</p>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-dark w-50">
                            Add to Cart
                        </button>

                        <button class="btn btn-sm btn-outline-dark w-50">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="product">

                <div class="card-body">
                    <h5 class="card-title">Minimal Shoes</h5>
                    <p class="text-muted">₱1,899.00</p>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-dark w-50">
                            Add to Cart
                        </button>

                        <button class="btn btn-sm btn-outline-dark w-50">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>


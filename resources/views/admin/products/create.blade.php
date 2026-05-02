<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product — AbbieGail Admin</title>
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

        .form-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .form-label {
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border: 1px solid #e0dcd5;
            border-radius: 10px;
            padding: 10px 15px;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 80, 42, 0.1);
            outline: none;
        }

        .btn-create {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-create:hover {
            background: #b04525;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: var(--ink);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-cancel:hover {
            background: #2d2620;
            color: #fff;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 5px;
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
                    <ul class="dropdown-menu dropdown-menu-end" style="background: var(--ink); border-color: #3d342c;">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}" style="color: #c8bfb0;">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item" style="color: #c8bfb0;">Logout</button>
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="font-family: var(--serif);">Add New Product</h2>
        <a href="{{ route('admin.products.index') }}" class="btn-cancel">Cancel</a>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Form -->
    <div class="form-container">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">SKU *</label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" required>
                        @error('sku') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Electronics" {{ old('category') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                            <option value="Clothing" {{ old('category') == 'Clothing' ? 'selected' : '' }}>Clothing</option>
                            <option value="Books" {{ old('category') == 'Books' ? 'selected' : '' }}>Books</option>
                            <option value="Home & Garden" {{ old('category') == 'Home & Garden' ? 'selected' : '' }}>Home & Garden</option>
                            <option value="Sports" {{ old('category') == 'Sports' ? 'selected' : '' }}>Sports</option>
                            <option value="Toys" {{ old('category') == 'Toys' ? 'selected' : '' }}>Toys</option>
                        </select>
                        @error('category') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Price *</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" required>
                                @error('price') <p class="error-message">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Sale Price</label>
                                <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price') }}">
                                @error('sale_price') <p class="error-message">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity') }}" required>
                        @error('stock_quantity') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tags (comma separated)</label>
                        <input type="text" name="tags" class="form-control" placeholder="new, popular, sale" value="{{ old('tags') }}">
                        @error('tags') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Featured Image *</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/*" required>
                        <small class="text-muted">Max 2MB (JPG, PNG, GIF)</small>
                        @error('featured_image') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gallery Images</label>
                        <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
                        <small class="text-muted">You can select multiple images</small>
                        @error('gallery_images.*') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check mb-2">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ old('is_active', 'on') == 'on' ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="is_featured" class="form-check-input" id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured Product</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Description *</label>
                <textarea name="description" rows="6" class="form-control" required>{{ old('description') }}</textarea>
                @error('description') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="d-flex justify-content-end gap-3">
                <button type="submit" class="btn-create">
                    <i class="bi bi-check-lg me-2"></i>Create Product
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

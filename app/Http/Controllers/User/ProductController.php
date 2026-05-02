<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        // Use orderBy instead of latest()
        $products = Product::orderBy('created_at', 'desc')->paginate(12);

        return view('user.products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('user.products.show', compact('product'));
    }
}

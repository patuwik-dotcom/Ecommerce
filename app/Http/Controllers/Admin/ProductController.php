<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
   public function index()
{
    // Try this simpler approach first
    $products = Product::all();

    return view('admin.products.index', compact('products'));
}

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
{
    try {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'sku' => 'required|unique:products,sku',
            'stock_quantity' => 'required|integer|min:0',
            'category' => 'required|string',
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle featured image
        $featuredImagePath = $request->file('featured_image')->store('products', 'public');

        // Handle gallery images
        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('products/gallery', 'public');
            }
        }

        // Handle tags
        $tags = $request->tags ? explode(',', $request->tags) : [];

        // Create product - MAKE SURE to use all required fields
        $product = new Product();
        $product->name = $request->name;
        $product->slug = Str::slug($request->name) . '-' . time() . '-' . uniqid();
        $product->description = $request->description;
        $product->price = $request->price;
        $product->sale_price = $request->sale_price;
        $product->sku = $request->sku;
        $product->stock_quantity = $request->stock_quantity;
        $product->featured_image = $featuredImagePath;
        $product->gallery_images = $galleryPaths;
        $product->category = $request->category;
        $product->tags = $tags;
        $product->is_active = $request->has('is_active');
        $product->is_featured = $request->has('is_featured');

        // Save the product
        $product->save();

        // Check if saved
        if ($product->id) {
            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully! ID: ' . $product->id);
        } else {
            return back()->with('error', 'Failed to save product.')->withInput();
        }

    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        return back()->with('error', 'Database Error: ' . $e->getMessage())->withInput();
    }
}

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'sku' => 'required|unique:products,sku,' . $id,
            'stock_quantity' => 'required|integer|min:0',
            'category' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($product->featured_image) {
                Storage::disk('public')->delete($product->featured_image);
            }
            $featuredImagePath = $request->file('featured_image')->store('products', 'public');
            $product->featured_image = $featuredImagePath;
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = $product->gallery_images ?? [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('products/gallery', 'public');
            }
            $product->gallery_images = $galleryPaths;
        }

        // Handle tags
        $tags = $request->tags ? explode(',', $request->tags) : [];

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $id,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'sku' => $request->sku,
            'stock_quantity' => $request->stock_quantity,
            'category' => $request->category,
            'tags' => $tags,
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        try {
            // Find the product by ID
            $product = Product::findOrFail($id);

            // Delete images
            if ($product->featured_image) {
                Storage::disk('public')->delete($product->featured_image);
            }
            if ($product->gallery_images) {
                foreach ($product->gallery_images as $image) {
                    Storage::disk('public')->delete($image);
                }
            }

            // Delete the product
            $product->delete();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }
}

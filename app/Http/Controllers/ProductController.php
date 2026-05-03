<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Fetch all active products
        // We will paginate to ensure it scales nicely
        $products = Product::where('is_active', true)->paginate(12);

        return view('products.index', compact('products'));
    }

    public function show($slug)
    {
        // Fetch a single product by its slug
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('products.show', compact('product'));
    }
}

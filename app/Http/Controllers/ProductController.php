<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('daftarproduct', compact('products'));
    }

    public function detailproduct(Product $product)
    {
        $product->load('category');
        return view('detailproduct', compact('product'));
    }
}

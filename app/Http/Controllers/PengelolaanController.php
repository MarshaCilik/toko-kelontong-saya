<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class PengelolaanController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('pengelolaan', compact('categories', 'products'));
    }
    
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'catregory_id.required' => 'Kategori harus dipilih.',
            'name.required' => 'Nama produk harus diisi.',
            'price.required' => 'Harga produk harus diisi.',
            'stock.required' => 'Stok produk harus diisi.',
            'stock.integer' => 'Stok produk harus berupa angka bulat.',
            'stock.min' => 'Stok produk tidak boleh kurang dari 0.',
            'name.unique' => 'Nama produk sudah digunakan.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.'
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('product_images', 'public');
        }

        Product::create($validatedData);

        return redirect()->route('pengelolaan.index')->with('success', 'Product created successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('pengelolaan.index')->with('success', 'Product deleted successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('editproduct', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validatedData['image'] = $request->file('image')->store('product_images', 'public');
        }

        $product->update($validatedData);

        return redirect()->route('products.detail', $product->id)->with('success', 'Product berhasil diperbarui.');
    }
}

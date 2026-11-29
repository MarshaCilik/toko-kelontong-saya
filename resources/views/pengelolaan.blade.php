@extends('layouts.app')

@section('title', 'Pengelolaan Produk')

@section('content')
<div class="max-w-[800px] mx-auto mt-12 p-5 text-gray-900 font-sans">

    <h1 class="text-[42px] font-bold mb-6 tracking-tight uppercase">TAMBAH PRODUCT</h1>

    <h2 class="text-lg font-bold mb-6">Masukkan informasi product baru</h2>

    @if ($errors->any())
        <div class="mb-6 p-4 border border-red-300 bg-red-50 text-red-700 text-sm rounded-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @elseif (session('success'))
        <div class="mb-6 p-4 border border-green-300 bg-green-50 text-green-700 text-sm rounded-sm">
            <h3>{{ session('success') }}</h3>
        </div>

    @endif

    <form action="{{ route('pengelolaan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-900 mb-2">
                NAMA PRODUCT
            </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Teh Botol Sosro"
                   class="w-full border border-gray-300 rounded-sm px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-gray-900 transition-colors">
        </div>

        <div>
            <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-gray-900 mb-2">
                KATEGORI
            </label>
            <select name="category_id" id="category_id" required
                    class="w-full border border-gray-300 rounded-sm px-4 py-2.5 text-sm text-gray-900 bg-white focus:outline-none focus:border-gray-900 transition-colors">
                <option value="" disabled selected> Pilih Kategori </option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="price" class="block text-xs font-bold uppercase tracking-wider text-gray-900 mb-2">
                    HARGA (RP)
                </label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" required min="0"
                       placeholder="Contoh: 5000" step="500"
                       class="w-full border border-gray-300 rounded-sm px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-gray-900 transition-colors">
            </div>

            <div>
                <label for="stock" class="block text-xs font-bold uppercase tracking-wider text-gray-900 mb-2">
                    STOK
                </label>
                <input type="number" name="stock" id="stock" value="{{ old('stock') }}" required min="0"
                       placeholder="Contoh: 15"
                       class="w-full border border-gray-300 rounded-sm px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-gray-900 transition-colors">
            </div>
        </div>

        <div>
            <label for="image" class="block text-xs font-bold uppercase tracking-wider text-gray-900 mb-2">
                GAMBAR PRODUCT
            </label>
            <input type="file" name="image" id="image" accept="image/*"
                class="w-full border border-gray-300 rounded-sm px-4 py-2 text-sm text-gray-900 file:mr-4 file:py-1.5 file:px-4 file:rounded-sm file:border-0 file:text-xs file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800 cursor-pointer">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, atau WEBP (Maks. 2MB).</p>
        </div>

        <div class="pt-4 flex items-center space-x-3">
            <button type="submit"
                    class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold px-6 py-2.5 rounded-sm transition-colors cursor-pointer">
                Simpan Product
            </button>
            <a href="{{ route('products.index') }}"
               class="border border-gray-300 hover:bg-gray-100 text-gray-800 text-sm font-semibold px-6 py-2.5 rounded-sm transition-colors">
                Batal
            </a>
        </div>
    </form>

    <h1 class="text-[42px] font-bold mb-6 mt-12 tracking-tight uppercase">HAPUS PRODUCT</h1>

    <h2 class="text-lg font-bold mb-6">Pilih produk yang akan dihapus</h2>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-300 rounded-sm text-sm text-left"> 
            <thead>
                <tr class="bg-gray-100 text-gray-900 font-semibold">
                    <th class="border border-gray-300 px-4 py-2">ID</th>
                    <th class="border border-gray-300 px-4 py-2">PRODUCT</th>
                    <th class="border border-gray-300 px-4 py-2">KATEGORI</th>
                    <th class="border border-gray-300 px-4 py-2">HARGA</th>
                    <th class="border border-gray-300 px-4 py-2">STOK</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="border border-gray-300 px-4 py-3 text-gray-800">{{ $p->id }}</td>
                        <td class="border border-gray-300 px-4 py-3 text-gray-800">{{ $p->name }}</td>
                        <td class="border border-gray-300 px-4 py-3 text-gray-800">{{ $p->category->name }}</td>
                        <td class="border border-gray-300 px-4 py-3 text-gray-800">Rp {{ $p->price }}</td>
                        <td class="border border-gray-300 px-4 py-3 text-gray-800">{{ $p->stock }}</td>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border border-gray-300 px-4 py-6 text-center text-gray-500 italic">
                        Belum ada data product yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h1 class="text-[42px] font-bold mb-6 mt-12 tracking-tight uppercase">EDIT PRODUCT</h1>

    <h2 class="text-lg font-bold mb-6">Pilih produk yang akan dirubah</h2>

    <div>
        @include('components.productgrid', ['products' => $products])
    </div>
</div>
@endsection
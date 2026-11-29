<script src="https://cdn.tailwindcss.com"></script>

<div class="max-w-[800px] mx-auto mt-12 p-5 text-gray-900 font-sans">

    <div class="mb-6">
        <a href="{{ route('products.detail', $product) }}" 
           class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-gray-500 hover:text-gray-900 transition-colors">
            &larr; Kembali
        </a>
    </div>

    <h1 class="text-[42px] font-bold mb-2 tracking-tight uppercase">DETAIL PRODUCT</h1>
    <h2 class="text-lg font-bold mb-8 text-gray-700">Informasi lengkap mengenai produk terdaftar</h2>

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

    <div class="border border-gray-300 rounded-xl bg-white overflow-hidden">
        <form action="{{ route('pengelolaan.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="aspect-square w-full bg-gray-100 border-b md:border-b-0 md:border-r border-gray-300 overflow-hidden">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                            alt="{{ $product->name }}" 
                            class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xs text-gray-400 uppercase tracking-wider">
                            Tidak ada gambar
                        </div>
                    @endif
                </div>

                <div class="p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <select name="category_id" id="category_id" required
                                    class="text-[11px] font-bold uppercase tracking-wider bg-gray-100 rounded-sm px-2.5 py-1 text-gray-800 focus:outline-none transition-colors">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                            </select>
                            <span class="text-xs font-medium text-gray-400">
                                ID: #{{ $product->id }}
                            </span>
                        </div>

                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required 
                            class="text-4xl w-full font-bold text-gray-900 mb-4">
                        <div class="border-t border-gray-200 pt-4 space-y-3 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-[12px] font-bold uppercase tracking-wider text-gray-500">Harga Satuan</span>
                                <div class="inline-flex items-center">
                                    <span class="text-right text-[20px] font-bold text-gray-900">
                                        Rp.
                                    </span>
                                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required 
                                    class="text-[20px] w-24 font-bold text-gray-900 focus:outline-none text-right
                                    [appearance:textfield] 
                                    [&::-webkit-outer-spin-button]:appearance-none 
                                    [&::-webkit-inner-spin-button]:appearance-none">
                                </div>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-[12px] font-bold uppercase tracking-wider text-gray-500">Ketersediaan Stok</span>
                                @if ($product->stock > 0)
                                    <div class="inline-flex items-center bg-green-100 text-green-800 px-2.5 py-1 rounded-sm">
                                        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required min="0" 
                                                class="w-8 text-[16px] font-bold bg-transparent text-right text-green-800 focus:outline-none">
                                        <span class=" text-[16px] font-bold">pcs</span>
                                    </div>
                                @else
                                    <span class="text-xs font-bold px-2.5 py-1 bg-red-100 text-red-700 rounded-sm">
                                        Stok Habis
                                    </span>
                                @endif
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-[12px] font-bold uppercase tracking-wider text-gray-500">Terakhir Diubah</span>
                                <span class="text-xs text-gray-600">
                                    {{ $product->updated_at->format('d M Y, H:i') }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-[12px] font-bold uppercase tracking-wider text-gray-500">Gambar Terbaru</span>
                                <input type="file" name="image" id="image" accept="image/*"
                                class="w-full border border-gray-300 rounded-sm px-4 py-2 text-sm text-gray-900 
                                file:mr-4 file:py-1.5 file:px-4 file:rounded-sm file:border-0 
                                file:text-xs file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-gray-200 flex items-center space-x-3">
                        <button type="submit"
                        class="flex-1 h-11 inline-flex items-center justify-center bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold px-5 rounded-sm transition-colors">
                            Konfirmasi 
                        </button>

                        <button type="submit" form="delete-form"
                            class="h-11 w-11 inline-flex items-center justify-center border border-red-300 
                            bg-red-50 hover:bg-red-100 text-red-600 rounded-sm transition-colors cursor-pointer">
                            <img src="{{ asset('icons/delete.png') }}" alt="Delete" class="w-5 h-5">
                        </button>
                    </div>
                </div>

            </div>
        </form>

        <form id="delete-form" action="{{ route('pengelolaan.destroy', $product->id) }}" method="POST" class="m-0 flex" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
            @csrf
            @method('DELETE')
        </form>

        
    </div>


</div>
<script src="https://cdn.tailwindcss.com"></script>

<div class="max-w-[800px] mx-auto mt-12 p-5 text-gray-900 font-sans">

    <div class="mb-6">
        <a href="{{ url()->previous() }}" 
           class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-gray-500 hover:text-gray-900 transition-colors">
            &larr; Kembali
        </a>
    </div>

    <h1 class="text-[42px] font-bold mb-2 tracking-tight uppercase">DETAIL PRODUCT</h1>
    <h2 class="text-lg font-bold mb-8 text-gray-700">Informasi lengkap mengenai produk terdaftar</h2>

    <div class="border border-gray-300 rounded-xl bg-white overflow-hidden">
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

            {{-- Bagian Kanan: Informasi Detail --}}
            <div class="p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 bg-gray-100 text-gray-800 rounded-sm">
                            {{ $product->category->name }}
                        </span>
                        <span class="text-xs font-medium text-gray-400">
                            ID: #{{ $product->id }}
                        </span>
                    </div>

                    <h3 class="text-4xl font-bold text-gray-900 tracking-tight mb-4">
                        {{ $product->name }}
                    </h3>

                    <div class="border-t border-gray-200 pt-4 space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-[12px] font-bold uppercase tracking-wider text-gray-500">Harga Satuan</span>
                            <span class="text-[20px] font-bold text-gray-900">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-[12px] font-bold uppercase tracking-wider text-gray-500">Ketersediaan Stok</span>
                            @if ($product->stock > 0)
                                <span class="text-[16px] font-bold px-2.5 py-1 bg-green-100 text-green-800 rounded-sm">
                                    Tersedia ({{ $product->stock }} pcs)
                                </span>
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
                    </div>
                </div>

                @auth
                    @if (Auth::user()->role->name === 'Admin')
                        <div class="mt-8 pt-4 border-t border-gray-200 flex items-center space-x-3">
                            <a href="{{ route('products.edit', $product->id) }}" 
                            class="flex-1 h-11 inline-flex items-center justify-center bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold px-5 rounded-sm transition-colors">
                                Edit Product
                            </a>
                        </div>  
                    @endif
                @endauth
            </div>

        </div>
    </div>

</div>
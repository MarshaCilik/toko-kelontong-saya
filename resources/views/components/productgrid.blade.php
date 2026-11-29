<div class=" grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @forelse ($products as $p)
        <a href="{{ route('products.detail', $p->id) }}" class="hover:onclick border border-gray-200 rounded-sm overflow-hidden bg-white flex flex-col justify-between hover:border-gray-900 transition-colors">
            <div class="aspect-square w-full bg-gray-100 overflow-hidden border-b border-gray-100">
                @if ($p->image)
                    <img src="{{ asset('storage/' . $p->image) }}" 
                            alt="{{ $p->name }}" 
                            class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-xs text-gray-400 uppercase tracking-wider">
                        Tidak ada gambar
                    </div>
                @endif
            </div>

            <div class="p-4 flex-1 flex flex-col justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
                        {{ $p->category->name }}
                    </span>
                    <div class="flex items-center justify-between space-x-2 mr-2">
                        <h3 class="text-base font-bold text-gray-900 mt-1">
                            {{ $p->name }}
                        </h3>
                        {{-- <img src="{{ asset('icons/icon_edit.png') }}" alt="Edit" class="w-4 h-4 mt-2 cursor-pointer"> --}}
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-sm font-bold text-gray-900">
                        Rp {{ number_format($p->price, 0, ',', '.') }}
                    </span>
                    <span class="text-xs font-medium px-2.5 py-1 bg-gray-100 text-gray-800 rounded-sm">
                        Stok: {{ $p->stock }}
                    </span>
                </div>
            </div>
        </a>
    @empty
        <p class="col-span-full text-sm text-gray-500">Belum ada data product tersedia.</p>
    @endforelse
</div>
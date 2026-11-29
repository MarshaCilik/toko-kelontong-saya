@extends('layouts.app')

@section('title', 'Daftar Product')

@section('content')
<div class="justify-between flex">
    <div class="p-8">
        <label class="inline-flex items-center cursor-pointer select-none">

            <input id="image-toggle" type="checkbox" name="is_active" value="1" class="sr-only peer">

            <div class="relative w-11 h-6 bg-gray-200 rounded-full peer 
                        peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-gray-300
                        peer-checked:bg-gray-900 
                        after:content-[''] after:absolute after:top-[2px] after:start-[2px] 
                        after:bg-white after:border after:border-gray-300 after:rounded-full 
                        after:h-5 after:w-5 after:transition-all 
                        peer-checked:after:translate-x-full peer-checked:after:border-white">
            </div>

            <span class="ms-3 text-sm font-medium text-gray-900">
                Tampilan dalam Gambar
            </span>
        </label>
    </div>
</div>


<div class="max-w-[800px] mx-auto mt-4 p-5 text-gray-900 font-sans">
    <h1 class="flex items-center text-[42px] font-bold tracking-tight">
        <strong class="mr-8 inline-flex aspect-square mb-12 justify-center items-center leading-none bg-green-300 p-4 text-[#0b1437] font-bold text-[128px] rounded-xl">
            {{ $products->count() }}
        </strong> PRODUK TERDAFTAR
    </h1>

    <h2 class="text-lg font-bold mb-6">Informasi product hari ini</h2>


    <div id="product-table" class="overflow-x-auto">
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
                    <td colspan="5" class="border border-gray-300 px-4 py-6 text-center text-gray-500 italic">
                    Belum ada data product yang terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
        </table>
    </div>

    <div id="product-grid" class="hidden">
        @include('components.productgrid', ['products' => $products])
    </div>
    
</div>

<div class="p-12">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" title="Logout" class="p-2 rounded-lg bg-black transition-colors cursor-pointer">
            <img src="{{ asset('icons/logout.png') }}" alt="Logout" class="w-12 h-12">
        </button>
    </form>
</div>

@endsection

@push('scripts')
<script>
    const productTable = document.getElementById('product-table');
    const productGrid = document.getElementById('product-grid');
    const toggleSwitch = document.getElementById('image-toggle');
    function updateView() {
        if (toggleSwitch.checked) {
            productTable.classList.add('hidden');
            productGrid.classList.remove('hidden');
        } else {
            productTable.classList.remove('hidden');
            productGrid.classList.add('hidden');
        }
    }
    toggleSwitch.addEventListener('change', updateView);
</script>
@endpush
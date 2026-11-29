<nav class="bg-white border-b border-gray-100 py-4 px-8 flex items-center justify-between text-sm font-medium">
    <!-- Left Menu -->
    <div class="flex items-center space-x-8">
        <a href="{{ route('products.index') }}"
           class="{{ request()->routeIs('products.index')
                      ? 'text-gray-900 border-b-2 border-black pb-1 font-semibold' 
                      :  'text-gray-600 hover:text-black transition-colors'}}">
            Products
        </a>
        @auth
            @if (Auth::user()->role->name === 'Admin')
                <a href="{{ route('pengelolaan.index') }}" 
                class="{{ request()->routeIs('pengelolaan.index') 
                ? 'text-gray-900 border-b-2 border-black pb-1 font-semibold'
                : 'text-gray-600 hover:text-black'}} ">
                Pengelolaan
                </a>   
            @endif
        @endauth 
    </div>

    <div class="w-12 h-6"></div>

    <div class="flex items-center space-x-6">
        @auth
        <p class="'text-gray-600">
            Halo {{ Auth::user()->role->name }} <strong>{{ Auth::user()->name }}</strong>!
        </p>  
        @endauth
    </div>
</nav>

<!-- Dark Announcement Bar -->
<div class="bg-[#0b1437] text-white text-xs font-semibold tracking-widest text-center py-2.5 uppercase">
    TOKO KELONTONG 
</div>
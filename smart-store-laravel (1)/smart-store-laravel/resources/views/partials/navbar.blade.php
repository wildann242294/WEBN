@php
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp
<header class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('store.index') }}" class="flex items-center gap-2.5 shrink-0">
            <span class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center font-bold">S</span>
            <span class="font-extrabold tracking-tight text-slate-900 text-base">SMART <span class="text-blue-600">STORE</span></span>
        </a>

        <form action="{{ route('store.index') }}" method="GET" class="flex-1 max-w-xl hidden sm:block">
            <div class="relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari laptop, smartphone, atau aksesori..."
                    class="w-full rounded-full bg-slate-100 border border-slate-200 pl-4 pr-10 py-2 text-sm focus:outline-none focus:bg-white focus:border-blue-500">
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-600 text-sm">🔍</button>
            </div>
        </form>

        <div class="flex items-center gap-5 text-xs font-medium text-slate-600 shrink-0">
            <a href="{{ auth()->check() ? route('orders.history') : route('login') }}" class="flex flex-col items-center hover:text-blue-600">
                <span>👤</span>
                <span>Akun</span>
            </a>
            <a href="{{ route('store.index', ['sort' => 'rating']) }}" class="flex flex-col items-center hover:text-blue-600">
                <span>♡</span>
                <span>Wishlist</span>
            </a>
            <a href="{{ route('cart.index') }}" class="relative flex flex-col items-center hover:text-blue-600">
                <span>🛒</span>
                <span>Keranjang</span>
                @if($cartCount > 0)
                    <span class="absolute -top-1.5 -right-2 bg-blue-600 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <div class="border-t border-slate-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-12 flex items-center gap-6 overflow-x-auto text-sm">
            <a href="{{ route('store.index') }}" class="bg-blue-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold shrink-0">
                ☰ Jelajahi Kategori
            </a>
            <a href="{{ route('store.index') }}" class="text-slate-600 hover:text-blue-600 shrink-0">Beranda</a>
            <a href="{{ route('store.index') }}" class="font-semibold text-blue-600 border-b-2 border-blue-600 py-3 shrink-0">Belanja</a>
            <a href="{{ route('store.index', ['price' => 'under_5']) }}" class="text-slate-600 hover:text-blue-600 shrink-0">Promo</a>
            <a href="{{ route('store.index', ['sort' => 'price_desc']) }}" class="text-slate-600 hover:text-blue-600 shrink-0">Produk Terbaru</a>
            <a href="{{ route('store.index', ['sort' => 'rating']) }}" class="text-slate-600 hover:text-blue-600 shrink-0">Terlaris</a>
            <a href="{{ route('orders.track') }}" class="{{ request()->routeIs('orders.track') ? 'font-semibold text-blue-600' : 'text-slate-600 hover:text-blue-600' }} shrink-0">Lacak Pesanan</a>
            <a href="{{ route('orders.history') }}" class="{{ request()->routeIs('orders.history') ? 'font-semibold text-blue-600' : 'text-slate-600 hover:text-blue-600' }} shrink-0">Riwayat Akun</a>
        </div>
    </div>
</header>

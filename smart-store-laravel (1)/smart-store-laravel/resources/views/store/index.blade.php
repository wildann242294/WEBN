@extends('layouts.app')

@section('title', 'Katalog Produk Teknologi - SMART STORE')

@section('content')
<div class="text-xs text-slate-500 mb-2">
    <a href="{{ route('store.index') }}" class="text-blue-600 hover:underline">Beranda</a> /
    <span>Belanja</span> / <span class="text-slate-700 font-medium">Katalog Produk</span>
</div>

<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Katalog Produk Teknologi</h1>
        <p class="text-sm text-slate-500 mt-1">Pilih perangkat resmi bergaransi dengan spesifikasi lengkap, ulasan terverifikasi, dan pengiriman cepat ke seluruh Indonesia.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('store.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
            Semua
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('store.index', ['category' => $cat->slug]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ request('category') === $cat->slug ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
    <aside class="bg-white border border-slate-200 rounded-xl p-5 space-y-6">
        <form action="{{ route('store.index') }}" method="GET">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-sm text-slate-900">Filter Produk</h2>
                <a href="{{ route('store.index') }}" class="text-xs text-blue-600 hover:underline">Reset</a>
            </div>

            <div class="mb-5">
                <h3 class="text-xs font-bold text-slate-800 mb-2">Kategori</h3>
                <ul class="space-y-1.5 text-xs text-slate-600">
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('store.index', ['category' => $cat->slug]) }}" class="flex justify-between hover:text-blue-600 {{ request('category') === $cat->slug ? 'font-bold text-blue-600' : '' }}">
                                <span>{{ $cat->name }}</span>
                                <span>{{ $cat->products_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mb-5">
                <h3 class="text-xs font-bold text-slate-800 mb-2">Rentang Harga</h3>
                @php
                    $prices = [
                        '' => 'Semua Harga',
                        'under_5' => 'Di bawah Rp 5 Juta',
                        '5_to_15' => 'Rp 5 Juta - Rp 15 Juta',
                        'above_15' => 'Di atas Rp 15 Juta',
                    ];
                @endphp
                <div class="space-y-1.5 text-xs text-slate-600">
                    @foreach($prices as $val => $label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="price" value="{{ $val }}" {{ request('price', '') === $val ? 'checked' : '' }} onchange="this.form.submit()">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold text-slate-800 mb-2">Merek Resmi</h3>
                <div class="space-y-1.5 text-xs text-slate-600">
                    @foreach(['Apple', 'Sony', 'SmartWear'] as $brand)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="brand[]" value="{{ $brand }}" {{ in_array($brand, (array) request('brand', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                            <span>{{ $brand }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </form>

        <div class="rounded-xl bg-blue-50/60 border border-blue-100 p-4 text-xs">
            <div class="font-bold text-blue-700 mb-1">🛡 Garansi Resmi 100%</div>
            <p class="text-slate-600 leading-relaxed">Gratis ongkir seluruh Indonesia dan retur mudah 30 hari.</p>
        </div>
    </aside>

    <div class="lg:col-span-3">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 text-xs">
            <div class="flex items-center gap-2">
                <span class="text-slate-600">Menampilkan <strong>{{ $products->count() }}</strong> produk</span>
                <a href="{{ route('store.index', array_merge(request()->query(), ['in_stock' => 1])) }}" class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700">Stok Tersedia ✓</a>
                <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-700">Gratis Ongkir 🚚</span>
            </div>

            <form method="GET" action="{{ route('store.index') }}" class="flex items-center gap-2">
                @foreach(request()->except('sort') as $k => $v)
                    @if(is_array($v))
                        @foreach($v as $sub)
                            <input type="hidden" name="{{ $k }}[]" value="{{ $sub }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach
                <span class="text-slate-500">Urutkan:</span>
                <select name="sort" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium">
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @forelse($products as $product)
                <div class="bg-white border border-slate-200 rounded-xl p-4 flex flex-col justify-between hover:shadow-sm transition">
                    <div>
                        <div class="relative h-44 rounded-lg bg-slate-100 mb-3 flex items-center justify-center overflow-hidden">
                            @if($product->badge)
                                <span class="absolute top-2.5 left-2.5 bg-blue-600 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                    {{ $product->badge }}
                                </span>
                            @endif
                            <span class="text-slate-400 text-xs font-medium">{{ $product->name }}</span>
                        </div>

                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="text-slate-400">{{ $product->category->name ?? 'Teknologi' }}</span>
                            <span class="text-emerald-600 font-semibold">Stok Tersedia</span>
                        </div>

                        <h3 class="font-bold text-slate-900 text-sm">{{ $product->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $product->short_specs }}</p>
                    </div>

                    <div class="mt-4">
                        <div class="text-xs text-amber-500 font-medium mb-1">
                            ★ {{ $product->rating }} <span class="text-slate-400">({{ $product->reviews_count }} ulasan)</span>
                        </div>
                        <div class="text-base font-bold text-blue-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        @if($product->original_price)
                            <div class="text-xs text-slate-400 line-through">
                                Rp {{ number_format($product->original_price, 0, ',', '.') }}
                            </div>
                        @endif

                        <div class="flex items-center gap-2 mt-3">
                            <a href="{{ route('store.show', $product->slug) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center text-xs font-semibold py-2 rounded-lg">
                                Lihat Detail
                            </a>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="px-3 py-2 rounded-lg border border-slate-200 text-blue-600 hover:bg-blue-50 text-xs">
                                    🛒
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-500">
                    Tidak ada produk yang cocok dengan filter yang dipilih.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

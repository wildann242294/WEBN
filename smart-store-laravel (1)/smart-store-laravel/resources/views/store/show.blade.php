@extends('layouts.app')

@section('title', $product->name . ' - SMART STORE')

@section('content')
<div class="flex items-center justify-between text-xs text-slate-500 mb-4">
    <div>
        <a href="{{ route('store.index') }}" class="text-blue-600 hover:underline">Beranda</a> /
        <a href="{{ route('store.index', ['category' => $product->category->slug ?? '']) }}" class="text-blue-600 hover:underline">{{ $product->category->name ?? 'Belanja' }}</a> /
        <span class="text-slate-700 font-medium">{{ $product->name }}</span>
    </div>
    <a href="{{ route('store.index') }}" class="text-blue-600 font-medium hover:underline">← Kembali ke Katalog</a>
</div>

<div class="bg-white border border-slate-200 rounded-2xl p-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5">
        <div class="relative h-80 rounded-xl bg-slate-100 flex items-center justify-center mb-4">
            @if($product->badge)
                <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full">
                    {{ $product->badge }}
                </span>
            @endif
            <span class="text-slate-500 font-semibold">{{ $product->name }}</span>
        </div>

        <div class="grid grid-cols-4 gap-2.5 mb-4">
            @for($i = 0; $i < 4; $i++)
                <div class="h-16 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400">
                    Sudut {{ $i + 1 }}
                </div>
            @endfor
        </div>

        <div class="grid grid-cols-3 gap-2 text-center text-[11px] text-slate-600 pt-2 border-t border-slate-100">
            <div>✓ Pembayaran Aman</div>
            <div>🛡 Garansi Resmi 1 Tahun</div>
            <div>↺ Retur Mudah 30 Hari</div>
        </div>
    </div>

    <div class="lg:col-span-7">
        <div class="text-[11px] font-bold uppercase tracking-wider text-blue-600">EKSKLUSIF SMART STORE</div>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $product->name }}</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $product->description }}</p>

        <div class="flex items-center gap-3 mt-3 text-xs">
            <span class="text-amber-500 font-semibold">★ {{ $product->rating }} <span class="text-slate-400 font-normal">({{ $product->reviews_count }} ulasan terverifikasi)</span></span>
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Stok Tersedia ({{ $product->stock }} unit)</span>
        </div>

        <div class="mt-4 pb-4 border-b border-slate-100">
            <div class="flex items-baseline gap-3">
                <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @if($product->original_price)
                    <span class="text-sm text-slate-400 line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                    <span class="text-xs bg-emerald-50 text-emerald-700 font-semibold px-2 py-0.5 rounded">
                        Hemat Rp {{ number_format($product->original_price - $product->price, 0, ',', '.') }}
                    </span>
                @endif
            </div>
            <div class="text-xs text-slate-500 mt-1">
                Cicilan 0% mulai Rp {{ number_format((int) round($product->price / 12), 0, ',', '.') }}/bulan · Gratis ongkir ke seluruh Indonesia
            </div>
        </div>

        <form action="{{ route('cart.add') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            @if(!empty($product->variants['colors']))
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Pilih Warna:</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->variants['colors'] as $idx => $color)
                            <label class="cursor-pointer">
                                <input type="radio" name="color" value="{{ $color }}" class="peer sr-only" {{ $idx === 0 ? 'checked' : '' }}>
                                <span class="inline-block px-3.5 py-1.5 rounded-lg border border-slate-200 text-xs font-medium peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700">
                                    {{ $color }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($product->variants['specs']))
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Kapasitas Memori & Penyimpanan:</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->variants['specs'] as $idx => $spec)
                            <label class="cursor-pointer">
                                <input type="radio" name="spec" value="{{ $spec }}" class="peer sr-only" {{ $idx === 0 ? 'checked' : '' }}>
                                <span class="inline-block px-3.5 py-1.5 rounded-lg border border-slate-200 text-xs font-medium peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700">
                                    {{ $spec }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-xs text-slate-700">
                {{ $product->short_specs }}
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-center font-semibold">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg text-sm">
                    🛒 Tambah ke Keranjang
                </button>
                <button type="submit" name="buy_now" value="1" class="border border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold py-2.5 px-5 rounded-lg text-sm">
                    Beli Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<div class="mt-6 bg-white border border-slate-200 rounded-2xl p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2">
        <h2 class="font-bold text-slate-900 mb-2">Deskripsi & Keunggulan</h2>
        <p class="text-sm text-slate-600 leading-relaxed">{{ $product->description }}</p>
    </div>
    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 text-xs space-y-2">
        <div class="font-bold text-slate-800">Kelengkapan di Dalam Kotak</div>
        <div>✓ 1x Unit {{ $product->name }}</div>
        <div>✓ Kabel & Adaptor Resmi Bergaransi</div>
        <div>✓ Panduan Penggunaan & Kartu Garansi</div>
    </div>
</div>
@endsection

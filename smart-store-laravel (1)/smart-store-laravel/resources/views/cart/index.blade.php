@extends('layouts.app')

@section('title', 'Keranjang Belanja - SMART STORE')

@section('content')
<div class="text-xs text-slate-500 mb-2">
    <a href="{{ route('store.index') }}" class="text-blue-600 hover:underline">Beranda</a> /
    <span class="text-slate-700 font-medium">Keranjang Belanja</span>
</div>

<h1 class="text-2xl font-bold text-slate-900">Keranjang Belanja</h1>
<p class="text-sm text-slate-500 mt-1 mb-6">Tinjau produk pilihan Anda beserta detail varian, jumlah, dan estimasi pengiriman sebelum melanjutkan ke checkout.</p>

@if(empty($cart))
    <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
        <p class="text-slate-600 mb-4">Keranjang belanja Anda masih kosong.</p>
        <a href="{{ route('store.index') }}" class="inline-block bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">Mulai Belanja</a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-900">Produk Pilihan Anda</h2>
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold">
                    {{ collect($cart)->sum('quantity') }} Produk
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach($cart as $item)
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 rounded-xl bg-slate-100 flex items-center justify-center text-xs text-slate-400 shrink-0">
                                {{ $item['name'] }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $item['name'] }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $item['variant'] }}</div>
                                <div class="text-sm font-bold text-blue-600 mt-1.5">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                    <span class="text-xs font-semibold text-emerald-600 ml-2">Stok Tersedia</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <form action="{{ route('cart.update', $item['key']) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 rounded-lg border border-slate-200 px-2 py-1.5 text-xs text-center font-semibold">
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs hover:bg-slate-50">Update</button>
                            </form>

                            <form action="{{ route('cart.remove', $item['key']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-red-600 text-sm">🗑</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-6 text-xs text-slate-600">
                <span>✓ Pembayaran Aman</span>
                <span>🛡 Garansi Resmi</span>
                <span>↺ Retur Mudah 30 Hari</span>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="font-bold text-slate-900 mb-4">Ringkasan Pesanan</h2>

            <form action="{{ route('cart.promo') }}" method="POST" class="mb-5">
                @csrf
                <label class="block text-xs text-slate-500 mb-1.5">Kode Promo (coba: SMARTHEMAT)</label>
                <div class="flex gap-2">
                    <input type="text" name="promo_code" value="{{ $promoCode }}" placeholder="Masukkan kode promo"
                        class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-xs">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-50 text-blue-600 font-semibold text-xs hover:bg-blue-100">
                        Terapkan
                    </button>
                </div>
            </form>

            <div class="space-y-2.5 text-sm border-t border-slate-100 pt-4">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal Produk</span>
                    <span class="font-semibold text-slate-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                @if($discount > 0)
                    <div class="flex justify-between text-emerald-600 text-xs">
                        <span>Diskon Promo</span>
                        <span>-Rp {{ number_format($discount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-slate-600">
                    <span>Pengiriman</span>
                    <span class="font-semibold text-emerald-600">Gratis</span>
                </div>
                <div class="flex justify-between items-baseline pt-3 border-t border-slate-100">
                    <span class="font-bold text-slate-900">Total Belanja</span>
                    <span class="text-xl font-bold text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <a href="{{ route('checkout.index') }}" class="mt-5 w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm">
                Lanjut ke Checkout →
            </a>
            <a href="{{ route('store.index') }}" class="mt-2.5 w-full block text-center border border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold py-2.5 rounded-xl text-sm">
                Lanjut Belanja
            </a>
        </div>
    </div>
@endif
@endsection

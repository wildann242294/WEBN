@extends('layouts.app')

@section('title', 'Checkout & Pembayaran - SMART STORE')

@section('content')
<div class="text-xs text-slate-500 mb-2">
    <a href="{{ route('store.index') }}" class="text-blue-600 hover:underline">Beranda</a> /
    <a href="{{ route('cart.index') }}" class="text-blue-600 hover:underline">Keranjang Belanja</a> /
    <span class="text-slate-700 font-medium">Checkout</span>
</div>

<h1 class="text-2xl font-bold text-slate-900">Checkout & Pembayaran</h1>
<p class="text-sm text-slate-500 mt-1 mb-4">Lengkapi alamat pengiriman dan pilih metode pembayaran untuk menyelesaikan pesanan Anda.</p>

<div class="flex items-center gap-4 text-xs font-semibold mb-6">
    <span class="text-blue-600">① Keranjang Belanja</span>
    <span class="text-slate-300">———</span>
    <span class="px-3 py-1 rounded-full bg-blue-600 text-white">② Checkout & Pembayaran</span>
    <span class="text-slate-300">———</span>
    <span class="text-slate-400">③ Pesanan Selesai</span>
</div>

<form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    @csrf

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="font-bold text-slate-900 mb-4">Informasi Pengiriman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name ?? 'Raka Pratama') }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="shipping_phone" value="{{ old('shipping_phone', '+62 812-3456-7890') }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="shipping_email" value="{{ old('shipping_email', auth()->user()->email ?? 'raka.pratama@smartstore.id') }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap Pengiriman</label>
                    <textarea name="shipping_address" rows="3" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ old('shipping_address', 'Jl. Jenderal Sudirman No. 48, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="font-bold text-slate-900 mb-3">Layanan Pengiriman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <label class="border border-blue-600 bg-blue-50/40 rounded-xl p-4 cursor-pointer">
                    <input type="radio" name="shipping_method" value="Reguler Gratis Ongkir" checked>
                    <span class="font-bold text-slate-900 ml-1">Reguler Gratis Ongkir</span>
                    <div class="text-slate-500 mt-1">Gratis · Estimasi tiba 2–3 hari</div>
                </label>
                <label class="border border-slate-200 rounded-xl p-4 cursor-pointer">
                    <input type="radio" name="shipping_method" value="Kargo Kilat Asuransi">
                    <span class="font-bold text-slate-900 ml-1">Kargo Kilat Asuransi</span>
                    <div class="text-slate-500 mt-1">Rp 45.000 · Tiba besok</div>
                </label>
            </div>

            <h2 class="font-bold text-slate-900 mt-6 mb-3">Metode Pembayaran</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <label class="border border-blue-600 bg-blue-50/40 rounded-xl p-4 cursor-pointer">
                    <input type="radio" name="payment_method" value="Transfer Bank" checked>
                    <span class="font-bold text-slate-900 ml-1">Transfer Bank</span>
                    <div class="text-slate-500 mt-1">Virtual Account Bank</div>
                </label>
                <label class="border border-slate-200 rounded-xl p-4 cursor-pointer">
                    <input type="radio" name="payment_method" value="E-Wallet">
                    <span class="font-bold text-slate-900 ml-1">E-Wallet</span>
                    <div class="text-slate-500 mt-1">OVO, GoPay, DANA</div>
                </label>
                <label class="border border-slate-200 rounded-xl p-4 cursor-pointer">
                    <input type="radio" name="payment_method" value="Kartu Kredit">
                    <span class="font-bold text-slate-900 ml-1">Kartu Kredit</span>
                    <div class="text-slate-500 mt-1">Visa & Mastercard</div>
                </label>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <h2 class="font-bold text-slate-900 mb-4">Ringkasan Pesanan</h2>
        <div class="space-y-3 pb-4 border-b border-slate-100 text-xs">
            @foreach($cart as $item)
                <div class="flex justify-between items-start gap-2">
                    <div>
                        <div class="font-bold text-slate-900">{{ $item['name'] }}</div>
                        <div class="text-slate-500">Jml: {{ $item['quantity'] }} · {{ $item['variant'] }}</div>
                    </div>
                    <div class="font-semibold text-slate-900">
                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-2 py-4 text-xs border-b border-slate-100">
            <div class="flex justify-between text-slate-600">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            @if($discount > 0)
                <div class="flex justify-between text-emerald-600">
                    <span>Diskon</span>
                    <span>-Rp {{ number_format($discount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-slate-600">
                <span>Ongkos Kirim</span>
                <span class="text-emerald-600 font-semibold">Gratis</span>
            </div>
            <div class="flex justify-between text-slate-600">
                <span>PPN 11%</span>
                <span>Termasuk</span>
            </div>
        </div>

        <div class="flex justify-between items-baseline py-4">
            <span class="font-bold text-slate-900">Total</span>
            <span class="text-xl font-bold text-blue-600">Rp {{ number_format(max(0, $subtotal - $discount), 0, ',', '.') }}</span>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm">
            Buat Pesanan Sekarang →
        </button>
        <p class="text-[11px] text-center text-slate-400 mt-3">🔒 Transaksi Anda terenkripsi & aman</p>
    </div>
</form>
@endsection

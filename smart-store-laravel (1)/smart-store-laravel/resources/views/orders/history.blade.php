@extends('layouts.app')

@section('title', 'Akun & Daftar Pesanan Saya - SMART STORE')

@section('content')
<div class="text-xs text-slate-500 mb-2">
    <a href="{{ route('store.index') }}" class="text-blue-600 hover:underline">Beranda</a> /
    <span class="text-slate-700 font-medium">Akun & Pesanan Saya</span>
</div>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Akun & Daftar Pesanan Saya</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola informasi profil, alamat pengiriman tersimpan, dan pantau seluruh riwayat transaksi Anda di Smart Store.</p>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:text-red-600">
            Keluar
        </button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'RP', 0, 2)) }}
            </div>
            <div>
                <div class="font-bold text-slate-900 text-base">{{ auth()->user()->name }}</div>
                <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 text-[11px] font-semibold">
                    Anggota Prioritas
                </span>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 text-xs">
            <div class="font-bold text-slate-900 mb-1">Alamat Utama</div>
            <p class="text-slate-500 leading-relaxed">
                Jl. Jenderal Sudirman No. 48, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190
            </p>
            <p class="text-slate-500 mt-1">+62 812-3456-7890</p>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-2">
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
                <div class="text-xl font-bold text-blue-600">{{ $totalOrders }}</div>
                <div class="text-xs text-slate-500">Total Pesanan</div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
                <div class="text-xl font-bold text-emerald-600">{{ $completedOrders }}</div>
                <div class="text-xs text-slate-500">Selesai Tiba</div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="font-bold text-slate-900">Riwayat Pesanan</h2>
            <div class="flex gap-1.5 text-xs">
                @foreach(['Semua', 'Dikirim', 'Selesai'] as $tab)
                    <a href="{{ route('orders.history', ['status' => $tab]) }}"
                       class="px-3.5 py-1.5 rounded-full font-semibold {{ $statusFilter === $tab ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $tab }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="border border-slate-200 rounded-xl p-4">
                    <div class="flex items-center justify-between text-xs pb-3 border-b border-slate-100">
                        <div>
                            <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="font-bold text-blue-600 hover:underline">
                                {{ $order->order_number }}
                            </a>
                            <span class="text-slate-400 ml-2">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <span class="px-3 py-0.5 rounded-full font-semibold {{ $order->status === 'Selesai' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-600' }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    @foreach($order->items as $item)
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $item->product->name ?? 'Produk' }}</div>
                                <div class="text-xs text-slate-500">{{ $item->quantity }} unit · {{ $item->variant_selected }} · {{ $order->courier }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[11px] text-slate-400">Total Belanja</div>
                                <div class="font-bold text-blue-600 text-sm">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                        @if($order->status === 'Dalam Pengiriman')
                            <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg">
                                Lacak Paket
                            </a>
                        @else
                            @php $firstProduct = $order->items->first()?->product; @endphp
                            @if($firstProduct)
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $firstProduct->id }}">
                                    <button type="submit" class="border border-blue-600 text-blue-600 hover:bg-blue-50 text-xs font-semibold px-4 py-2 rounded-lg">
                                        Beli Lagi
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 text-center py-6">Belum ada pesanan untuk filter ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

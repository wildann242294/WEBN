@extends('layouts.app')

@section('title', 'Lacak Status Pesanan - SMART STORE')

@section('content')
<div class="text-xs text-slate-500 mb-2">
    <a href="{{ route('store.index') }}" class="text-blue-600 hover:underline">Beranda</a> /
    <span class="text-slate-700 font-medium">Lacak Pesanan</span>
</div>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Lacak Status Pesanan</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau posisi paket dan riwayat pengiriman pesanan Anda secara real-time.</p>
    </div>

    <form action="{{ route('orders.track') }}" method="GET" class="flex gap-2">
        <input type="text" name="order_number" value="{{ $order->order_number ?? '#SS202612060001' }}"
            class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium w-48">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg text-xs">
            Lacak
        </button>
    </form>
</div>

@if($order)
    <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <div>
            <div class="text-slate-400 mb-1">Nomor Pesanan</div>
            <div class="font-bold text-blue-600 text-sm">{{ $order->order_number }}</div>
        </div>
        <div>
            <div class="text-slate-400 mb-1">Tanggal Pemesanan</div>
            <div class="font-bold text-slate-900">{{ $order->created_at->format('d M Y, H:i') }} WITA</div>
        </div>
        <div>
            <div class="text-slate-400 mb-1">Kurir & Nomor Resi</div>
            <div class="font-bold text-slate-900">{{ $order->courier }} · {{ $order->tracking_number }}</div>
        </div>
        <div>
            <div class="text-slate-400 mb-1">Status Saat Ini</div>
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 font-semibold">{{ $order->status }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-bold text-slate-900">Riwayat Perjalanan Paket</h2>
                <span class="text-xs font-semibold text-blue-600">Estimasi tiba: 10 Des 2026</span>
            </div>

            <div class="space-y-5 text-xs">
                <div class="flex gap-3.5">
                    <span class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0">🚚</span>
                    <div>
                        <div class="font-bold text-slate-900 text-sm">Paket sedang dalam perjalanan menuju alamat tujuan</div>
                        <div class="text-slate-500 mt-0.5">Paket telah berangkat dari hub sortir menuju alamat penerima.</div>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">📦</span>
                    <div>
                        <div class="font-bold text-slate-900 text-sm">Pesanan selesai dikemas & diserahkan ke kurir</div>
                        <div class="text-slate-500 mt-0.5">Gudang Smart Store telah melakukan pemeriksaan kualitas dan pengemasan aman.</div>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">✓</span>
                    <div>
                        <div class="font-bold text-slate-900 text-sm">Pembayaran terkonfirmasi & pesanan diproses</div>
                        <div class="text-slate-500 mt-0.5">Pembayaran melalui {{ $order->payment_method }} berhasil diverifikasi.</div>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">📄</span>
                    <div>
                        <div class="font-bold text-slate-900 text-sm">Pesanan dibuat</div>
                        <div class="text-slate-500 mt-0.5">Pesanan {{ $order->order_number }} tercatat di sistem Smart Store.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 text-xs">
            <h2 class="font-bold text-slate-900 text-sm">Alamat Penerima</h2>
            <div>
                <div class="font-bold text-slate-900">{{ $order->shipping_name }} ({{ $order->shipping_phone }})</div>
                <p class="text-slate-500 mt-1 leading-relaxed">{{ $order->shipping_address }}</p>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <h3 class="font-bold text-slate-900 mb-2">Produk dalam Pengiriman</h3>
                @foreach($order->items as $item)
                    <div class="flex justify-between items-center py-1.5">
                        <div>
                            <div class="font-bold text-slate-900">{{ $item->product->name ?? 'Produk' }}</div>
                            <div class="text-slate-400">{{ $item->quantity }} unit · {{ $item->variant_selected }}</div>
                        </div>
                        <div class="font-bold text-blue-600">
                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-between items-baseline">
                <span class="font-bold text-slate-900">Total Dibayar</span>
                <span class="text-lg font-bold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
@endif
@endsection

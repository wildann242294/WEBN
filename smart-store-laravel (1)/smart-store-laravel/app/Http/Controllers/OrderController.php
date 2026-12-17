<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function track(Request $request)
    {
        $code = trim((string) $request->get('order_number', '#SS202612060001'));
        if (!str_starts_with($code, '#')) {
            $code = '#' . $code;
        }

        $order = Order::with('items.product')
            ->where('order_number', $code)
            ->first()
            ?? Order::with('items.product')->latest()->first();

        return view('orders.track', compact('order', 'code'));
    }

    public function history(Request $request)
    {
        $statusFilter = $request->get('status', 'Semua');
        $user = auth()->user();

        $allOrders = Order::with('items.product')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('shipping_email', $user->email);
            })
            ->latest()
            ->get();

        $orders = match ($statusFilter) {
            'Dikirim' => $allOrders->where('status', 'Dalam Pengiriman'),
            'Selesai' => $allOrders->where('status', 'Selesai'),
            default => $allOrders,
        };

        $totalOrders = $allOrders->count();
        $completedOrders = $allOrders->where('status', 'Selesai')->count();

        return view('orders.history', compact('orders', 'statusFilter', 'totalOrders', 'completedOrders'));
    }
}

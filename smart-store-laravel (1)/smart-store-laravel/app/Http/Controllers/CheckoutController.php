<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('store.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $promoCode = session('promo_code');
        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $discount = strtoupper((string) $promoCode) === 'SMARTHEMAT' ? (int) round($subtotal * 0.05) : 0;

        return view('checkout.index', compact('cart', 'subtotal', 'discount'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('store.index');
        }

        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_phone' => ['required', 'string', 'max:40'],
            'shipping_email' => ['required', 'email'],
            'shipping_address' => ['required', 'string'],
            'shipping_method' => ['required', 'string'],
            'payment_method' => ['required', 'string'],
        ]);

        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $discount = strtoupper((string) session('promo_code')) === 'SMARTHEMAT' ? (int) round($subtotal * 0.05) : 0;
        $shippingCost = str_contains($data['shipping_method'], 'Kargo Kilat') ? 45000 : 0;
        $totalAmount = max(0, $subtotal - $discount) + $shippingCost;

        $orderNumber = '#SS' . now()->format('YmdHis') . rand(10, 99);
        $trackingNumber = 'JNE' . rand(10000000, 99999999);

        $order = DB::transaction(function () use ($data, $cart, $totalAmount, $orderNumber, $trackingNumber) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id(),
                'shipping_name' => $data['shipping_name'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_email' => $data['shipping_email'],
                'shipping_address' => $data['shipping_address'],
                'shipping_method' => $data['shipping_method'],
                'payment_method' => $data['payment_method'],
                'courier' => 'JNE Express',
                'tracking_number' => $trackingNumber,
                'status' => 'Dalam Pengiriman',
                'total_amount' => $totalAmount,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_selected' => $item['variant'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            return $order;
        });

        session()->forget(['cart', 'promo_code']);

        return redirect()->route('orders.track', ['order_number' => $order->order_number])
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}

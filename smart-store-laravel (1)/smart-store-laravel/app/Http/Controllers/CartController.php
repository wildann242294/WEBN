<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $promoCode = session('promo_code');

        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $discount = strtoupper((string) $promoCode) === 'SMARTHEMAT' ? (int) round($subtotal * 0.05) : 0;
        $total = max(0, $subtotal - $discount);

        return view('cart.index', compact('cart', 'promoCode', 'subtotal', 'discount', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'color' => ['nullable', 'string'],
            'spec' => ['nullable', 'string'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = $data['quantity'] ?? 1;
        $variantLabel = trim(($data['color'] ?? 'Standar') . ' · ' . ($data['spec'] ?? 'Unit Resmi'), ' ·');
        $key = $product->id . '_' . md5($variantLabel);

        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $qty;
        } else {
            $cart[$key] = [
                'key' => $key,
                'product_id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'variant' => $variantLabel,
                'price' => $product->price,
                'quantity' => $qty,
            ];
        }

        session()->put('cart', $cart);

        if ($request->input('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, string $key)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $data['quantity'];
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index');
    }

    public function remove(string $key)
    {
        $cart = session()->get('cart', []);
        unset($cart[$key]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function applyPromo(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('promo_code')));

        if ($code === 'SMARTHEMAT') {
            session()->put('promo_code', $code);
            return redirect()->route('cart.index')->with('success', 'Kode promo SMARTHEMAT berhasil digunakan (diskon 5%).');
        }

        session()->forget('promo_code');
        return redirect()->route('cart.index')->with('error', 'Kode promo tidak valid. Coba SMARTHEMAT.');
    }
}

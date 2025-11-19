<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['qty']);
        }

        return view('cart', compact('cart', 'total'));
    }

    // Add item to cart (session)
    public function add(Request $request)
    {
        $data = $request->only(['id', 'title', 'price', 'image']);
        $id = (string) $data['id'];
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $cart[$id]['qty'] + 1;
        } else {
            $cart[$id] = [
                'id' => $id,
                'title' => $data['title'] ?? 'Produk',
                'price' => (int) ($data['price'] ?? 0),
                'image' => $data['image'] ?? '',
                'qty' => 1,
            ];
        }

    session(['cart' => $cart]);
    // After adding, send user straight to the cart page
    return redirect()->route('cart')->with('success', 'Produk ditambahkan ke keranjang');
    }

    // Update quantity
    public function update(Request $request)
    {
        $id = (string) $request->input('id');
        $qty = (int) $request->input('qty', 1);
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            if ($qty <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['qty'] = $qty;
            }
            session(['cart' => $cart]);
        }

        return redirect()->back();
    }

    // Remove item
    public function remove(Request $request)
    {
        $id = (string) $request->input('id');
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }
        return redirect()->back();
    }
}

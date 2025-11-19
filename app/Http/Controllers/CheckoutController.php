<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['qty']);
        }

        // load claimed vouchers from session to allow selection on checkout
        $claimed = session('claimed_vouchers', []);

        // load saved address from session (show a fake default for now)
        $address = session('address', 'Jalan Mawar No. 123, Jakarta');

        return view('checkout', compact('cart', 'total', 'claimed', 'address'));
    }

    public function process(Request $request)
    {
        $payment = $request->input('payment', 'cod');
        $address = $request->input('address', session('address', 'Jalan Mawar No. 123, Jakarta'));
        $voucherId = $request->input('voucher_id');
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        $subtotal = array_reduce($cart, function($sum, $it){ return $sum + ($it['price'] * $it['qty']); }, 0);
        $discountAmount = 0;
        $appliedVoucher = null;

        if ($voucherId) {
            $claimed = session('claimed_vouchers', []);
            foreach ($claimed as $idx => $v) {
                if ($v['id'] === $voucherId) {
                    // parse percent like '6%' to number
                    $pct = floatval(str_replace('%', '', $v['discount']));
                    $discountAmount = round($subtotal * ($pct / 100));
                    $appliedVoucher = $v;
                    // mark as used: remove from claimed list
                    unset($claimed[$idx]);
                    session(['claimed_vouchers' => array_values($claimed)]);
                    break;
                }
            }
        }

        $finalTotal = max(0, $subtotal - $discountAmount);

        // Mock order creation: store minimal order in session for demo
        $order = [
            'id' => time(),
            'items' => $cart,
            'payment' => $payment,
            'address' => $address,
            'subtotal' => $subtotal,
            'discount' => $discountAmount,
            'voucher' => $appliedVoucher,
            'total' => $finalTotal,
        ];

        // persist address for future checkouts
        session(['address' => $address]);

        session(['last_order' => $order]);
        // clear cart
        session(['cart' => []]);

        return redirect()->route('checkout.success');
    }
}

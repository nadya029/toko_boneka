<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function show(Request $request)
    {
        $order = session('last_order');
        if (!$order) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada pesanan terbaru.');
        }

        return view('invoice', compact('order'));
    }
}

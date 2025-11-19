<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        // Sample voucher data to render the UI like the mock. Each voucher has an `id` so it can be claimed and applied.
        $vouchers = [
            ['id' => 'v1', 'discount' => '6%', 'title' => 'Diskon 6%', 'condition' => 'Untuk pesanan di atas Rp200rb', 'note' => 'Berlaku 1 hari setelah klaim'],
            ['id' => 'v2', 'discount' => '12%', 'title' => 'Diskon 12%', 'condition' => 'Untuk pesanan di atas Rp800rb', 'note' => 'Berlaku 1 hari setelah klaim'],
            ['id' => 'v3', 'discount' => '8%', 'title' => 'Diskon 8%', 'condition' => 'Untuk pesanan di atas Rp120rb', 'note' => 'Berlaku 1 hari setelah klaim'],
        ];

        $freeShip = [
            ['id' => 'fs1', 'discount' => '10%', 'title' => 'Diskon 10%', 'condition' => 'Tanpa minimum belanja', 'note' => 'Berlaku 1 hari setelah klaim'],
        ];

        return view('voucher', compact('vouchers', 'freeShip'));
    }

    public function claim(Request $request)
    {
        $id = $request->input('id');
        $all = array_merge(
            // replicate same source used in index so claim can look up details if needed
            [
                ['id' => 'v1', 'discount' => '6%', 'title' => 'Diskon 6%', 'condition' => 'Untuk pesanan di atas Rp200rb', 'note' => 'Berlaku 1 hari setelah klaim'],
                ['id' => 'v2', 'discount' => '12%', 'title' => 'Diskon 12%', 'condition' => 'Untuk pesanan di atas Rp800rb', 'note' => 'Berlaku 1 hari setelah klaim'],
                ['id' => 'v3', 'discount' => '8%', 'title' => 'Diskon 8%', 'condition' => 'Untuk pesanan di atas Rp120rb', 'note' => 'Berlaku 1 hari setelah klaim'],
            ],
            [
                ['id' => 'fs1', 'discount' => '10%', 'title' => 'Diskon 10%', 'condition' => 'Tanpa minimum belanja', 'note' => 'Berlaku 1 hari setelah klaim'],
            ]
        );

        $found = null;
        foreach ($all as $v) {
            if ($v['id'] === $id) { $found = $v; break; }
        }

        if (!$found) {
            return back()->with('error', 'Voucher tidak ditemukan');
        }

        $claimed = session('claimed_vouchers', []);
        // avoid duplicate claims
        foreach ($claimed as $c) {
            if ($c['id'] === $found['id']) {
                return back()->with('success', 'Voucher sudah diklaim');
            }
        }

        $claimed[] = array_merge($found, ['used' => false]);
        session(['claimed_vouchers' => $claimed]);

        return back()->with('success', 'Voucher berhasil diklaim');
    }
}

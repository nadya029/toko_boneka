@extends('layouts.app')

@section('content')
<style>
    .invoice-wrap { padding:20px; max-width:900px; margin:0 auto; background:#fff; border-radius:12px; box-shadow:0 3px 12px rgba(0,0,0,0.05); }
    .invoice-header { display:flex; justify-content:space-between; align-items:center; gap:12px; }
    .shop-name { font-size:20px; font-weight:900; color:#2f8a4a; }
    .invoice-meta { text-align:right; }
    .items-table { width:100%; margin-top:18px; border-collapse:collapse; }
    .items-table th, .items-table td { padding:10px 8px; border-bottom:1px solid #f1f1f1; text-align:left; }
    .total-row { font-weight:900; font-size:18px; }
    .print-row { display:flex; gap:10px; margin-top:18px; }
    .btn-print { background:#59b86a; color:#fff; padding:10px 14px; border-radius:8px; border:none; font-weight:800; }
    .btn-back { background:transparent; color:#2f8a4a; padding:10px 14px; border-radius:8px; border:1px solid rgba(0,0,0,0.06); font-weight:700; text-decoration:none; }
    @media print { .btn-print, .btn-back, .bottom-nav, .action-bar { display:none !important; } body { background:#fff; } }
</style>

<div class="container" style="padding:18px 12px 110px;">
    <div class="invoice-wrap">
        <div class="invoice-header">
            <div>
                <div class="shop-name">Toko Boneka</div>
                <div style="color:#666;font-size:13px;margin-top:6px">Alamat penjual, Kota, Provinsi</div>
                @if(!empty($order['address']))
                    <div style="margin-top:8px; font-weight:700">Alamat Pengiriman:</div>
                    <div style="color:#444; font-size:13px">{{ $order['address'] }}</div>
                @endif
            </div>
            <div class="invoice-meta">
                <div>ID Pesanan: <strong>{{ $order['id'] }}</strong></div>
                <div>Tanggal: <strong>{{ date('Y-m-d H:i', $order['id']) }}</strong></div>
                <div>Metode Bayar: <strong>{{ strtoupper($order['payment']) }}</strong></div>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($order['items'] as $it)
                    <tr>
                        <td style="vertical-align:middle">{{ $it['title'] }}</td>
                        <td>Rp{{ number_format($it['price'],0,',','.') }}</td>
                        <td>{{ $it['qty'] }}</td>
                        <td>Rp{{ number_format($it['price'] * $it['qty'],0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display:flex; justify-content:flex-end; margin-top:14px; gap:14px; align-items:center">
            <div style="text-align:right">
                <div style="color:#666">Subtotal</div>
                <div class="total-row">Rp{{ number_format($order['subtotal'] ?? $order['total'],0,',','.') }}</div>
                @if(!empty($order['voucher']))
                    <div style="color:#666; margin-top:6px">Voucher: <strong>{{ $order['voucher']['title'] }}</strong></div>
                    <div style="color:#666; margin-top:6px">Diskon: <strong>- Rp{{ number_format($order['discount'],0,',','.') }}</strong></div>
                    <div style="color:#666; margin-top:6px">Total setelah diskon</div>
                    <div class="total-row">Rp{{ number_format($order['total'],0,',','.') }}</div>
                @endif
            </div>
        </div>

        <div class="print-row">
            <button class="btn-print" onclick="window.print()">Cetak Invoice</button>
            <a href="{{ route('dashboard') }}" class="btn-back">Kembali ke Dashboard</a>
        </div>
    </div>
</div>

@endsection

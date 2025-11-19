@extends('layouts.app')

@section('content')
<style>
    .admin-wrap { padding:20px; max-width:960px; margin:0 auto; }
    .metrics { display:flex; gap:12px; flex-wrap:wrap; }
    .metric { flex:1 1 200px; background:#fff; border-radius:12px; padding:16px; box-shadow:0 2px 6px rgba(0,0,0,0.04); }
    .metric .label { color:#6b8f6b; font-weight:800; }
    .metric .value { font-size:22px; font-weight:900; margin-top:8px; }
    .section { margin-top:18px; }
    .list { background:#fff; border-radius:12px; padding:12px; box-shadow:0 2px 6px rgba(0,0,0,0.03); }
    .fav-thumb { width:64px; height:64px; object-fit:cover; border-radius:8px; }
    .row { display:flex; gap:12px; align-items:center; padding:8px 0; border-bottom:1px solid #f1f1f1; }
</style>

<div class="admin-wrap container" style="display:flex; gap:18px; padding:18px;">
    @include('admin.partials.sidebar')

    <div style="flex:1">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
            <a href="{{ route('dashboard') }}" class="back-btn" style="font-size:22px; text-decoration:none; color:#0f5132">&larr;</a>
            <h2 style="margin:0; font-weight:900; color:#0f5132">Admin Dashboard</h2>
        </div>

        <div class="metrics">
            <div class="metric">
                <div class="label">Total Produk (sample)</div>
                <div class="value">{{ $totalProducts }}</div>
            </div>
            <div class="metric">
                <div class="label">Items di Keranjang</div>
                <div class="value">{{ $cartCount }}</div>
            </div>
            <div class="metric">
                <div class="label">Voucher Diklaim</div>
                <div class="value">{{ count($claimed ?? []) }}</div>
            </div>
            <div class="metric">
                <div class="label">Favorit</div>
                <div class="value">{{ count($favoriteProducts ?? []) }}</div>
            </div>
        </div>

        <div class="section" id="orders">
            <h4 style="margin-bottom:8px">Pesanan Terakhir</h4>
            <div class="list">
                @if(empty($lastOrder))
                    <div class="text-muted">Belum ada pesanan.</div>
                @else
                    <div style="font-weight:800; margin-bottom:8px">ID: {{ $lastOrder['id'] }}</div>
                    <div style="margin-bottom:8px">Metode: {{ strtoupper($lastOrder['payment']) }}</div>
                    <div style="margin-bottom:8px">Subtotal: Rp{{ number_format($lastOrder['subtotal'] ?? $lastOrder['total'],0,',','.') }}</div>
                    @if(!empty($lastOrder['voucher']))
                        <div style="margin-bottom:8px">Voucher: {{ $lastOrder['voucher']['title'] }} (Diskon Rp{{ number_format($lastOrder['discount'],0,',','.') }})</div>
                        <div style="font-weight:900">Total: Rp{{ number_format($lastOrder['total'],0,',','.') }}</div>
                    @endif
                    <div style="margin-top:12px">Items:</div>
                    @foreach($lastOrder['items'] as $it)
                        <div class="row">
                            <img src="{{ asset($it['image']) }}" class="fav-thumb" alt="">
                            <div>
                                <div style="font-weight:800">{{ $it['title'] }}</div>
                                <div class="text-muted">Qty {{ $it['qty'] }} &middot; Rp{{ number_format($it['price'],0,',','.') }}</div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="section">
            <h4 style="margin-bottom:8px">Favorit</h4>
            <div class="list">
                @if(empty($favoriteProducts) || count($favoriteProducts) == 0)
                    <div class="text-muted">Belum ada produk favorit.</div>
                @else
                    @foreach($favoriteProducts as $fp)
                        <div class="row">
                            <img src="{{ asset($fp['image']) }}" class="fav-thumb" alt="">
                            <div style="flex:1">
                                <div style="font-weight:800">{{ $fp['title'] }}</div>
                                <div class="text-muted">Rp{{ number_format($fp['price'],0,',','.') }}</div>
                            </div>
                            <div>
                                <a href="{{ route('product.show', ['id' => $fp['id']]) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="section">
            <h4 style="margin-bottom:8px">Voucher Diklaim</h4>
            <div class="list">
                @if(empty($claimed) || count($claimed) == 0)
                    <div class="text-muted">Belum ada voucher diklaim.</div>
                @else
                    @foreach($claimed as $c)
                        <div class="row" style="align-items:flex-start">
                            <div style="flex:1">
                                <div style="font-weight:900; color:#2f8a4a">{{ $c['discount'] }}</div>
                                <div style="font-weight:800">{{ $c['title'] }}</div>
                                <div class="text-muted">{{ $c['condition'] }}</div>
                            </div>
                            <div>
                                <form method="POST" action="{{ route('vouchers.claim') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $c['id'] }}">
                                    <button class="btn btn-sm btn-outline-secondary" type="submit">Klaim lagi</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
    /* Page background already handled by layouts.app */
    .catalog-container { padding: 16px 8px 90px; }
    .search-bar { background: #fff; border-radius: 20px; padding: 8px 12px; box-shadow: none; border: none; }
    .top-actions { background: rgba(127,191,127,0.12); border-radius: 12px; padding: 12px; display:flex; gap:12px; align-items:center; }
    .action-item { flex:1; background:#E6F6E8; border-radius:10px; padding:12px; text-align:center; color:#2f8a4a; font-weight:600; }
    .action-item .bi { font-size:20px; display:block; margin-bottom:6px; }
    .product-grid { display:grid; grid-template-columns: repeat(2, 1fr); gap:14px; margin-top:14px; }
    /* Desktop: make grid responsive and ensure product cards are square */
    @media(min-width: 768px) {
        .product-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media(min-width: 1100px) {
        .product-grid { grid-template-columns: repeat(4, 1fr); }
    }
    .product-card { background: transparent; border-radius:12px; overflow:hidden; position:relative; }
        .fav-btn { position:absolute; top:10px; right:10px; width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,0.95); display:flex; align-items:center; justify-content:center; box-shadow:0 1px 3px rgba(0,0,0,0.06); border:none; }
    .thumb-wrap { background:#fff; border-radius:12px; padding:8px; }
    .product-thumb { width:100%; aspect-ratio:1/1; height:auto; object-fit:cover; display:block; border-radius:8px; }
    /* CartPlus - adapted to be positioned relative to the product card */
    /* Original snippet from user:
       position: absolute;
       width: 16px;
       height: 15px;
       left: 101px;
       top: 780px;
    */
    .cart-plus {
        /* tighten size to match original spec and sit close to price */
        position: relative;
        width: 16px;
        height: 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border-radius: 4px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        color: #2f8a4a;
        font-size: 11px;
        border: none;
        padding: 0;
        margin-left: 2px; /* small nudge closer to the price */
        cursor: pointer;
    }
    .product-meta { display:flex; align-items:center; justify-content:space-between; gap:6px; }
    .product-price { display:flex; align-items:center; gap:4px; }
    .product-info { background: transparent; padding:6px 4px; }
    .product-title { font-size:14px; color:#2f8a4a; margin:6px 0 4px; }
    .product-price { font-weight:700; color:#e53935; }
    .badge-sale { position: absolute; left:8px; top:8px; background:#ffd54f; color:#000; padding:4px 8px; border-radius:8px; font-size:12px; }
    .card-hero { background: linear-gradient(180deg,#e7f7ea,#dff9df); border-radius:18px; padding:12px; }
    /* bottom nav */
    .bottom-nav { position:fixed; left:0; right:0; bottom:0; height:60px; background: transparent; display:flex; justify-content:space-around; align-items:center; border-top:1px solid rgba(0,0,0,0.04); }
    .nav-btn { background:#fff; width:46px; height:46px; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#2f8a4a; box-shadow:0 1px 3px rgba(0,0,0,0.06); }
    .see-more { text-align:center; margin-top:10px; color:#2f8a4a; font-weight:600; text-decoration:underline; }
    .search-row { display:flex; gap:8px; align-items:center; }
    .search-input { flex:1; border-radius:20px; padding:10px 14px; border:none; background:#fff; }
</style>

<div class="catalog-container container">
    <div class="card-hero mb-3">
        <div class="search-row mb-3">
            <form method="GET" action="{{ route('dashboard') }}" class="d-flex w-100">
                <input name="q" class="search-input" placeholder="Cari Produk" value="{{ request('q') }}" />
                <button type="submit" class="btn btn-light ms-2"><i class="bi bi-search"></i></button>
            </form>
            <button class="btn btn-light ms-2"><i class="bi bi-camera"></i></button>
            <a class="btn btn-light ms-2" href="{{ route('cart') }}"><i class="bi bi-cart3"></i></a>
        </div>

        <div class="top-actions mb-3">
            <a href="{{ route('flash.sale') }}" class="action-item" role="button"><i class="bi bi-lightning-charge-fill"></i>Flash Sale</a>
            <a href="{{ route('vouchers') }}" class="action-item" role="button"><i class="bi bi-percent"></i>Voucher</a>
            <div class="action-item"><i class="bi bi-truck"></i>Gratis Ongkir</div>
        </div>
    </div>

    <div class="mb-2 text-muted">Menampilkan {{ count($products) }} produk</div>
    <div class="product-grid">
        @foreach($products as $i => $product)
            <div class="product-card">
                <div style="position:relative">
                        @php $prodId = $product['id'] ?? $i; $isFav = in_array($prodId, session('favorites', [])); @endphp
                        <form method="POST" action="{{ route('favorite.toggle') }}" style="position:absolute; z-index:5; right:0;">
                            @csrf
                            <input type="hidden" name="id" value="{{ $prodId }}">
                            <button type="submit" class="fav-btn" title="Tambah ke Favorit">
                                @if($isFav)
                                    <i class="bi bi-heart-fill" style="color:#e53935"></i>
                                @else
                                    <i class="bi bi-heart" style="color:#2f8a4a"></i>
                                @endif
                            </button>
                        </form>
                    @if(!empty($product['sale']) && $product['sale'])
                  
                    @endif
                    <a href="{{ route('product.show', ['id' => $product['id'] ?? $i]) }}" style="display:block;color:inherit;text-decoration:none">
                        <div class="thumb-wrap">
                            <img src="{{ asset($product['image']) }}" alt="{{ $product['title'] }}" class="product-thumb">
                        </div>
                    </a>
                    <!-- overlay info on desktop to keep card as a square -->
                    <div class="product-info" style="position:absolute; left:0; right:0; bottom:0; padding:10px; background:linear-gradient(0deg, rgba(255,255,255,0.95), rgba(255,255,255,0.6));">
                        <a href="{{ route('product.show', ['id' => $product['id'] ?? $i]) }}" style="color:inherit;text-decoration:none">
                            <div class="product-title">{{ $product['title'] }}</div>
                        </a>
                        <div class="product-meta">
                            <div class="product-price">Rp{{ number_format($product['price'], 0, ',', '.') }}</div>
                            <form method="POST" action="{{ route('cart.add') }}" style="display:inline-block; margin:0;">
                                @csrf
                                <input type="hidden" name="id" value="{{ $product['id'] ?? $i }}">
                                <input type="hidden" name="title" value="{{ $product['title'] }}">
                                <input type="hidden" name="price" value="{{ $product['price'] }}">
                                <input type="hidden" name="image" value="{{ $product['image'] }}">
                                <button type="submit" class="cart-plus" aria-label="Tambah ke keranjang"><i class="bi bi-cart3"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="see-more"><a href="#">Lihat Produk Lengkap</a></div>

    {{-- Favorites section: shows products that user favorited (stored in session) --}}
    @php
        $favIds = session('favorites', []);
        $favProducts = array_values(array_filter($products, function($p) use ($favIds) {
            return in_array($p['id'] ?? null, $favIds);
        }));
    @endphp

    <div id="favorites" style="margin-top:18px">
        <h5 style="margin-bottom:10px; font-weight:800; color:#2f8a4a">Favorit Kamu</h5>
        @if(count($favProducts) > 0)
            <div style="display:flex; gap:12px; overflow-x:auto; padding-bottom:8px;">
                @foreach($favProducts as $fp)
                    <div style="min-width:140px; background:#fff; border-radius:12px; padding:8px; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
                        <a href="{{ route('product.show', ['id' => $fp['id']]) }}" style="text-decoration:none;color:inherit; display:block">
                            <img src="{{ asset($fp['image']) }}" style="width:100%; height:100px; object-fit:cover; border-radius:8px;" alt="{{ $fp['title'] }}">
                            <div style="font-weight:700; margin-top:8px; font-size:13px">{{ $fp['title'] }}</div>
                            <div style="color:#e53935; font-weight:800; margin-top:6px">Rp{{ number_format($fp['price'],0,',','.') }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div style="padding:12px; background:rgba(0,0,0,0.02); border-radius:10px; color:#666">Belum ada produk favorit. Tekan ikon hati pada produk untuk menambahkannya ke favorit.</div>
        @endif
    </div>
</div>

@php $favCount = count(session('favorites', [])); @endphp
<div class="bottom-nav">
    <a href="#" class="nav-btn"><i class="bi bi-house-fill"></i></a>
    <a href="#favorites" class="nav-btn" style="position:relative">
        <i class="bi {{ $favCount ? 'bi-heart-fill' : 'bi-heart' }}"></i>
        @if($favCount > 0)
            <span style="position:absolute; top:-6px; right:-6px; background:#e53935; color:#fff; border-radius:10px; padding:2px 6px; font-size:11px; font-weight:800;">{{ $favCount }}</span>
        @endif
    </a>
    <a href="#" class="nav-btn"><i class="bi bi-person"></i></a>
</div>

@endsection

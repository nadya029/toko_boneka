@extends('layouts.app')

@section('content')
<style>
    /* Mobile-first sizing for product detail */
    .product-page { padding: 14px; padding-bottom:110px; max-width:720px; margin:0 auto; }
    .hero-img { width:100%; border-radius:12px; object-fit:cover; height: calc(72vw); }
    .price-row { display:flex; align-items:center; justify-content:space-between; margin-top:10px; }
    .price-left { display:flex; align-items:center; gap:10px; }
    .price { color:#e53935; font-weight:800; font-size:20px; }
    .sold { color:#666; font-weight:700; font-size:12px; }
    .title { font-size:18px; font-weight:800; margin-top:6px; color:#111; }
    .rating { display:flex; align-items:center; gap:8px; margin-top:6px; color:#ffb300; font-size:13px; }
    .badge-row { margin-top:10px; background:#f8f9f8; padding:10px; border-radius:8px; display:flex; align-items:center; gap:10px; font-size:13px; }
    .section { margin-top:14px; }
    .section h4 { margin-bottom:8px; font-size:14px; }
    .detail-table { background:#fff; padding:10px; border-radius:8px; }
    .detail-row { display:flex; justify-content:space-between; padding:8px 4px; border-bottom:1px solid #f1f1f1; font-size:13px }
    .detail-row:last-child { border-bottom: none; }
    .desc { color:#333; line-height:1.6; font-size:13px }

    /* bottom action bar - compact on mobile */
    .action-bar { position:fixed; left:0; right:0; bottom:0; display:flex; height:64px; background:#ecf9ef; align-items:center; padding:8px; gap:8px; }
    .action-icon { width:52px; height:52px; background:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; box-shadow:0 1px 4px rgba(0,0,0,0.06); }
    .buy-btn { flex:1; height:52px; background:#59b86a; color:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:17px; }

    /* Larger screens: reduce image height ratio and increase font sizes */
    @media(min-width:768px){
        .product-page { padding:20px; }
        .hero-img { height:420px; }
        .price { font-size:24px; }
        .title { font-size:20px; }
        .buy-btn { height:56px; font-size:18px; }
    }
    @media(min-width:1100px){
        .hero-img { height:520px; }
    }
    .back-btn { display:inline-block; background:transparent; border:1px solid rgba(0,0,0,0.06); padding:8px 12px; border-radius:8px; color:#0f5132; text-decoration:none; font-weight:700; margin-bottom:8px; }
</style>

<div class="product-page container">
    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
        <a href="{{ url()->previous() }}" class="back-btn" aria-label="Kembali">&larr; Kembali</a>
        @if(optional(auth()->user())->role === 'admin')
            <a href="{{ route('admin.products.edit', ['id' => $product['id']]) }}" class="btn btn-sm btn-outline-primary" style="height:36px; align-self:flex-start;">Edit Produk</a>
        @endif
    </div>

    <img src="{{ asset($product['image']) }}" alt="{{ $product['title'] }}" class="hero-img">

    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
        <div>
            <div class="price">Rp{{ number_format($product['price'],0,',','.') }}</div>
            <div class="sold">{{ $product['sold'] ?? '0' }} TERJUAL ♡</div>
        </div>
        <div style="text-align:right; display:flex; gap:8px; align-items:center;">
            @php $isFav = in_array($product['id'], session('favorites', [])); @endphp
            <form method="POST" action="{{ route('favorite.toggle') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $product['id'] }}">
                <button class="btn btn-light" aria-label="Wishlist" style="display:inline-flex;align-items:center;justify-content:center;">
                    @if($isFav)
                        <i class="bi bi-heart-fill" style="color:#e53935"></i>
                    @else
                        <i class="bi bi-heart" style="color:#2f8a4a"></i>
                    @endif
                </button>
            </form>
        </div>
    </div>

    <div class="title">{{ $product['title'] }}</div>
    <div class="rating">&#9733; 4.9 <span style="color:#666;font-weight:700">(100)</span></div>

    <div class="badge-row">
        <div style="font-weight:700"><i class="bi bi-card-checklist" style="margin-right:8px"></i>Bayar di tempat</div>
        <div style="color:#666">| Bebas pengembalian Barang</div>
    </div>

    <div class="section">
        <h4>Tentang Produk ini</h4>
        <div class="detail-table">
            <div class="detail-row"><div><strong>Detail</strong></div><div></div></div>
            <div class="detail-row"><div>Merek</div><div>Dreamy Dolls</div></div>
            <div class="detail-row" style="padding-top:12px;padding-bottom:12px;">
                <div colspan="2" class="desc">{{ $product['description'] ?? 'Tidak ada deskripsi produk.' }}</div>
            </div>
        </div>
    </div>

    <!-- Buy button placed under the product detail text as requested -->
    <div class="section" style="margin-top:14px;">
        <form method="POST" action="{{ route('cart.add') }}">
            @csrf
            <input type="hidden" name="id" value="{{ $product['id'] }}">
            <input type="hidden" name="title" value="{{ $product['title'] }}">
            <input type="hidden" name="price" value="{{ $product['price'] }}">
            <input type="hidden" name="image" value="{{ $product['image'] }}">
            <button type="submit" class="buy-btn" style="width:100%;">Beli Sekarang</button>
        </form>
    </div>
</div>

<!-- Bottom action bar: only icons (buy button moved into page content) -->
<div class="action-bar">
    <div class="action-icon"><i class="bi bi-chat-dots" style="font-size:22px;color:#333"></i></div>
    <div class="action-icon"><a href="{{ route('cart') }}" style="display:block;width:100%;height:100%;align-items:center;justify-content:center;display:flex;color:inherit;text-decoration:none"><i class="bi bi-cart3" style="font-size:22px;color:#333"></i></a></div>
</div>

@endsection

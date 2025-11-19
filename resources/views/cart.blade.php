@extends('layouts.app')

@section('content')
<style>
    body { background: #e8f5e9; }
    .cart-page { padding: 20px; min-height: 80vh; }
    .cart-header { display:flex; align-items:center; gap:12px; margin-bottom:20px; }
    .cart-back { font-size:28px; font-weight:700; color:#0f5132; text-decoration:none; }
    .cart-title { font-size:24px; font-weight:800; color:#0f5132; }

    .cart-list { display:flex; flex-direction:column; gap:18px; }
    .cart-item { background:#fff; border-radius:30px; padding:12px; display:flex; gap:12px; align-items:center; box-shadow:0 2px 6px rgba(0,0,0,0.03); position:relative; }
    .cart-thumb { width:96px; height:96px; border-radius:14px; object-fit:cover; }
    .cart-item-info { flex:1; }
    .cart-item-title { font-weight:700; color:#0f5132; margin-bottom:6px; }
    .cart-price { color:#e53935; font-weight:800; }

    .qty-controls { display:flex; align-items:center; gap:10px; margin-top:6px; }
    .qty-btn { width:36px; height:36px; border-radius:18px; display:inline-flex; align-items:center; justify-content:center; border:none; cursor:pointer; }
    .qty-dec { background:#82c28b; color:#fff; }
    .qty-inc { background:#000; color:#fff; }
    .qty-value { min-width:28px; text-align:center; font-weight:700; }

    .remove-btn { background:transparent; border:1px solid rgba(0,0,0,0.08); padding:6px 8px; border-radius:8px; }

    .checkout-bar { position:fixed; left:16px; right:16px; bottom:18px; background:transparent; display:flex; justify-content:center; }
    .checkout-btn { width:100%; max-width:900px; background:#6aa765; color:#fff; padding:18px; border-radius:40px; font-size:20px; font-weight:700; border:none; }

    @media(min-width:900px){
        .cart-item { padding:18px; }
        .cart-thumb { width:120px; height:120px; }
        .cart-title { font-size:28px; }
    }
</style>

<div class="cart-page container">
    <div class="cart-header">
        <a href="{{ route('dashboard') }}" class="cart-back">&larr;</a>
        <div class="cart-title">Keranjang</div>
    </div>

    <div class="cart-list">
        @if(empty($cart) || count($cart) == 0)
            <div class="text-muted">Keranjang kosong.</div>
        @else
            @foreach($cart as $item)
                <div class="cart-item">
                    <form method="POST" action="{{ route('cart.remove') }}" class="remove-form" style="position:absolute; right:12px; top:12px;">
                        @csrf
                        <input type="hidden" name="id" value="{{ $item['id'] }}">
                        <button type="submit" class="remove-btn">&times;</button>
                    </form>

                    <div>
                        <input type="checkbox" class="item-checkbox" name="selected[]" value="{{ $item['id'] }}" checked data-price="{{ $item['price'] }}" data-qty="{{ $item['qty'] }}">
                    </div>
                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="cart-thumb">
                    <div class="cart-item-info">
                        <div class="cart-item-title">{{ $item['title'] }}</div>
                        <div class="cart-price">Rp{{ number_format($item['price'],0,',','.') }}</div>

                        <div class="qty-controls">
                            <form method="POST" action="{{ route('cart.update') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <input type="hidden" name="qty" value="{{ max(0, $item['qty'] - 1) }}">
                                <button type="submit" class="qty-btn qty-dec">&minus;</button>
                            </form>

                            <div class="qty-value">{{ $item['qty'] }}</div>

                            <form method="POST" action="{{ route('cart.update') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                <button type="submit" class="qty-btn qty-inc">+</button>
                            </form>

                            
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

    <div class="checkout-bar">
    <div style="width:100%; max-width:900px; display:flex; gap:12px; align-items:center;">
        <div style="flex:1; display:flex; align-items:center; gap:12px;">
            <div style="font-weight:700; color:#0f5132;">Total:</div>
            <div id="cart-total" style="font-weight:900; color:#e53935; font-size:18px;">Rp{{ number_format($total ?? 0,0,',','.') }}</div>
        </div>
        <div style="flex:0 0 260px;">
            <a href="{{ route('checkout') }}" class="checkout-btn">Checkout</a>
        </div>
    </div>
</div>

<script>
    // Update total when checkboxes are toggled (client-side only)
    (function(){
        const boxes = document.querySelectorAll('.item-checkbox');
        const totalEl = document.getElementById('cart-total');

        function parseIntSafe(v){ return parseInt(v) || 0; }

        function formatRupiah(num){
            return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
        }

        function recalc(){
            let sum = 0;
            boxes.forEach(b => {
                if(b.checked){
                    const price = parseIntSafe(b.getAttribute('data-price'));
                    const qty = parseIntSafe(b.getAttribute('data-qty'));
                    sum += price * qty;
                }
            });
            totalEl.textContent = formatRupiah(sum);
        }

        boxes.forEach(b => b.addEventListener('change', recalc));
        // in case dynamic updates later
        window.recalcCartTotal = recalc;
    })();
</script>

@endsection

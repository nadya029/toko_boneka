@extends('layouts.app')

@section('content')
<style>
    body { background: #e8f5e9; }
    .checkout-container { padding: 24px; min-height:80vh; }

    .back-row { display:flex; align-items:center; gap:12px; margin-bottom:18px; }
    .back-row a { font-size:28px; font-weight:800; color:#0f5132; text-decoration:none; }
    .checkout-title { font-size:22px; font-weight:900; color:#0f5132; }

    .product-card { background:#fff; border-radius:28px; padding:12px; display:flex; gap:16px; align-items:center; position:relative; box-shadow:0 2px 6px rgba(0,0,0,0.03); }
    .product-thumb { width:110px; height:110px; object-fit:cover; border-radius:16px; }
    .product-info { flex:1; }
    .product-title { font-weight:800; color:#0f5132; font-size:18px; margin-bottom:6px; }
    .product-price { color:#e53935; font-weight:900; font-size:18px; }

    .qty-controls { display:flex; align-items:center; gap:12px; margin-top:8px; }
    .qty-btn { width:36px; height:36px; border-radius:18px; display:inline-flex; align-items:center; justify-content:center; border:none; cursor:pointer; }
    .qty-dec { background:#82c28b; color:#fff; }
    .qty-inc { background:#000; color:#fff; }

    .close-btn { position:absolute; right:12px; top:12px; border:1px solid rgba(0,0,0,0.08); background:transparent; width:36px; height:36px; border-radius:8px; }

    .section-row { background:#fff; border-radius:18px; padding:12px 16px; display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:14px; }
    .section-left { display:flex; align-items:center; gap:12px; }
    .section-label { font-weight:700; color:#0f5132; }
    .section-icon { font-size:18px; color:rgba(0,0,0,0.5); }

    .voucher-btn { margin-top:14px; background:#fff; border-radius:18px; padding:12px; display:flex; justify-content:center; align-items:center; font-weight:800; color:#0f5132; }

    .total-bar { margin-top:24px; background:#fff; border-radius:28px; padding:10px 18px; text-align:center; font-weight:800; color:#0f5132; }
    .total-amount { color:#000; font-weight:900; font-size:16px; }

    .checkout-action { margin-top:18px; display:flex; justify-content:center; }
    .checkout-btn { width:100%; max-width:900px; background:#6aa765; color:#fff; padding:18px; border-radius:40px; font-size:20px; font-weight:700; border:none; }

    @media(min-width:900px){
        .product-thumb { width:140px; height:140px; }
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="checkout-container container">
    <div class="back-row">
        <a href="{{ route('cart') }}">&larr;</a>
        <div class="checkout-title">Keranjang</div>
    </div>

    @if(empty($cart) || count($cart) == 0)
        <div class="text-muted">Keranjang kosong.</div>
    @else
        @foreach($cart as $item)
            <div class="product-card">
                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="product-thumb">
                <div class="product-info">
                    <div class="product-title">{{ $item['title'] }}</div>
                    <div class="product-price">Rp{{ number_format($item['price'],0,',','.') }}</div>
                    <div class="qty-controls">
                        <form method="POST" action="{{ route('cart.update') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                            <input type="hidden" name="qty" value="{{ max(0, $item['qty'] - 1) }}">
                            <button type="submit" class="qty-btn qty-dec">&minus;</button>
                        </form>

                        <div style="font-weight:800;">{{ $item['qty'] }}</div>

                        <form method="POST" action="{{ route('cart.update') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                            <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                            <button type="submit" class="qty-btn qty-inc">+</button>
                        </form>
                    </div>
                </div>

                <form method="POST" action="{{ route('cart.remove') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                    <button type="submit" class="close-btn">&times;</button>
                </form>
            </div>
        @endforeach

        <div class="section-row" style="align-items:stretch; gap:12px;">
            <div style="flex:1;">
                <div style="display:flex; gap:10px; align-items:center;">
                    <i class="bi bi-geo-alt-fill section-icon"></i>
                    <div style="flex:1">
                        <div class="section-label">Alamat Pengiriman</div>
                        <input id="address-input" name="address_visual" type="text" class="form-control" style="margin-top:6px; border:none; padding:8px 10px; border-radius:12px; background:#f7f7f7;" value="{{ old('address', $address ?? 'Jalan Mawar No. 123, Jakarta') }}">
                    </div>
                </div>
            </div>
            <div style="display:flex; align-items:center;">
                <i class="bi bi-pencil-square section-icon" title="Ubah alamat"></i>
            </div>
        </div>


        <div class="section-row payment-row" id="payment-row" role="button" aria-expanded="false">
            <div class="section-left">
                <i class="bi bi-credit-card section-icon"></i>
                <div>
                        <div class="section-label">Pilih Pembayaran</div>
                        <div id="payment-selected" class="text-muted" style="font-size:13px;">Pilih Pembayaran</div>
                    </div>
            </div>
            <div><i id="payment-toggle-icon" class="bi bi-chevron-down section-icon"></i></div>
        </div>

            <div id="payment-list" style="display:none; margin-top:10px;">
            <form id="payment-form">
                    <label class="section-row payment-option" data-value="cod">
                    <div class="section-left">
                            <i class="bi bi-cash-stack section-icon" style="font-size:20px;"></i>
                        <div>
                            <div class="section-label">Cash On Delivery</div>
                            <div class="text-muted">Bayar di tempat</div>
                        </div>
                    </div>
                        <input type="radio" name="payment" value="cod" style="display:none;">
                </label>

                <label class="section-row payment-option" data-value="dana">
                    <div class="section-left">
                        <img src="{{ asset('images/dana.png') }}" alt="DANA" style="width:44px; height:24px; object-fit:contain; margin-right:6px; background:#fff; padding:2px; border-radius:4px;">
                        <div>
                            <div class="section-label">Dana</div>
                            <div class="text-muted">Bayar via DANA</div>
                        </div>
                    </div>
                    <input type="radio" name="payment" value="dana" style="display:none;">
                </label>
            </form>
        </div>

        <div class="section-row" id="voucher-row" role="button" aria-expanded="false">
            <div class="section-left">
                <i class="bi bi-ticket-fill section-icon"></i>
                <div>
                    <div class="section-label">Pakai Voucher</div>
                    <div id="voucher-selected" class="text-muted" style="font-size:13px;">Pilih Voucher</div>
                </div>
            </div>
            <div><i id="voucher-toggle-icon" class="bi bi-chevron-down section-icon"></i></div>
        </div>

        <div id="voucher-list" style="display:none; margin-top:10px;">
            @if(!empty($claimed) && count($claimed))
                <form id="voucher-form">
                    @foreach($claimed as $c)
                        @php $pct = floatval(str_replace('%','', $c['discount'] ?? '0')); @endphp
                        <label class="section-row" data-id="{{ $c['id'] }}" data-pct="{{ $pct }}">
                            <div class="section-left">
                                <div style="font-weight:900; color:#2f8a4a; min-width:90px">{{ $c['discount'] }}</div>
                                <div>
                                    <div class="section-label">{{ $c['title'] }}</div>
                                    <div class="text-muted">{{ $c['condition'] }}</div>
                                </div>
                            </div>
                            <input type="radio" name="voucher" value="{{ $c['id'] }}" style="display:none;">
                        </label>
                    @endforeach
                </form>
            @else
                <div class="text-muted">Belum ada voucher diklaim.</div>
            @endif
        </div>

        <div id="discount-row" style="display:none; margin-top:8px; text-align:right;">
            <div style="color:#666">Diskon: <strong id="discount-amount">- Rp0</strong></div>
        </div>

        <div class="total-bar">Total Pembayaran <span class="total-amount" id="total-amount">Rp{{ number_format($total ?? 0,0,',','.') }}</span></div>

        <!-- Checkout submit form (separate so we don't nest forms for qty/remove) -->
        <form id="checkout-submit-form" method="POST" action="{{ route('checkout.process') }}">
            @csrf
            <input type="hidden" name="payment" id="checkout-payment" value="">
            <input type="hidden" name="voucher_id" id="checkout-voucher" value="">
            <input type="hidden" name="address" id="checkout-address" value="{{ old('address', $address ?? 'Jalan Mawar No. 123, Jakarta') }}">
        </form>

        <div class="checkout-action">
            <button type="button" class="checkout-btn" id="checkout-submit-btn">Checkout</button>
        </div>
    @endif

</div>

@endsection

@push('scripts')
<script>
    (function(){
        const paymentRow = document.getElementById('payment-row');
        const paymentList = document.getElementById('payment-list');
        const toggleIcon = document.getElementById('payment-toggle-icon');
        const paymentSelected = document.getElementById('payment-selected');

        function togglePayment(){
            const isOpen = paymentList.style.display === 'block';
            paymentList.style.display = isOpen ? 'none' : 'block';
            paymentRow.setAttribute('aria-expanded', !isOpen);
            toggleIcon.classList.toggle('bi-chevron-up', !isOpen);
            toggleIcon.classList.toggle('bi-chevron-down', isOpen);
        }

        paymentRow.addEventListener('click', togglePayment);

        // Select option behavior
        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function(){
                const val = option.getAttribute('data-value');
                // set hidden radio
                option.querySelector('input[type="radio"]').checked = true;
                // update summary text
                const label = option.querySelector('.section-label').textContent.trim();
                const subtitle = option.querySelector('.text-muted')?.textContent.trim() || '';
                paymentSelected.textContent = subtitle || label;
                // close list
                paymentList.style.display = 'none';
                paymentRow.setAttribute('aria-expanded', false);
                toggleIcon.classList.remove('bi-chevron-up');
                toggleIcon.classList.add('bi-chevron-down');
            });
        });
        
        // Voucher toggle and selection
        const voucherRow = document.getElementById('voucher-row');
        const voucherList = document.getElementById('voucher-list');
        const voucherToggleIcon = document.getElementById('voucher-toggle-icon');
        const voucherSelected = document.getElementById('voucher-selected');
        const checkoutVoucherInput = document.getElementById('checkout-voucher');
        const totalAmountNode = document.getElementById('total-amount');

        if (voucherRow) {
            voucherRow.addEventListener('click', function(){
                const isOpen = voucherList.style.display === 'block';
                voucherList.style.display = isOpen ? 'none' : 'block';
                voucherRow.setAttribute('aria-expanded', !isOpen);
                voucherToggleIcon.classList.toggle('bi-chevron-up', !isOpen);
                voucherToggleIcon.classList.toggle('bi-chevron-down', isOpen);
            });
        }

        // subtotal (server-side value) used for client-side preview
        const subtotal = {{ $total ?? 0 }};
        const discountRow = document.getElementById('discount-row');
        const discountAmountNode = document.getElementById('discount-amount');

        function formatRupiah(num){
            return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        document.querySelectorAll('#voucher-list .section-row').forEach(label => {
            label.addEventListener('click', function(){
                const id = label.getAttribute('data-id');
                const pct = parseFloat(label.getAttribute('data-pct') || '0');
                // mark radio
                const radio = label.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
                // set hidden field
                if (checkoutVoucherInput) checkoutVoucherInput.value = id;
                // update selected display
                const title = label.querySelector('.section-label')?.textContent || id;
                voucherSelected.textContent = title;
                // close list
                voucherList.style.display = 'none';
                voucherRow.setAttribute('aria-expanded', false);
                voucherToggleIcon.classList.remove('bi-chevron-up');
                voucherToggleIcon.classList.add('bi-chevron-down');

                // compute discount and update total preview
                if (pct > 0) {
                    const discount = Math.round(subtotal * (pct / 100));
                    const finalTotal = Math.max(0, subtotal - discount);
                    if (discountRow && discountAmountNode) {
                        discountAmountNode.textContent = '-' + formatRupiah(discount);
                        discountRow.style.display = 'block';
                    }
                    const totalNode = document.getElementById('total-amount');
                    if (totalNode) totalNode.textContent = formatRupiah(finalTotal);
                } else {
                    // no pct -> reset
                    if (discountRow && discountAmountNode) {
                        discountAmountNode.textContent = '- Rp0';
                        discountRow.style.display = 'none';
                    }
                    const totalNode = document.getElementById('total-amount');
                    if (totalNode) totalNode.textContent = formatRupiah(subtotal);
                }
            });
        });
        
        // Checkout submit handler: read selected payment and submit the hidden form
        const checkoutBtn = document.getElementById('checkout-submit-btn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', function(){
                // find checked payment radio
                const checked = document.querySelector('input[name="payment"]:checked');
                if (!checked) {
                    alert('Pilih metode pembayaran terlebih dahulu');
                    // optionally open payment list
                    paymentList.style.display = 'block';
                    paymentRow.setAttribute('aria-expanded', true);
                    toggleIcon.classList.remove('bi-chevron-down');
                    toggleIcon.classList.add('bi-chevron-up');
                    return;
                }
                const val = checked.value;
                document.getElementById('checkout-payment').value = val;
                // ensure address from visible input is propagated to hidden field
                const addr = document.getElementById('address-input')?.value || '';
                const addrHidden = document.getElementById('checkout-address');
                if (addrHidden) addrHidden.value = addr;
                document.getElementById('checkout-submit-form').submit();
            });
        }
    })();
</script>
@endpush

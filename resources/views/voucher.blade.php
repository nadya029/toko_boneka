@extends('layouts.app')

@section('content')
<style>
    body { background:#eaf9ef; }
    .voucher-page { padding:20px; padding-bottom:120px; max-width:720px; margin:0 auto; }

    /* Large back arrow like mock */
    .back-row { display:flex; align-items:center; gap:12px; margin-bottom:8px; }
    .back-btn { display:inline-flex; align-items:center; justify-content:center; width:44px; height:44px; border-radius:12px; background:transparent; border:none; font-size:26px; color:#0f5132; text-decoration:none; }
    .page-title { font-size:28px; font-weight:900; color:#0f5132; margin-left:4px; }

    .section-title { margin-top:18px; font-weight:800; font-size:16px; color:#0f5132; margin-bottom:8px; }

    /* Voucher card layout to match mock */
    .voucher-card { display:flex; gap:18px; align-items:center; background:#e6f8ec; border-radius:20px; padding:14px; margin-top:14px; box-shadow:none; }
    .voucher-left { min-width:150px; padding:18px 12px; background:#eaf9ef; border-radius:14px; text-align:center; display:flex; align-items:center; justify-content:center; }
    .voucher-left .big { font-size:26px; font-weight:900; color:#2f8a4a; }

    /* vertical divider between left and right columns */
    .voucher-divider { width:1px; background:rgba(47,138,74,0.12); height:68px; margin:0 8px; border-radius:2px; }

    .voucher-right { flex:1; display:flex; flex-direction:column; gap:8px; }
    .voucher-right .cond { font-weight:800; color:#0f5132; font-size:15px; }
    .voucher-right .note { color:#7b7b7b; font-size:13px; }
    .claim-btn { align-self:flex-end; background:#59b86a; color:#fff; padding:10px 18px; border-radius:24px; font-weight:800; border:none; }

    @media(min-width:900px){
        .voucher-left { min-width:220px; }
        .voucher-left .big { font-size:32px; }
    }

</style>

<div class="voucher-page container">
    <div class="back-row">
        <a href="{{ route('dashboard') }}" class="back-btn" aria-label="Kembali">←</a>
        <div class="page-title">Pusat Voucher</div>
    </div>

    <div class="section-title">Voucher Xtra ({{ count($vouchers) }})</div>

    @foreach($vouchers as $v)
        <div class="voucher-card">
            <div class="voucher-left">
                <div class="big">{{ $v['discount'] ?? $v['title'] }}</div>
            </div>
            <div class="voucher-divider" aria-hidden="true"></div>
            <div class="voucher-right">
                <div class="cond">{{ $v['condition'] }}</div>
                <div class="note">{{ $v['note'] }}</div>
                <form method="POST" action="{{ route('vouchers.claim') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $v['id'] }}">
                    <button class="claim-btn" type="submit">Klaim</button>
                </form>
            </div>
        </div>
    @endforeach

    <div class="section-title">Gratis Ongkir ({{ count($freeShip) }})</div>

    @foreach($freeShip as $f)
        <div class="voucher-card">
            <div class="voucher-left">
                <div class="big">{{ $f['discount'] ?? $f['title'] }}</div>
            </div>
            <div class="voucher-divider" aria-hidden="true"></div>
            <div class="voucher-right">
                <div class="cond">{{ $f['condition'] }}</div>
                <div class="note">{{ $f['note'] }}</div>
                <form method="POST" action="{{ route('vouchers.claim') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $f['id'] }}">
                    <button class="claim-btn" type="submit">Klaim</button>
                </form>
            </div>
        </div>
    @endforeach

</div>

@endsection

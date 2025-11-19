@extends('layouts.app')

@section('content')
<style>
    body { background: #e8f5e9; }
    .flash-container { padding: 24px; }
    .back-link { display:flex; align-items:center; gap:10px; font-weight:700; font-size:24px; color:#0f5132; margin-bottom:18px; }
    .flash-header { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; }
    .page-title { font-size:28px; font-weight:900; color:#0f5132; }
    .subtitle { font-family:monospace; letter-spacing:2px; color:#0f5132; opacity:0.9; margin-top:4px; font-size:14px; }
    .back-btn { background:transparent; border:1px solid rgba(0,0,0,0.06); padding:8px 12px; border-radius:8px; color:#0f5132; text-decoration:none; font-weight:700; }
    .flash-list { display:flex; flex-direction:column; gap:28px; }
    .flash-item { display:flex; gap:18px; align-items:flex-start; background:transparent; }
    .flash-thumb { width:180px; height:180px; object-fit:cover; border-radius:8px; background:#fff; padding:6px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); }
    .flash-info { flex:1; }
    .flash-title { font-size:20px; font-weight:800; margin-bottom:6px; color:#0f5132; }
    .flash-meta { display:flex; gap:12px; align-items:center; margin-bottom:8px; }
    .timer { background:#000; color:#fff; font-weight:700; padding:6px 10px; border-radius:6px; font-family:monospace; }
    .badge { background:#ff7a66; color:#fff; padding:4px 8px; border-radius:8px; font-size:12px; }
    .progress-bar { height:12px; border-radius:8px; background:linear-gradient(90deg,#ffd6cb,#ff7a66); width:320px; box-shadow:inset 0 1px rgba(255,255,255,0.2); }
    .price-box { margin-top:12px; background:rgba(0,0,0,0.03); padding:12px; border-radius:10px; display:inline-block; }
    .new-price { color:#e53935; font-weight:800; font-size:20px; }
    .old-price { color:#9e9e9e; text-decoration:line-through; margin-left:8px; }

    @media(min-width:900px){
        .flash-thumb { width:220px; height:220px; }
        .progress-bar { width:420px; }
    }
</style>

<div class="flash-container container">
    <div class="flash-header">
        <div>
            <div class="page-title">Flash Sale</div>
            <div class="subtitle">(GRAB IT FAST!)</div>
        </div>
        <a href="{{ url()->previous() }}" class="back-btn" aria-label="Kembali">&larr; Kembali</a>
    </div>

    <div class="flash-list">
        @foreach($products as $p)
            <div class="flash-item">
                @php $isFav = in_array($p['id'], session('favorites', [])); @endphp
                <div style="position:relative">
                    <form method="POST" action="{{ route('favorite.toggle') }}" style="position:absolute; right:10px; top:10px; z-index:5;">
                        @csrf
                        <input type="hidden" name="id" value="{{ $p['id'] }}">
                        <button class="fav-btn" type="submit" style="width:36px;height:36px;border-radius:8px;background:#fff;border:none;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 3px rgba(0,0,0,0.06);">
                            @if($isFav)
                                <i class="bi bi-heart-fill" style="color:#e53935"></i>
                            @else
                                <i class="bi bi-heart" style="color:#2f8a4a"></i>
                            @endif
                        </button>
                    </form>
                    <a href="{{ route('product.show', ['id' => $p['id']]) }}" style="display:block;text-decoration:none;color:inherit">
                        <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}" class="flash-thumb">
                    </a>
                </div>
                <div class="flash-info">
                    <div class="flash-meta">
                        <div class="badge">[Flash Sale]</div>
                        <div class="timer">{{ $p['timer'] }}</div>
                    </div>

                    <a href="{{ route('product.show', ['id' => $p['id']]) }}" style="text-decoration:none;color:inherit">
                        <div class="flash-title">{{ $p['title'] }}</div>
                    </a>

                    <div style="height:8px; margin-bottom:8px;">
                        <div style="width:100%; background:#f1f1f1; height:8px; border-radius:8px; overflow:hidden;">
                            <div style="width:{{ intval($p['progress'] * 100) }}%; height:100%; background:linear-gradient(90deg,#ffd6cb,#ff7a66);"></div>
                        </div>
                    </div>

                    <div class="price-box">
                        <div class="new-price">Rp{{ number_format($p['price'],0,',','.') }}</div>
                        <div class="old-price">Rp{{ number_format($p['original_price'],0,',','.') }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection

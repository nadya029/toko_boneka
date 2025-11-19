@extends('layouts.app')

@section('content')
<style>
    .admin-layout { display:flex; gap:18px; padding:20px; }
    .main { flex:1; }
    .prod-row { display:flex; gap:12px; align-items:center; padding:10px 0; border-bottom:1px solid #f1f1f1; }
    .thumb { width:72px; height:72px; object-fit:cover; border-radius:8px; }
</style>

<div class="admin-layout container">
    @include('admin.partials.sidebar')

    <div class="main">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0">Manajemen Produk</h3>
            <a href="{{ route('admin.products.create') }}" class="btn btn-success">Tambah Produk</a>
        </div>

        <div style="margin-top:12px; background:#fff; border-radius:12px; padding:12px; box-shadow:0 2px 6px rgba(0,0,0,0.03);">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(empty($products) || count($products) == 0)
                <div class="text-muted">Belum ada produk.</div>
            @else
                @foreach($products as $p)
                    <div class="prod-row">
                        <img src="{{ asset($p['image']) }}" class="thumb" alt="">
                        <div style="flex:1">
                            <div style="font-weight:800">{{ $p['title'] }}</div>
                            <div class="text-muted">Rp{{ number_format($p['price'],0,',','.') }}</div>
                            @if(!empty($p['description']))
                                <div style="color:#666; font-size:13px; margin-top:6px">{{ 
                                    (strlen($p['description']) > 120) ? substr($p['description'],0,120)."..." : $p['description']
                                }}</div>
                            @endif
                        </div>
                        <div style="display:flex; gap:8px;">
                            <a href="{{ route('admin.products.edit', ['id' => $p['id']]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.products.delete', ['id' => $p['id']]) }}" onsubmit="return confirm('Hapus produk ini?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

@endsection

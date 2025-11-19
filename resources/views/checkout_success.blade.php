@extends('layouts.app')

@section('content')
<style>
    body { background: #eaf9ef; }
    .success-wrap { min-height: 80vh; display:flex; align-items:flex-start; justify-content:center; padding-top:40px; }
    .success-box { width:100%; max-width:480px; text-align:center; }
    .check-circle { width:160px; height:160px; margin:0 auto 28px; border-radius:50%; background: #cff3d1; display:flex; align-items:center; justify-content:center; box-shadow: inset 0 0 0 12px rgba(122, 202, 138, 0.25); }
    .check-icon { width:70px; height:70px; border-radius:50%; background: #8fd79a; display:flex; align-items:center; justify-content:center; }
    .check-icon:after { content: '\2713'; color:#fff; font-size:40px; font-weight:700; }
    .success-title { font-size:20px; font-weight:800; color:#0f5132; margin-top:8px; line-height:1.6; }
    .btn-dashboard { margin-top:22px; display:inline-block; background:#59b86a; color:#fff; padding:12px 18px; border-radius:12px; font-weight:800; text-decoration:none; }
</style>

<div class="success-wrap">
    <div class="success-box">
        <div class="check-circle">
            <div class="check-icon"></div>
        </div>
        <div class="success-title">Pesanan Anda telah berhasil<br>dikirimkan</div>
        <div style="display:flex; gap:12px; justify-content:center; margin-top:12px;">
            <a href="{{ route('invoice') }}" class="btn-dashboard" style="background:#2f8a4a">Lihat Invoice</a>
            <a href="{{ route('dashboard') }}" class="btn-dashboard">Kembali ke Dashboard</a>
        </div>
    </div>
</div>

@endsection

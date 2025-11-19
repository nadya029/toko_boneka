@extends('layouts.app')

@section('content')
<style>
    .admin-layout { display:flex; gap:18px; padding:20px; }
    .main { flex:1; }
    .card { background:#fff; padding:16px; border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.03); }
    .feature-list { display:flex; flex-direction:column; gap:12px; }
</style>

<div class="admin-layout container">
    @include('admin.partials.sidebar')

    <div class="main">
        <h3>Fitur Admin Lainnya</h3>
        <div class="card">
            <div class="feature-list">
                <div>
                    <strong>Import/Export Produk</strong>
                    <div class="text-muted">Upload CSV untuk menambah banyak produk sekaligus (coming soon).</div>
                </div>
                <div>
                    <strong>Kelola Voucher Global</strong>
                    <div class="text-muted">Buat, edit, dan hapus voucher yang tersedia (coming soon).</div>
                </div>
                <div>
                    <strong>Report Pesanan</strong>
                    <div class="text-muted">Lihat laporan penjualan, omzet, dan statistik (coming soon).</div>
                </div>
                <div>
                    <strong>Pengaturan Toko</strong>
                    <div class="text-muted">Ubah informasi toko, pengiriman, dan metode pembayaran.</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

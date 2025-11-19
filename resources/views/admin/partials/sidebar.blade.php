<style>
    .admin-sidebar { width:220px; background:#f6fff7; border-radius:14px; padding:14px; }
    .admin-sidebar a { display:flex; align-items:center; gap:10px; padding:10px 12px; color:#0f5132; font-weight:800; text-decoration:none; border-radius:10px; margin-bottom:6px; }
    .admin-sidebar a.active { background:#e6f8ec; }
    .admin-sidebar .label { font-weight:800; }
</style>

<div class="admin-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="label">Overview</span></a>
    <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') || request()->routeIs('admin.products.*') ? 'active' : '' }}"><span class="label">Kelola Produk</span></a>
    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}"><span class="label">Kelola User</span></a>
    <a href="{{ route('admin.features') }}" class="{{ request()->routeIs('admin.features') ? 'active' : '' }}"><span class="label">Fitur Lain</span></a>
    <a href="{{ route('vouchers') }}" class="{{ request()->routeIs('vouchers') ? 'active' : '' }}"><span class="label">Vouchers</span></a>
</div>

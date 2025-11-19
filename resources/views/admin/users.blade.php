@extends('layouts.app')

@section('content')
<style>
    .admin-layout { display:flex; gap:18px; padding:20px; }
    .main { flex:1; }
    .list { background:#fff; border-radius:12px; padding:12px; box-shadow:0 2px 6px rgba(0,0,0,0.03); }
    .row { display:flex; gap:12px; align-items:center; padding:10px 0; border-bottom:1px solid #f1f1f1; }
</style>

<div class="admin-layout container">
    @include('admin.partials.sidebar')

    <div class="main">
        <h3>Kelola User</h3>
        <div class="list">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(empty($users) || count($users) == 0)
                <div class="text-muted">Belum ada user.</div>
            @else
                @foreach($users as $u)
                    <div class="row">
                        <div style="flex:1">
                            <div style="font-weight:800">{{ $u->name }} <small class="text-muted">({{ $u->email }})</small></div>
                            <div class="text-muted">Role: {{ $u->role ?? 'user' }}</div>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <form method="POST" action="{{ route('admin.users.delete', ['id' => $u->id]) }}" onsubmit="return confirm('Hapus user ini?');">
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

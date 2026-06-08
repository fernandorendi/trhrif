@extends('layouts.master')

@section('content')
<nav class="ms-nav">
    <a href="{{ route('landing') }}" class="ms-nav-logo">
        <div class="ms-nav-icon"><i class="ti ti-hanger" aria-hidden="true"></i></div>
        <span class="ms-nav-name">MERAPI STORE</span>
    </a>
    <div class="ms-nav-links">
        <a href="{{ route('kasir.index') }}" class="ms-nav-link active">Transaksi</a>
    </div>
    <a href="{{ route('landing') }}" class="ms-nav-logout">
        <i class="ti ti-logout" aria-hidden="true"></i> Logout
    </a>
</nav>

@yield('kasir-content')
@stack('scripts')
@endsection
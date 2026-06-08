@extends('layouts.master')

@section('content')
<nav class="ms-nav">
    <a href="{{ route('landing') }}" class="ms-nav-logo">
        <div class="ms-nav-icon"><i class="ti ti-hanger" aria-hidden="true"></i></div>
        <span class="ms-nav-name">MERAPI STORE</span>
    </a>
    <div class="ms-nav-links">
        <a href="{{ route('admin.dashboard') }}"
           class="ms-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.kategori.index') }}"
           class="ms-nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            Kategori
        </a>
        <a href="{{ route('admin.produk.index') }}"
           class="ms-nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
            Produk
        </a>
    </div>
    <a href="{{ route('landing') }}" class="ms-nav-logout">
        <i class="ti ti-logout" aria-hidden="true"></i> Logout
    </a>
</nav>

<div class="ms-wrapper">
    <aside class="ms-sidebar">
        <a href="{{ route('admin.dashboard') }}"
           class="ms-sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="ti ti-layout-dashboard" aria-hidden="true"></i> Dashboard
        </a>
        <a href="{{ route('admin.kategori.index') }}"
           class="ms-sidebar-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <i class="ti ti-tag" aria-hidden="true"></i> Kategori
        </a>
        <a href="{{ route('admin.produk.index') }}"
           class="ms-sidebar-item {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
            <i class="ti ti-hanger" aria-hidden="true"></i> Produk
        </a>
        <hr class="ms-sidebar-divider">
        <a href="{{ route('landing') }}" class="ms-sidebar-item">
            <i class="ti ti-logout" aria-hidden="true"></i> Logout
        </a>
    </aside>

    <main class="ms-main">
        @if(session('success'))
            <div class="ms-alert-success">
                <i class="ti ti-check" aria-hidden="true"></i> {{ session('success') }}
            </div>
        @endif
        @yield('admin-content')
    </main>
</div>
@endsection
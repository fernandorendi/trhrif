@extends('layouts.master')

@section('title', 'Merapi Store - Sistem POS')

@push('styles')
<style>
    body { margin: 0; padding: 0; background: #1a1612; }

    .tb-root {
        font-family: 'DM Sans', sans-serif;
        background: #1a1612;
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }
    .tb-texture {
        position: absolute; inset: 0;
        background-image: repeating-linear-gradient(
            45deg, transparent, transparent 40px,
            rgba(255,255,255,0.015) 40px, rgba(255,255,255,0.015) 41px);
        pointer-events: none;
    }
    .tb-nav {
        display: flex; align-items: center; justify-content: space-between;
        padding: 20px 40px;
        border-bottom: 0.5px solid rgba(255,255,255,0.1);
        position: relative; z-index: 2;
    }
    .tb-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .tb-logo-icon {
        width: 32px; height: 32px; background: #c9a84c; border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; color: #1a1612;
    }
    .tb-logo-text {
        font-family: 'Playfair Display', serif; font-size: 18px;
        color: #f0e8d5; letter-spacing: 2px; font-weight: 700;
    }
    .tb-nav-tag { font-size: 11px; color: #c9a84c; letter-spacing: 3px; text-transform: uppercase; }
    .tb-hero {
        display: flex; align-items: center; justify-content: center;
        flex-direction: column; padding: 90px 40px 50px;
        text-align: center; position: relative; z-index: 2;
    }
    .tb-title {
        font-family: 'Playfair Display', serif; font-size: 72px; font-weight: 900;
        color: #f0e8d5; line-height: 1.05; margin: 0 0 8px; letter-spacing: -1px;
    }
    .tb-title-accent { color: #c9a84c; font-style: italic; }
    .tb-subtitle {
        font-size: 14px; color: rgba(240,232,213,0.45);
        letter-spacing: 4px; margin: 0 0 40px; text-transform: uppercase;
    }
    .tb-tag-strip {
        display: flex; align-items: center; justify-content: center;
        gap: 20px; margin-bottom: 52px;
    }
    .tb-tag {
        font-size: 11px; color: rgba(240,232,213,0.3);
        letter-spacing: 2px; display: flex; align-items: center; gap: 6px;
    }
    .tb-tag-line { width: 24px; height: 0.5px; background: rgba(240,232,213,0.15); }
    .tb-cards {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 16px; max-width: 500px; width: 100%; margin: 0 auto;
    }
    .tb-card {
        background: rgba(240,232,213,0.05);
        border: 0.5px solid rgba(240,232,213,0.12);
        border-radius: 12px; padding: 28px 24px; cursor: pointer;
        transition: background 0.2s, border-color 0.2s, transform 0.15s;
        text-align: left; position: relative; overflow: hidden;
        text-decoration: none; display: block;
    }
    .tb-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0;
        height: 2px; background: #c9a84c; opacity: 0; transition: opacity 0.2s;
    }
    .tb-card:hover {
        background: rgba(201,168,76,0.1);
        border-color: rgba(201,168,76,0.35);
        transform: translateY(-2px);
    }
    .tb-card:hover::before { opacity: 1; }
    .tb-card-icon {
        width: 40px; height: 40px; background: rgba(201,168,76,0.15);
        border-radius: 8px; display: flex; align-items: center;
        justify-content: center; margin-bottom: 16px;
        font-size: 20px; color: #c9a84c;
    }
    .tb-card-title {
        font-family: 'Playfair Display', serif; font-size: 20px;
        color: #f0e8d5; font-weight: 700; margin: 0 0 6px;
    }
    .tb-card-desc { font-size: 12px; color: rgba(240,232,213,0.45); margin: 0 0 20px; }
    .tb-card-btn {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 12px; color: #c9a84c; letter-spacing: 1px;
    }
    .tb-card-btn i { font-size: 14px; transition: transform 0.2s; }
    .tb-card:hover .tb-card-btn i { transform: translateX(3px); }
    .tb-footer {
        padding: 30px 40px; display: flex; align-items: center;
        justify-content: center; gap: 24px; position: relative; z-index: 2;
    }
    .tb-footer-dot { width: 3px; height: 3px; background: rgba(240,232,213,0.2); border-radius: 50%; }
    .tb-footer-text { font-size: 11px; color: rgba(240,232,213,0.25); letter-spacing: 2px; }
    .tb-deco { position: absolute; border-radius: 50%; pointer-events: none; }
</style>
@endpush

@section('content')
<div class="tb-root">
    <div class="tb-texture"></div>
    <div class="tb-deco" style="left:-20px;top:120px;width:180px;height:180px;border:0.5px solid rgba(201,168,76,0.12);"></div>
    <div class="tb-deco" style="left:-60px;top:80px;width:260px;height:260px;border:0.5px solid rgba(201,168,76,0.06);"></div>
    <div class="tb-deco" style="right:-30px;bottom:60px;width:200px;height:200px;border:0.5px solid rgba(201,168,76,0.1);"></div>
    <div class="tb-deco" style="right:-80px;bottom:20px;width:300px;height:300px;border:0.5px solid rgba(201,168,76,0.05);"></div>

    <nav class="tb-nav">
        <div class="tb-logo">
            <div class="tb-logo-icon"><i class="ti ti-hanger" aria-hidden="true"></i></div>
            <span class="tb-logo-text">MERAPI STORE</span>
        </div>
        <span class="tb-nav-tag">Point of Sale</span>
    </nav>

    <div class="tb-hero">
        <h1 class="tb-title">Merapi <span class="tb-title-accent">Store</span></h1>
        <p class="tb-subtitle">Toko Thrift &amp; Second Hand</p>

        <div class="tb-tag-strip">
            <div class="tb-tag"><div class="tb-tag-line"></div>FASHION<div class="tb-tag-line"></div></div>
            <div class="tb-tag"><div class="tb-tag-line"></div>VINTAGE<div class="tb-tag-line"></div></div>
            <div class="tb-tag"><div class="tb-tag-line"></div>THRIFT<div class="tb-tag-line"></div></div>
        </div>

        <div class="tb-cards">
            <a href="{{ route('kasir.index') }}" class="tb-card">
                <div class="tb-card-icon"><i class="ti ti-receipt" aria-hidden="true"></i></div>
                <div class="tb-card-title">Kasir</div>
                <div class="tb-card-desc">Proses transaksi penjualan</div>
                <div class="tb-card-btn">MASUK <i class="ti ti-arrow-right"></i></div>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="tb-card">
                <div class="tb-card-icon"><i class="ti ti-layout-dashboard" aria-hidden="true"></i></div>
                <div class="tb-card-title">Admin</div>
                <div class="tb-card-desc">Kelola data &amp; laporan</div>
                <div class="tb-card-btn">MASUK <i class="ti ti-arrow-right"></i></div>
            </a>
        </div>
    </div>

    <div class="tb-footer">
        <span class="tb-footer-text">MERAPI STORE</span>
        <div class="tb-footer-dot"></div>
        <span class="tb-footer-text">2024</span>
        <div class="tb-footer-dot"></div>
        <span class="tb-footer-text">POS SYSTEM</span>
    </div>
</div>
@endsection
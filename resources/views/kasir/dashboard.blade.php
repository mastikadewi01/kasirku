@extends('layouts.app-bootstrap')

@section('title', 'Dashboard Kasir')
@section('header_title', 'Dashboard Kasir')

@section('content')
<!-- Welcome Banner -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 bg-primary text-white p-4 overflow-hidden position-relative shadow-sm" style="border-radius: 16px;">
            <div class="position-relative z-1">
                <h2 class="fw-bold">Selamat Bekerja, {{ Auth::user()->name }}!</h2>
                <p class="mb-0 opacity-75">Kelola transaksi penjualan POS Anda hari ini dengan cepat, akurat, dan ramah.</p>
                <div class="mt-3">
                    <a href="{{ route('kasir.pos.index') }}" class="btn btn-light text-primary fw-bold px-4 py-2"><i class="bi bi-cart3 me-1"></i> Mulai Transaksi Baru</a>
                </div>
            </div>
            <div class="position-absolute end-0 bottom-0 opacity-10" style="transform: translate(10%, 10%); pointer-events: none;">
                <i class="bi bi-cart-fill" style="font-size: 12rem;"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Transaksi Hari Ini -->
    <div class="col-12 col-md-4">
        <div class="card border-0 bg-white p-4 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="bi bi-receipt fs-2"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Transaksi Saya Hari Ini</span>
                    <h2 class="mb-0 fw-bold mt-1">{{ number_format($transaksiHariIni) }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pendapatan Hari Ini -->
    <div class="col-12 col-md-4">
        <div class="card border-0 bg-white p-4 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="bi bi-cash-stack fs-2"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Omset Saya Hari Ini</span>
                    <h2 class="mb-0 fw-bold mt-1">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Jumlah Produk Terjual -->
    <div class="col-12 col-md-4">
        <div class="card border-0 bg-white p-4 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Produk Terjual Hari Ini</span>
                    <h2 class="mb-0 fw-bold mt-1">{{ number_format($jumlahTerjualHariIni) }} <span class="fs-6 fw-normal text-muted">pcs</span></h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

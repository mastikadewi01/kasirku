@extends('layouts.app-bootstrap')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Ringkasan Admin')

@section('content')
<div class="row g-4 mb-4">
    <!-- Total Produk -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Produk</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ number_format($totalProduk) }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Stok -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-boxes fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Stok Tersedia</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ number_format($totalStok) }} <span class="fs-6 fw-normal text-muted">pcs</span></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Voucher -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-ticket-perforated fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Voucher</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ number_format($totalVoucher) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Hari Ini -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-cart-check fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Transaksi Hari Ini</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ number_format($totalTransaksiHariIni) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan Hari Ini -->
    <div class="col-12">
        <div class="card border-0 bg-primary text-white p-4 overflow-hidden position-relative shadow-sm" style="border-radius: 16px;">
            <div class="position-relative z-1">
                <span class="text-white-50 text-uppercase tracking-wider small fw-semibold">Total Pendapatan Hari Ini</span>
                <h1 class="display-5 fw-bold mt-1 mb-2">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h1>
                <p class="mb-0 opacity-75 small"><i class="bi bi-info-circle me-1"></i> Data dihitung secara real-time dari seluruh transaksi kasir hari ini.</p>
            </div>
            <div class="position-absolute end-0 bottom-0 opacity-10" style="transform: translate(15%, 15%); pointer-events: none;">
                <i class="bi bi-wallet2" style="font-size: 15rem;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Sales Trend Chart -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title fw-bold mb-0">Tren Penjualan 7 Hari Terakhir</h5>
                <span class="badge bg-primary bg-opacity-10 text-primary">Grafik Pendapatan (Rupiah)</span>
            </div>
            <div style="height: 350px; position: relative;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        const labels = {!! json_encode($salesLabels) !!};
        const dataValues = {!! json_encode($salesData) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan Harian (Rp)',
                    data: dataValues,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.05)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9'
                        },
                        ticks: {
                            callback: function(value, index, ticks) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
                            },
                            color: '#64748b'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b'
                        }
                    }
                }
            }
        });
    });
</script>
@endsection

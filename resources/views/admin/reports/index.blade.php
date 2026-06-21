@extends('layouts.app-bootstrap')

@section('title', 'Laporan Penjualan')
@section('header_title', 'Laporan Penjualan Harian')

@section('content')
<!-- Date Filter Form -->
<div class="card border-0 p-4 mb-4">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="row align-items-end g-3">
        <div class="col-12 col-md-4">
            <label for="date" class="form-label fw-semibold text-secondary">Pilih Tanggal Laporan</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-calendar-event"></i></span>
                <input type="date" name="date" id="date" class="form-control" value="{{ $dateStr }}" onchange="this.form.submit()">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-search"></i> Tampilkan Laporan
            </button>
        </div>
    </form>
</div>

<!-- Laporan KPI Metrics -->
<div class="row g-4 mb-4">
    <!-- Jumlah Transaksi -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-receipt fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Jumlah Transaksi</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ number_format($jumlahTransaksi) }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Pendapatan -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-currency-dollar fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Pendapatan</span>
                    <h3 class="mb-0 fw-bold mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Item Terjual -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-bag-check fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Item Terjual</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ number_format($totalItemTerjual) }} <span class="fs-6 fw-normal text-muted">pcs</span></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Produk Terlaris -->
    <div class="col-12 col-sm-6 col-xxl-3">
        <div class="card border-0 bg-white p-3 hover-lift h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                    <i class="bi bi-fire fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Produk Terlaris</span>
                    <h6 class="mb-0 fw-bold mt-1 text-truncate" style="max-width: 170px;" title="{{ $produkTerlaris }}">{{ $produkTerlaris }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transactions List Table -->
<div class="card border-0 p-4">
    <h5 class="fw-bold mb-4">Daftar Transaksi Tanggal: {{ \Carbon\Carbon::parse($dateStr)->translatedFormat('d F Y') }}</h5>
    
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nomor Invoice</th>
                    <th>Nama Kasir</th>
                    <th>Jumlah Item</th>
                    <th>Subtotal</th>
                    <th>Diskon</th>
                    <th>PPN (11%)</th>
                    <th>Total Akhir</th>
                    <th>Jam Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $trx->invoice_number }}</td>
                        <td>{{ $trx->user->name }}</td>
                        <td>{{ $trx->details->sum('qty') }} item</td>
                        <td>Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                        <td>
                            @if($trx->diskon > 0)
                                <span class="text-danger">-Rp {{ number_format($trx->diskon, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">Rp 0</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($trx->ppn, 0, ',', '.') }}</td>
                        <td class="fw-bold">Rp {{ number_format($trx->total_akhir, 0, ',', '.') }}</td>
                        <td>{{ $trx->created_at->format('H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-receipt-cutoff fs-1 mb-2 d-block"></i>
                            Tidak ada transaksi tersimpan pada tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $transactions->appends(request()->input())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

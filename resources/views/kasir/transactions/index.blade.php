@extends('layouts.app-bootstrap')

@section('title', 'Riwayat Transaksi')
@section('header_title', 'Riwayat Transaksi Saya')

@section('content')
<!-- Search Block -->
<div class="card border-0 p-4 mb-4">
    <form action="{{ route('kasir.transactions.index') }}" method="GET" class="row g-3">
        <div class="col-12 col-md-8">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari berdasarkan Nomor Invoice..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
            @if(request()->filled('search'))
                <a href="{{ route('kasir.transactions.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Transactions Table -->
<div class="card border-0 p-4">
    <h5 class="fw-bold mb-4">Daftar Transaksi</h5>
    
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nomor Invoice</th>
                    <th>Subtotal</th>
                    <th>Diskon</th>
                    <th>PPN (11%)</th>
                    <th>Total Akhir</th>
                    <th>Uang Bayar</th>
                    <th>Kembalian</th>
                    <th>Tanggal</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $trx->invoice_number }}</td>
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
                        <td>Rp {{ number_format($trx->uang_bayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td>
                        <td>{{ $trx->created_at->format('d-m-Y H:i') }}</td>
                        <td class="text-center">
                            <a href="{{ route('kasir.transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-receipt fs-1 mb-2 d-block"></i>
                            Tidak ada transaksi ditemukan.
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

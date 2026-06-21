@extends('layouts.app-bootstrap')

@section('title', 'Semua Transaksi')
@section('header_title', 'Seluruh Riwayat Transaksi')

@section('content')
<!-- Search and Filter -->
<div class="card border-0 p-4 mb-4">
    <form action="{{ route('admin.transactions.index') }}" method="GET" class="row g-3">
        <div class="col-12 col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari Nomor Invoice..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-12 col-md-4">
            <select name="user_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Semua Kasir --</option>
                @foreach($kasirs as $kasir)
                    <option value="{{ $kasir->id }}" {{ request('user_id') == $kasir->id ? 'selected' : '' }}>
                        {{ $kasir->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-light border w-100"><i class="bi bi-funnel"></i> Filter</button>
            @if(request()->filled('search') || request()->filled('user_id'))
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Transactions Table -->
<div class="card border-0 p-4">
    <h5 class="fw-bold mb-4">Daftar Semua Transaksi</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No. Invoice</th>
                    <th>Kasir</th>
                    <th>Jumlah Item</th>
                    <th>Subtotal</th>
                    <th>Diskon</th>
                    <th>PPN</th>
                    <th>Total Akhir</th>
                    <th>Tanggal &amp; Jam</th>
                    <th style="width:110px; text-align:center;">Detail</th>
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
                                <span class="text-danger fw-semibold">-Rp {{ number_format($trx->diskon, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($trx->ppn, 0, ',', '.') }}</td>
                        <td class="fw-bold">Rp {{ number_format($trx->total_akhir, 0, ',', '.') }}</td>
                        <td class="text-muted small">{{ $trx->created_at->format('d-m-Y H:i') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-receipt-cutoff fs-1 mb-2 d-block"></i>
                            Tidak ada transaksi ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $transactions->appends(request()->input())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

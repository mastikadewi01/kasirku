@extends('layouts.app-bootstrap')

@section('title', 'Detail Invoice')
@section('header_title', 'Detail Transaksi')

@section('content')
<div class="mb-4">
    <a href="{{ route('kasir.transactions.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
    </a>
    <button onclick="window.print()" class="btn btn-primary d-inline-flex align-items-center gap-1 ms-2">
        <i class="bi bi-printer"></i> Cetak Struk
    </button>
</div>

<div class="receipt-container border p-4 bg-white">
    <!-- Header -->
    <div class="text-center border-bottom pb-3 mb-3">
        <h3 class="fw-bold mb-0">KasirKu</h3>
        <p class="text-muted small mb-0">Point of Sale System UMKM</p>
        <p class="text-muted small mb-0">Tanggal: {{ $transaction->created_at->format('d-M-Y H:i:s') }}</p>
    </div>

    <!-- Meta Info -->
    <div class="row small mb-3">
        <div class="col-6">
            <span class="text-muted">No. Invoice:</span>
            <div class="fw-bold font-monospace">{{ $transaction->invoice_number }}</div>
        </div>
        <div class="col-6 text-end">
            <span class="text-muted">Kasir:</span>
            <div class="fw-semibold">{{ $transaction->user->name }}</div>
        </div>
    </div>

    <!-- Items Table -->
    <table class="table table-sm table-borderless small mb-3 border-bottom pb-2">
        <thead>
            <tr class="border-bottom">
                <th>Item</th>
                <th class="text-center" style="width: 60px;">Qty</th>
                <th class="text-end" style="width: 100px;">Harga</th>
                <th class="text-end" style="width: 100px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $detail)
                <tr>
                    <td>{{ $detail->product->nama_produk }}</td>
                    <td class="text-center">{{ $detail->qty }}</td>
                    <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Computation Summary -->
    <div class="row small mb-1">
        <div class="col-8 text-end text-muted">Subtotal:</div>
        <div class="col-4 text-end fw-semibold">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</div>
    </div>

    @if($transaction->diskon > 0)
        <div class="row small mb-1 text-danger">
            <div class="col-8 text-end">Diskon Voucher:</div>
            <div class="col-4 text-end">-Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</div>
        </div>
    @endif

    <div class="row small mb-1">
        <div class="col-8 text-end text-muted">PPN (11%):</div>
        <div class="col-4 text-end">Rp {{ number_format($transaction->ppn, 0, ',', '.') }}</div>
    </div>

    <div class="row small border-top pt-2 mb-3">
        <div class="col-8 text-end fw-bold fs-6">Total Akhir:</div>
        <div class="col-4 text-end fw-bold fs-6 text-primary">Rp {{ number_format($transaction->total_akhir, 0, ',', '.') }}</div>
    </div>

    <div class="row small mb-1">
        <div class="col-8 text-end text-muted">Uang Bayar:</div>
        <div class="col-4 text-end">Rp {{ number_format($transaction->uang_bayar, 0, ',', '.') }}</div>
    </div>

    <div class="row small mb-1 text-success">
        <div class="col-8 text-end fw-semibold">Kembalian:</div>
        <div class="col-4 text-end fw-semibold">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</div>
    </div>

    <!-- Footer message -->
    <div class="text-center border-top pt-3 mt-4 text-muted small">
        <p class="mb-0 fw-semibold">Terima Kasih atas Kunjungan Anda</p>
        <p class="mb-0" style="font-size: 0.75rem;">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>
</div>
@endsection

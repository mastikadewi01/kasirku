@extends('layouts.app-bootstrap')

@section('title', 'Voucher Diskon')
@section('header_title', 'Kelola Voucher Diskon')

@section('content')
<div class="card border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Voucher</h5>
        <button type="button" class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addVoucherModal">
            <i class="bi bi-plus-lg"></i> Tambah Voucher
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 150px;">Kode Voucher</th>
                    <th>Tipe</th>
                    <th>Nilai Potongan</th>
                    <th>Status</th>
                    <th style="width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $voucher)
                    <tr>
                        <td><span class="badge bg-primary text-white fs-6 font-monospace">{{ $voucher->kode_voucher }}</span></td>
                        <td class="text-capitalize">{{ $voucher->tipe }}</td>
                        <td>
                            @if($voucher->tipe === 'persen')
                                {{ intval($voucher->nilai) }}% <span class="text-muted small">(Maksimal Rp 50.000)</span>
                            @else
                                Rp {{ number_format($voucher->nilai, 0, ',', '.') }}
                            @endif
                        </td>
                        <td>
                            @if($voucher->aktif)
                                <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i> Aktif</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i> Non-Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editVoucherModal{{ $voucher->id }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteVoucherModal{{ $voucher->id }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Voucher Modal -->
                    <div class="modal fade" id="editVoucherModal{{ $voucher->id }}" tabindex="-1" aria-labelledby="editVoucherModalLabel{{ $voucher->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('admin.vouchers.update', $voucher->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-warning bg-opacity-10">
                                        <h5 class="modal-title fw-bold" id="editVoucherModalLabel{{ $voucher->id }}">Edit Voucher</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="kode_voucher{{ $voucher->id }}" class="form-label fw-medium">Kode Voucher</label>
                                            <input type="text" class="form-control" id="kode_voucher{{ $voucher->id }}" name="kode_voucher" value="{{ old('kode_voucher', $voucher->kode_voucher) }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tipe{{ $voucher->id }}" class="form-label fw-medium">Tipe Diskon</label>
                                            <select name="tipe" id="tipe{{ $voucher->id }}" class="form-select" required>
                                                <option value="persen" {{ $voucher->tipe === 'persen' ? 'selected' : '' }}>Persen (%)</option>
                                                <option value="nominal" {{ $voucher->tipe === 'nominal' ? 'selected' : '' }}>Nominal (Rupiah)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="nilai{{ $voucher->id }}" class="form-label fw-medium">Nilai Diskon</label>
                                            <input type="number" class="form-control" id="nilai{{ $voucher->id }}" name="nilai" value="{{ old('nilai', intval($voucher->nilai)) }}" min="1" step="any" required>
                                        </div>
                                        <div class="mb-3 form-check form-switch mt-4 ps-5">
                                            <input class="form-check-input" type="checkbox" role="switch" id="aktif{{ $voucher->id }}" name="aktif" value="1" {{ $voucher->aktif ? 'checked' : '' }}>
                                            <label class="form-check-label fw-medium" for="aktif{{ $voucher->id }}">Aktifkan Voucher</label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning text-dark">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Confirmation Modal -->
                    <div class="modal fade" id="deleteVoucherModal{{ $voucher->id }}" tabindex="-1" aria-labelledby="deleteVoucherModalLabel{{ $voucher->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-header bg-danger bg-opacity-10">
                                        <h5 class="modal-title fw-bold text-danger" id="deleteVoucherModalLabel{{ $voucher->id }}">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <p class="mb-0 text-center fs-5 text-muted">Apakah Anda yakin ingin menghapus voucher <strong>{{ $voucher->kode_voucher }}</strong>?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-ticket-perforated fs-1 mb-2 d-block"></i>
                            Belum ada voucher ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $vouchers->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Add Voucher Modal -->
<div class="modal fade" id="addVoucherModal" tabindex="-1" aria-labelledby="addVoucherModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.vouchers.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary bg-opacity-10">
                    <h5 class="modal-title fw-bold text-primary" id="addVoucherModalLabel">Tambah Voucher Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode_voucher" class="form-label fw-medium">Kode Voucher</label>
                        <input type="text" class="form-control @error('kode_voucher') is-invalid @enderror" id="kode_voucher" name="kode_voucher" placeholder="Contoh: KASIRKU10, HEMAT20K" value="{{ old('kode_voucher') }}" required>
                        @error('kode_voucher')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tipe" class="form-label fw-medium">Tipe Diskon</label>
                        <select name="tipe" id="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                            <option value="persen" {{ old('tipe') == 'persen' ? 'selected' : '' }}>Persen (%)</option>
                            <option value="nominal" {{ old('tipe') == 'nominal' ? 'selected' : '' }}>Nominal (Rupiah)</option>
                        </select>
                        @error('tipe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="nilai" class="form-label fw-medium">Nilai Diskon</label>
                        <input type="number" class="form-control @error('nilai') is-invalid @enderror" id="nilai" name="nilai" placeholder="Contoh: 10 untuk 10%, 20000 untuk Rp 20.000" value="{{ old('nilai') }}" min="1" step="any" required>
                        @error('nilai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 form-check form-switch mt-4 ps-5">
                        <input class="form-check-input" type="checkbox" role="switch" id="aktif" name="aktif" value="1" checked>
                        <label class="form-check-label fw-medium" for="aktif">Aktifkan Voucher</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Voucher</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Proactively show Add Voucher modal if validation errors exist
    @if ($errors->any() && !$errors->has('nama_kategori') && !$errors->has('sku') && !$errors->has('nama_produk'))
        document.addEventListener("DOMContentLoaded", function () {
            var myModal = new bootstrap.Modal(document.getElementById('addVoucherModal'));
            myModal.show();
        });
    @endif
</script>
@endsection

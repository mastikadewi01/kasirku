@extends('layouts.app-bootstrap')

@section('title', 'Produk & Stok')
@section('header_title', 'Kelola Produk & Stok')

@section('content')
<!-- Filter and Search -->
<div class="card border-0 p-4 mb-4">
    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3">
        <div class="col-12 col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari Nama Produk atau SKU..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-12 col-md-4">
            <select name="kategori_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('kategori_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-light border w-100"><i class="bi bi-funnel"></i> Filter</button>
            @if(request()->filled('search') || request()->filled('kategori_id'))
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Products Table -->
<div class="card border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Produk</h5>
        <button type="button" class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 120px;">SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th style="width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="font-monospace fw-bold text-secondary">{{ $product->sku }}</td>
                        <td class="fw-semibold text-dark">{{ $product->nama_produk }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $product->category->nama_kategori }}</span>
                        </td>
                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($product->stok == 0)
                                <span class="badge bg-danger">STOK HABIS</span>
                            @elseif($product->stok <= 5)
                                <span class="badge bg-warning text-dark">{{ $product->stok }} pcs (Menipis)</span>
                            @else
                                <span class="badge bg-success">{{ $product->stok }} pcs</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editProductModal{{ $product->id }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteProductModal{{ $product->id }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Product Modal -->
                    <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="editProductModalLabel{{ $product->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-warning bg-opacity-10">
                                        <h5 class="modal-title fw-bold" id="editProductModalLabel{{ $product->id }}">Edit Produk</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="sku{{ $product->id }}" class="form-label fw-medium">SKU (Kode Unik)</label>
                                            <input type="text" class="form-control" id="sku{{ $product->id }}" name="sku" value="{{ old('sku', $product->sku) }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="nama_produk{{ $product->id }}" class="form-label fw-medium">Nama Produk</label>
                                            <input type="text" class="form-control" id="nama_produk{{ $product->id }}" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="kategori_id{{ $product->id }}" class="form-label fw-medium">Kategori</label>
                                            <select name="kategori_id" id="kategori_id{{ $product->id }}" class="form-select" required>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ $product->kategori_id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->nama_kategori }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="harga{{ $product->id }}" class="form-label fw-medium">Harga (Rupiah)</label>
                                                <input type="number" class="form-control" id="harga{{ $product->id }}" name="harga" value="{{ old('harga', intval($product->harga)) }}" min="1" step="any" required>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="stok{{ $product->id }}" class="form-label fw-medium">Stok</label>
                                                <input type="number" class="form-control" id="stok{{ $product->id }}" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required>
                                            </div>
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
                    <div class="modal fade" id="deleteProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="deleteProductModalLabel{{ $product->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-header bg-danger bg-opacity-10">
                                        <h5 class="modal-title fw-bold text-danger" id="deleteProductModalLabel{{ $product->id }}">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <p class="mb-0 text-center fs-5 text-muted">Apakah Anda yakin ingin menghapus produk <strong>{{ $product->nama_produk }}</strong>?</p>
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
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-box fs-1 mb-2 d-block"></i>
                            Produk tidak ditemukan atau belum ada produk ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $products->appends(request()->input())->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary bg-opacity-10">
                    <h5 class="modal-title fw-bold text-primary" id="addProductModalLabel">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="sku" class="form-label fw-medium">SKU (Kode Unik)</label>
                        <input type="text" class="form-control @error('sku') is-invalid @enderror" id="sku" name="sku" placeholder="Contoh: MKN-001, MNM-005" value="{{ old('sku') }}" required>
                        @error('sku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-medium">Nama Produk</label>
                        <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" id="nama_produk" name="nama_produk" placeholder="Masukkan nama produk" value="{{ old('nama_produk') }}" required>
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="kategori_id" class="form-label fw-medium">Kategori</label>
                        <select name="kategori_id" id="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('kategori_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col mb-3">
                            <label for="harga" class="form-label fw-medium">Harga (Rupiah)</label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" placeholder="Harga jual" value="{{ old('harga') }}" min="1" step="any" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col mb-3">
                            <label for="stok" class="form-label fw-medium">Stok Awal</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" placeholder="Jumlah stok" value="{{ old('stok') }}" min="0" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Proactively show Add Product modal if validation errors exist for creation
    @if ($errors->any() && !$errors->has('nama_kategori'))
        document.addEventListener("DOMContentLoaded", function () {
            var myModal = new bootstrap.Modal(document.getElementById('addProductModal'));
            myModal.show();
        });
    @endif
</script>
@endsection

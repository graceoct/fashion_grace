@extends('layouts.app')
@section('title', 'Data Pakaian')

@push('styles')
<link rel="stylesheet"
      href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="mb-4">
    <h3>Data Pakaian</h3>
    <p class="text-muted">Kelola inventaris pakaian.</p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            {{ $editProduct ? 'Edit Pakaian' : 'Tambah Pakaian' }}
        </h5>
    </div>

    <div class="card-body">
        <form action="{{ $editProduct
            ? route('products.update', $editProduct)
            : route('products.store') }}"
              method="POST">

            @csrf

            @if($editProduct)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Nama Pakaian</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $editProduct?->name) }}"
                           placeholder="Contoh: Kemeja Wanita"
                           minlength="5" maxlength="150" required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Kategori Pakaian --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $editProduct?->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($categories->isEmpty())
                        <small class="text-danger">
                            Tambahkan kategori terlebih dahulu.
                        </small>
                    @endif
                </div>

                <div class="col-md-4">
                    <label class="form-label">Ukuran</label>
                    <select name="size"
                            class="form-select @error('size') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Ukuran Pakaian --</option>

                        @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL', '28', '29', '30', '31', '32', '33', '34', '36'] as $size)
                            <option value="{{ $size }}"
                                @selected(old('size', $editProduct?->size) == $size)>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>

                    @error('size')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Warna</label>
                    <input type="text" name="color"
                           class="form-control @error('color') is-invalid @enderror"
                           value="{{ old('color', $editProduct?->color) }}"
                           placeholder="Contoh: Hitam atau Putih"
                           maxlength="50" required>

                    @error('color')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', $editProduct?->price) }}"
                           placeholder="Masukkan harga dalam rupiah"
                           min="0" step="1" required>

                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock"
                           class="form-control @error('stock') is-invalid @enderror"
                           value="{{ old('stock', $editProduct?->stock) }}"
                           placeholder="Masukkan jumlah stok"
                           min="0" step="1" required>

                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="mt-4">
                <button type="submit"
                        class="btn btn-primary"
                        @disabled($categories->isEmpty())>
                    {{ $editProduct ? 'Simpan Perubahan' : 'Tambah Pakaian' }}
                </button>

                @if($editProduct)
                    <a href="{{ route('products.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Daftar Pakaian --}}
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Daftar Pakaian</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="productsTable"
                   class="table table-striped table-hover align-middle w-100">

                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Nama Pakaian</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Warna</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>{{ $product->size }}</td>
                            <td>{{ $product->color }}</td>
                            <td data-order="{{ $product->price }}">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td>{{ $product->stock }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('products.index', ['edit' => $product->id]) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                            class="btn btn-danger btn-sm btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    // Mengatur tabel agar sederhana tanpa pengurutan kolom
    $('#productsTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ordering: false,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data pakaian',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya'
            }
        }
    });

    // Konfirmasi sebelum menghapus data
    document.querySelectorAll('.btn-delete').forEach(function (button) {
        button.addEventListener('click', function () {
            const form = this.closest('.delete-form');

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Notifikasi berhasil
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success'))
        });
    @endif

    // Notifikasi kesalahan
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json($errors->first())
        });
    @endif
});
</script>
@endpush
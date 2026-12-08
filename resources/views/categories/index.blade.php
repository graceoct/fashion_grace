@extends('layouts.app')
@section('title', 'Data Kategori')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    {{ $editCategory ? 'Edit Kategori' : 'Tambah Kategori' }}
                </h5>
            </div>

            <div class="card-body">
                <form
                    action="{{ $editCategory
                        ? route('categories.update', $editCategory)
                        : route('categories.store') }}"
                    method="POST">

                    @csrf

                    @if($editCategory)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $editCategory?->name) }}"
                            placeholder="Contoh: Atasan"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="3"
                            placeholder="Deskripsi kategori (opsional)">{{ old('description', $editCategory?->description) }}</textarea>
                    </div>

                    <button class="btn btn-primary" type="submit">
                        {{ $editCategory ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                    </button>

                    @if($editCategory)
                        <a href="{{ route('categories.index') }}"
                           class="btn btn-secondary">Batal</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Daftar Kategori</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Pakaian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td class="text-nowrap">
                                <a
                                    href="{{ route('categories.index', ['edit' => $category->id]) }}"
                                    class="btn btn-warning btn-sm">Edit</a>
                                    
                                <form
                                    action="{{ route('categories.destroy', $category) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                Belum ada kategori.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
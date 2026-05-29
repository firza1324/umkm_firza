@extends('admin.layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h2 style="margin-bottom: 1.5rem;">Tambah Produk Baru</h2>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="price" required>
        </div>

        <div class="form-group">
            <label>Foto Produk</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" checked> Aktifkan produk
            </label>
        </div>

        <button type="submit" class="btn-primary">
            <i class="fas fa-save"></i> Simpan Produk
        </button>
    </form>
@endsection
@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h2 style="margin-bottom: 1.5rem;">Edit Produk: {{ $product->name }}</h2>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ $product->name }}" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ $product->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="price" value="{{ $product->price }}" required>
        </div>

        <div class="form-group">
            <label>Foto Produk</label>
            @if($product->image && Storage::disk('public')->exists($product->image))
                <div style="margin-bottom: 0.5rem;">
                    <img src="{{ Storage::url($product->image) }}" width="100" style="border-radius: 8px;">
                </div>
            @endif
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}> Aktifkan produk
            </label>
        </div>

        <button type="submit" class="btn-primary">
            <i class="fas fa-save"></i> Update Produk
        </button>
    </form>
@endsection
@extends('admin.layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>Daftar Produk</h2>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if($product->image && Storage::disk('public')->exists($product->image))
                        <img src="{{ Storage::url($product->image) }}" width="50" height="50" style="object-fit: cover; border-radius: 8px;">
                    @else
                        <i class="fas fa-perfume"></i>
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>
                    <span style="color: {{ $product->is_active ? '#28a745' : '#dc3545' }}">
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline-block; margin-left: 0.5rem;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus produk ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                 </td>
             </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada produk</td>
            </tr>
            @endforelse
        </tbody>
     </table>

    <div style="margin-top: 1rem;">
        {{ $products->links() }}
    </div>
@endsection
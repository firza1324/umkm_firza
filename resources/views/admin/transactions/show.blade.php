@extends('admin.layouts.app')

@section('title', 'Detail Transaksi #' . $transaction->id)

@section('content')
    <h2 style="margin-bottom: 1.5rem;">Detail Transaksi #{{ $transaction->id }}</h2>

    <div style="background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; padding: 1.5rem; border: 1px solid rgba(156,108,197,0.15);">
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
            <div>
                <p><strong>Invoice:</strong> #{{ $transaction->invoice_number ?? $transaction->id }}</p>
                <p><strong>Customer:</strong> {{ $transaction->user->name ?? '-' }}</p>
                <p><strong>Email:</strong> {{ $transaction->user->email ?? '-' }}</p>
            </div>
            <div>
                <p><strong>Status:</strong> <span class="status-badge status-{{ $transaction->status }}">{{ ucfirst($transaction->status) }}</span></p>
                <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Total:</strong> Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>

        <h3 style="margin: 1.5rem 0 1rem;">Detail Produk</h3>
        <table class="data-table">
            <thead>
                <tr><th>Produk</th><th>Ukuran</th><th>Quantity</th><th>Harga</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td>{{ $detail->product->name ?? '-' }}</td>
                    <td>{{ $detail->size ?? '50ml' }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 1.5rem;">
            <a href="{{ route('admin.transactions.index') }}" class="btn-primary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
@endsection
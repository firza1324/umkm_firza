@extends('admin.layouts.app')

@section('title', 'Manajemen Transaksi')

@section('content')
    <h2 style="margin-bottom: 1.5rem;">Daftar Transaksi</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->id }}</td>
                <td>#{{ $transaction->invoice_number ?? $transaction->id }}</td>
                <td>{{ $transaction->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                <td>
                    <form action="{{ route('admin.transactions.status', $transaction) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" class="status-badge" style="background: #1a1a2a; border: 1px solid rgba(156,108,197,0.3); border-radius: 6px; color: white; padding: 0.3rem;">
                            <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $transaction->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $transaction->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </form>
                </td>
                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn-edit">
                        <i class="fas fa-eye"></i> Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada transaksi</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1rem;">
        {{ $transactions->links() }}
    </div>
@endsection
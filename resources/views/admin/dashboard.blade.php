@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="stat-grid">
        <div class="stat-card">
            <h3>Total Produk</h3>
            <div class="value">{{ $totalProducts }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Transaksi</h3>
            <div class="value">{{ $totalTransactions }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Customer</h3>
            <div class="value">{{ $totalCustomers }}</div>
        </div>
        <div class="stat-card">
            <h3>Pendapatan</h3>
            <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="stat-card">
        <h3 style="margin-bottom: 1rem;">Transaksi Terbaru</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $transaction)
                <tr>
                    <td>#{{ $transaction->id }}</td>
                    <td>{{ $transaction->user->name ?? '-' }}</td>
                    <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                    <td><span class="status-badge status-{{ $transaction->status }}">{{ ucfirst($transaction->status) }}</span></td>
                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
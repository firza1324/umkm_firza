<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $transaction->invoice_number }} - MyKono</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0a0a0f; color: #ffffff; }
        
        .navbar { background: rgba(10,10,15,0.95); backdrop-filter: blur(12px); padding: 1rem 5%; position: sticky; top: 0; border-bottom: 1px solid rgba(156,108,197,0.2); }
        .nav-container { max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.6rem; font-weight: 800; background: linear-gradient(135deg,#c77dff,#9c6cc5); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .logo span { font-size: 0.7rem; font-weight: 400; color: #9c6cc5; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { color: #e0e0e0; text-decoration: none; font-weight: 500; transition: all 0.3s; }
        .nav-links a:hover { color: #c77dff; }
        
        .container { max-width: 900px; margin: 2rem auto; padding: 0 5%; }
        .invoice-card { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; padding: 2rem; border: 1px solid rgba(156,108,197,0.15); }
        
        /* Alert Notifications */
        .alert-success { background: rgba(76,175,80,0.2); border: 1px solid #4caf50; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem; }
        .waiting-payment { background: rgba(255,193,7,0.2); border: 1px solid #ffc107; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem; }
        
        /* Status Timeline */
        .status-timeline { display: flex; justify-content: space-between; margin: 2rem 0; position: relative; }
        .status-step { flex: 1; text-align: center; position: relative; z-index: 1; }
        .status-step .step-icon { width: 40px; height: 40px; background: #1a1a2a; border: 2px solid rgba(156,108,197,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; transition: all 0.3s; }
        .status-step.active .step-icon { background: linear-gradient(135deg, #9c6cc5, #7b2cbf); border-color: #c77dff; box-shadow: 0 0 10px rgba(156,108,197,0.5); }
        .status-step.completed .step-icon { background: #28a745; border-color: #28a745; }
        .status-step .step-label { font-size: 0.75rem; color: #888; }
        .status-step.active .step-label { color: #c77dff; font-weight: 600; }
        .status-step.completed .step-label { color: #28a745; }
        .status-line { position: absolute; top: 20px; left: 0; right: 0; height: 2px; background: rgba(255,255,255,0.1); z-index: 0; }
        
        .invoice-header { display: flex; justify-content: space-between; margin-bottom: 2rem; }
        .status-badge { display: inline-block; padding: 0.3rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
        .status-pending { background: rgba(255,193,7,0.2); color: #ffc107; }
        .status-processing { background: rgba(23,162,184,0.2); color: #17a2b8; }
        .status-completed { background: rgba(40,167,69,0.2); color: #28a745; }
        .status-cancelled { background: rgba(220,53,69,0.2); color: #dc3545; }
        
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem; }
        .info-item p:first-child { color: #888; font-size: 0.8rem; margin-bottom: 0.3rem; }
        .info-item p:last-child { font-weight: 600; }
        
        .data-table { width: 100%; margin: 1rem 0; border-collapse: collapse; }
        .data-table th, .data-table td { padding: 0.8rem; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .data-table th { color: #c77dff; }
        
        .total-row { display: flex; justify-content: flex-end; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .total-amount { font-size: 1.3rem; font-weight: 700; color: #c77dff; }
        
        .btn-print { background: transparent; border: 1px solid rgba(156,108,197,0.5); padding: 0.6rem 1.2rem; border-radius: 8px; color: #c77dff; text-decoration: none; display: inline-block; margin-right: 1rem; cursor: pointer; transition: all 0.3s; }
        .btn-print:hover { background: rgba(156,108,197,0.1); }
        .btn-back { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 0.6rem 1.2rem; border-radius: 8px; color: white; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .btn-back:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(156,108,197,0.4); }
        
        .footer { background: #050508; padding: 2rem 5%; text-align: center; border-top: 1px solid rgba(156,108,197,0.1); margin-top: 3rem; }
        .footer p { color: #666; font-size: 0.8rem; }
        
        @media (max-width: 768px) { .info-grid { grid-template-columns: 1fr; } .status-step .step-label { font-size: 0.6rem; } .status-step .step-icon { width: 30px; height: 30px; font-size: 0.7rem; } .status-line { top: 15px; } }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">MYKONO <span>| PREMIUM FRAGRANCE</span></div>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="{{ route('products.index') }}">Produk</a>
                <a href="#">Tentang</a>
                <a href="{{ route('cart.index') }}"><i class="fas fa-shopping-bag"></i></a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="invoice-card">
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle" style="font-size: 1.5rem; color: #4caf50;"></i>
                    <div>
                        <strong style="color: #4caf50;">{{ session('success') }}</strong>
                        <p style="margin: 0; font-size: 0.85rem; color: #888;">Pesanan Anda akan segera diproses. Status pesanan dapat dilihat di halaman ini.</p>
                    </div>
                </div>
            @endif
            
            <!-- Notifikasi Menunggu Pembayaran -->
            @if(session('waiting_payment') || $transaction->status == 'pending')
                <div class="waiting-payment">
                    <i class="fas fa-hourglass-half" style="font-size: 1.5rem; color: #ffc107;"></i>
                    <div>
                        <strong style="color: #ffc107;">Menunggu Pembayaran</strong>
                        <p style="margin: 0; font-size: 0.85rem; color: #888;">Silakan selesaikan pembayaran sesuai metode yang dipilih.</p>
                    </div>
                </div>
            @endif
            
            <!-- Status Timeline -->
            <div class="status-timeline">
                <div class="status-line"></div>
                
                <!-- Step 1: Pesanan Dibuat -->
                <div class="status-step 
                    {{ $transaction->status == 'pending' ? 'active' : '' }}
                    {{ in_array($transaction->status, ['processing', 'completed']) ? 'completed' : '' }}">
                    <div class="step-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="step-label">Pesanan Dibuat</div>
                </div>
                
                <!-- Step 2: Pembayaran -->
                <div class="status-step 
                    {{ $transaction->status == 'processing' ? 'active' : '' }}
                    {{ $transaction->status == 'completed' ? 'completed' : '' }}">
                    <div class="step-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="step-label">Pembayaran</div>
                </div>
                
                <!-- Step 3: Diproses -->
                <div class="status-step 
                    {{ $transaction->status == 'processing' ? 'active' : '' }}
                    {{ $transaction->status == 'completed' ? 'completed' : '' }}">
                    <div class="step-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="step-label">Diproses</div>
                </div>
                
                <!-- Step 4: Selesai -->
                <div class="status-step 
                    {{ $transaction->status == 'completed' ? 'active completed' : '' }}">
                    <div class="step-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="step-label">Selesai</div>
                </div>
            </div>
            
            <div class="invoice-header">
                <div>
                    <h2>INVOICE</h2>
                    <p style="color: #888;">{{ $transaction->invoice_number }}</p>
                </div>
                <div>
                    <span class="status-badge status-{{ $transaction->status }}">{{ ucfirst($transaction->status) }}</span>
                </div>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <p>Tanggal Pesanan</p>
                    <p>{{ $transaction->created_at->format('d F Y, H:i') }}</p>
                </div>
                <div class="info-item">
                    <p>Metode Pembayaran</p>
                    <p>{{ strtoupper(str_replace('_', ' ', $transaction->payment_method)) }}</p>
                </div>
                <div class="info-item">
                    <p>Nama Customer</p>
                    <p>{{ $transaction->user->name }}</p>
                </div>
                <div class="info-item">
                    <p>No. Telepon</p>
                    <p>{{ $transaction->phone }}</p>
                </div>
                <div class="info-item" style="grid-column: span 2;">
                    <p>Alamat Pengiriman</p>
                    <p>{{ $transaction->shipping_address }}</p>
                </div>
                @if($transaction->notes)
                <div class="info-item" style="grid-column: span 2;">
                    <p>Catatan</p>
                    <p>{{ $transaction->notes }}</p>
                </div>
                @endif
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Ukuran</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->details as $detail)
                    <tr>
                        <td>{{ $detail->product->name }}</td>
                        <td>{{ $detail->size }}</td>
                        <td>{{ $detail->quantity }} x</td>
                        <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="total-row">
                <div>
                    <div style="display: flex; justify-content: space-between; gap: 2rem;">
                        <span>Total</span>
                        <span class="total-amount">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Informasi Pembayaran (untuk Bank Transfer) -->
            @if($transaction->payment_method == 'bank_transfer')
            <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(156,108,197,0.05); border-radius: 12px;">
                <h4 style="color: #c77dff; margin-bottom: 0.5rem;">Informasi Pembayaran</h4>
                <p style="font-size: 0.8rem; color: #888;">Silakan transfer ke rekening berikut:</p>
                <p style="font-size: 0.85rem; margin-top: 0.5rem;">
                    <strong>Bank BCA</strong><br>
                    No. Rekening: 1234567890<br>
                    Atas Nama: PT MyKono Indonesia
                </p>
            </div>
            @endif
            
            <div style="margin-top: 2rem; text-align: center;">
                <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> Cetak</button>
                <a href="{{ route('products.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali Belanja</a>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
        <p style="margin-top: 0.5rem;">✨ Aroma tahan lama | Halal certified | Free vial setiap pembelian ✨</p>
    </footer>

</body>
</html>
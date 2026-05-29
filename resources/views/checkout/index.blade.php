<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - MyKono</title>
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
        
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 5%; display: grid; grid-template-columns: 1fr 400px; gap: 2rem; }
        .checkout-form { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; padding: 1.5rem; border: 1px solid rgba(156,108,197,0.15); }
        .order-summary { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; padding: 1.5rem; border: 1px solid rgba(156,108,197,0.15); height: fit-content; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #c77dff; font-weight: 500; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 0.8rem; background: #1a1a2a; border: 1px solid rgba(156,108,197,0.3); border-radius: 8px; color: white; font-family: 'Inter', sans-serif; }
        .payment-methods { display: flex; gap: 1rem; margin-top: 0.5rem; }
        .payment-method { flex: 1; background: #1a1a2a; border: 1px solid rgba(156,108,197,0.3); border-radius: 12px; padding: 1rem; cursor: pointer; text-align: center; transition: all 0.3s; }
        .payment-method.selected { border-color: #c77dff; background: rgba(156,108,197,0.1); }
        .payment-method i { font-size: 1.5rem; margin-bottom: 0.5rem; display: block; }
        .btn-submit { width: 100%; background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 1rem; border-radius: 12px; color: white; font-weight: 700; cursor: pointer; transition: all 0.3s; margin-top: 1rem; }
        .btn-submit:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(156,108,197,0.4); }
        
        .order-item { display: flex; justify-content: space-between; padding: 0.8rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .total-row { display: flex; justify-content: space-between; padding: 0.8rem 0; border-top: 1px solid rgba(255,255,255,0.1); margin-top: 0.5rem; font-weight: 700; font-size: 1.1rem; }
        
        .footer { background: #050508; padding: 2rem 5%; text-align: center; border-top: 1px solid rgba(156,108,197,0.1); margin-top: 3rem; }
        
        @media (max-width: 768px) { .container { grid-template-columns: 1fr; } }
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
        <div class="checkout-form">
            <h2 style="margin-bottom: 1.5rem;">Informasi Pengiriman</h2>
            <form method="POST" action="{{ route('checkout.process') }}" id="checkoutForm">
                @csrf
                
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" value="{{ Auth::user()->name }}" readonly disabled style="opacity: 0.7;">
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" value="{{ Auth::user()->email }}" readonly disabled style="opacity: 0.7;">
                </div>
                
                <div class="form-group">
                    <label>Nomor Telepon *</label>
                    <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}" required>
                </div>
                
                <div class="form-group">
                    <label>Metode Pengiriman *</label>
                    <select name="shipping_method" class="form-control" required>
                        <option value="regular">Reguler (7-14 hari) - Rp20.000</option>
                        <option value="express">Express (3-5 hari) - Rp50.000</option>
                        <option value="same_day">Same Day (Jabodetabek) - Rp100.000</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Alamat Pengiriman *</label>
                    <textarea name="shipping_address" rows="3" required placeholder="Masukkan alamat lengkap Anda">{{ old('shipping_address', Auth::user()->address) }}</textarea>
                </div>
                
                <div class="form-group">
                    <label>Catatan (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Catatan untuk penjual"></textarea>
                </div>
                
                <h2 style="margin: 1.5rem 0 1rem;">Metode Pembayaran</h2>
                <div class="payment-methods">
                    <div class="payment-method selected" data-method="bank_transfer">
                        <i class="fas fa-university"></i>
                        <span>Bank Transfer</span>
                    </div>
                    <div class="payment-method" data-method="qris">
                        <i class="fas fa-qrcode"></i>
                        <span>QRIS</span>
                    </div>
                    <div class="payment-method" data-method="cod">
                        <i class="fas fa-truck"></i>
                        <span>COD</span>
                    </div>
                </div>
                <input type="hidden" name="payment_method" id="payment_method" value="bank_transfer">
                
                <button type="submit" class="btn-submit">Buat Pesanan</button>
            </form>
        </div>
        
        <div class="order-summary">
            <h2 style="margin-bottom: 1rem;">Pesanan Anda</h2>
            @foreach($carts as $cart)
            <div class="order-item">
                <div>
                    {{ $cart->product->name }} ({{ $cart->size }})<br>
                    <small style="color: #888;">x{{ $cart->quantity }}</small>
                </div>
                <div>Rp {{ number_format($cart->price * $cart->quantity, 0, ',', '.') }}</div>
            </div>
            @endforeach
            <div class="order-item">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="order-item" id="shippingCostDisplay">
                <span>Biaya Pengiriman</span>
                <span>Rp 0</span>
            </div>
            <div class="total-row">
                <span>Total</span>
                <span id="totalDisplay">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
    </footer>
    
    <script>
        // Update shipping cost display
        const shippingSelect = document.querySelector('select[name="shipping_method"]');
        const shippingCostDisplay = document.getElementById('shippingCostDisplay');
        const totalDisplay = document.getElementById('totalDisplay');
        const subtotal = {{ $subtotal }};
        
        const shippingCosts = {
            'regular': 20000,
            'express': 50000,
            'same_day': 100000
        };
        
        function updateTotal() {
            const selectedMethod = shippingSelect.value;
            const shippingCost = shippingCosts[selectedMethod] || 0;
            const total = subtotal + shippingCost;
            
            shippingCostDisplay.innerHTML = `<span>Biaya Pengiriman</span><span>Rp ${shippingCost.toLocaleString('id-ID')}</span>`;
            totalDisplay.innerHTML = `Rp ${total.toLocaleString('id-ID')}`;
        }
        
        shippingSelect.addEventListener('change', updateTotal);
        
        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                this.classList.add('selected');
                document.getElementById('payment_method').value = this.dataset.method;
            });
        });
    </script>
</body>
</html>
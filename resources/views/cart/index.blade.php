<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - MyKono</title>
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
        
        /* Dropdown */
        .dropdown { position: relative; display: inline-block; }
        .dropdown-toggle { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .dropdown-toggle i:last-child { font-size: 0.7rem; transition: transform 0.3s; }
        .dropdown:hover .dropdown-toggle i:last-child { transform: rotate(180deg); }
        .dropdown-menu { position: absolute; top: 100%; right: 0; background: linear-gradient(135deg,#12121a,#0d0d15); border: 1px solid rgba(156,108,197,0.2); border-radius: 12px; min-width: 220px; opacity: 0; visibility: hidden; transform: translateY(-10px); transition: all 0.3s; z-index: 1000; backdrop-filter: blur(10px); }
        .dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; padding: 0.8rem 1rem; color: #e0e0e0; text-decoration: none; font-size: 0.85rem; transition: all 0.2s; width: 100%; text-align: left; background: transparent; border: none; cursor: pointer; font-family: 'Inter', sans-serif; }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: rgba(156,108,197,0.15); color: #c77dff; }
        .dropdown-menu hr { margin: 0.3rem 0; border-top: 1px solid rgba(255,255,255,0.1); }
        .dropdown-menu i { width: 20px; }
        
        /* Cart Count Badge */
        .cart-icon { position: relative; }
        .cart-count { position: absolute; top: -8px; right: -12px; background: #c77dff; color: #0a0a0f; font-size: 0.7rem; font-weight: 700; padding: 2px 6px; border-radius: 50%; }
        
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 5%; }
        .title { font-size: 1.8rem; margin-bottom: 2rem; }
        .title span { color: #c77dff; }
        
        .cart-table { width: 100%; background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; overflow: hidden; }
        .cart-table th, .cart-table td { padding: 1rem; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .cart-table th { background: rgba(0,0,0,0.2); color: #c77dff; }
        .cart-image { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .quantity-input { width: 70px; padding: 0.4rem; background: #1a1a2a; border: 1px solid rgba(156,108,197,0.3); border-radius: 8px; color: white; text-align: center; }
        .btn-remove { background: rgba(220,53,69,0.2); border: none; padding: 0.3rem 0.8rem; border-radius: 6px; color: #dc3545; cursor: pointer; transition: all 0.3s; }
        .btn-remove:hover { background: rgba(220,53,69,0.4); }
        
        .cart-summary { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; padding: 1.5rem; margin-top: 2rem; border: 1px solid rgba(156,108,197,0.15); }
        .cart-summary h3 { margin-bottom: 1rem; }
        .total-row { display: flex; justify-content: space-between; padding: 0.5rem 0; border-top: 1px solid rgba(255,255,255,0.1); margin-top: 1rem; padding-top: 1rem; font-size: 1.2rem; font-weight: 700; }
        .btn-checkout { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 0.8rem 2rem; border-radius: 12px; color: white; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .btn-checkout:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(156,108,197,0.4); }
        .btn-shop { background: transparent; border: 1px solid rgba(156,108,197,0.5); padding: 0.8rem 2rem; border-radius: 12px; color: #c77dff; text-decoration: none; display: inline-block; margin-right: 1rem; transition: all 0.3s; }
        .btn-shop:hover { background: rgba(156,108,197,0.1); }
        
        .empty-cart { text-align: center; padding: 4rem; background: rgba(156,108,197,0.05); border-radius: 24px; }
        .empty-cart i { font-size: 4rem; color: #c77dff; opacity: 0.5; margin-bottom: 1rem; display: block; }
        
        .footer { background: #050508; padding: 2rem 5%; text-align: center; border-top: 1px solid rgba(156,108,197,0.1); margin-top: 3rem; }
        .footer p { color: #666; font-size: 0.8rem; }
        
        @media (max-width: 768px) { .cart-table th, .cart-table td { padding: 0.5rem; } .cart-image { width: 40px; height: 40px; } .quantity-input { width: 50px; } .btn-shop, .btn-checkout { padding: 0.5rem 1rem; font-size: 0.8rem; } }
    </style>
</head>
<body>

    <!-- ==================== NAVBAR ==================== -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">MYKONO <span>| PREMIUM FRAGRANCE</span></div>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="{{ route('products.index') }}">Produk</a>
                <a href="#">Tentang</a>
                
                @auth
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Admin Panel</a>
                                <hr>
                            @endif
                            <a href="{{ route('profile.index') }}"><i class="fas fa-user"></i> Profil Saya</a>
                            <a href="{{ route('profile.transactions') }}"><i class="fas fa-history"></i> Riwayat Transaksi</a>
                            <a href="{{ route('wishlist.index') }}"><i class="fas fa-heart"></i> Wishlist</a>
                            <a href="{{ route('profile.change-password') }}"><i class="fas fa-key"></i> Ganti Password</a>
                            <hr>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="/register"><i class="fas fa-user-plus"></i> Register</a>
                @endauth
                
                <a href="{{ route('cart.index') }}" class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    @php
                        $cartCount = Auth::check() ? \App\Models\Cart::where('user_id', Auth::id())->sum('quantity') : 0;
                    @endphp
                    @if($cartCount > 0)
                        <span class="cart-count">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>
    
    <!-- ==================== MAIN CONTENT ==================== -->
    <div class="container">
        <h1 class="title">Keranjang <span>Belanja</span></h1>
        
        @if($carts->count() > 0)
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carts as $cart)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                @if($cart->product->image && Storage::disk('public')->exists($cart->product->image))
                                    <img src="{{ Storage::url($cart->product->image) }}" class="cart-image" alt="{{ $cart->product->name }}">
                                @else
                                    <i class="fas fa-perfume" style="font-size: 2rem;"></i>
                                @endif
                                <span>{{ $cart->product->name }}</span>
                            </div>
                        </td>
                        <td>{{ $cart->size }}</td>
                        <td>Rp {{ number_format($cart->price, 0, ',', '.') }}</td>
                        <td>
                            <input type="number" class="quantity-input" value="{{ $cart->quantity }}" min="1" data-id="{{ $cart->id }}">
                        </td>
                        <td class="subtotal">Rp {{ number_format($cart->price * $cart->quantity, 0, ',', '.') }}</td>
                        <td>
                            <button class="btn-remove" data-id="{{ $cart->id }}">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="cart-summary">
                <h3>Ringkasan Belanja</h3>
                <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                    <span>Subtotal</span>
                    <span id="subtotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                    <span>Biaya Pengiriman</span>
                    <span>Rp 0</span>
                </div>
                <div class="total-row">
                    <span>Total</span>
                    <span id="total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div style="margin-top: 1.5rem; text-align: right;">
                    <a href="{{ route('products.index') }}" class="btn-shop">
                        <i class="fas fa-arrow-left"></i> Lanjut Belanja
                    </a>
                    <a href="{{ route('checkout.index') }}" class="btn-checkout">
                        <i class="fas fa-credit-card"></i> Checkout
                    </a>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <p>Keranjang belanja Anda kosong</p>
                <a href="{{ route('products.index') }}" class="btn-checkout" style="margin-top: 1rem; display: inline-block;">
                    Belanja Sekarang →
                </a>
            </div>
        @endif
    </div>
    
    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
        <p style="margin-top: 0.5rem;">✨ Aroma tahan lama | Halal certified | Free vial setiap pembelian ✨</p>
    </footer>
    
    <!-- ==================== SCRIPTS ==================== -->
    <script>
        // Update quantity
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                const cartId = this.dataset.id;
                const quantity = this.value;
                
                fetch(`/cart/update/${cartId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ quantity: quantity })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });
        
        // Remove item
        document.querySelectorAll('.btn-remove').forEach(btn => {
            btn.addEventListener('click', function() {
                const cartId = this.dataset.id;
                
                fetch(`/cart/remove/${cartId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });
    </script>
</body>
</html>
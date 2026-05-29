<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} - MyKono Premium Fragrance</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0a0a0f; color: #ffffff; }
        
        .navbar { background: rgba(10,10,15,0.95); backdrop-filter: blur(10px); padding: 1rem 5%; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid rgba(156,108,197,0.2); }
        .nav-container { max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.8rem; font-weight: 700; background: linear-gradient(135deg,#c77dff,#9c6cc5); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .logo span { font-size: 0.8rem; font-weight: 400; color: #9c6cc5; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { color: #e0e0e0; text-decoration: none; font-weight: 500; transition: color 0.3s; }
        .nav-links a:hover { color: #c77dff; }
        
        /* Cart Icon */
        .cart-icon { position: relative; }
        .cart-count { position: absolute; top: -8px; right: -12px; background: #c77dff; color: #0a0a0f; font-size: 0.7rem; font-weight: 700; padding: 2px 6px; border-radius: 50%; }
        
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
        
        .breadcrumb { padding: 1rem 5%; background: #0f0f15; border-bottom: 1px solid rgba(156,108,197,0.1); }
        .breadcrumb a { color: #9c6cc5; text-decoration: none; }
        
        .product-detail { max-width: 1200px; margin: 3rem auto; padding: 0 5%; display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; }
        .product-gallery { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 24px; border: 1px solid rgba(156,108,197,0.15); display: flex; align-items: center; justify-content: center; min-height: 450px; }
        .main-image { width: 100%; padding: 30px; display: flex; align-items: center; justify-content: center; }
        .main-image img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .main-image i { font-size: 5rem; background: linear-gradient(135deg,#c77dff,#9c6cc5); -webkit-background-clip: text; background-clip: text; color: transparent; }
        
        .product-info { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 24px; padding: 2rem; border: 1px solid rgba(156,108,197,0.15); }
        .product-category { font-size: 0.8rem; color: #c77dff; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.5rem; }
        .product-name { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; }
        .rating { display: flex; align-items: center; gap: 8px; margin: 0.5rem 0 1rem; }
        .stars { color: #ffc107; font-size: 0.9rem; }
        .review-count { color: #888; font-size: 0.8rem; }
        .stock-info { color: #28a745; font-size: 0.85rem; margin-bottom: 1rem; }
        .stock-info i { margin-right: 5px; }
        .product-price { font-size: 1.8rem; font-weight: 700; color: #c77dff; margin: 0.5rem 0; }
        .original-price { font-size: 1rem; color: #666; text-decoration: line-through; margin-left: 0.5rem; }
        
        .size-variant { margin: 1rem 0; }
        .size-variant label { display: block; margin-bottom: 0.5rem; color: #c77dff; font-size: 0.85rem; font-weight: 500; }
        .size-buttons { display: flex; gap: 0.8rem; flex-wrap: wrap; }
        .size-btn { background: #1a1a2a; border: 1px solid rgba(156,108,197,0.3); padding: 0.5rem 1rem; border-radius: 30px; color: #e0e0e0; cursor: pointer; transition: all 0.3s; }
        .size-btn.active { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border-color: transparent; color: white; }
        .size-btn:hover { background: rgba(156,108,197,0.2); }
        
        .action-buttons { display: flex; gap: 1rem; margin: 1.5rem 0; }
        .btn-add-cart { flex: 2; background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 1rem; border-radius: 12px; color: white; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s; }
        .btn-add-cart:hover { transform: scale(1.02); box-shadow: 0 5px 20px rgba(156,108,197,0.4); }
        .btn-wishlist { flex: 1; background: transparent; border: 1px solid rgba(156,108,197,0.5); padding: 1rem; border-radius: 12px; color: #c77dff; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .btn-wishlist.active { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); color: white; border-color: transparent; }
        .btn-wishlist:hover { background: rgba(156,108,197,0.15); }
        
        .shipping-info { color: #888; font-size: 0.8rem; margin: 1rem 0; padding: 0.8rem; background: rgba(156,108,197,0.05); border-radius: 12px; display: flex; align-items: center; gap: 8px; }
        .shipping-info i { color: #c77dff; }
        
        .toast-notification { position: fixed; bottom: 30px; right: 30px; background: linear-gradient(135deg,#28a745,#1e7e34); color: white; padding: 12px 24px; border-radius: 12px; z-index: 9999; display: none; align-items: center; gap: 10px; animation: slideIn 0.3s ease; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        
        .product-tabs { margin-top: 2rem; }
        .tab-headers { display: flex; gap: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 1rem; }
        .tab-btn { background: transparent; border: none; padding: 0.8rem 0; color: #888; font-weight: 600; cursor: pointer; transition: all 0.3s; position: relative; }
        .tab-btn.active { color: #c77dff; }
        .tab-btn.active::after { content: ''; position: absolute; bottom: -1px; left: 0; width: 100%; height: 2px; background: linear-gradient(135deg,#c77dff,#9c6cc5); }
        .tab-content { padding: 1rem 0; color: #b0b0b0; line-height: 1.6; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
        
        /* Related Products */
        .related-section { max-width: 1400px; margin: 3rem auto; padding: 0 5%; }
        .related-title { font-size: 1.5rem; margin-bottom: 1.5rem; }
        .related-title span { color: #c77dff; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.5rem; }
        .related-card { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 16px; overflow: hidden; transition: all 0.3s; border: 1px solid rgba(156,108,197,0.15); text-decoration: none; color: white; }
        .related-card:hover { transform: translateY(-5px); border-color: rgba(156,108,197,0.5); }
        .related-image { height: 180px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg,#1a1a2a,#0f0f1a); overflow: hidden; }
        .related-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .related-card:hover .related-image img { transform: scale(1.05); }
        .related-image i { font-size: 2.5rem; background: linear-gradient(135deg,#c77dff,#9c6cc5); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .related-info { padding: 1rem; }
        .related-name { font-weight: 600; margin-bottom: 0.3rem; font-size: 0.9rem; }
        .related-price { color: #c77dff; font-weight: 600; font-size: 0.85rem; }
        
        .footer { background: #050508; padding: 3rem 5%; text-align: center; border-top: 1px solid rgba(156,108,197,0.15); margin-top: 3rem; }
        .footer p { color: #666; font-size: 0.8rem; }
        
        @media (max-width: 768px) { 
            .product-detail { grid-template-columns: 1fr; } 
            .product-name { font-size: 1.5rem; } 
            .action-buttons { flex-direction: column; }
            .related-grid { grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); }
        }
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
                            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button></form>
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
    
    <div class="breadcrumb">
        <a href="/">Beranda</a> / <a href="{{ route('products.index') }}">Produk</a> / <a href="/products?category={{ $product->category_id }}">{{ $product->category->name ?? 'Kategori' }}</a> / {{ $product->name }}
    </div>
    
    <div class="product-detail">
        <div class="product-gallery">
            <div class="main-image">
                @if($product->image && Storage::disk('public')->exists($product->image))
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                @else
                    <i class="fas fa-perfume"></i>
                @endif
            </div>
        </div>
        
        <div class="product-info">
            <div class="product-category">{{ $product->category->name ?? 'Parfum' }}</div>
            <h1 class="product-name">{{ $product->name }}</h1>
            <div class="rating">
                <span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></span>
                <span class="review-count">(89 ulasan)</span>
            </div>
            <div class="stock-info"><i class="fas fa-check-circle"></i> Stok tersedia</div>
            <div class="product-price" id="productPrice">
                Rp {{ number_format($product->price, 0, ',', '.') }}
                <span class="original-price">Rp {{ number_format($product->price + 50000, 0, ',', '.') }}</span>
            </div>
            
            <div class="size-variant">
                <label>Pilih Ukuran:</label>
                <div class="size-buttons">
                    <button class="size-btn" data-price="{{ $product->price - 50000 }}" data-size="30ml">30ml - Rp{{ number_format($product->price - 50000, 0, ',', '.') }}</button>
                    <button class="size-btn active" data-price="{{ $product->price }}" data-size="50ml">50ml - Rp{{ number_format($product->price, 0, ',', '.') }}</button>
                    <button class="size-btn" data-price="{{ $product->price + 100000 }}" data-size="100ml">100ml - Rp{{ number_format($product->price + 100000, 0, ',', '.') }}</button>
                </div>
            </div>
            
            <div class="action-buttons">
                <button class="btn-add-cart" id="addToCartBtn"><i class="fas fa-shopping-bag"></i> Tambah ke Keranjang</button>
                <button class="btn-wishlist {{ Auth::check() && Auth::user()->isWishlisted($product->id) ? 'active' : '' }}" id="wishlistBtn">
                    <i class="{{ Auth::check() && Auth::user()->isWishlisted($product->id) ? 'fas' : 'far' }} fa-heart"></i> Wishlist
                </button>
            </div>
            
            <div class="shipping-info">
                <i class="fas fa-truck"></i>
                <div><strong>Estimasi Pengiriman:</strong> 2-3 hari kerja<br><small>Gratis ongkir untuk pembelian di atas Rp500.000</small></div>
            </div>
            
            <div class="product-tabs">
                <div class="tab-headers">
                    <button class="tab-btn active" data-tab="description">Deskripsi</button>
                    <button class="tab-btn" data-tab="details">Detail</button>
                    <button class="tab-btn" data-tab="reviews">Ulasan (89)</button>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="description"><p>{{ $product->description }}</p></div>
                    <div class="tab-pane" id="details"><p>✨ Long lasting hingga 8-12 jam<br>✨ Halal certified<br>✨ 100% original<br>✨ Tersedia dalam kemasan 30ml, 50ml, dan 100ml<br>✨ Aroma tahan lama seharian<br>✨ Cruelty-free & vegan friendly</p></div>
                    <div class="tab-pane" id="reviews"><div style="text-align:center;padding:2rem;"><i class="fas fa-comments" style="font-size:2rem;color:#c77dff;opacity:0.5;margin-bottom:1rem;display:block;"></i><p>Belum ada ulasan untuk produk ini.</p><p style="font-size:0.8rem;color:#888;">Jadilah yang pertama memberikan ulasan!</p></div></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ==================== RELATED PRODUCTS ==================== -->
    @if($relatedProducts->count() > 0)
    <section class="related-section">
        <h2 class="related-title">Produk <span>Terkait</span></h2>
        <div class="related-grid">
            @foreach($relatedProducts as $related)
            <a href="{{ route('products.show', $related->id) }}" class="related-card">
                <div class="related-image">
                    @if($related->image && Storage::disk('public')->exists($related->image))
                        <img src="{{ Storage::url($related->image) }}" alt="{{ $related->name }}">
                    @else
                        <i class="fas fa-perfume"></i>
                    @endif
                </div>
                <div class="related-info">
                    <div class="related-name">{{ $related->name }}</div>
                    <div class="related-price">Rp {{ number_format($related->price, 0, ',', '.') }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
    
    <div class="toast-notification" id="toastNotification">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Produk ditambahkan ke keranjang!</span>
    </div>
    
    <footer class="footer">
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
        <p>✨ Aroma tahan lama | Halal certified | Free vial setiap pembelian ✨</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab functionality
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');
            tabBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    tabBtns.forEach(b => b.classList.remove('active'));
                    tabPanes.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Size variant - update price
            const sizeBtns = document.querySelectorAll('.size-btn');
            const productPrice = document.getElementById('productPrice');
            let selectedSize = '50ml';
            let selectedPrice = {{ $product->price }};
            
            sizeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    sizeBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    selectedPrice = parseInt(this.getAttribute('data-price'));
                    selectedSize = this.getAttribute('data-size');
                    if (productPrice) {
                        productPrice.innerHTML = `Rp ${selectedPrice.toLocaleString('id-ID')} <span class="original-price">Rp ${(selectedPrice + 50000).toLocaleString('id-ID')}</span>`;
                    }
                });
            });
            
            // Toast function
            function showToast(message, isError = false) {
                const toast = document.getElementById('toastNotification');
                const toastMessage = document.getElementById('toastMessage');
                toastMessage.textContent = message;
                toast.style.background = isError ? 'linear-gradient(135deg, #dc3545, #c82333)' : 'linear-gradient(135deg, #28a745, #1e7e34)';
                toast.style.display = 'flex';
                setTimeout(() => toast.style.display = 'none', 3000);
            }
            
            // Add to Cart
            const addToCartBtn = document.getElementById('addToCartBtn');
            if (addToCartBtn) {
                addToCartBtn.addEventListener('click', function() {
                    @auth
                        fetch('{{ route("cart.add", $product->id) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                size: selectedSize,
                                price: selectedPrice,
                                quantity: 1
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showToast(data.message || 'Produk ditambahkan ke keranjang!');
                            } else {
                                showToast(data.message || 'Gagal menambahkan produk', true);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('Terjadi kesalahan: ' + error.message, true);
                        });
                    @else
                        showToast('Silakan login terlebih dahulu', true);
                        setTimeout(() => window.location.href = '/login', 1500);
                    @endauth
                });
            }
            
            // Wishlist toggle
            const wishlistBtn = document.getElementById('wishlistBtn');
            if (wishlistBtn) {
                wishlistBtn.addEventListener('click', function() {
                    @auth
                        fetch('{{ route("wishlist.toggle", $product->id) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                if (data.wishlisted) {
                                    wishlistBtn.classList.add('active');
                                    wishlistBtn.innerHTML = '<i class="fas fa-heart"></i> Wishlist';
                                    showToast('Produk ditambahkan ke wishlist!');
                                } else {
                                    wishlistBtn.classList.remove('active');
                                    wishlistBtn.innerHTML = '<i class="far fa-heart"></i> Wishlist';
                                    showToast('Produk dihapus dari wishlist');
                                }
                            } else {
                                showToast(data.message || 'Terjadi kesalahan', true);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('Terjadi kesalahan: ' + error.message, true);
                        });
                    @else
                        showToast('Silakan login terlebih dahulu', true);
                        setTimeout(() => window.location.href = '/login', 1500);
                    @endauth
                });
            }
        });
    </script>
</body>
</html>
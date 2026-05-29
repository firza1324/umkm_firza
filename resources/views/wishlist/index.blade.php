<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Wishlist Saya - MyKono</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0a0a0f; color: #ffffff; }
        
        /* Navbar */
        .navbar { background: rgba(10,10,15,0.95); backdrop-filter: blur(12px); padding: 1rem 5%; position: sticky; top: 0; border-bottom: 1px solid rgba(156,108,197,0.2); }
        .nav-container { max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.6rem; font-weight: 800; background: linear-gradient(135deg,#c77dff,#9c6cc5); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .logo span { font-size: 0.7rem; font-weight: 400; color: #9c6cc5; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { color: #e0e0e0; text-decoration: none; font-weight: 500; transition: all 0.3s; }
        .nav-links a:hover { color: #c77dff; }
        
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 5%; }
        
        /* Header dengan tombol back */
        .page-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .btn-back {
            background: rgba(156,108,197,0.15);
            border: 1px solid rgba(156,108,197,0.3);
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            color: #c77dff;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back:hover {
            background: rgba(156,108,197,0.3);
            transform: translateX(-3px);
        }
        .title {
            font-size: 1.8rem;
            font-weight: 700;
        }
        .title span {
            color: #c77dff;
        }
        
        /* Wishlist Grid */
        .wishlist-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; }
        .wishlist-card { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; overflow: hidden; transition: all 0.3s; border: 1px solid rgba(156,108,197,0.15); }
        .wishlist-card:hover { transform: translateY(-5px); border-color: rgba(156,108,197,0.4); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .wishlist-image { height: 200px; background: #1a1a2a; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .wishlist-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .wishlist-card:hover .wishlist-image img { transform: scale(1.05); }
        .wishlist-image i { font-size: 3rem; color: #c77dff; }
        .wishlist-info { padding: 1.2rem; }
        .wishlist-name { font-weight: 600; font-size: 1rem; margin-bottom: 0.5rem; }
        .wishlist-price { color: #c77dff; font-weight: 700; font-size: 1.1rem; margin-bottom: 1rem; }
        .wishlist-actions { display: flex; gap: 0.8rem; }
        .btn-cart { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 0.6rem; border-radius: 10px; color: white; cursor: pointer; flex: 1; font-weight: 600; transition: all 0.3s; }
        .btn-cart:hover { transform: scale(1.02); }
        .btn-remove { background: rgba(220,53,69,0.2); border: 1px solid #dc3545; padding: 0.6rem; border-radius: 10px; color: #dc3545; cursor: pointer; flex: 1; font-weight: 600; transition: all 0.3s; }
        .btn-remove:hover { background: rgba(220,53,69,0.4); }
        
        /* Empty State */
        .empty-state { text-align: center; padding: 4rem; background: rgba(156,108,197,0.05); border-radius: 24px; }
        .empty-state i { font-size: 4rem; color: #c77dff; opacity: 0.5; margin-bottom: 1rem; display: block; }
        .empty-state p { color: #888; margin-bottom: 1rem; }
        .btn-shop { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 0.8rem 2rem; border-radius: 40px; color: white; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .btn-shop:hover { transform: scale(1.02); }
        
        /* Toast Notification */
        .toast-notification { position: fixed; bottom: 30px; right: 30px; background: linear-gradient(135deg,#28a745,#1e7e34); color: white; padding: 12px 24px; border-radius: 12px; z-index: 9999; display: none; align-items: center; gap: 10px; animation: slideIn 0.3s ease; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        
        .footer { background: #050508; padding: 2rem 5%; text-align: center; border-top: 1px solid rgba(156,108,197,0.1); margin-top: 3rem; }
        .footer p { color: #666; font-size: 0.8rem; }
        
        @media (max-width: 768px) { .wishlist-grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); } .page-header { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">MYKONO <span>| PREMIUM FRAGRANCE</span></div>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="/products">Produk</a>
                <a href="#">Tentang</a>
                <a href="#"><i class="fas fa-shopping-bag"></i></a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <!-- Header dengan Tombol Back -->
        <div class="page-header">
            <a href="javascript:history.back()" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h1 class="title">Wishlist <span>Saya</span></h1>
        </div>
        
        @if($wishlists->count() > 0)
            <div class="wishlist-grid">
                @foreach($wishlists as $wishlist)
                <div class="wishlist-card" data-product-id="{{ $wishlist->product->id }}">
                    <div class="wishlist-image">
                        @if($wishlist->product->image && Storage::disk('public')->exists($wishlist->product->image))
                            <img src="{{ Storage::url($wishlist->product->image) }}" alt="{{ $wishlist->product->name }}">
                        @else
                            <i class="fas fa-perfume"></i>
                        @endif
                    </div>
                    <div class="wishlist-info">
                        <div class="wishlist-name">{{ $wishlist->product->name }}</div>
                        <div class="wishlist-price">Rp {{ number_format($wishlist->product->price, 0, ',', '.') }}</div>
                        <div class="wishlist-actions">
                            <button class="btn-cart" onclick="addToCart({{ $wishlist->product->id }})">
                                <i class="fas fa-shopping-bag"></i> Keranjang
                            </button>
                            <button class="btn-remove" onclick="removeFromWishlist({{ $wishlist->product->id }})">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="far fa-heart"></i>
                <p>Wishlist Anda masih kosong</p>
                <a href="/products" class="btn-shop">Belanja Sekarang →</a>
            </div>
        @endif
    </div>
    
    <!-- Toast Notification -->
    <div class="toast-notification" id="toastNotification">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Produk ditambahkan ke keranjang!</span>
    </div>
    
    <footer class="footer">
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
        <p>✨ Aroma tahan lama | Halal certified | Free vial setiap pembelian ✨</p>
    </footer>
    
    <script>
        function showToast(message, isError = false) {
            const toast = document.getElementById('toastNotification');
            const toastMessage = document.getElementById('toastMessage');
            toastMessage.textContent = message;
            toast.style.background = isError ? 'linear-gradient(135deg, #dc3545, #c82333)' : 'linear-gradient(135deg, #28a745, #1e7e34)';
            toast.style.display = 'flex';
            setTimeout(() => toast.style.display = 'none', 3000);
        }
        
        function addToCart(productId) {
            fetch(`/cart/add/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ quantity: 1 })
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
                showToast('Terjadi kesalahan', true);
            });
        }
        
        function removeFromWishlist(productId) {
            fetch(`/wishlist/toggle/${productId}`, {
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
                    // Hapus card dari DOM
                    const card = document.querySelector(`.wishlist-card[data-product-id="${productId}"]`);
                    if (card) card.remove();
                    showToast('Produk dihapus dari wishlist');
                    // Cek apakah masih ada produk
                    if (document.querySelectorAll('.wishlist-card').length === 0) {
                        location.reload();
                    }
                } else {
                    showToast(data.message || 'Gagal menghapus', true);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan', true);
            });
        }
    </script>
</body>
</html>
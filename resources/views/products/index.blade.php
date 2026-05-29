<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi MyKono - Premium Fragrance Indonesia</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* ---------- RESET & GLOBAL ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0f;
            color: #ffffff;
        }

        /* ---------- NAVBAR ---------- */
        .navbar {
            background: rgba(10, 10, 15, 0.95);
            backdrop-filter: blur(12px);
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(156, 108, 197, 0.2);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #c77dff, #9c6cc5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .logo span {
            font-size: 0.7rem;
            font-weight: 400;
            color: #9c6cc5;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: #e0e0e0;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #c77dff;
        }

        /* Cart Icon */
        .cart-icon {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -12px;
            background: #c77dff;
            color: #0a0a0f;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 50%;
        }

        /* ---------- DROPDOWN PROFIL ---------- */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .dropdown-toggle i:last-child {
            font-size: 0.7rem;
            transition: transform 0.3s;
        }

        .dropdown:hover .dropdown-toggle i:last-child {
            transform: rotate(180deg);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: linear-gradient(135deg, #12121a, #0d0d15);
            border: 1px solid rgba(156, 108, 197, 0.2);
            border-radius: 12px;
            min-width: 220px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a, .dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.8rem 1rem;
            color: #e0e0e0;
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.2s;
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .dropdown-menu a:hover, .dropdown-menu button:hover {
            background: rgba(156, 108, 197, 0.15);
            color: #c77dff;
        }

        .dropdown-menu hr {
            margin: 0.3rem 0;
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .dropdown-menu i {
            width: 20px;
            font-size: 0.9rem;
        }

        /* ---------- HERO SECTION ---------- */
        .hero {
            background: linear-gradient(135deg, #0a0a0f 0%, #1a0a2e 50%, #0f0a1a 100%);
            padding: 3rem 5%;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .hero h1 span {
            background: linear-gradient(135deg, #c77dff, #9c6cc5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p {
            color: #a0a0b0;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ---------- CATEGORY FILTER ---------- */
        .category-section {
            padding: 2rem 5% 1rem;
            background: #0a0a0f;
        }

        .category-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .category-btn {
            display: inline-block;
            background: transparent;
            border: 1px solid rgba(156, 108, 197, 0.3);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            color: #e0e0e0;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
        }

        .category-btn:hover,
        .category-btn.active {
            background: linear-gradient(135deg, #9c6cc5, #7b2cbf);
            border-color: transparent;
            color: white;
            transform: translateY(-2px);
        }

        /* ---------- PRODUCTS SECTION ---------- */
        .products-section {
            padding: 2rem 5% 4rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .section-title span {
            background: linear-gradient(135deg, #c77dff, #9c6cc5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .result-count {
            color: #888;
            font-size: 0.85rem;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.8rem;
        }

        .product-card {
            background: linear-gradient(135deg, #12121a, #0d0d15);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid rgba(156, 108, 197, 0.12);
            text-decoration: none;
            color: white;
            display: block;
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(156, 108, 197, 0.4);
            box-shadow: 0 25px 40px rgba(0, 0, 0, 0.5);
        }

        /* Product Image */
        .product-image {
            height: 260px;
            background: linear-gradient(135deg, #1a1a2a, #121220);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-image i {
            font-size: 3rem;
            background: linear-gradient(135deg, #c77dff, #9c6cc5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Product Info */
        .product-info {
            padding: 1.2rem;
        }

        .product-category {
            font-size: 0.7rem;
            color: #c77dff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.4rem;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .price-wrapper {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-top: 0.5rem;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #c77dff;
        }

        .original-price {
            font-size: 0.75rem;
            color: #666;
            text-decoration: line-through;
        }

        /* ---------- PAGINATION ---------- */
        .pagination-wrapper {
            margin-top: 3rem;
            text-align: center;
        }

        .pagination-wrapper nav {
            display: inline-block;
        }

        .pagination-wrapper nav > div {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            background: #12121a;
            color: #e0e0e0;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid rgba(156, 108, 197, 0.2);
            transition: all 0.2s;
        }

        .pagination-wrapper a:hover {
            background: rgba(156, 108, 197, 0.15);
            border-color: #9c6cc5;
            color: #c77dff;
        }

        .pagination-wrapper .active span {
            background: linear-gradient(135deg, #9c6cc5, #7b2cbf);
            color: white;
            border-color: transparent;
        }

        .pagination-wrapper .disabled span {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem;
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 3rem;
            color: #9c6cc5;
            opacity: 0.5;
            margin-bottom: 1rem;
            display: block;
        }

        .empty-state p {
            color: #888;
        }

        /* ---------- FOOTER ---------- */
        .footer {
            background: #050508;
            padding: 2rem 5%;
            text-align: center;
            border-top: 1px solid rgba(156, 108, 197, 0.1);
        }

        .footer p {
            color: #666;
            font-size: 0.8rem;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 1.6rem;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .pagination-wrapper a,
            .pagination-wrapper span {
                min-width: 34px;
                height: 34px;
                padding: 0 8px;
                font-size: 0.75rem;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- ==================== NAVBAR ==================== -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                MYKONO <span>| PREMIUM FRAGRANCE</span>
            </div>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="/products" class="active">Produk</a>
                <a href="#">Tentang</a>
                
                @auth
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Admin Panel
                                </a>
                                <hr>
                            @endif
                            <a href="{{ route('profile.index') }}">
                                <i class="fas fa-user"></i> Profil Saya
                            </a>
                            <a href="{{ route('profile.transactions') }}">
                                <i class="fas fa-history"></i> Riwayat Transaksi
                            </a>
                            <a href="{{ route('wishlist.index') }}">
                                <i class="fas fa-heart"></i> Wishlist
                            </a>
                            <a href="{{ route('profile.change-password') }}">
                                <i class="fas fa-key"></i> Ganti Password
                            </a>
                            <hr>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="/register">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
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

    <!-- ==================== HERO SECTION ==================== -->
    <section class="hero">
        <h1>Koleksi <span>Parfum MyKono</span></h1>
        <p>Temukan aroma signature Anda dari koleksi terbaik kami. 100% original, halal, dan long lasting.</p>
    </section>

    <!-- ==================== CATEGORY FILTER ==================== -->
    <section class="category-section">
        <div class="category-wrapper">
            <a href="/products" class="category-btn {{ !request()->has('category') ? 'active' : '' }}">
                Semua
            </a>
            @foreach($categories as $category)
                <a href="/products?category={{ $category->id }}" 
                   class="category-btn {{ request()->get('category') == $category->id ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </section>

    <!-- ==================== PRODUCTS SECTION ==================== -->
    <section class="products-section">
        <div class="section-header">
            <h2 class="section-title">
                Semua <span>Produk</span>
            </h2>
            <div class="result-count">
                @if(request()->has('category'))
                    Menampilkan {{ $products->total() }} produk di kategori ini
                @else
                    Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
                @endif
            </div>
        </div>

        <div class="product-grid">
            @forelse($products as $product)
                <a href="{{ route('products.show', $product->id) }}" class="product-card">
                    <div class="product-image">
                        @php
                            $imagePath = $product->image ?? '';
                            $hasImage = $imagePath && Storage::disk('public')->exists($imagePath);
                        @endphp

                        @if($hasImage)
                            <img src="{{ Storage::url($imagePath) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <i class="fas fa-perfume"></i>
                        @endif
                    </div>

                    <div class="product-info">
                        <div class="product-category">
                            {{ $product->category->name ?? 'Parfum' }}
                        </div>
                        <div class="product-name">
                            {{ $product->name }}
                        </div>
                        <div class="price-wrapper">
                            <span class="product-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span class="original-price">
                                Rp {{ number_format($product->price + 50000, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <p>Belum ada produk tersedia di kategori ini.</p>
                    <a href="/products" style="color: #c77dff; margin-top: 1rem; display: inline-block;">Lihat semua produk →</a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(method_exists($products, 'links') && $products->hasPages())
            <div class="pagination-wrapper">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @endif
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
        <p>✨ Aroma tahan lama | Halal certified | Free vial setiap pembelian ✨</p>
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyKono - Premium Fragrance Indonesia</title>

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

        /* ---------- CART ICON ---------- */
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

        /* ---------- HERO SECTION ---------- */
        .hero {
            background: linear-gradient(135deg, #0a0a0f 0%, #1a0a2e 50%, #0f0a1a 100%);
            padding: 5rem 5%;
            text-align: center;
            position: relative;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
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
            font-size: 1.1rem;
        }

        /* Free Vials Banner */
        .free-vials-banner {
            max-width: 900px;
            margin: 2rem auto 0;
            background: linear-gradient(135deg, rgba(30, 15, 50, 0.95), rgba(20, 10, 35, 0.98));
            border: 1px solid rgba(156, 108, 197, 0.4);
            border-radius: 24px;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .vial-icon {
            background: linear-gradient(135deg, #9c6cc5, #7b2cbf);
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .banner-text h3 {
            font-size: 1.3rem;
            margin-bottom: 0.3rem;
        }

        .banner-text h3 span {
            color: #c77dff;
        }

        .banner-text p {
            font-size: 0.85rem;
            color: #b0b0b0;
        }

        .btn-shop {
            background: linear-gradient(135deg, #9c6cc5, #7b2cbf);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-shop:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(156, 108, 197, 0.4);
        }

        /* Features */
        .features {
            padding: 4rem 5%;
            background: #0a0a0f;
        }

        .features-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            text-align: center;
            padding: 2rem;
            background: rgba(30, 15, 50, 0.4);
            border-radius: 20px;
            border: 1px solid rgba(156, 108, 197, 0.15);
            transition: all 0.3s;
        }

        .feature-card:hover {
            border-color: rgba(156, 108, 197, 0.4);
            transform: translateY(-5px);
        }

        .feature-card i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #c77dff, #9c6cc5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .feature-card p {
            font-size: 0.85rem;
            color: #888;
        }

        /* Best Seller Section */
        .bestseller {
            padding: 2rem 5% 4rem;
            background: #0a0a0f;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 2rem;
            text-align: center;
        }

        .section-title span {
            background: linear-gradient(135deg, #c77dff, #9c6cc5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .product-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: linear-gradient(135deg, #12121a, #0d0d15);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid rgba(156, 108, 197, 0.15);
            text-decoration: none;
            color: white;
            display: block;
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(156, 108, 197, 0.5);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }

        .product-image {
            height: 260px;
            background: linear-gradient(135deg, #1a1a2a, #0f0f1a);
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
        }

        .product-image i {
            font-size: 3.5rem;
            background: linear-gradient(135deg, #c77dff, #9c6cc5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .product-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: linear-gradient(135deg, #9c6cc5, #7b2cbf);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .product-info {
            padding: 1.2rem;
        }

        .product-category {
            font-size: 0.7rem;
            color: #c77dff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.3rem;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #c77dff;
        }

        .view-all {
            text-align: center;
            margin-top: 3rem;
        }

        .btn-view-all {
            background: transparent;
            border: 2px solid rgba(156, 108, 197, 0.5);
            padding: 0.8rem 2rem;
            border-radius: 50px;
            color: #c77dff;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-view-all:hover {
            background: rgba(156, 108, 197, 0.1);
            border-color: #9c6cc5;
        }

        /* CTA Section */
        .cta-section {
            padding: 4rem 5%;
            background: linear-gradient(135deg, #1a0a2e, #0a0a0f);
            text-align: center;
            border-top: 1px solid rgba(156, 108, 197, 0.15);
            border-bottom: 1px solid rgba(156, 108, 197, 0.15);
        }

        .cta-section h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta-section p {
            color: #b0b0b0;
            margin-bottom: 2rem;
        }

        .btn-cta {
            background: linear-gradient(135deg, #9c6cc5, #7b2cbf);
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            color: white;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-cta:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(156, 108, 197, 0.5);
        }

        /* Footer */
        .footer {
            background: #050508;
            padding: 3rem 5%;
            text-align: center;
            border-top: 1px solid rgba(156, 108, 197, 0.15);
        }

        .footer p {
            color: #666;
            font-size: 0.85rem;
        }

        .social-icons {
            margin-bottom: 1.5rem;
        }

        .social-icons a {
            color: #888;
            margin: 0 10px;
            font-size: 1.2rem;
            transition: color 0.3s;
        }

        .social-icons a:hover {
            color: #c77dff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            .free-vials-banner {
                flex-direction: column;
                text-align: center;
            }
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
            }
            .nav-links {
                gap: 1rem;
            }
            .section-title {
                font-size: 1.5rem;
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
                <a href="/" class="active">Beranda</a>
                <a href="{{ route('products.index') }}">Produk</a>
                <a href="#">Tentang</a>
                
                @auth
                    <!-- Dropdown Profil untuk User yang Sudah Login -->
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
        <h1>Discover Your <span>Signature Scent</span></h1>
        <p>Nikmati aroma tahan lama dengan koleksi parfum premium MyKono. 100% original, halal, dan long lasting.</p>

        <div class="free-vials-banner">
            <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                <div class="vial-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <div class="banner-text">
                    <h3><span>FREE VIALS</span> FOR EVERY PURCHASE</h3>
                    <p>Dapatkan vial gratis 2ml untuk setiap pembelian produk MyKono. Koleksi parfum eksklusif dengan aroma tahan lama.</p>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="btn-shop">Shop Now →</a>
        </div>
    </section>

    <!-- ==================== FEATURES ==================== -->
    <section class="features">
        <div class="features-container">
            <div class="feature-card">
                <i class="fas fa-leaf"></i>
                <h3>100% Original</h3>
                <p>Produk original dengan kualitas terbaik</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-clock"></i>
                <h3>Long Lasting</h3>
                <p>Aroma tahan hingga 12 jam</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-certificate"></i>
                <h3>Halal Certified</h3>
                <p>Bersertifikat halal MUI</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-gift"></i>
                <h3>Free Vial</h3>
                <p>Setiap pembelian gratis vial 2ml</p>
            </div>
        </div>
    </section>

    <!-- ==================== BEST SELLER PRODUCTS ==================== -->
    <section class="bestseller">
        <h2 class="section-title">Best <span>Seller</span></h2>
        <div class="product-grid">
            @php
                // Ambil 4 produk best seller dari database
                $bestProducts = \App\Models\Product::where('is_active', 1)
                    ->whereIn('name', ['California Blue', 'Hawaiian Crush', 'Enchanted', 'Sparkling Rose'])
                    ->with('category')
                    ->get();
            @endphp

            @forelse($bestProducts as $product)
                <a href="{{ route('products.show', $product->id) }}" class="product-card">
                    <div class="product-image">
                        @php
                            $imagePath = $product->image ?? '';
                            $hasImage = $imagePath && Storage::disk('public')->exists($imagePath);
                        @endphp
                        @if($hasImage)
                            <img src="{{ Storage::url($imagePath) }}" alt="{{ $product->name }}">
                        @else
                            <i class="fas fa-perfume"></i>
                        @endif
                        <div class="product-badge">Best Seller</div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">{{ $product->category->name ?? 'Parfum' }}</div>
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    </div>
                </a>
            @empty
                <!-- Fallback produk jika database kosong -->
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-perfume"></i>
                        <div class="product-badge">Best Seller</div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Woody & Earthy</div>
                        <div class="product-name">MyKono Noir Intense</div>
                        <div class="product-price">Rp 350.000</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-perfume"></i>
                        <div class="product-badge">Premium</div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Woody & Earthy</div>
                        <div class="product-name">MyKono Oud Royal</div>
                        <div class="product-price">Rp 450.000</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-perfume"></i>
                        <div class="product-badge">Best Seller</div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Fresh & Citrus</div>
                        <div class="product-name">MyKono Fresh Marine</div>
                        <div class="product-price">Rp 275.000</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-perfume"></i>
                        <div class="product-badge">Free Vial</div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Sweet & Floral</div>
                        <div class="product-name">MyKono Sweet Vanilla</div>
                        <div class="product-price">Rp 295.000</div>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="view-all">
            <a href="{{ route('products.index') }}" class="btn-view-all">Lihat Semua Produk →</a>
        </div>
    </section>

    <!-- ==================== CTA SECTION ==================== -->
    <section class="cta-section">
        <h2>Mulai Perjalanan <span style="color: #c77dff;">Aromamu</span></h2>
        <p>Temukan wangi signature yang mencerminkan kepribadianmu</p>
        <a href="{{ route('products.index') }}" class="btn-cta">Belanja Sekarang</a>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <div class="social-icons">
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-tiktok"></i></a>
        </div>
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
        <p style="margin-top: 0.5rem;">✨ Aroma tahan lama | Halal certified | Free vial setiap pembelian ✨</p>
    </footer>

</body>
</html>
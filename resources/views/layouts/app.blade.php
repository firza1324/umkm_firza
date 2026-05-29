<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mykonos Parfume - Parfum Lokal Berkualitas')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        /* ========== NAVBAR STYLE MYKONOS ========== */
        .navbar-mykonos {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1.2rem 0;
            transition: all 0.4s ease;
            background: transparent;
        }
        
        .navbar-mykonos.scrolled {
            background: white;
            padding: 0.8rem 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
        }
        
        .navbar-mykonos.scrolled .nav-link,
        .navbar-mykonos.scrolled .navbar-brand {
            color: #1a1a2e !important;
        }
        
        .navbar-mykonos.scrolled .nav-link:hover {
            color: #764ba2 !important;
        }
        
        .navbar-mykonos .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: white;
            transition: all 0.3s ease;
        }
        
        .navbar-mykonos.scrolled .navbar-brand {
            font-size: 1.6rem;
        }
        
        .navbar-mykonos .navbar-brand span {
            background: linear-gradient(135deg, #fff 0%, #e0d4ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .navbar-mykonos.scrolled .navbar-brand span {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .navbar-mykonos .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.95rem;
        }
        
        .navbar-mykonos.scrolled .nav-link {
            color: #333 !important;
        }
        
        .navbar-mykonos .nav-link:hover {
            color: #e0d4ff !important;
        }
        
        .navbar-mykonos.scrolled .nav-link:hover {
            color: #764ba2 !important;
        }
        
        /* Underline effect on hover */
        .navbar-mykonos .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0%;
            height: 2px;
            background: linear-gradient(135deg, #fff 0%, #e0d4ff 100%);
            transition: width 0.3s ease;
        }
        
        .navbar-mykonos.scrolled .nav-link::after {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .navbar-mykonos .nav-link:hover::after {
            width: 100%;
        }
        
        /* Icon buttons */
        .icon-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 1.2rem;
            margin-left: 1rem;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .navbar-mykonos.scrolled .icon-btn {
            color: #333;
        }
        
        .icon-btn:hover {
            transform: scale(1.05);
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -12px;
            background: #ff6b6b;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
        }
        
        /* Dropdown menu */
        .dropdown-menu-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 15px;
            padding: 10px 0;
        }
        
        .dropdown-menu-custom .dropdown-item {
            padding: 10px 25px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        
        .dropdown-menu-custom .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        /* Mobile menu */
        .navbar-toggler {
            border: none;
            color: white;
        }
        
        .navbar-mykonos.scrolled .navbar-toggler {
            color: #333;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        /* Cart sidebar */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: white;
            z-index: 1100;
            transition: right 0.3s ease;
            box-shadow: -5px 0 30px rgba(0,0,0,0.1);
        }
        
        .cart-sidebar.open {
            right: 0;
        }
        
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1050;
            display: none;
        }
        
        .cart-overlay.show {
            display: block;
        }
        
        @media (max-width: 992px) {
            .navbar-mykonos .nav-link {
                color: #333 !important;
            }
            .navbar-mykonos .icon-btn {
                color: #333 !important;
            }
            .navbar-mykonos {
                background: white;
                padding: 0.8rem 0;
            }
            .navbar-mykonos .navbar-brand {
                color: #1a1a2e !important;
            }
            .navbar-mykonos .navbar-brand span {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
        }
        
        @media (max-width: 576px) {
            .cart-sidebar {
                width: 100%;
                right: -100%;
            }
        }
        
        /* Main content padding for fixed navbar */
        main {
            padding-top: 0;
        }
    </style>
</head>
<body>

<!-- Cart Sidebar -->
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
        <h5 class="mb-0">
            <i class="fas fa-shopping-bag me-2"></i> Shopping Cart
        </h5>
        <button class="btn-close" id="closeCartBtn"></button>
    </div>
    <div class="p-4" style="overflow-y: auto; height: calc(100% - 80px);">
        @auth
            @php
                $cartItems = \App\Models\Cart::with('product')->where('user_id', auth()->id())->get();
            @endphp
            @if($cartItems->count() > 0)
                @foreach($cartItems as $item)
                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                    <img src="{{ $item->product->image ? asset($item->product->image) : 'https://via.placeholder.com/60' }}" 
                         width="60" height="60" style="object-fit: cover; border-radius: 10px;">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                        <p class="text-muted mb-0 small">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-end">
                        <p class="fw-bold mb-0">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong>Rp {{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 0, ',', '.') }}</strong>
                    </div>
                    <a href="{{ route('cart.index') }}" class="btn btn-dark w-100 mb-2">View Cart</a>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100">Checkout</a>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                    <p>Your cart is empty</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Shop Now</a>
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <i class="fas fa-user-lock fa-3x text-muted mb-3"></i>
                <p>Please login to view your cart</p>
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            </div>
        @endauth
    </div>
</div>

<!-- Navbar Mykonos Style -->
<nav class="navbar navbar-expand-lg navbar-mykonos" id="mainNavbar">
    <div class="container">
        <!-- Left Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">HOME</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">SHOP</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">COLLECTION</a>
                </li>
            </ul>
        </div>
        
        <!-- Brand / Logo -->
        <a class="navbar-brand mx-auto" href="{{ route('home') }}">
            MYKONOS
        </a>
        
        <!-- Right Menu -->
        <div class="d-flex align-items-center">
            @auth
                <div class="dropdown">
                    <button class="icon-btn" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                        <li><a class="dropdown-item" href="{{ route('profile.index') }}">
                            <i class="fas fa-user-circle me-2"></i> My Profile
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('profile.transactions') }}">
                            <i class="fas fa-receipt me-2"></i> Order History
                        </a></li>
                        @if(Auth::user()->isAdmin())
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard Admin
                            </a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                <button class="icon-btn" id="openCartBtn">
                    <i class="fas fa-shopping-bag"></i>
                    @php
                        $cartTotal = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                    @endphp
                    @if($cartTotal > 0)
                        <span class="cart-badge">{{ $cartTotal }}</span>
                    @endif
                </button>
            @else
                <a href="{{ route('login') }}" class="icon-btn">
                    <i class="fas fa-user"></i>
                </a>
                <a href="{{ route('cart.index') }}" class="icon-btn">
                    <i class="fas fa-shopping-bag"></i>
                </a>
            @endauth
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="bg-dark text-white mt-5 py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h4 class="fw-bold mb-3">MYKONOS</h4>
                <p>Parfum lokal berkualitas tinggi dengan aroma tahan lama. Inspired by the vibrant spirit of Mykonos.</p>
                <div class="mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-tiktok fa-lg"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <h6 class="fw-bold mb-3">SHOP</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">All Products</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Best Sellers</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">New Arrivals</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Limited Edition</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6 class="fw-bold mb-3">SUPPORT</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Shipping Info</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Returns</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6 class="fw-bold mb-3">NEWSLETTER</h6>
                <p class="text-white-50 small">Subscribe to get special offers, free giveaways, and exclusive deals.</p>
                <div class="input-group">
                    <input type="email" class="form-control form-control-sm bg-dark border-white-50 text-white" placeholder="Email address">
                    <button class="btn btn-outline-light btn-sm" type="button">Subscribe</button>
                </div>
            </div>
        </div>
        <hr class="border-white-50">
        <div class="text-center text-white-50 small">
            &copy; 2025 MYKONOS. All rights reserved. Made with <i class="fas fa-heart text-danger"></i> in Indonesia
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNavbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Cart sidebar functionality
    const openCartBtn = document.getElementById('openCartBtn');
    const cartSidebar = document.getElementById('cartSidebar');
    const cartOverlay = document.getElementById('cartOverlay');
    const closeCartBtn = document.getElementById('closeCartBtn');
    
    if (openCartBtn) {
        openCartBtn.addEventListener('click', function() {
            cartSidebar.classList.add('open');
            cartOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    }
    
    function closeCart() {
        cartSidebar.classList.remove('open');
        cartOverlay.classList.remove('show');
        document.body.style.overflow = '';
    }
    
    if (closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
    if (cartOverlay) cartOverlay.addEventListener('click', closeCart);
    
    // Close cart with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && cartSidebar?.classList.contains('open')) {
            closeCart();
        }
    });
</script>

@stack('scripts')
</body>
</html>
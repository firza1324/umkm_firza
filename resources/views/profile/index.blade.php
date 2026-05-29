<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - MyKono</title>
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
        .nav-links a:hover, .nav-links a.active { color: #c77dff; }

        /* Dropdown */
        .dropdown { position: relative; display: inline-block; }
        .dropdown-toggle { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .dropdown-toggle i:last-child { font-size: 0.7rem; transition: transform 0.3s; }
        .dropdown:hover .dropdown-toggle i:last-child { transform: rotate(180deg); }
        .dropdown-menu { position: absolute; top: 100%; right: 0; background: linear-gradient(135deg,#12121a,#0d0d15); border: 1px solid rgba(156,108,197,0.2); border-radius: 12px; min-width: 200px; opacity: 0; visibility: hidden; transform: translateY(-10px); transition: all 0.3s; z-index: 1000; backdrop-filter: blur(10px); }
        .dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown-menu a, .dropdown-menu button { display: flex; align-items: center; gap: 10px; padding: 0.8rem 1rem; color: #e0e0e0; text-decoration: none; font-size: 0.85rem; transition: all 0.2s; width: 100%; text-align: left; background: transparent; border: none; cursor: pointer; font-family: 'Inter', sans-serif; }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: rgba(156,108,197,0.15); color: #c77dff; }
        .dropdown-menu hr { margin: 0.3rem 0; border: none; border-top: 1px solid rgba(255,255,255,0.1); }
        .dropdown-menu i { width: 20px; font-size: 0.9rem; }

        /* Profile Layout */
        .profile-wrapper { max-width: 1200px; margin: 3rem auto; padding: 0 5%; display: grid; grid-template-columns: 280px 1fr; gap: 2rem; }
        .profile-sidebar { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 24px; padding: 1.5rem; border: 1px solid rgba(156,108,197,0.15); height: fit-content; }
        .avatar-img { width: 100px; height: 100px; background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto; overflow: hidden; }
        .avatar-img img { width: 100%; height: 100%; object-fit: cover; }
        .profile-name-sidebar { text-align: center; font-weight: 700; margin-top: 1rem; }
        .profile-email-sidebar { text-align: center; color: #888; font-size: 0.8rem; margin-top: 0.3rem; }
        .sidebar-menu { margin-top: 1.5rem; }
        .sidebar-menu a { display: flex; align-items: center; gap: 0.8rem; padding: 0.8rem 1rem; color: #e0e0e0; text-decoration: none; border-radius: 12px; transition: all 0.3s; margin-bottom: 0.5rem; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(156,108,197,0.15); color: #c77dff; }

        .profile-content { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 24px; padding: 2rem; border: 1px solid rgba(156,108,197,0.15); }
        .section-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; }
        .section-title span { background: linear-gradient(135deg,#c77dff,#9c6cc5); -webkit-background-clip: text; background-clip: text; color: transparent; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #c77dff; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.8rem; background: #1a1a2a; border: 1px solid rgba(156,108,197,0.3); border-radius: 12px; color: white; font-family: 'Inter', sans-serif; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #9c6cc5; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .btn-save { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 0.8rem 2rem; border-radius: 12px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .btn-save:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(156,108,197,0.4); }

        .alert-success { background: rgba(76,175,80,0.2); border: 1px solid #4caf50; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; color: #4caf50; }
        .alert-error { background: rgba(220,53,69,0.2); border: 1px solid #dc3545; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; color: #dc3545; }

        .footer { background: #050508; padding: 2rem 5%; text-align: center; border-top: 1px solid rgba(156,108,197,0.1); margin-top: 3rem; }
        .footer p { color: #666; font-size: 0.8rem; }

        @media (max-width: 768px) {
            .profile-wrapper { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .nav-links { gap: 1rem; }
        }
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
                
                @auth
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="{{ route('profile.index') }}">
                                <i class="fas fa-user"></i> Profil Saya
                            </a>
                            <a href="{{ route('profile.transactions') }}">
                                <i class="fas fa-history"></i> Riwayat Transaksi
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
                    <a href="/login"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="/register"><i class="fas fa-user-plus"></i> Register</a>
                @endauth
                
                <a href="#"><i class="fas fa-shopping-bag"></i></a>
            </div>
        </div>
    </nav>

    <!-- Profile Content -->
    <div class="profile-wrapper">
        <div class="profile-sidebar">
            <div class="avatar-img">
                @if(Auth::user()->avatar)
                    <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </div>
            <div class="profile-name-sidebar">{{ Auth::user()->name }}</div>
            <div class="profile-email-sidebar">{{ Auth::user()->email }}</div>
            <div class="sidebar-menu">
                <a href="{{ route('profile.index') }}" class="active">
                    <i class="fas fa-user"></i> Profil Saya
                </a>
                <a href="{{ route('profile.transactions') }}">
                    <i class="fas fa-history"></i> Riwayat Transaksi
                </a>
                <a href="{{ route('profile.change-password') }}">
                    <i class="fas fa-key"></i> Ganti Password
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin-top: 1rem;">
                    @csrf
                    <button type="submit" style="width: 100%; display: flex; align-items: center; gap: 0.8rem; padding: 0.8rem 1rem; background: transparent; border: none; color: #e0e0e0; cursor: pointer; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 1rem;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="profile-content">
            <h1 class="section-title">Profil <span>Saya</span></h1>

            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <i class="fas fa-exclamation-circle"></i> {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="{{ Auth::user()->email }}" disabled style="opacity: 0.7;">
                        <small style="color: #888;">Email tidak dapat diubah</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="form-group">
                        <label>Foto Profil</label>
                        <input type="file" name="avatar" accept="image/*">
                        <small style="color: #888;">Format: JPG, PNG (Max 2MB)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="address" rows="3" placeholder="Masukkan alamat lengkap Anda">{{ old('address', Auth::user()->address) }}</textarea>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 MyKono - Premium Fragrance Indonesia. All rights reserved.</p>
        <p>✨ Aroma tahan lama | Halal certified | Free vial setiap pembelian ✨</p>
    </footer>

</body>
</html>
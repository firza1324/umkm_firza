<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - MyKono</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0a0a0f; color: #ffffff; }

        .admin-container { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: linear-gradient(135deg, #12121a, #0d0d15); border-right: 1px solid rgba(156,108,197,0.2); padding: 1.5rem; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-logo { font-size: 1.5rem; font-weight: 800; background: linear-gradient(135deg,#c77dff,#9c6cc5); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 2rem; text-align: center; }
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 0.5rem; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; padding: 0.8rem 1rem; color: #e0e0e0; text-decoration: none; border-radius: 12px; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(156,108,197,0.15); color: #c77dff; }
        .sidebar-menu i { width: 24px; }

        .main-content { margin-left: 280px; flex: 1; }
        .topbar { background: rgba(10,10,15,0.95); backdrop-filter: blur(12px); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(156,108,197,0.2); position: sticky; top: 0; z-index: 100; }
        .page-title { font-size: 1.5rem; font-weight: 600; }
        .user-info { display: flex; align-items: center; gap: 1rem; }
        .user-info a { color: #e0e0e0; text-decoration: none; transition: color 0.3s; }
        .user-info a:hover { color: #c77dff; }
        .logout-btn { background: rgba(156,108,197,0.2); border: 1px solid rgba(156,108,197,0.5); padding: 0.5rem 1rem; border-radius: 8px; color: #c77dff; text-decoration: none; transition: all 0.3s; cursor: pointer; }
        .logout-btn:hover { background: rgba(156,108,197,0.4); }
        .content { padding: 2rem; }

        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; padding: 1.5rem; border: 1px solid rgba(156,108,197,0.15); }
        .stat-card h3 { font-size: 0.85rem; color: #888; margin-bottom: 0.5rem; }
        .stat-card .value { font-size: 2rem; font-weight: 700; color: #c77dff; }

        .data-table { width: 100%; background: linear-gradient(135deg,#12121a,#0d0d15); border-radius: 20px; overflow: hidden; border: 1px solid rgba(156,108,197,0.15); }
        .data-table th, .data-table td { padding: 1rem; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .data-table th { background: rgba(0,0,0,0.2); color: #c77dff; font-weight: 600; }
        .data-table tr:hover { background: rgba(156,108,197,0.05); }

        .btn-primary { background: linear-gradient(135deg,#9c6cc5,#7b2cbf); border: none; padding: 0.6rem 1.2rem; border-radius: 8px; color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s; }
        .btn-primary:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(156,108,197,0.4); }
        .btn-edit { background: rgba(23,162,184,0.2); border: 1px solid #17a2b8; padding: 0.3rem 0.8rem; border-radius: 6px; color: #17a2b8; text-decoration: none; font-size: 0.8rem; display: inline-block; }
        .btn-delete { background: rgba(220,53,69,0.2); border: 1px solid #dc3545; padding: 0.3rem 0.8rem; border-radius: 6px; color: #dc3545; text-decoration: none; font-size: 0.8rem; cursor: pointer; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #c77dff; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.8rem; background: #1a1a2a; border: 1px solid rgba(156,108,197,0.3); border-radius: 8px; color: white; font-family: 'Inter', sans-serif; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #9c6cc5; }

        .alert-success { background: rgba(76,175,80,0.2); border: 1px solid #4caf50; padding: 1rem; border-radius: 12px; margin-bottom: 1rem; color: #4caf50; }
        .alert-error { background: rgba(220,53,69,0.2); border: 1px solid #dc3545; padding: 1rem; border-radius: 12px; margin-bottom: 1rem; color: #dc3545; }

        .status-badge { padding: 0.2rem 0.6rem; border-radius: 50px; font-size: 0.7rem; font-weight: 600; display: inline-block; }
        .status-pending { background: rgba(255,193,7,0.2); color: #ffc107; }
        .status-processing { background: rgba(23,162,184,0.2); color: #17a2b8; }
        .status-completed { background: rgba(40,167,69,0.2); color: #28a745; }
        .status-cancelled { background: rgba(220,53,69,0.2); color: #dc3545; }

        @media (max-width: 768px) { .sidebar { width: 80px; padding: 1rem; } .sidebar-logo { font-size: 0; } .sidebar-logo::before { content: "M"; font-size: 1.5rem; } .sidebar-menu a span { display: none; } .main-content { margin-left: 80px; } }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <div class="sidebar-logo">MYKONO ADMIN</div>
            <ul class="sidebar-menu">
                <li><a href="/">
                    <i class="fas fa-home"></i> <span>Beranda</span>
                </a></li>
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a></li>
                <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> <span>Produk</span>
                </a></li>
                <li><a href="{{ route('admin.transactions.index') }}" class="{{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i> <span>Transaksi</span>
                </a></li>
                <li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> <span>Customer</span>
                </a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="topbar">
                <h1 class="page-title">@yield('title')</h1>
                <div class="user-info">
                    <a href="/">
                        <i class="fas fa-home"></i> Beranda
                    </a>
                    <span><i class="fas fa-user-shield"></i> {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
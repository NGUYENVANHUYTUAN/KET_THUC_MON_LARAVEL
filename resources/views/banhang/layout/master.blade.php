<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastry Shop – Tiệm bánh ngọt</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff6600;
            --primary-dark: #e05500;
            --primary-light: #fff3eb;
            --secondary: #0f172a;
            --accent: #ef4444;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-600: #475569;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --radius: 16px;
            --radius-sm: 8px;
            --glass: rgba(255, 255, 255, 0.8);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #fff;
            color: var(--gray-800);
            margin: 0;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: var(--gray-900);
            color: #94a3b8;
            font-size: 0.75rem;
            padding: 0.5rem 0;
            font-weight: 500;
        }
        .topbar a { color: #cbd5e1; text-decoration: none; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .topbar a:hover { color: #fff; }
        .topbar .sep { margin: 0 0.75rem; color: #334155; }

        /* ── NAVBAR ── */
        .main-navbar {
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0.75rem 0;
            transition: all 0.3s ease;
        }
        .main-navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: var(--shadow-md);
        }
        .main-navbar .navbar-brand {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary) !important;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .main-navbar .navbar-brand span { color: var(--gray-900); }
        
        .main-navbar .nav-link {
            color: var(--gray-800) !important;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            border-radius: 50px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .main-navbar .nav-link:hover {
            color: var(--primary) !important;
            background: var(--primary-light);
        }
        .main-navbar .nav-link.active {
            color: var(--primary) !important;
            background: var(--primary-light);
        }

        /* Search Bar */
        .search-container {
            flex: 1;
            max-width: 400px;
            margin: 0 2rem;
        }
        .search-form {
            position: relative;
            background: var(--gray-100);
            border-radius: 50px;
            padding: 2px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        .search-form:focus-within {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(255, 102, 0, 0.1);
        }
        .search-form input {
            background: transparent;
            border: none;
            padding: 0.5rem 1rem 0.5rem 2.75rem;
            font-size: 0.875rem;
            width: 100%;
            outline: none;
            color: var(--gray-900);
        }
        .search-form .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-600);
            pointer-events: none;
            font-size: 0.9rem;
        }
        .search-form button {
            position: absolute;
            right: 4px;
            top: 4px;
            bottom: 4px;
            width: 32px;
            height: 32px;
            background: var(--primary);
            border: none;
            border-radius: 50%;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .search-form button:hover {
            background: var(--primary-dark);
            transform: scale(1.05);
        }

        /* Action Buttons */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .action-btn {
            position: relative;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: var(--gray-800);
            text-decoration: none;
            transition: all 0.3s ease;
            background: var(--gray-100);
            font-size: 1.1rem;
        }
        .action-btn:hover {
            background: var(--primary-light);
            color: var(--primary);
            transform: translateY(-2px);
        }
        .btn-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: var(--primary);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            padding: 0 4px;
        }
        .action-btn.wishlist:hover { color: #ef4444; background: #fff1f1; }
        .action-btn.wishlist .btn-badge { background: #ef4444; }

        /* ── BUTTONS ── */
        .btn-primary-custom {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: .55rem 1.4rem;
            font-weight: 600;
            font-size: .9rem;
            transition: background .2s, transform .15s, box-shadow .2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            cursor: pointer;
        }
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: scale(1.04);
            box-shadow: 0 4px 14px rgba(255,102,0,.35);
        }
        .btn-outline-custom {
            background: transparent;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            border-radius: 50px;
            padding: .5rem 1.3rem;
            font-weight: 600;
            font-size: .9rem;
            transition: all .2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            cursor: pointer;
        }
        .btn-outline-custom:hover { background: var(--primary); color: #fff; }

        /* ── PRODUCT CARD ── */
        .product-card {
            background: #fff;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: box-shadow .25s, transform .25s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); }
        .product-card .card-img-wrap {
            position: relative;
            overflow: hidden;
            background: var(--gray-50);
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .product-card .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s;
        }
        .product-card:hover .card-img-wrap img { transform: scale(1.06); }
        .product-card .sale-badge {
            position: absolute;
            top: .7rem; left: .7rem;
            background: var(--primary);
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            padding: .2rem .55rem;
            border-radius: 50px;
            letter-spacing: .5px;
        }
        .product-card .card-body { padding: 1rem; flex: 1; display: flex; flex-direction: column; }
        .product-card .card-title {
            font-size: .92rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: .4rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .price-original {
            font-size: .8rem;
            color: #9ca3af;
            text-decoration: line-through;
            margin-right: .3rem;
        }
        .price-sale {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
        }
        .product-card .card-footer-actions {
            display: flex;
            gap: .5rem;
            margin-top: auto;
            padding-top: .8rem;
        }
        .btn-cart-icon {
            background: var(--primary-light);
            color: var(--primary);
            border: none;
            border-radius: 50px;
            width: 38px; height: 38px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            transition: background .2s, transform .15s;
            text-decoration: none;
            flex-shrink: 0;
        }
        .btn-cart-icon:hover { background: var(--primary); color: #fff; transform: scale(1.1); }

        /* ── SECTION TITLE ── */
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-800);
            position: relative;
            padding-bottom: .6rem;
            margin-bottom: 1.5rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 48px; height: 3px;
            background: var(--primary);
            border-radius: 2px;
        }
        .section-subtitle { color: var(--gray-600); font-size: .9rem; margin-top: -.8rem; margin-bottom: 1.5rem; }

        /* ── INNER HEADER / BREADCRUMB ── */
        .page-header {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--primary-light) 100%);
            border-bottom: 1px solid var(--gray-200);
            padding: 1.5rem 0;
        }
        .page-header h1 { font-size: 1.4rem; font-weight: 700; margin: 0; }
        .breadcrumb { margin: 0; background: none; padding: 0; font-size: .85rem; }
        .breadcrumb-item a { color: var(--primary); text-decoration: none; }
        .breadcrumb-item.active { color: var(--gray-600); }
        .breadcrumb-item + .breadcrumb-item::before { color: var(--gray-600); }

        /* ── FORM INPUTS ── */
        .form-control, .form-select {
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            padding: .6rem .9rem;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255,102,0,.12);
            outline: none;
        }
        .form-label { font-weight: 500; font-size: .88rem; color: var(--gray-800); margin-bottom: .35rem; }

        /* ── TABLE ── */
        .modern-table { border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm); }
        .modern-table thead th {
            background: var(--gray-800);
            color: #fff;
            font-weight: 600;
            font-size: .85rem;
            padding: .9rem 1rem;
            border: none;
        }
        .modern-table tbody td { padding: .85rem 1rem; vertical-align: middle; border-color: var(--gray-100); font-size: .9rem; }
        .modern-table tbody tr:hover { background: var(--primary-light); }

        /* ── FOOTER ── */
        .site-footer {
            background: var(--gray-800);
            color: #d1d5db;
            padding: 3rem 0 1.5rem;
        }
        .site-footer h5 {
            color: #fff;
            font-weight: 600;
            font-size: .95rem;
            margin-bottom: 1rem;
            position: relative;
            padding-bottom: .5rem;
        }
        .site-footer h5::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 28px; height: 2px;
            background: var(--primary);
        }
        .site-footer a { color: #9ca3af; text-decoration: none; font-size: .88rem; transition: color .2s; display: block; margin-bottom: .35rem; }
        .site-footer a:hover { color: var(--primary); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.08); margin-top: 2rem; padding-top: 1.2rem; font-size: .82rem; color: #6b7280; }
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px; height: 34px;
            background: rgba(255,255,255,.08);
            border-radius: 50%;
            color: #d1d5db;
            font-size: .85rem;
            transition: background .2s, color .2s;
            margin-right: .4rem;
        }
        .social-links a:hover { background: var(--primary); color: #fff; }

        /* ── NEWSLETTER ── */
        .newsletter-input-group { display: flex; gap: .5rem; }
        .newsletter-input-group input {
            flex: 1;
            background: rgba(255,255,255,.08);
            border: 1.5px solid rgba(255,255,255,.15);
            border-radius: 50px;
            color: #fff;
            padding: .5rem 1rem;
            font-size: .85rem;
        }
        .newsletter-input-group input::placeholder { color: #9ca3af; }
        .newsletter-input-group input:focus { outline: none; border-color: var(--primary); }
        .newsletter-input-group button {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: .5rem 1.1rem;
            font-size: .85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }
        .newsletter-input-group button:hover { background: var(--primary-dark); }

        /* ── MISC ── */
        .alert-success { border-radius: var(--radius-sm); border: none; background: #ecfdf5; color: #065f46; }
        .alert-danger  { border-radius: var(--radius-sm); border: none; background: #fef2f2; color: #991b1b; }
        .pagination .page-link { border-radius: 8px !important; margin: 0 2px; color: var(--primary); border-color: var(--gray-200); }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .pagination .page-link:hover { background: var(--primary-light); color: var(--primary); }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp .5s ease both; }

        /* Responsive */
        @media (max-width: 768px) {
            .search-form input { width: 150px; }
            .search-form input:focus { width: 170px; }
            .product-card .card-img-wrap { height: 180px; }
        }
    </style>
    @yield('css')
</head>
<body>

    {{-- Topbar --}}
    <div class="topbar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <i class="fa fa-map-marker-alt me-1"></i> 90-92 Lê Thị Riêng, Quận 1, TP.HCM
                <span class="sep">|</span>
                <i class="fa fa-phone me-1"></i> 0163 296 7751
            </div>
            <div>
                <a href="#"><i class="fab fa-facebook-f me-3"></i></a>
                <a href="#"><i class="fab fa-instagram me-3"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <nav class="main-navbar navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('banhang.index') }}">
                Pastry<span>Shop</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="fa fa-bars" style="color:var(--primary)"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                {{-- Primary Menu --}}
                <ul class="navbar-nav gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('banhang.index') ? 'active' : '' }}" href="{{ route('banhang.index') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Sản phẩm</a>
                        <ul class="dropdown-menu">
                            @foreach($loai_sp as $loai)
                            <li><a class="dropdown-item" href="{{ route('banhang.product-type', $loai->id) }}">{{ $loai->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('banhang.about') ? 'active' : '' }}" href="{{ route('banhang.about') }}">Giới thiệu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('banhang.contacts') ? 'active' : '' }}" href="{{ route('banhang.contacts') }}">Liên hệ</a>
                    </li>
                </ul>

                {{-- Centered Search --}}
                <div class="search-container d-none d-xl-block">
                    <form class="search-form" role="search" method="get" action="/">
                        <i class="fa fa-search search-icon"></i>
                        <input type="text" name="s" placeholder="Bạn đang tìm gì hôm nay?">
                        <button type="submit"><i class="fa fa-arrow-right"></i></button>
                    </form>
                </div>

                {{-- Secondary Menu / Actions --}}
                <div class="nav-actions ms-auto">
                    <a href="{{ route('banhang.order-tracking') }}" class="nav-link d-none d-lg-inline-block {{ request()->routeIs('banhang.order-tracking') ? 'active' : '' }}">
                        Theo dõi
                    </a>
                    
                    <div class="sep d-none d-lg-block" style="width: 1px; height: 20px; background: var(--gray-200); margin: 0 0.5rem;"></div>

                    <a href="{{ route('banhang.wishlist') }}" class="action-btn wishlist" title="Sản phẩm yêu thích">
                        <i class="fa-regular fa-heart"></i>
                        <span class="btn-badge">{{ Session::has('wishlist') ? count(Session::get('wishlist')) : 0 }}</span>
                    </a>

                    <a href="{{ route('banhang.shopping-cart') }}" class="action-btn" title="Giỏ hàng">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="btn-badge">{{ Session::has('cart') ? Session('cart')->totalQty : 0 }}</span>
                    </a>

                    @if(!Auth::check())
                    <a href="{{ route('getlogin') }}" class="btn-primary-custom ms-2">
                        <i class="fa fa-user-circle"></i>
                        <span>Đăng nhập</span>
                    </a>
                    @else
                    <div class="dropdown">
                        <a href="#" class="action-btn" data-bs-toggle="dropdown">
                            <i class="fa fa-user text-primary"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 p-2" style="border-radius: 12px; min-width: 200px;">
                            <li class="px-3 py-2 border-bottom mb-2">
                                <small class="text-muted d-block" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Xin chào</small>
                                <strong style="color: var(--gray-900);">{{ Auth::user()->full_name }}</strong>
                            </li>
                            <li><a class="dropdown-item rounded-3 py-2" href="{{ route('banhang.profile') }}"><i class="fa fa-user-circle me-2 text-muted"></i>Thông tin tài khoản</a></li>
                            @if(Auth::user()->level == 1 || Auth::user()->level == 2)
                            <li><a class="dropdown-item rounded-3 py-2" href="{{ route('admin.getCateList') }}"><i class="fa fa-cogs me-2 text-muted"></i>Quản trị hệ thống</a></li>
                            @endif
                            <li><a class="dropdown-item rounded-3 py-2 text-danger" href="{{ route('getlogout') }}"><i class="fa fa-sign-out-alt me-2"></i>Đăng xuất</a></li>
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    @include('banhang.layout.footer')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.main-navbar').classList.add('scrolled');
            } else {
                document.querySelector('.main-navbar').classList.remove('scrolled');
            }
        });
    </script>
    <!-- ── Messenger Float Button ── -->
    <a href="https://m.me/nguyenvanhuytuan" target="_blank" id="messenger-btn" title="Nhắn tin qua Messenger">
        <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="mg" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" style="stop-color:#0078ff"/>
                    <stop offset="100%" style="stop-color:#a334fa"/>
                </linearGradient>
            </defs>
            <circle cx="24" cy="24" r="24" fill="url(#mg)"/>
            <path d="M24 8C15.16 8 8 14.71 8 23c0 4.5 1.97 8.54 5.13 11.37V40l4.94-2.72A17.2 17.2 0 0024 38c8.84 0 16-6.71 16-15S32.84 8 24 8zm1.6 20.2l-4.07-4.34-7.95 4.34 8.74-9.28 4.17 4.34 7.85-4.34-8.74 9.28z" fill="#fff"/>
        </svg>
        <span id="messenger-tooltip">Nhắn tin cho chúng tôi!</span>
    </a>
    <style>
        #messenger-btn {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 9999;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0,120,255,0.45);
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
        }
        #messenger-btn:hover {
            transform: scale(1.12) translateY(-3px);
            box-shadow: 0 8px 28px rgba(0,120,255,0.55);
        }
        #messenger-btn svg { width: 60px; height: 60px; }
        #messenger-tooltip {
            position: absolute;
            right: 70px;
            bottom: 50%;
            transform: translateY(50%);
            background: #1e293b;
            color: #fff;
            font-size: 0.78rem;
            font-weight: 600;
            white-space: nowrap;
            padding: 6px 12px;
            border-radius: 8px;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s;
        }
        #messenger-tooltip::after {
            content: '';
            position: absolute;
            right: -6px;
            top: 50%;
            transform: translateY(-50%);
            border: 6px solid transparent;
            border-left-color: #1e293b;
            border-right: none;
        }
        #messenger-btn:hover #messenger-tooltip { opacity: 1; }

        /* Pulse ring */
        #messenger-btn::before {
            content: '';
            position: absolute;
            width: 60px; height: 60px;
            border-radius: 50%;
            background: rgba(0,120,255,0.3);
            animation: pulse-ring 2s ease-out infinite;
        }
        @keyframes pulse-ring {
            0%   { transform: scale(1); opacity: 0.6; }
            100% { transform: scale(1.7); opacity: 0; }
        }
    </style>
    @yield('js')
</body>
</html>

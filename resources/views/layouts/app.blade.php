<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Store App')</title>
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f8f9fa;
            color: #333;
            line-height: 1.6;
            padding-bottom: 80px; /* Space for bottom nav - always visible */
        }

        /* Container to center on desktop but keep mobile width */
        .app-container {
            max-width: 428px; /* Mobile width */
            margin: 0 auto;
            background: #f8f9fa;
            min-height: 100vh;
            position: relative;
        }

        /* Top Navigation Bar */
        .top-nav {
            background: white;
            padding: 12px 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-nav-left {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
        }

        .logo {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            white-space: nowrap;
        }

        .search-bar {
            flex: 1;
            position: relative;
            min-width: 0;
        }

        .search-bar input {
            width: 100%;
            padding: 8px 12px 8px 32px;
            border: 1px solid #e0e0e0;
            border-radius: 20px;
            font-size: 14px;
            background: #f5f5f5;
        }

        .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 14px;
        }

        .top-nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-icon {
            font-size: 20px;
            cursor: pointer;
            color: #666;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-badge {
            position: relative;
        }

        .badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ff4444;
            color: white;
            border-radius: 10px;
            padding: 2px 5px;
            font-size: 10px;
            font-weight: bold;
            min-width: 16px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            padding: 16px;
            padding-bottom: 100px; /* Extra space for bottom nav */
        }

        /* Banner Section */
        .banner-section {
            margin-bottom: 16px;
        }

        .banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 20px;
            color: white;
            margin-bottom: 12px;
        }

        .banner h2 {
            font-size: 18px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .banner p {
            font-size: 13px;
            opacity: 0.9;
        }

        /* Category Navigation - Horizontal Scroll */
        .category-nav {
            background: white;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .category-scroll {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE */
        }

        .category-scroll::-webkit-scrollbar {
            display: none; /* Chrome, Safari */
        }

        .category-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: transform 0.2s;
            min-width: 70px;
            flex-shrink: 0;
        }

        .category-item:active {
            transform: scale(0.95);
        }

        .category-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            background: #f0f0f0;
        }

        .category-name {
            font-size: 11px;
            color: #666;
            text-align: center;
            max-width: 70px;
        }

        /* Content Cards */
        .content-card {
            background: white;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        /* Bottom Navigation - Always Visible */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 428px;
            background: white;
            border-top: 1px solid #e0e0e0;
            padding: 8px 0 12px 0;
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 100;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.05);
        }

        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            color: #999;
            font-size: 11px;
            padding: 4px 12px;
            transition: color 0.2s;
            flex: 1;
        }

        .bottom-nav-item.active {
            color: #28a745;
        }

        .bottom-nav-icon {
            font-size: 22px;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            text-align: center;
        }

        .btn-primary {
            background: #28a745;
            color: white;
        }

        .btn-primary:active {
            background: #218838;
            transform: scale(0.98);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* Forms */
        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            background: white;
            transition: border-color 0.2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #28a745;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* Product Grid - Always 2 columns */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:active {
            transform: scale(0.98);
        }

        .product-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            background: #f0f0f0;
        }

        .product-info {
            padding: 12px;
        }

        .product-title {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #333;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 15px;
            font-weight: bold;
            color: #28a745;
        }

        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding: 0 4px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .section-link {
            font-size: 13px;
            color: #28a745;
            text-decoration: none;
        }

        /* Utility Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mb-1 { margin-bottom: 8px; }
        .mb-2 { margin-bottom: 16px; }
        .mb-3 { margin-bottom: 24px; }
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mt-3 { margin-top: 24px; }

        /* Desktop: Center the mobile view */
        @media (min-width: 429px) {
            body {
                background: #e0e0e0;
            }
            
            .app-container {
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-container">
        <!-- Top Navigation -->
        <nav class="top-nav">
            <div class="top-nav-left">
                <div class="logo">🛒 Store</div>
                {{-- <div class="search-bar">
                    <span class="search-icon">🔍</span>
                    <input type="text" placeholder="Search products...">
                </div> --}}
            </div>
            {{-- <div class="top-nav-right">
                @if(session('api_token'))
                    <a href="{{ route('store.cart') }}" class="cart-badge nav-icon">
                        🛒
                        @if(session('cart'))
                            <span class="badge">{{ count(session('cart')) }}</span>
                        @endif
                    </a>
                    <form action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;">
                            <span class="nav-icon">👤</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('catalog.auth.login') }}" class="nav-icon">👤</a>
                @endif
            </div> --}}
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Bottom Navigation - Always Visible -->
        <nav class="bottom-nav">
            <a href="{{ route('catalog.store.index') }}" class="bottom-nav-item ">
                <span class="bottom-nav-icon">🏠</span>
                <span>Home</span>
            </a>
            <a href="{{ route('catalog.store.cart') }}" class="bottom-nav-item">
                <span class="bottom-nav-icon">🛒</span>
                <span>Cart</span>
            </a>
            <a href="{{ route('catalog.store.profile', 3) }}" class="bottom-nav-item">
                <span class="bottom-nav-icon">👤</span>
                <span>Profile</span>
            </a>
        </nav>
    </div>

    @stack('scripts')
</body>
</html>
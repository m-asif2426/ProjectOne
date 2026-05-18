
<header class="header-area">
    
    <div class="bz-topbar-area" style="background-color: #212529; color: #fff; padding: 10px 0;">
        <div class="container text-center">
            <div class="row align-items-center justify-content-center">
                <div class="col-12">
                    <span style="font-size: 14px; letter-spacing: 1px;">
                        End of Season Sale - Flat 50% OFF! Ends in: 
                    </span>
                    <span class="count_down_box ms-2" data-countdown="2025/12/14" style="font-weight: bold; color: #ffc107;"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="bz-middle-area py-4 bg-white">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-4 d-none d-lg-flex align-items-center gap-3 social-icons">
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a> 
                </div>

                <div class="col-lg-4 col-6 text-center">
                    <div class="bz-middle-logo">
                        <a href="{{ route('welcome') }}">
                            <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Riyyan Collection" style="max-height: 50px;">
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-6 d-flex justify-content-end align-items-center gap-3 action-icons">
                    
                    <form action="{{ route('shop') }}" method="GET" style="display:flex; width:100%;">
                        <input type="search" name="search" placeholder="Search products..." 
                               value="{{ request('search') }}" 
                               class="form-control" 
                               style="border:none; background:transparent;">
                        <button type="submit" style="border:none; background:transparent; cursor:pointer;">
                            <i class="far fa-search"></i>
                        </button>
                    </form>

                    <a href="javascript:void(0);" id="theme-toggle" class="position-relative">
                        <i class="fas fa-moon" id="theme-icon"></i>
                    </a>

                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="far fa-user"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @guest
                                <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item fw-bold" href="{{ route('login') }}">Admin Login</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.register') }}">Admin Register</a></li>
                            @else
                                <li><span class="dropdown-item-text fw-bold">Hi, {{ Auth::user()->name }}</span></li>
                                
                                <li><a class="dropdown-item" href="{{ route('my.orders') }}">My Orders</a></li>

                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                @endif
                                
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="{{ route('logout') }}">Logout</a></li>
                            @endguest
                        </ul>
                    </div>

                    <a href="{{ route('wishlist') }}" class="position-relative">
                        <i class="far fa-heart"></i>
                        <span class="badge bg-dark position-absolute top-0 start-100 translate-middle rounded-pill" style="font-size: 10px;">
                            {{ session('wishlist') ? count(session('wishlist')) : 0 }}
                        </span>
                    </a>

                    <a href="{{ route('cart') }}" class="position-relative">
                        <i class="fal fa-shopping-bag"></i> 
                        <span class="badge bg-dark position-absolute top-0 start-100 translate-middle rounded-pill" style="font-size: 10px;">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="bz-header-main border-top border-bottom" id="sticky-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bz-main-menu-wrap text-center">
                        <nav class="bz-main-menu">
                            <ul>
                                <li class="has-dropdown">
                                    <a href="{{ route('shop') }}" class="fw-bold text-danger">NEW IN</a>
                                    <ul class="submenu">
                                        <li><a href="{{ route('shop') }}">New Arrivals</a></li>
                                        <li><a href="{{ route('shop') }}">Trending Now</a></li>
                                        <li><a href="{{ route('shop') }}">Best Sellers</a></li>
                                    </ul>
                                </li>

                                <li class="has-dropdown">
                                    <a href="{{ route('category.women') }}">WOMEN</a>
                                    <ul class="submenu">
                                        <li><a href="{{ route('category.women') }}">Unstitched</a></li>
                                        <li><a href="{{ route('category.women') }}">Pret</a></li>
                                    </ul>
                                </li>

                                <li><a href="{{ route('shop') }}">LUXURY</a></li>

                                <li class="has-dropdown">
                                    <a href="{{ route('category.men') }}">MEN</a>
                                    <ul class="submenu">
                                        <li><a href="{{ route('category.men') }}">Kurta</a></li>
                                        <li><a href="{{ route('category.men') }}">Waistcoat</a></li>
                                    </ul>
                                </li>

                                <li class="has-dropdown">
                                    <a href="{{ route('category.kids') }}">KIDS</a>
                                    <ul class="submenu">
                                        <li><a href="{{ route('category.kids') }}">Boys</a></li>
                                        <li><a href="{{ route('category.kids') }}">Girls</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    /* Social Icons Style */
    .social-icons a {
        color: #000;
        font-size: 16px;
        transition: 0.3s;
    }
    .social-icons a:hover {
        color: #c5a982; /* Nishat Gold Color */
    }

    /* Action Icons Style */
    .action-icons a {
        color: #000;
        font-size: 20px;
        text-decoration: none;
        transition: 0.3s;
    }
    .action-icons a:hover {
        color: #c5a982;
    }

    /* Navigation Menu Styling */
    .bz-main-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: inline-block;
    }

    .bz-main-menu ul li {
        display: inline-block;
        position: relative;
        padding: 15px 20px;
    }

    .bz-main-menu ul li a {
        text-decoration: none;
        color: #000;
        font-weight: 500;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
    }

    .bz-main-menu ul li a:hover {
        color: #c5a982; /* Gold Hover Effect */
    }

    /* Dropdown / Submenu Styling (Automatic Show on Hover) */
    .submenu {
        position: absolute;
        top: 100%;
        left: 0;
        background: #fff;
        width: 220px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        text-align: left;
        z-index: 999;
        border-top: 3px solid #c5a982;
    }

    .bz-main-menu ul li:hover .submenu {
        opacity: 1;
        visibility: visible;
        top: 100%; /* Ensures it aligns perfectly */
    }

    .submenu li {
        display: block !important;
        padding: 0 !important;
        border-bottom: 1px solid #eee;
    }

    .submenu li a {
        display: block;
        padding: 12px 20px;
        font-size: 13px !important;
        text-transform: capitalize !important;
        color: #333 !important;
    }

    .submenu li a:hover {
        background: #f9f9f9;
        color: #c5a982 !important;
        padding-left: 25px; /* Slight movement on hover */
    }
</style>
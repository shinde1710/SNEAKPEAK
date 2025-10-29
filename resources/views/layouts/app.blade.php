<!DOCTYPE html>
<html lang="en" data-mdb-theme="{{ $currentTheme ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SneakPeak - Premium Sneaker Store')</title>
    <meta name="description" content="@yield('description', 'Shop the latest sneakers from top brands like Nike, Adidas, Jordan and more.')">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-body-tertiary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="fas fa-shoe-prints me-2"></i>SneakPeak
            </a>
            
            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Shop</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                            Brands
                        </a>
                        <ul class="dropdown-menu">
                            @foreach(config('sneakpeak.brands') as $brand)
                                <li><a class="dropdown-item" href="{{ route('brands.show', Str::slug($brand)) }}">{{ $brand }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
                
                <!-- Search -->
                <form class="d-flex input-group w-auto me-3" action="{{ route('search') }}" method="GET">
                    <input type="search" name="q" class="form-control" placeholder="Search sneakers..." value="{{ request('q') }}">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                
                <!-- Right Side -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <button class="btn btn-link nav-link" onclick="toggleTheme()">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                    
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('wishlist.index') }}">
                                <i class="fas fa-heart"></i>
                            </a>
                        </li>
                    @endauth
                    
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart"></i>
                            @if(session('cart_count', 0) > 0)
                                <span class="badge rounded-pill badge-notification bg-danger">{{ session('cart_count') }}</span>
                            @endif
                        </a>
                    </li>
                    
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Sign Up</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile') }}">My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3">SneakPeak</h5>
                    <p class="text-white-50">Your premium destination for the latest sneakers from top brands.</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">Shop</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('products.index') }}" class="text-white-50 text-decoration-none">All Products</a></li>
                        <li><a href="{{ route('products.index', ['gender' => 'men']) }}" class="text-white-50 text-decoration-none">Men</a></li>
                        <li><a href="{{ route('products.index', ['gender' => 'women']) }}" class="text-white-50 text-decoration-none">Women</a></li>
                        <li><a href="{{ route('products.index', ['gender' => 'kids']) }}" class="text-white-50 text-decoration-none">Kids</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('faq') }}" class="text-white-50 text-decoration-none">FAQ</a></li>
                        <li><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contact Us</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Shipping Info</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Returns</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold mb-3">Newsletter</h6>
                    <p class="text-white-50">Subscribe for exclusive drops and offers.</p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button class="btn btn-primary" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <hr class="bg-white-50">
            
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-white-50 mb-0">&copy; {{ date('Y') }} SneakPeak. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation -->
    <nav class="navbar fixed-bottom navbar-light bg-body-tertiary d-md-none border-top">
        <div class="container-fluid justify-content-around">
            <a href="{{ route('home') }}" class="nav-link text-center">
                <i class="fas fa-home fa-lg"></i>
                <div class="small">Home</div>
            </a>
            <a href="{{ route('products.index') }}" class="nav-link text-center">
                <i class="fas fa-th fa-lg"></i>
                <div class="small">Shop</div>
            </a>
            <a href="{{ route('cart.index') }}" class="nav-link text-center position-relative">
                <i class="fas fa-shopping-cart fa-lg"></i>
                <div class="small">Cart</div>
                @if(session('cart_count', 0) > 0)
                    <span class="badge rounded-pill badge-notification bg-danger">{{ session('cart_count') }}</span>
                @endif
            </a>
            <a href="{{ auth()->check() ? route('profile') : route('login') }}" class="nav-link text-center">
                <i class="fas fa-user fa-lg"></i>
                <div class="small">Profile</div>
            </a>
        </div>
    </nav>

    <script>
        function toggleTheme() {
            fetch('{{ route("theme.toggle") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                document.documentElement.setAttribute('data-mdb-theme', data.theme);
            });
        }
    </script>

    @stack('scripts')
    <script src="{{ asset('js/cart.js') }}"></script>
</body>
</html>

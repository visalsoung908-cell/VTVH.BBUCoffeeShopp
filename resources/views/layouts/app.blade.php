<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Coffee Shop - @yield('title', 'Home')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #6f4e37;
            --secondary-color: #d4a373;
            --dark-color: #2c1810;
        }
        body {
            font-family: 'Khmer OS', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        .navbar {
            background-color: var(--dark-color) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .navbar-brand i {
            margin-right: 8px;
        }
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s;
        }
        .nav-link:hover {
            color: var(--secondary-color) !important;
            transform: translateY(-2px);
        }
        .nav-link i {
            margin-right: 5px;
        }
        .hero-slide {
            height: 500px;
            position: relative;
        }
        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 1;
            width: 100%;
        }
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .product-price {
            color: var(--primary-color);
            font-size: 1.25rem;
            font-weight: bold;
        }
        .search-dropdown {
            min-width: 350px;
            padding: 1rem;
        }
        .live-search-result-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.2s;
        }
        .live-search-result-item:hover {
            background-color: #f8f9fa;
        }
        .live-search-result-item:last-child {
            border-bottom: none;
        }
        .live-search-result-item .product-name {
            font-weight: bold;
            color: var(--primary-color);
        }
        .live-search-result-item .product-price {
            font-size: 0.85rem;
            color: #28a745;
        }
        .live-search-result-item .product-sugar {
            font-size: 0.75rem;
            color: #6c757d;
        }
        .live-search-loading {
            text-align: center;
            padding: 15px;
            color: #6c757d;
        }
        .live-search-empty {
            text-align: center;
            padding: 15px;
            color: #6c757d;
        }
        .footer {
            background-color: #0a0a0a;
            background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
            color: #ffffff;
            padding: 3rem 0 1rem 0;
            margin-top: 3rem;
        }
        .footer h5 {
            color: #d4a373;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }
        .footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer ul li {
            margin-bottom: 0.75rem;
        }
        .footer ul li a {
            color: #cccccc;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }
        .footer ul li a:hover {
            color: #d4a373;
            padding-left: 5px;
        }
        .footer ul li i {
            width: 25px;
            color: #d4a373;
        }
        .footer hr {
            background-color: #333;
            opacity: 0.5;
        }
        .footer .copyright {
            font-size: 0.8rem;
            color: #888;
        }
        @media (max-width: 768px) {
            .hero-slide { height: 300px; }
            .search-dropdown { 
                position: fixed !important;
                left: 10px !important;
                right: 10px !important;
                width: auto !important;
                min-width: auto !important;
            }
            .footer {
                text-align: center;
            }
            .footer h5 {
                margin-top: 1.5rem;
            }
            .footer ul li a:hover {
                padding-left: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-mug-hot"></i> Coffee Shop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> ទំព័រដើម
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="fas fa-coffee"></i> ផលិតផល
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="fas fa-info-circle"></i> អំពីយើង
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->is_admin ?? false)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> ផ្ទាំងគ្រប់គ្រង
                            </a>
                        </li>
                        @endif
                    @endauth
                </ul>
                
                <!-- Live Search Dropdown -->
                <div class="dropdown me-3">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-search"></i> ស្វែងរក
                    </button>
                    <div class="dropdown-menu dropdown-menu-end search-dropdown">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ស្វែងរកតាមឈ្មោះផលិតផល</label>
                            <input type="text" id="live-search-input" class="form-control" 
                                   placeholder="បញ្ចូលឈ្មោះកាហ្វេ..." 
                                   autocomplete="off">
                            <small class="text-muted mt-1 d-block">
                                <i class="fas fa-info-circle"></i> វាយអក្សរដើម្បីស្វែងរក ផលិតផលដែលអ្នកចង់បាន
                            </small>
                        </div>
                        
                        <!-- Live Search Results -->
                        <div id="live-search-results" class="mt-2" style="max-height: 350px; overflow-y: auto;">
                            <div class="live-search-empty text-muted text-center py-3">
                                <i class="fas fa-coffee"></i> វាយអក្សរដើម្បីស្វែងរកផលិតផល
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-3">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-sync-alt"></i> មើលទាំងអស់
                            </a>
                        </div>
                    </div>
                </div>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                                <i class="fas fa-shopping-cart"></i> កន្ត្រក
                                @php
                                    $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                                @endphp
                                @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $cartCount }}
                                </span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-id-card"></i> ព័ត៌មានផ្ទាល់ខ្លួន</a></li>
                                <li><a class="dropdown-item" href="{{ route('my-orders') }}"><i class="fas fa-box"></i> ប្រវត្តិការបញ្ជាទិញ</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> ចាកចេញ</a></li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> ចូលគណនី</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}"><i class="fas fa-user-plus"></i> ចុះឈ្មោះ</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    
    <main>
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if(session('info'))
            <div class="container mt-3">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5>LOYALTY</h5>
                    <ul class="list-unstyled">
                        <li><a href="#"><i class="fas fa-crown me-2"></i> Membership & Benefits</a></li>
                        <li><a href="#"><i class="fas fa-gift me-2"></i> Rewards Program</a></li>
                        <li><a href="#"><i class="fas fa-star me-2"></i> Points Collection</a></li>
                        <li><a href="#"><i class="fas fa-trophy me-2"></i> Exclusive Offers</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5>FOLLOW US</h5>
                    <ul class="list-unstyled">
                        <li><a href="#"><i class="fab fa-facebook-f me-2"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-instagram me-2"></i> Instagram</a></li>
                        <li><a href="#"><i class="fab fa-tiktok me-2"></i> TikTok</a></li>
                        <li><a href="#"><i class="fab fa-youtube me-2"></i> Youtube</a></li>
                        <li><a href="#"><i class="fab fa-telegram me-2"></i> Telegram</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5>CUSTOMER SERVICES</h5>
                    <ul class="list-unstyled">
                        <li><a href="#"><i class="fas fa-exchange-alt me-2"></i> Online exchange policy</a></li>
                        <li><a href="#"><i class="fas fa-shield-alt me-2"></i> Privacy Policy</a></li>
                        <li><a href="#"><i class="fas fa-question-circle me-2"></i> FAQs & guides</a></li>
                        <li><a href="#"><i class="fas fa-map-marker-alt me-2"></i> Find a store</a></li>
                        <li><a href="#"><i class="fas fa-headset me-2"></i> 24/7 Support</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5>CONTACT US</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> <a href="mailto:customer.care@coffeeshop.com">customer.care@coffeeshop.com</a></li>
                        <li><i class="fas fa-phone-alt me-2"></i> <a href="tel:+85585330330">(+855) 085 330 330</a></li>
                        <li><i class="fab fa-telegram me-2"></i> <a href="#">Telegram</a></li>
                        <li><i class="fab fa-whatsapp me-2"></i> <a href="#">WhatsApp</a></li>
                        <li><i class="fab fa-weixin me-2"></i> <a href="#">WeChat</a></li>
                    </ul>
                </div>
            </div>
            
            <hr class="mt-3 mb-4">
            
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="copyright mb-0">
                        <i class="fas fa-mug-hot me-1"></i> 
                        &copy; 2024 Coffee Shop. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="copyright mb-0">
                        Designed with <i class="fas fa-heart text-danger"></i> for coffee lovers
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Live Search & Add to Cart JavaScript -->
   // Live Search & Add to Cart JavaScript
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('live-search-input');
        const resultsContainer = document.getElementById('live-search-results');
        let debounceTimer;
        
        if (!searchInput) return;
        
        searchInput.addEventListener('input', function() {
            const keyword = this.value.trim();
            
            clearTimeout(debounceTimer);
            
            if (keyword.length === 0) {
                resultsContainer.innerHTML = '<div class="live-search-empty text-muted text-center py-3"><i class="fas fa-coffee"></i> វាយអក្សរដើម្បីស្វែងរកផលិតផល</div>';
                return;
            }
            
            resultsContainer.innerHTML = '<div class="live-search-loading"><i class="fas fa-spinner fa-spin"></i> កំពុងស្វែងរក...</div>';
            
            debounceTimer = setTimeout(() => {
                fetch(`/api/products/search?q=${encodeURIComponent(keyword)}`)
                    .then(response => response.json())
                    .then(data => {
                        // ព្រោះ API ត្រឡប់មកជា {success: true, products: [...]}
                        const products = data.products || data;
                        
                        if (!products || products.length === 0) {
                            resultsContainer.innerHTML = `<div class="live-search-empty text-muted text-center py-3">
                                <i class="fas fa-search"></i> មិនឃើញមានផលិតផល "${keyword}" ទេ
                            </div>`;
                            return;
                        }
                        
                        let html = '';
                        products.forEach(product => {
                            html += `
                                <div class="live-search-result-item" onclick="window.location.href='/product/${product.id}'">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="product-name fw-bold">${product.name}</div>
                                            <div class="product-price text-success">$${parseFloat(product.price).toFixed(2)}</div>
                                            <div class="product-sugar small text-muted"><i class="fas fa-tag"></i> ${product.category}</div>
                                        </div>
                                        <button class="btn btn-sm btn-primary add-to-cart-quick" data-id="${product.id}" onclick="event.stopPropagation(); addToCartQuick(${product.id})">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            `;
                        });
                        resultsContainer.innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        resultsContainer.innerHTML = '<div class="live-search-empty text-danger text-center py-3"><i class="fas fa-exclamation-triangle"></i> មានបញ្ហាក្នុងការស្វែងរក</div>';
                    });
            }, 300);
        });
    });
    
    // Quick add to cart function
    function addToCartQuick(productId) {
        const sugarLevel = prompt('Select Sugar Level:\n0% - No Sugar\n25% - Less Sweet\n50% - Medium\n75% - Sweet\n100% - Very Sweet', '50%');
        const iceOption = prompt('Select Ice Option:\nwith_ice - With Ice 🧊\nno_ice - No Ice 🚫', 'with_ice');
        
        if (!sugarLevel || !iceOption) {
            return;
        }
        
        const validSugar = ['0%', '25%', '50%', '75%', '100%'];
        const validIce = ['with_ice', 'no_ice'];
        
        if (validSugar.includes(sugarLevel) && validIce.includes(iceOption)) {
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productId,
                    sugar_level: sugarLevel,
                    ice_option: iceOption,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ បានបន្ថែមផលិតផលទៅកន្ត្រកដោយជោគជ័យ!');
                    location.reload();
                } else {
                    alert('បរាជ័យក្នុងការបន្ថែមទៅកន្ត្រក: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('មានបញ្ហាក្នុងការបន្ថែមទៅកន្ត្រក');
            });
        } else {
            alert('សូមជ្រើសរើសជម្រើសត្រឹមត្រូវ!');
        }
    }
</script>
    
    @stack('scripts')
</body>
</html>
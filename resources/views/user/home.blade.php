@extends('layouts.app')

@section('content')
<!-- ========== SLIDESHOW SECTION ========== -->
@if(isset($slides) && $slides->count() > 0)
<div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($slides as $key => $slide)
        <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="{{ $key }}" 
                class="{{ $key == 0 ? 'active' : '' }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($slides as $key => $slide)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            @if($slide->image)
            <img src="{{ asset($slide->image) }}" class="d-block w-100" alt="{{ $slide->title }}" style="height: 500px; object-fit: cover;">
            @else
            <div style="height: 500px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="d-flex align-items-center justify-content-center h-100">
                    <div class="text-center text-white">
                        <i class="fas fa-coffee fa-5x mb-3"></i>
                        <h1 class="display-4">{{ $slide->title }}</h1>
                        <p class="lead">{{ $slide->description }}</p>
                    </div>
                </div>
            </div>
            @endif
            <div class="carousel-caption d-none d-md-block">
                <h3>{{ $slide->title }}</h3>
                <p>{{ $slide->description }}</p>
                @if($slide->button_text && $slide->button_link)
                <a href="{{ $slide->button_link }}" class="btn btn-primary">{{ $slide->button_text }}</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
@endif

<!-- ========== CATEGORY BUTTONS SECTION (4 BUTTONS) ========== -->
<div class="container py-4">
    <div class="d-flex justify-content-center flex-wrap gap-3">

        <a href="{{ route('products.index') }}" class="category-pill active">
            <i class="fas fa-layer-group"></i>
            <span>All Items</span>
        </a>

        <a href="{{ route('products.category', 'Mocha') }}" class="category-pill">
            <i class="fas fa-seedling"></i>
            <span>Mocha</span>
        </a>

        <a href="{{ route('products.category', 'Cafe') }}" class="category-pill">
            <i class="fas fa-mug-hot"></i>
            <span>Cafe</span>
        </a>

        <a href="{{ route('products.category', 'Hot Coffee') }}" class="category-pill">
            <i class="fas fa-glass-water"></i>
            <span>Hot Coffee</span>
        </a>

    </div>
</div>

<!-- ========== FEATURED PRODUCTS SECTION ========== -->
<div class="container py-4">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold">☕ ប្រភេទកាហ្វពិសេសរបស់យើង</h2>
        <p class="lead text-muted">សូមជ្រើសរើសកាហ្វេដែលអ្នកចូលចិត្ត</p>
    </div>
    
    <div class="row">
        @forelse($products as $product)
        <div class="col-md-3 mb-4">
            <div class="product-card card h-100 shadow-sm">
                @if($product->image)
                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" 
                     style="height: 200px; object-fit: cover;">
                @else
                <div class="product-img-placeholder bg-gradient text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="fas fa-coffee fa-3x"></i>
                </div>
                @endif
                
                <div class="card-body">
                    <span class="badge bg-primary mb-2">{{ $product->category }}</span>
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                    <p class="text-primary fw-bold fs-3">${{ number_format($product->price, 2) }}</p>
                    
                    <!-- Product Options Form -->
                    <form action="{{ route('cart.add') }}" method="POST" class="product-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <!-- Sugar Level -->
                        <div class="mb-2">
                            <label class="form-label small fw-bold">
                                <i class="fas fa-cube"></i> កម្រិតស្ករ:
                            </label>
                            <select name="sugar_level" class="form-select form-select-sm" required>
                                <option value="0%">🚫 0% - គ្មានស្ករ</option>
                                <option value="25%">⬇️ 25% - ផ្អែមតិច</option>
                                <option value="50%" selected>✅ 50% - ផ្អែមល្មម</option>
                                <option value="75%">⬆️ 75% - ផ្អែម</option>
                                <option value="100%">🔴 100% - ផ្អែមខ្លាំង</option>
                            </select>
                        </div>
                        
                        <!-- Ice Option -->
                        <div class="mb-2">
                            <label class="form-label small fw-bold">
                                <i class="fas fa-ice-cream"></i> ទឹកកក:
                            </label>
                            <select name="ice_option" class="form-select form-select-sm" required>
                                <option value="with_ice">🧊 ជាមួយទឹកកក</option>
                                <option value="no_ice">🚫 គ្មានទឹកកក</option>
                            </select>
                        </div>
                        
                        <!-- Quantity -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">
                                <i class="fas fa-sort-numeric-up"></i> បរិមាណ:
                            </label>
                            <div class="quantity-wrapper">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="decrement(this)">-</button>
                                <input type="number" name="quantity" value="1" min="1" max="10" class="form-control form-control-sm text-center quantity-input" style="width: 60px; display: inline-block;">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="increment(this)">+</button>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-eye"></i> View Detail
                            </a>
                            @auth
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                            @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-sign-in-alt"></i> Login to Buy
                            </a>
                            @endauth
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No products available yet.
            </div>
        </div>
        @endforelse
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-coffee"></i> View All Products
        </a>
    </div>
</div>

<!-- ========== ABOUT / PROMOTION SECTION ========== -->
<div class="about-section py-5 mt-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-white">
                <h2 class="display-4 fw-bold mb-4">អំពីហាងកាហ្វេរបស់យើង</h2>
                <p class="lead">យើងខ្ញុំបានបង្កើតហាងកាហ្វេនេះក្នុងឆ្នាំ 2020 ដោយមានបំណងចង់ផ្តល់ជូននូវបទពិសោធន៍កាហ្វេដ៏ល្អឥតខ្ចោះ។</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-check-circle me-2"></i> គ្រាប់កាហ្វេស្រស់ៗ 100%</li>
                    <li><i class="fas fa-check-circle me-2"></i> ចំហុយដោយបច្ចេកទេសទំនើប</li>
                    <li><i class="fas fa-check-circle me-2"></i> បម្រើដោយបារីស្តាជំនាញ</li>
                    <li><i class="fas fa-check-circle me-2"></i> តម្លៃសមរម្យ គុណភាពខ្ពស់</li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-light btn-lg mt-3">ស្វែងយល់បន្ថែម</a>
            </div>
            <div class="col-md-6 text-center">
                <i class="fas fa-coffee fa-8x text-white opacity-75"></i>
            </div>
        </div>
    </div>
</div>

<!-- ========== FEATURES SECTION ========== -->
<div class="container py-5">
    <div class="row text-center g-4">
        <div class="col-md-3">
            <div class="feature-box p-3">
                <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                <h5>ដឹកជញ្ជូនលឿន</h5>
                <p class="text-muted">ដឹកជញ្ជូនក្នុងរយៈពេល 30-45 នាទី</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-box p-3">
                <i class="fas fa-credit-card fa-3x text-primary mb-3"></i>
                <h5>បង់ប្រាក់ស្រួល</h5>
                <p class="text-muted">ទទួលយក ABA, សាច់ប្រាក់, កាត</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-box p-3">
                <i class="fas fa-award fa-3x text-primary mb-3"></i>
                <h5>គុណភាពខ្ពស់</h5>
                <p class="text-muted">គ្រាប់កាហ្វេជម្រើសរើស</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="feature-box p-3">
                <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                <h5>សេវាកម្ម 24/7</h5>
                <p class="text-muted">សេវាកម្មអតិថិជនគ្រប់ពេល</p>
            </div>
        </div>
    </div>
</div>

<style>
/* Category Buttons */
.category-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    border-radius: 50px;
    background: #f3f3f3;
    color: #555;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.category-pill:hover {
    background: #e0e0e0;
    color: black;
}

.category-pill.active {
    background: #f57c00;
    color: white;
}
.category-btn:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

/* Product Cards */
.product-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
}

.product-img-placeholder {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Quantity Selector */
.quantity-wrapper {
    display: flex;
    align-items: center;
    gap: 5px;
}
.quantity-wrapper button {
    width: 30px;
    height: 30px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.quantity-input::-webkit-inner-spin-button,
.quantity-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Slideshow */
.carousel-caption {
    background: rgba(0,0,0,0.6);
    border-radius: 10px;
    padding: 20px;
    bottom: 20%;
}

/* Feature Boxes */
.feature-box {
    transition: all 0.3s;
}
.feature-box:hover {
    transform: translateY(-5px);
}
</style>

<script>
// Quantity increment/decrement functions
function decrement(button) {
    let input = button.parentElement.querySelector('.quantity-input');
    let value = parseInt(input.value);
    if (value > 1) {
        input.value = value - 1;
    }
}

function increment(button) {
    let input = button.parentElement.querySelector('.quantity-input');
    let value = parseInt(input.value);
    let max = parseInt(input.getAttribute('max'));
    if (value < max) {
        input.value = value + 1;
    }
}

// Prevent form double submission
document.querySelectorAll('.product-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn && submitBtn.innerHTML.includes('Add to Cart')) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Cart';
            }, 2000);
        }
    });
});
</script>
@endsection
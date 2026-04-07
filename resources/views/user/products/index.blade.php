@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold"><i class="fas fa-coffee text-primary"></i> ផលិតផលកាហ្វេរបស់យើង</h1>
        <p class="lead text-muted">សូមជ្រើសរើសកាហ្វេដែលអ្នកចូលចិត្ត</p>
    </div>
    
    <!-- ========== CATEGORY PILLS BUTTONS (4 BUTTONS) ========== -->
    <div class="d-flex justify-content-center flex-wrap gap-3 mb-5">
        <a href="{{ route('products.index') }}" class="category-pill {{ !request()->get('category') ? 'active' : '' }}">
            <i class="fas fa-layer-group"></i>
            <span>All Items</span>
            <span class="badge bg-light text-dark ms-2">{{ $allProductsCount ?? 0 }}</span>
        </a>

        <a href="{{ route('products.category', 'Mocha') }}" class="category-pill {{ request()->get('category') == 'Mocha' ? 'active' : '' }}">
            <i class="fas fa-seedling"></i>
            <span>Mocha</span>
            <span class="badge bg-light text-dark ms-2">{{ $categoryCounts['Mocha'] ?? 0 }}</span>
        </a>

        <a href="{{ route('products.category', 'Cafe') }}" class="category-pill {{ request()->get('category') == 'Cafe' ? 'active' : '' }}">
            <i class="fas fa-mug-hot"></i>
            <span>Cafe</span>
            <span class="badge bg-light text-dark ms-2">{{ $categoryCounts['Cafe'] ?? 0 }}</span>
        </a>

        <a href="{{ route('products.category', 'Hot Coffee') }}" class="category-pill {{ request()->get('category') == 'Hot Coffee' ? 'active' : '' }}">
            <i class="fas fa-glass-water"></i>
            <span>Hot Coffee</span>
            <span class="badge bg-light text-dark ms-2">{{ $categoryCounts['Hot Coffee'] ?? 0 }}</span>
        </a>
    </div>
    
    <!-- ========== ALERTS ========== -->
    @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fas fa-info-circle"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(request()->get('q'))
    <div class="alert alert-info mb-4">
        <i class="fas fa-search"></i> 
        <strong>លទ្ធផលស្វែងរកសម្រាប់:</strong> 
        "<strong>{{ request()->get('q') }}</strong>"
        <br>ចំនួនផលិតផលដែលរកឃើញ: <strong>{{ $products->total() }}</strong>
    </div>
    @endif
    
    @if(request()->get('category'))
    <div class="alert alert-info mb-3">
        <i class="fas fa-tag"></i> <strong>ប្រភេទ:</strong> {{ request()->get('category') }}
    </div>
    @endif
    
    <!-- ========== PRODUCTS GRID (4 Products per row) ========== -->
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="product-card card h-100 shadow-sm">
                @if($product->image)
                <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" 
                     style="height: 200px; object-fit: cover;">
                @else
                <div class="product-img-placeholder bg-gradient text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="fas fa-coffee fa-3x"></i>
                </div>
                @endif
                
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">{{ $product->name }}</h5>
                        <span class="badge bg-primary">{{ $product->category }}</span>
                    </div>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 70) }}</p>
                    <p class="text-primary fw-bold fs-3 mb-3">${{ number_format($product->price, 2) }}</p>
                    
                    <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <!-- Sugar Level Selection -->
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
                        
                        <!-- Ice Option Selection -->
                        <div class="mb-2">
                            <label class="form-label small fw-bold">
                                <i class="fas fa-ice-cream"></i> ទឹកកក:
                            </label>
                            <select name="ice_option" class="form-select form-select-sm" required>
                                <option value="with_ice" style="background-color: #e3f2fd; color: #0d6efd;">🧊 ជាមួយទឹកកក</option>
                                <option value="no_ice" style="background-color: #f8f9fa; color: #6c757d;">🚫 គ្មានទឹកកក</option>
                            </select>
                        </div>
                        
                        <!-- Quantity -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">
                                <i class="fas fa-sort-numeric-up"></i> បរិមាណ:
                            </label>
                            <div class="quantity-wrapper">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="decrementQuantity(this)">−</button>
                                <input type="number" name="quantity" value="1" min="1" max="10" 
                                       class="form-control form-control-sm text-center quantity-input" style="width: 60px;">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="incrementQuantity(this)">+</button>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> មើលលម្អិត
                            </a>
                            @auth
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-cart-plus"></i> បន្ថែមទៅកន្ត្រក
                            </button>
                            @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-sign-in-alt"></i> ចូលដើម្បីទិញ
                            </a>
                            @endauth
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning text-center py-5">
                <i class="fas fa-search fa-4x mb-3 text-muted"></i>
                <h4>មិនឃើញមានផលិតផលដែលអ្នកស្វែងរកទេ!</h4>
                <p>សូមសាកល្បងស្វែងរកជាមួយឈ្មោះផ្សេងទៀត។</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-coffee"></i> មើលផលិតផលទាំងអស់
                </a>
            </div>
        </div>
        @endforelse
    </div>
    
    <!-- ========== PAGINATION ========== -->
    <div class="d-flex justify-content-center mt-5">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>

<style>
/* ========== CATEGORY PILLS STYLE ========== */
.category-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    border-radius: 50px;
    background: #f8f9fa;
    color: #495057;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.category-pill:hover {
    background: #e9ecef;
    color: #212529;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.category-pill.active {
    background: linear-gradient(135deg, #f57c00 0%, #ff9800 100%);
    color: white;
    border-color: #f57c00;
    box-shadow: 0 4px 15px rgba(245,124,0,0.3);
}

.category-pill i {
    font-size: 18px;
}

.category-pill .badge {
    font-size: 12px;
    padding: 4px 8px;
}

/* ========== PRODUCT CARDS ========== */
.product-card {
    transition: all 0.3s ease;
    border: none;
    border-radius: 16px;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
}

.product-img-placeholder {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* ========== QUANTITY SELECTOR ========== */
.quantity-wrapper {
    display: flex;
    align-items: center;
    gap: 8px;
}

.quantity-wrapper button {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
    border-radius: 8px;
    transition: all 0.2s;
}

.quantity-wrapper button:hover {
    background-color: #f57c00;
    color: white;
    border-color: #f57c00;
}

.quantity-input {
    text-align: center;
    -moz-appearance: textfield;
    border-radius: 8px;
}

.quantity-input::-webkit-inner-spin-button,
.quantity-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* ========== CARD BADGE ========== */
.badge.bg-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    padding: 5px 10px;
    border-radius: 20px;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 992px) {
    .category-pill {
        padding: 8px 18px;
        font-size: 14px;
    }
}

@media (max-width: 768px) {
    .category-pill {
        padding: 6px 14px;
        font-size: 12px;
        gap: 6px;
    }
    
    .category-pill i {
        font-size: 14px;
    }
}

@media (max-width: 576px) {
    .category-pill {
        padding: 5px 12px;
        font-size: 11px;
    }
}
</style>

@endsection

@push('scripts')
<script>
// Quantity increment/decrement functions
function decrementQuantity(button) {
    let input = button.parentElement.querySelector('.quantity-input');
    let value = parseInt(input.value);
    if (value > 1) {
        input.value = value - 1;
    }
}

function incrementQuantity(button) {
    let input = button.parentElement.querySelector('.quantity-input');
    let value = parseInt(input.value);
    let max = parseInt(input.getAttribute('max'));
    if (value < max) {
        input.value = value + 1;
    }
}

// Prevent form double submission
document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton && !submitButton.disabled) {
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> កំពុងបន្ថែម...';
            
            // Re-enable after 2 seconds
            setTimeout(() => {
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            }, 2000);
        }
    });
});
</script>
@endpush
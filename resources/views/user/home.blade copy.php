@extends('layouts.app')

@section('content')
<!-- Slideshow -->
<div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="hero-slide" style="background: linear-gradient(135deg, #6f4e37 0%, #2c1810 100%); height: 500px;">
                <div class="hero-content text-center text-white" style="padding-top: 180px;">
                    <h1 class="display-3 fw-bold">សូមស្វាគមន៍មកកាន់ Coffee Shop</h1>
                    <p class="lead fs-3">កាហ្វេដែលមានគុណភាពខ្ពស់ អាចកំណត់កម្រិតជាតិស្ករតាមចិត្ត</p>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg mt-3 px-4">
                        <i class="fas fa-shopping-cart"></i> ទិញឥឡូវនេះ
                    </a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="hero-slide" style="background: linear-gradient(135deg, #d4a373 0%, #b5835a 100%); height: 500px;">
                <div class="hero-content text-center text-white" style="padding-top: 180px;">
                    <h1 class="display-3 fw-bold">កំណត់កម្រិតស្ករតាមចិត្ត</h1>
                    <p class="lead fs-3">ជ្រើសរើសកម្រិតស្ករពី 0%, 25%, 50%, 75% ឬ 100%</p>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg mt-3 px-4">
                        <i class="fas fa-info-circle"></i> ស្វែងយល់បន្ថែម
                    </a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="hero-slide" style="background: linear-gradient(135deg, #2c5530 0%, #1a3a1e 100%); height: 500px;">
                <div class="hero-content text-center text-white" style="padding-top: 180px;">
                    <h1 class="display-3 fw-bold">កាហ្វេស្រស់ៗរាល់ថ្ងៃ</h1>
                    <p class="lead fs-3">ផលិតដោយក្តីស្រឡាញ់ បម្រើដោយចិត្តសាទរ</p>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg mt-3 px-4">
                        <i class="fas fa-coffee"></i> មើលផលិតផល
                    </a>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<div class="container">
    <!-- Featured Products - ផលិតផលពេញនិយម (ដាក់ពីលើ) -->
    <h2 class="mb-4 text-center">ផលិតផលពេញនិយម</h2>
    <div class="row">
        @forelse($products as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                @if($product->image)
                <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" 
                     style="height: 200px; object-fit: cover;">
                @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                     style="height: 200px;">
                    <i class="fas fa-coffee fa-3x"></i>
                </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                    <p class="product-price text-center text-primary fw-bold fs-4">${{ number_format($product->price, 2) }}</p>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">កម្រិតស្ករ:</label>
                        <select class="form-select form-select-sm sugar-level-{{ $product->id }}">
                            <option value="0%">0% - គ្មានស្ករ</option>
                            <option value="25%">25% - ផ្អែមតិចតួច</option>
                            <option value="50%" selected>50% - ផ្អែមល្មម</option>
                            <option value="75%">75% - ផ្អែម</option>
                            <option value="100%">100% - ផ្អែមខ្លាំង</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye"></i> មើលព័ត៌មានលម្អិត
                        </a>
                        @auth
                        <button class="btn btn-primary btn-sm add-to-cart-btn" data-id="{{ $product->id }}">
                            <i class="fas fa-cart-plus"></i> បន្ថែមទៅកន្ត្រក
                        </button>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-sign-in-alt"></i> ចូលដើម្បីទិញ
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <h4>មិនទាន់មានផលិតផលនៅឡើយ!</h4>
                <p>សូមរង់ចាំការបន្ថែមផលិតផលថ្មីៗ</p>
            </div>
        </div>
        @endforelse
    </div>
    
    <!-- About Coffee Section - អំពីកាហ្វេរបស់យើង (ដាក់ពីក្រោម) -->
    <div class="row mt-5 pt-4">
        <div class="col-12 text-center mb-4">
            <h2 class="mb-3">អំពីកាហ្វេរបស់យើង</h2>
            <p class="lead">ស្វែងយល់ពីសិល្បៈនៃកាហ្វេដ៏ល្អឥតខ្ចោះ ជាមួយនឹងកម្រិតជាតិផ្អែមតាមចិត្ត</p>
        </div>
    </div>
    
    <div class="row mb-5">
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-seedling fa-3x text-primary mb-3"></i>
                    <h5>គ្រាប់កាហ្វេល្អឥតខ្ចោះ</h5>
                    <p>គ្រាប់កាហ្វេដែលនាំចូលពីកសិដ្ឋានល្អបំផុតនៅលើពិភពលោក</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-sliders-h fa-3x text-primary mb-3"></i>
                    <h5>កំណត់កម្រិតស្ករបាន</h5>
                    <p>ជ្រើសរើសកម្រិតផ្អែមដែលអ្នកចូលចិត្ត: 0%, 25%, 50%, 75% ឬ 100%</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-heart fa-3x text-primary mb-3"></i>
                    <h5>ផលិតដោយក្តីស្រឡាញ់</h5>
                    <p>រាល់កាហ្វេមួយពែង គឺផលិតដោយចិត្តសាទរ និងជំនាញពិសេស</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Additional Info -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <i class="fas fa-truck fa-2x text-primary mb-2"></i>
                    <h5>ដឹកជញ្ជូនឥតគិតថ្លៃ</h5>
                    <p class="mb-0">សម្រាប់ការបញ្ជាទិញចាប់ពី $20 ឡើងទៅ</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                    <h5>បើកបម្រើរាល់ថ្ងៃ</h5>
                    <p class="mb-0">ច័ន្ទ - សុក្រ: 7AM - 9PM | សៅរ៍ - អាទិត្យ: 8AM - 10PM</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@auth
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-id');
            const sugarSelect = document.querySelector(`.sugar-level-${productId}`);
            const sugarLevel = sugarSelect ? sugarSelect.value : '50%';
            
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> កំពុងបន្ថែម...';
            this.disabled = true;
            
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productId,
                    sugar_level: sugarLevel,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ បានបន្ថែមផលិតផលទៅកន្ត្រកដោយជោគជ័យ!');
                    location.reload();
                } else {
                    alert('បរាជ័យក្នុងការបន្ថែមទៅកន្ត្រក');
                    this.innerHTML = originalText;
                    this.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('សូមចូលគណនីដើម្បីបន្ថែមទៅកន្ត្រក');
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    });
});
</script>
@endpush
@endauth
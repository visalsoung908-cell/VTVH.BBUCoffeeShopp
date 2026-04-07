@extends('layouts.app')

@section('content')
<!-- Slideshow -->
@include('components.slideshow')

<div class="container">
    <!-- Featured Products -->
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
            </div>
        </div>
        @endforelse
    </div>
    
    <!-- About Coffee Section -->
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
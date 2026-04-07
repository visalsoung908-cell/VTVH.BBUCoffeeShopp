@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-coffee"></i> ផលិតផលកាហ្វេរបស់យើង</h1>
        @if(request()->get('q') || request()->get('min_price') || request()->get('max_price') || request()->get('sugar_level'))
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-times"></i> បោសសម្អាតតម្រង
        </a>
        @endif
    </div>
    
    @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fas fa-info-circle"></i> {{ session('info') }}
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
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 100) }}</p>
                    <p class="text-primary fw-bold fs-4">${{ number_format($product->price, 2) }}</p>
                    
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
                        <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> មើលលម្អិត
                        </a>
                        @auth
                        <button class="btn btn-primary add-to-cart" data-id="{{ $product->id }}">
                            <i class="fas fa-cart-plus"></i> បន្ថែមទៅកន្ត្រក
                        </button>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> ចូលដើម្បីទិញ
                        </a>
                        @endauth
                    </div>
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
    
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection

@auth
@push('scripts')
<script>
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.dataset.id;
        const sugarLevel = document.querySelector(`.sugar-level-${productId}`).value;
        
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId,
                sugar_level: sugarLevel,
                quantity: 1
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('✓ បានបន្ថែមផលិតផលទៅកន្ត្រក!');
            } else {
                alert('បរាជ័យក្នុងការបន្ថែម');
            }
        });
    });
});
</script>
@endpush
@endauth
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
            <img src="{{ $product->image }}" class="img-fluid rounded shadow" alt="{{ $product->name }}">
            @else
            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded shadow" 
                 style="height: 400px;">
                <i class="fas fa-coffee fa-5x"></i>
            </div>
            @endif
        </div>
        
        <div class="col-md-6">
            <h1 class="display-5">{{ $product->name }}</h1>
            <p class="text-primary h2 mt-3">${{ number_format($product->price, 2) }}</p>
            <p class="mt-4 lead">{{ $product->description }}</p>
            <p><strong>បរិមាណស្តុក:</strong> {{ $product->stock }} ពែង</p>
            
            <div class="mb-3">
                <label class="form-label fw-bold">កម្រិតស្ករ:</label>
                <select class="form-select" id="sugar-level">
                    <option value="0%">0% - គ្មានស្ករ</option>
                    <option value="25%">25% - ផ្អែមតិចតួច</option>
                    <option value="50%" selected>50% - ផ្អែមល្មម</option>
                    <option value="75%">75% - ផ្អែម</option>
                    <option value="100%">100% - ផ្អែមខ្លាំង</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">បរិមាណ:</label>
                <input type="number" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" style="width: 100px;">
            </div>
            
            @auth
            <button class="btn btn-primary btn-lg w-100 mt-3" id="add-to-cart">
                <i class="fas fa-cart-plus"></i> បន្ថែមទៅកន្ត្រក
            </button>
            @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mt-3">
                <i class="fas fa-sign-in-alt"></i> ចូលដើម្បីទិញ
            </a>
            @endauth
            
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-3">
                <i class="fas fa-arrow-left"></i> ត្រឡប់ទៅផលិតផល
            </a>
        </div>
    </div>
</div>
@endsection

@auth
@push('scripts')
<script>
document.getElementById('add-to-cart')?.addEventListener('click', function() {
    const productId = {{ $product->id }};
    const sugarLevel = document.getElementById('sugar-level').value;
    const quantity = document.getElementById('quantity').value;
    
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            sugar_level: sugarLevel,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('✓ បានបន្ថែមផលិតផលទៅកន្ត្រក!');
            window.location.href = '{{ route("cart.index") }}';
        } else {
            alert('បរាជ័យក្នុងការបន្ថែម');
        }
    });
});
</script>
@endpush
@endauth
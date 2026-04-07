@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> កន្ត្រករបស់ខ្ញុំ</h2>
    
    @if(isset($cartItems) && count($cartItems) > 0)
    <div class="row">
        <div class="col-md-8">
            @foreach($cartItems as $item)
            <div class="card mb-3 shadow-sm">
                <div class="row g-0">
                    <div class="col-md-3">
                        @if($item->product->image)
                        <img src="{{ $item->product->image }}" class="img-fluid rounded-start" style="height: 150px; object-fit: cover;">
                        @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 150px;">
                            <i class="fas fa-coffee fa-3x"></i>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->product->name }}</h5>
                            <p class="card-text">
                                <strong>កម្រិតស្ករ:</strong> {{ $item->sugar_level }}<br>
                                <strong>តម្លៃ:</strong> ${{ number_format($item->product->price, 2) }}
                            </p>
                            <div class="d-flex align-items-center gap-3">
                                <label>បរិមាណ:</label>
                                <input type="number" class="form-control quantity-input" 
                                       data-id="{{ $item->id }}" value="{{ $item->quantity }}" 
                                       style="width: 80px" min="1">
                                <button class="btn btn-danger btn-sm remove-item" data-id="{{ $item->id }}">
                                    <i class="fas fa-trash"></i> លុប
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">សង្ខេបការបញ្ជាទិញ</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span>សរុបរង:</span>
                        <span>${{ number_format($subtotal ?? 0, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fw-bold">
                        <span>សរុបទាំងអស់:</span>
                        <span class="text-primary fs-4">${{ number_format($total ?? 0, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-success w-100">
                        <i class="fas fa-credit-card"></i> បន្តការបញ្ជាទិញ
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info text-center">
        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
        <h4>កន្ត្រករបស់អ្នកនៅទទេ!</h4>
        <p>សូមចាប់ផ្ដើមទិញផលិតផលឥឡូវនេះ។</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">
            <i class="fas fa-coffee"></i> ទិញផលិតផល
        </a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', function() {
        const cartId = this.dataset.id;
        const quantity = this.value;
        
        fetch(`/cart/${cartId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) location.reload();
        });
    });
});

document.querySelectorAll('.remove-item').forEach(button => {
    button.addEventListener('click', function() {
        if(confirm('តើអ្នកពិតជាចង់លុបផលិតផលនេះមែនទេ?')) {
            const cartId = this.dataset.id;
            fetch(`/cart/${cartId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) location.reload();
            });
        }
    });
});
</script>
@endpush
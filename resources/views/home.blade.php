@extends('layouts.app')

@section('content')
<!-- Slideshow Section -->
@if($slides->count() > 0)
<div id="mainSlider" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($slides as $key => $slide)
        <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="{{ $key }}" 
                class="{{ $key == 0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $key+1 }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($slides as $key => $slide)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            @if($slide->image)
            <img src="{{ asset($slide->image) }}" class="d-block w-100" alt="{{ $slide->title }}" 
                 style="height: 500px; object-fit: cover;">
            @else
            <div class="bg-dark d-flex align-items-center justify-content-center" style="height: 500px;">
                <i class="fas fa-coffee fa-5x text-white"></i>
            </div>
            @endif
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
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
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
@endif

<!-- Featured Products -->
<div class="container py-4">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold">កាហ្វេពិសេសរបស់យើង</h2>
        <p class="lead">សូមសាកល្បងកាហ្វេឆ្ងាញ់ៗពីសំណាក់យើងខ្ញុំ</p>
    </div>
    
    <div class="row">
        @foreach($featuredProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm hover-card">
                @if($product->image)
                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" 
                     style="height: 200px; object-fit: cover;">
                @else
                <div class="bg-gradient text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="fas fa-coffee fa-3x"></i>
                </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                    <p class="text-primary fw-bold fs-4">${{ number_format($product->price, 2) }}</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> មើលលម្អិត
                        </a>
                        @auth
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">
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
        
        <!-- Modal for each product -->
        @auth
        <div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-cart-plus"></i> បន្ថែម {{ $product->name }} ទៅកន្ត្រក</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-cube"></i> កម្រិតស្ករ:
                                </label>
                                <select name="sugar_level" class="form-select" required>
                                    <option value="0%">0% - គ្មានស្ករ</option>
                                    <option value="25%">25% - ផ្អែមតិចតួច</option>
                                    <option value="50%" selected>50% - ផ្អែមល្មម</option>
                                    <option value="75%">75% - ផ្អែម</option>
                                    <option value="100%">100% - ផ្អែមខ្លាំង</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-ice-cream"></i> ទឹកកក:
                                </label>
                                <select name="ice_option" class="form-select" required>
                                    <option value="with_ice">🧊 ជាមួយទឹកកក</option>
                                    <option value="no_ice">🚫 គ្មានទឹកកក</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-sort-numeric-up"></i> បរិមាណ:
                                </label>
                                <input type="number" name="quantity" value="1" min="1" max="10" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-cart-plus"></i> បន្ថែមទៅកន្ត្រក
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endauth
        @endforeach
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-coffee"></i> មើលផលិតផលទាំងអស់
        </a>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2) !important;
}
.bg-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.carousel-caption {
    bottom: 20%;
}
</style>
@endsection
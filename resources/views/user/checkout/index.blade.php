@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4"><i class="fas fa-credit-card"></i> បញ្ជាក់ការបញ្ជាទិញ</h2>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-truck"></i> ព័ត៌មានដឹកជញ្ជូន</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">អាសយដ្ឋាន <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" 
                                      rows="3" placeholder="ផ្ទះលេខ, ផ្លូវ, សង្កាត់, ខណ្ឌ, រាជធានី" required>{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">លេខទូរស័ព្ទ <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   placeholder="012 345 678" value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">កំណត់ចំណាំ</label>
                            <textarea name="notes" class="form-control" rows="2" 
                                      placeholder="ឧទាហរណ៍: សូមដាក់ស្ករ 50%, មិនចង់បាន whipped cream, សូមដាក់កាហ្វេក្តៅ...">{{ old('notes') }}</textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> សង្ខេបការបញ្ជាទិញ</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3" style="max-height: 300px; overflow-y: auto;">
                        @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                            <div>
                                <strong>{{ $item->product->name }}</strong><br>
                                <small class="text-muted">
                                    <i class="fas fa-candy-cane"></i> ស្ករ: {{ $item->sugar_level }}<br>
                                    <i class="fas fa-box"></i> ចំនួន: {{ $item->quantity }}
                                </small>
                            </div>
                            <div class="text-primary fw-bold">
                                ${{ number_format($item->product->price * $item->quantity, 2) }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>សរុបរង:</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>ថ្លៃដឹកជញ្ជូន:</span>
                        <span class="text-success"><i class="fas fa-gift"></i> ឥតគិតថ្លៃ</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                        <span>សរុបទាំងអស់:</span>
                        <span class="text-primary">${{ number_format($total, 2) }}</span>
                    </div>
                    
                    <button type="submit" form="checkoutForm" class="btn btn-success w-100 py-2" 
                            onclick="return confirm('សូមពិនិត្យមើលព័ត៌មានម្តងទៀត។\n\nតើអ្នកចង់បញ្ជាក់ការបញ្ជាទិញមែនទេ?')">
                        <i class="fas fa-check-circle"></i> បញ្ជាក់ការបញ្ជាទិញ
                    </button>
                    
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="fas fa-arrow-left"></i> ត្រឡប់ទៅកន្ត្រក
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
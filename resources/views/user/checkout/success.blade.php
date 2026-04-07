@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    </div>
                    <h2 class="mb-3">ការបញ្ជាទិញរបស់អ្នកបានជោគជ័យ!</h2>
                    <p class="lead text-muted mb-4">
                        សូមអរគុណចំពោះការទិញផលិតផលពីយើងខ្ញុំ។
                    </p>
                    <p class="mb-4">
                        យើងនឹងដំណើរការការបញ្ជាទិញរបស់អ្នកឆាប់ៗនេះ។<br>
                        សូមពិនិត្យមើលអ៊ីមែលសម្រាប់ព័ត៌មានបន្ថែម។
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                            <i class="fas fa-coffee"></i> បន្តទិញទៀត
                        </a>
                        <a href="{{ route('my-orders') }}" class="btn btn-outline-primary">
                            <i class="fas fa-box"></i> មើលប្រវត្តិការបញ្ជាទិញ
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home"></i> ត្រឡប់ទៅទំព័រដើម
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
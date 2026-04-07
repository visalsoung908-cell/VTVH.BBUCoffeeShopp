@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-coffee"></i> គ្រប់គ្រងផលិតផល</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> បន្ថែមផលិតផលថ្មី
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>ឈ្មោះ</th>
                            <th>Category</th>
                            <th>តម្លៃ</th>
                            <th>ស្តុក</th>
                            <th>ស្ថានភាព</th>
                            <th>សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>
                                <strong>{{ $product->name }}</strong><br>
                                <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                            </td>
                            <td>
                                <span class="badge" style="background: {{ $product->category == 'Hot Coffee' ? '#dc3545' : ($product->category == 'Mocha' ? '#ffc107' : '#28a745') }}; color: {{ $product->category == 'Mocha' ? '#000' : '#fff' }}">
                                    <i class="fas {{ $product->category == 'Hot Coffee' ? 'fa-mug-hot' : ($product->category == 'Mocha' ? 'fa-chocolate-bar' : 'fa-coffee') }}"></i>
                                    {{ $product->category }}
                                </span>
                            </td>
                            <td class="text-primary fw-bold">${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock ?? 'N/A' }}</td>
                            <td>
                                @if($product->is_available)
                                    <span class="badge bg-success">សកម្ម</span>
                                @else
                                    <span class="badge bg-secondary">បិទ</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('លុបផលិតផលនេះ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-info">
                                        <i class="fas fa-{{ $product->is_available ? 'ban' : 'check' }}"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
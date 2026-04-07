@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-eye"></i> ព័ត៌មានលម្អិតការបញ្ជាទិញ #{{ $order->order_number }}</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> ត្រឡប់ក្រោយ
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Order Information -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> ព័ត៌មានការបញ្ជាទិញ</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>លេខបញ្ជា:</strong> {{ $order->order_number }}</p>
                            <p><strong>កាលបរិច្ឆេទ:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>ស្ថានភាព:</strong> 
                                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>កំពុងរង់ចាំ</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>កំពុងដំណើរការ</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>បានបញ្ចប់</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>បានបោះបង់</option>
                                    </select>
                                </form>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>ស្ថានភាពទូទាត់:</strong> 
                                <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                    {{ $order->payment_status == 'paid' ? 'បានបង់' : 'មិនទាន់បង់' }}
                                </span>
                            </p>
                            <p><strong>សរុបទាំងអស់:</strong> 
                                <span class="text-primary fw-bold fs-5">${{ number_format($order->total_amount, 2) }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-list"></i> ផលិតផលដែលបានបញ្ជា</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                32
                                    <th>ផលិតផល</th>
                                    <th>កម្រិតស្ករ</th>
                                    <th>បរិមាណ</th>
                                    <th>តម្លៃឯកតា</th>
                                    <th>សរុប</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->product->name }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($item->product->description, 50) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $item->sugar_level }}</span>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td class="text-primary fw-bold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-dark">
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">សរុបទាំងអស់:</td>
                                    <td class="fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Customer Information -->
            <div class="card shadow mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> ព័ត៌មានអតិថិជន</h5>
                </div>
                <div class="card-body">
                    <p><strong>ឈ្មោះ:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                    <p><strong>អ៊ីមែល:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                    <p><strong>ទូរស័ព្ទ:</strong> {{ $order->phone }}</p>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="card shadow mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-truck"></i> ព័ត៌មានដឹកជញ្ជូន</h5>
                </div>
                <div class="card-body">
                    <p><strong>អាសយដ្ឋាន:</strong></p>
                    <p class="bg-light p-2 rounded">{{ $order->shipping_address }}</p>
                    @if($order->notes)
                        <hr>
                        <p><strong>កំណត់ចំណាំ:</strong></p>
                        <p class="bg-light p-2 rounded">{{ $order->notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-tools"></i> សកម្មភាព</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបការបញ្ជាទិញនេះមែនទេ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100 mb-2">
                            <i class="fas fa-trash"></i> លុបការបញ្ជាទិញ
                        </button>
                    </form>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left"></i> ត្រឡប់ក្រោយ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
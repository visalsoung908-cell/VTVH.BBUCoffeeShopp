@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4"><i class="fas fa-box"></i> My Orders</h2>
    
    @if(isset($orders) && $orders->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                    <td>{{ $order->items->count() }} item(s)</td>
                    <td class="text-primary fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        @if($order->status == 'completed')
                            <span class="badge bg-success"><i class="fas fa-check"></i> Completed</span>
                        @elseif($order->status == 'pending')
                            <span class="badge bg-warning"><i class="fas fa-clock"></i> Pending</span>
                        @elseif($order->status == 'processing')
                            <span class="badge bg-info">Processing</span>
                        @elseif($order->status == 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('my-orders.show', $order) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
    @else
    <div class="alert alert-info text-center">
        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
        <h5>No orders yet!</h5>
        <p>Start shopping to see your orders here.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">
            <i class="fas fa-coffee"></i> Shop Now
        </a>
    </div>
    @endif
</div>
@endsection
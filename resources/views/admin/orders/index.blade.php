@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-shopping-cart"></i> គ្រប់គ្រងការបញ្ជាទិញ</h2>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        32
                            <th>ID</th>
                            <th>លេខបញ្ជា</th>
                            <th>អតិថិជន</th>
                            <th>សរុប</th>
                            <th>ស្ថានភាព</th>
                            <th>កាលបរិច្ឆេទ</th>
                            <th>សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->user->name ?? 'N/A' }}</td>
                            <td class="text-primary fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                @if($order->status == 'completed')
                                    <span class="badge bg-success">បានបញ្ចប់</span>
                                @elseif($order->status == 'pending')
                                    <span class="badge bg-warning">កំពុងរង់ចាំ</span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-info">កំពុងដំណើរការ</span>
                                @else
                                    <span class="badge bg-danger">បានបោះបង់</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">មិនមានការបញ្ជាទិញទេ</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
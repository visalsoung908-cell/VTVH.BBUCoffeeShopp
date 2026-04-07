@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-user-circle"></i> ព័ត៌មានអតិថិជន: {{ $user->name }}</h2>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> ត្រឡប់ក្រោយ
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">ព័ត៌មានផ្ទាល់ខ្លួន</h5>
                </div>
                <div class="card-body">
                    <p><strong>ID:</strong> {{ $user->id }}</p>
                    <p><strong>ឈ្មោះ:</strong> {{ $user->name }}</p>
                    <p><strong>អ៊ីមែល:</strong> {{ $user->email }}</p>
                    <p><strong>តួនាទី:</strong> 
                        @if($user->is_admin)
                            <span class="badge bg-danger">Admin</span>
                        @else
                            <span class="badge bg-secondary">អតិថិជន</span>
                        @endif
                    </p>
                    <p><strong>ចុះឈ្មោះ:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">ប្រវត្តិការបញ្ជាទិញ</h5>
                </div>
                <div class="card-body">
                    @if($user->orders && $user->orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    32
                                        <th>លេខបញ្ជា</th>
                                        <th>កាលបរិច្ឆេទ</th>
                                        <th>សរុប</th>
                                        <th>ស្ថានភាព</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->orders as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-primary fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            @if($order->status == 'completed')
                                                <span class="badge bg-success">បានបញ្ចប់</span>
                                            @elseif($order->status == 'pending')
                                                <span class="badge bg-warning">កំពុងរង់ចាំ</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $order->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="fas fa-box-open fa-2x mb-2"></i>
                            <p>អតិថិជននេះមិនទាន់មានការបញ្ជាទិញទេ</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
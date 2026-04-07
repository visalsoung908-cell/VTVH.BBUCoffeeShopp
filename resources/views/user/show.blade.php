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
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> ព័ត៌មានផ្ទាល់ខ្លួន</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-5x text-secondary"></i>
                    </div>
                    <table class="table table-borderless">
                        <tr>
                            <th>ID:</th>
                            <td>{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <th>ឈ្មោះ:</th>
                            <td><strong>{{ $user->name }}</strong></td>
                        </tr>
                        <tr>
                            <th>អ៊ីមែល:</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>តួនាទី:</th>
                            <td>
                                @if($user->is_admin)
                                    <span class="badge bg-danger">Admin</span>
                                @else
                                    <span class="badge bg-secondary">អតិថិជន</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>ចុះឈ្មោះ:</th>
                            <td>{{ $user->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>ចូលចុងក្រោយ:</th>
                            <td>
                                @if($user->last_login_at)
                                    {{ $user->last_login_at->format('d/m/Y H:i:s') }}
                                @else
                                    <span class="text-muted">មិនទាន់ចូល</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>IP ចុងក្រោយ:</th>
                            <td>
                                @if($user->last_login_ip)
                                    <code>{{ $user->last_login_ip }}</code>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-box"></i> ប្រវត្តិការបញ្ជាទិញ</h5>
                </div>
                <div class="card-body">
                    @if($user->orders && $user->orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>លេខបញ្ជា</th>
                                        <th>កាលបរិច្ឆេទ</th>
                                        <th>ចំនួនផលិតផល</th>
                                        <th>សរុប</th>
                                        <th>ស្ថានភាព</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->orders as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $order->items->count() }} មុខ</td>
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
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center py-4">
                            <i class="fas fa-box-open fa-3x mb-2"></i>
                            <p>អតិថិជននេះមិនទាន់មានការបញ្ជាទិញទេ</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
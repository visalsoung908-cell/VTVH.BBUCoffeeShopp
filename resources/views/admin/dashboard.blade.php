@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-tachometer-alt"></i> ផ្ទាំងគ្រប់គ្រង</h2>
                <a href="{{ route('admin.slides.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> គ្រប់គ្រង Slideshow
                </a>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">ផលិតផលសរុប</h6>
                            <h2 class="mb-0">{{ $totalProducts ?? 0 }}</h2>
                        </div>
                        <i class="fas fa-coffee fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">ការបញ្ជាទិញសរុប</h6>
                            <h2 class="mb-0">{{ $totalOrders ?? 0 }}</h2>
                        </div>
                        <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">អតិថិជនសរុប</h6>
                            <h2 class="mb-0">{{ $totalUsers ?? 0 }}</h2>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">ចំណូលសរុប</h6>
                            <h2 class="mb-0">${{ number_format($revenue ?? 0, 2) }}</h2>
                        </div>
                        <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions Row -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> សកម្មភាពរហ័ស</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-plus"></i> បន្ថែមផលិតផល
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.slides.index') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-images"></i> បន្ថែម Slide
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-info w-100">
                                <i class="fas fa-shopping-cart"></i> មើលការបញ្ជាទិញ
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-users"></i> គ្រប់គ្រងអតិថិជន
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> ការលក់ប្រចាំថ្ងៃ (7 ថ្ងៃចុងក្រោយ)</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> ការបញ្ជាទិញប្រចាំសប្តាហ៍</h5>
                </div>
                <div class="card-body">
                    <canvas id="weeklyChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Products & Recent Orders Row -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-trophy"></i> ផលិតផលលក់ដាច់ជាងគេ</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                32
                                    <th>ផលិតផល</th>
                                    <th>ចំនួនលក់បាន</th>
                                    <th>ចំណូល</th>
                                 </thead>
                            <tbody>
                                @forelse($topProducts ?? [] as $product)
                                32
                                    <td><strong>{{ $product->name }}</strong>32
                                    32{{ $product->total_sold }} ពែង32
                                    <td class="text-primary fw-bold">${{ number_format($product->total_revenue, 2) }}32
                                 </tr>
                                @empty
                                32
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="fas fa-chart-line fa-2x mb-2 d-block"></i>
                                        មិនទាន់មានទិន្នន័យ
                                     </td>
                                 </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-clock"></i> ការបញ្ជាទិញថ្មីៗ</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-hover">
                            <thead class="table-light">
                                32
                                    <th>លេខបញ្ជា</th>
                                    <th>អតិថិជន</th>
                                    <th>សរុប</th>
                                    <th>ស្ថានភាព</th>
                                 </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders ?? [] as $order)
                                32
                                    32<strong>{{ $order->order_number }}</strong>32
                                    32{{ $order->user->name ?? 'N/A' }}32
                                    <td class="text-primary">${{ number_format($order->total_amount, 2) }}32
                                    32
                                        @if($order->status == 'completed')
                                            <span class="badge bg-success">បានបញ្ចប់</span>
                                        @elseif($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">កំពុងរង់ចាំ</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info">កំពុងដំណើរការ</span>
                                        @else
                                            <span class="badge bg-danger">បានបោះបង់</span>
                                        @endif
                                     </td>
                                 </tr>
                                @empty
                                32
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="fas fa-shopping-cart fa-2x mb-2 d-block"></i>
                                        មិនទាន់មានការបញ្ជាទិញ
                                     </td>
                                 </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart (Line Chart)
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($salesData['dates'] ?? []) !!},
                datasets: [
                    {
                        label: 'ចំនួនការបញ្ជាទិញ',
                        data: {!! json_encode($salesData['orders'] ?? []) !!},
                        borderColor: '#d4a373',
                        backgroundColor: 'rgba(212, 163, 115, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'ចំណូល ($)',
                        data: {!! json_encode($salesData['sales'] ?? []) !!},
                        borderColor: '#6f4e37',
                        backgroundColor: 'rgba(111, 78, 55, 0.1)',
                        tension: 0.3,
                        fill: true,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'ចំនួនការបញ្ជាទិញ'
                        }
                    },
                    y1: {
                        position: 'right',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'ចំណូល ($)'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    }
    
    // Weekly Chart (Bar Chart)
    const weeklyCtx = document.getElementById('weeklyChart');
    if (weeklyCtx) {
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($weeklySales['days'] ?? []) !!},
                datasets: [{
                    label: 'ចំនួនការបញ្ជាទិញ',
                    data: {!! json_encode($weeklySales['orders'] ?? []) !!},
                    backgroundColor: '#d4a373',
                    borderColor: '#6f4e37',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'ចំនួនការបញ្ជាទិញ'
                        },
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
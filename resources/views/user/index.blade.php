@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users"></i> គ្រប់គ្រងអ្នកប្រើប្រាស់</h2>
        <div>
            <span class="badge bg-primary fs-6">សរុប: {{ $users->total() }} នាក់</span>
            <span class="badge bg-danger fs-6 ms-2">Admin: {{ $users->where('is_admin', true)->count() }} នាក់</span>
            <span class="badge bg-secondary fs-6 ms-2">អតិថិជន: {{ $users->where('is_admin', false)->count() }} នាក់</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        32
                            <th style="width: 5%">ID</th>
                            <th style="width: 15%">ឈ្មោះ</th>
                            <th style="width: 20%">អ៊ីមែល</th>
                            <th style="width: 10%">តួនាទី</th>
                            <th style="width: 10%">ការបញ្ជាទិញ</th>
                            <th style="width: 12%">ចុះឈ្មោះ</th>
                            <th style="width: 12%">ចូលចុងក្រោយ</th>
                            <th style="width: 8%">IP</th>
                            <th style="width: 8%">សកម្មភាព</th>
                        </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr class="{{ $user->id == auth()->id() ? 'table-primary' : '' }}">
                            <td>{{ $user->id }}</td>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($user->id == auth()->id())
                                    <span class="badge bg-info ms-1">អ្នក</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->is_admin)
                                    <span class="badge bg-danger">Admin</span>
                                @else
                                    <span class="badge bg-secondary">អតិថិជន</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $user->orders_count ?? 0 }}</span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($user->last_login_at)
                                    {{ $user->last_login_at->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-muted">មិនទាន់ចូល</span>
                                @endif
                            </td>
                            <td>
                                @if($user->last_login_ip)
                                    <code>{{ $user->last_login_ip }}</code>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info" title="មើល">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-warning reset-pwd" 
                                        data-id="{{ $user->id }}" 
                                        data-name="{{ $user->name }}"
                                        title="កំណត់ពាក្យសម្ងាត់ថ្មី">
                                    <i class="fas fa-key"></i>
                                </button>
                                @if($user->id != auth()->id())
                                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-secondary" title="{{ $user->is_admin ? 'ដកសិទ្ធិ Admin' : 'ផ្តល់សិទ្ធិ Admin' }}">
                                            <i class="fas fa-user-{{ $user->is_admin ? 'minus' : 'plus' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('តើអ្នកពិតជាចង់លុបអ្នកប្រើប្រាស់នេះមែនទេ?')" title="លុប">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-users fa-3x mb-3 text-muted"></i>
                                <h5>មិនមានអ្នកប្រើប្រាស់ទេ</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fas fa-key"></i> កំណត់ពាក្យសម្ងាត់ថ្មី</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="resetPasswordForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>កំណត់ពាក្យសម្ងាត់ថ្មីសម្រាប់៖ <strong id="userName"></strong></p>
                    <input type="hidden" name="user_id" id="userId">
                    <div class="mb-3">
                        <label class="form-label">ពាក្យសម្ងាត់ថ្មី</label>
                        <input type="password" name="new_password" id="new_password" class="form-control" required minlength="8">
                        <small class="text-muted">យ៉ាងតិច 8 តួ</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">បញ្ជាក់ពាក្យសម្ងាត់ថ្មី</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn btn-warning">កំណត់ពាក្យសម្ងាត់</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reset Password Modal
    const resetModal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
    const resetButtons = document.querySelectorAll('.reset-pwd');
    
    resetButtons.forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-id');
            const userName = this.getAttribute('data-name');
            document.getElementById('userId').value = userId;
            document.getElementById('userName').innerHTML = userName;
            document.getElementById('resetPasswordForm').action = '/admin/users/' + userId + '/reset-password';
            resetModal.show();
        });
    });
});
</script>
@endpush
@endsection
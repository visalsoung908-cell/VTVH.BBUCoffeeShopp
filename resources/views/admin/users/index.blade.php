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
                            <th>ID</th>
                            <th>ឈ្មោះ</th>
                            <th>អ៊ីមែល</th>
                            <th>តួនាទី</th>
                            <th>ការបញ្ជាទិញ</th>
                            <th>ចុះឈ្មោះ</th>
                            <th>ចូលចុងក្រោយ</th>
                            <th>IP</th>
                            <th style="width: 180px">សកម្មភាព</th>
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
                                <!-- View Button -->
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info" title="មើល">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <!-- Reset Password Button -->
                                <button type="button" class="btn btn-sm btn-warning reset-password-btn" 
                                        data-user-id="{{ $user->id }}" 
                                        data-user-name="{{ $user->name }}"
                                        data-user-email="{{ $user->email }}"
                                        title="កំណត់ពាក្យសម្ងាត់ថ្មី">
                                    <i class="fas fa-key"></i> Reset
                                </button>
                                
                                @if($user->id != auth()->id())
                                    <!-- Toggle Admin Button -->
                                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-secondary" title="{{ $user->is_admin ? 'ដកសិទ្ធិ Admin' : 'ផ្តល់សិទ្ធិ Admin' }}">
                                            <i class="fas fa-user-{{ $user->is_admin ? 'minus' : 'plus' }}"></i>
                                        </button>
                                    </form>
                                    
                                    <!-- Delete Button -->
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
                    <p class="text-muted small">អ៊ីមែល: <span id="userEmail"></span></p>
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
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reset Password Modal
    const resetModalElement = document.getElementById('resetPasswordModal');
    let resetModal = null;
    
    if (resetModalElement) {
        resetModal = new bootstrap.Modal(resetModalElement);
        console.log('Modal initialized successfully');
    }
    
    const resetButtons = document.querySelectorAll('.reset-password-btn');
    console.log('Found reset buttons:', resetButtons.length);
    
    resetButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const userId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            const userEmail = this.getAttribute('data-user-email');
            
            console.log('Reset button clicked - User ID:', userId, 'User Name:', userName);
            
            if (userId && userName) {
                // Set form values
                document.getElementById('userId').value = userId;
                document.getElementById('userName').innerHTML = userName;
                document.getElementById('userEmail').innerHTML = userEmail || '';
                document.getElementById('resetPasswordForm').action = '/admin/users/' + userId + '/reset-password';
                
                // Clear password fields
                document.getElementById('new_password').value = '';
                document.getElementById('new_password_confirmation').value = '';
                
                // Show modal
                if (resetModal) {
                    resetModal.show();
                } else {
                    alert('ប្រអប់កំណត់ពាក្យសម្ងាត់មិនអាចបើកបានទេ');
                }
            } else {
                alert('មិនអាចកំណត់អត្តសញ្ញាណអ្នកប្រើប្រាស់បានទេ');
            }
        });
    });
    
    // Handle form submission
    const resetForm = document.getElementById('resetPasswordForm');
    if (resetForm) {
        resetForm.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('new_password_confirmation').value;
            
            if (newPassword !== confirmPassword) {
                alert('ពាក្យសម្ងាត់មិនត្រូវគ្នា!');
                return;
            }
            
            if (newPassword.length < 8) {
                alert('ពាក្យសម្ងាត់ត្រូវតែមានយ៉ាងតិច 8 តួ!');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> កំពុងដំណើរការ...';
            submitBtn.disabled = true;
            
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    if (resetModal) resetModal.hide();
                    location.reload();
                } else {
                    alert('កំហុស: ' + (data.message || 'មិនអាចកំណត់ពាក្យសម្ងាត់បានទេ'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('មានបញ្ហាក្នុងការកំណត់ពាក្យសម្ងាត់។ សូមព្យាយាមម្តងទៀត។');
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});
</script>
@endpush
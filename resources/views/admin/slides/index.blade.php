@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-images"></i> គ្រប់គ្រង Slideshow</h2>
        <a href="{{ route('admin.slides.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> បន្ថែម Slide ថ្មី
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
                            <th style="width: 5%">ល.រ</th>
                            <th style="width: 15%">រូបភាព</th>
                            <th style="width: 25%">ចំណងជើង</th>
                            <th style="width: 15%">ប៊ូតុង</th>
                            <th style="width: 10%">លំដាប់</th>
                            <th style="width: 10%">ស្ថានភាព</th>
                            <th style="width: 20%">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($slides as $index => $slide)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($slide->image)
                                    <img src="{{ asset($slide->image) }}" alt="{{ $slide->title }}" 
                                         style="width: 80px; height: 50px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                         style="width: 80px; height: 50px;">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $slide->title }}</strong><br>
                                <small class="text-muted">{{ Str::limit($slide->description, 60) }}</small>
                            </td>
                            <td>
                                @if($slide->button_text)
                                    <span class="badge bg-info">{{ $slide->button_text }}</span>
                                    <br>
                                    <small class="text-muted">{{ $slide->button_link }}</small>
                                @else
                                    <span class="text-muted">គ្មាន</span>
                                @endif
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm order-input" 
                                       data-id="{{ $slide->id }}" value="{{ $slide->order }}" 
                                       style="width: 70px;">
                            </td>
                            <td>
                                @if($slide->is_active)
                                    <span class="badge bg-success">សកម្ម</span>
                                @else
                                    <span class="badge bg-secondary">បិទ</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.slides.edit', $slide->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.slides.destroy', $slide->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('លុប Slide នេះមែនទេ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-images fa-4x text-muted mb-3 d-block"></i>
                                <h5>មិនទាន់មាន Slide នៅឡើយទេ</h5>
                                <a href="{{ route('admin.slides.create') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-plus"></i> បន្ថែម Slide ដំបូង
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-save order when changed
    document.querySelectorAll('.order-input').forEach(input => {
        input.addEventListener('change', function() {
            const id = this.dataset.id;
            const order = this.value;
            
            fetch('{{ route("admin.slides.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ orders: { [id]: order } })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show temporary success message
                    const btn = this;
                    btn.style.borderColor = 'green';
                    setTimeout(() => {
                        btn.style.borderColor = '';
                    }, 1000);
                }
            });
        });
    });
</script>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-edit"></i> កែប្រែ Slide</h2>
        <a href="{{ route('admin.slides.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> ត្រឡប់ក្រោយ
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('admin.slides.update', $slide->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">ចំណងជើង <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $slide->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="order" class="form-label">លំដាប់</label>
                        <input type="number" name="order" id="order" class="form-control @error('order') is-invalid @enderror" 
                               value="{{ old('order', $slide->order) }}">
                        <small class="text-muted">លេខតូចនឹងបង្ហាញមុន</small>
                        @error('order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">សេចក្តីពិពណ៌នា</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $slide->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">រូបភាព</label>
                        @if($slide->image)
                            <div class="mb-2">
                                <img src="{{ asset($slide->image) }}" alt="{{ $slide->title }}" 
                                     style="max-height: 100px; border-radius: 8px;">
                            </div>
                        @endif
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" 
                               accept="image/jpeg,image/png,image/jpg,image/gif">
                        <small class="text-muted">ទុកចោលប្រសិនបើមិនចង់ប្តូររូបភាព (ទំហំអតិបរមា 5MB)</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <div id="imagePreview" style="display: none;">
                            <label class="form-label">មើលជាមុន</label>
                            <img id="previewImg" src="#" alt="Preview" style="max-height: 150px; border-radius: 8px;">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="button_text" class="form-label">អត្ថបទប៊ូតុង</label>
                        <input type="text" name="button_text" id="button_text" class="form-control @error('button_text') is-invalid @enderror" 
                               value="{{ old('button_text', $slide->button_text) }}">
                        @error('button_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="button_link" class="form-label">តំណប៊ូតុង</label>
                        <input type="text" name="button_link" id="button_link" class="form-control @error('button_link') is-invalid @enderror" 
                               value="{{ old('button_link', $slide->button_link) }}">
                        <small class="text-muted">ឧទាហរណ៍: /products, /about, /contact</small>
                        @error('button_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $slide->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">សកម្ម</label>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> រក្សាទុក
                    </button>
                    <a href="{{ route('admin.slides.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> បោះបង់
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Preview image before upload
    document.getElementById('image').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('previewImg');
        
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(e.target.files[0]);
        } else {
            preview.style.display = 'none';
        }
    });
</script>
@endsection
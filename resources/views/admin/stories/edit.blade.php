@extends('admin.layout.app')

@section('title', 'Edit Story')

@push('styles')
<style>
    .form-card {
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.35rem 0.35rem 0 0;
        padding: 1.5rem;
    }
    .form-group label {
        font-weight: 600;
        color: #5a5c69;
        margin-bottom: 0.5rem;
    }
    .form-control:focus {
        border-color: #5a5c69;
        box-shadow: 0 0 0 0.2rem rgba(58, 59, 69, 0.25);
    }
    .btn-custom {
        border-radius: 0.5rem;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-custom:hover {
        transform: translateY(-1px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .image-preview {
        width: 200px;
        height: 150px;
        border-radius: 0.5rem;
        border: 2px dashed #d1d3e2;
        padding: 1rem;
        text-align: center;
        background: #f8f9fc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 0.25rem;
    }
    .required-field::after {
        content: " *";
        color: #e74a3b;
    }
    .current-image {
        width: 200px;
        height: 150px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 2px solid #e3e6f0;
        transition: all 0.3s ease;
    }
    .current-image:hover {
        transform: scale(1.05);
        border-color: #5a5c69;
    }
    .current-video {
        border-radius: 0.5rem;
        border: 2px solid #e3e6f0;
        transition: all 0.3s ease;
    }
    .current-video:hover {
        transform: scale(1.02);
        border-color: #5a5c69;
    }
    .video-preview {
        width: 200px;
        height: 150px;
        border-radius: 0.5rem;
        border: 2px dashed #d1d3e2;
        padding: 1rem;
        text-align: center;
        background: #f8f9fc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .video-preview video {
        width: 100%;
        height: 100%;
        border-radius: 0.25rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card form-card">
                <div class="form-header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit fa-2x mr-3"></i>
                        <div>
                            <h3 class="mb-1">Edit Story</h3>
                            <p class="mb-0 opacity-75">Update story information and content</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ route('admin.stories.update', $story) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title" class="required-field">Story Title</label>
                                    <input type="text"
                                           class="form-control @error('title') is-invalid @enderror"
                                           id="title"
                                           name="title"
                                           value="{{ old('title', $story->title) }}"
                                           placeholder="Enter story title"
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="order">Display Order</label>
                                    <input type="number"
                                           class="form-control @error('order') is-invalid @enderror"
                                           id="order"
                                           name="order"
                                           value="{{ old('order', $story->order) }}"
                                           min="0"
                                           placeholder="0">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Story Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description"
                                      name="description"
                                      rows="6"
                                      placeholder="Enter the story description or content">{{ old('description', $story->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="image">Story Image</label>
                                    <div class="custom-file">
                                        <input type="file"
                                               class="custom-file-input @error('image') is-invalid @enderror"
                                               id="image"
                                               name="image"
                                               accept="image/*"
                                               onchange="previewImage(this)">
                                        <label class="custom-file-label" for="image">Choose new image file</label>
                                    </div>
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i>
                                        Leave empty to keep current image. Supported formats: JPEG, PNG, JPG, GIF, SVG. Max size: 2MB
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="video">Story Video</label>
                                    <div class="custom-file">
                                        <input type="file"
                                               class="custom-file-input @error('video') is-invalid @enderror"
                                               id="video"
                                               name="video"
                                               accept="video/*"
                                               onchange="previewVideo(this)">
                                        <label class="custom-file-label" for="video">Choose new video file</label>
                                    </div>
                                    @error('video')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i>
                                        Leave empty to keep current video. Supported formats: MP4, AVI, MOV, WMV, FLV, WEBM. Max size: 100MB
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror"
                                            id="status"
                                            name="status">
                                        <option value="active" {{ old('status', $story->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $story->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox"
                                               class="custom-control-input @error('featured') is-invalid @enderror"
                                               id="featured"
                                               name="featured"
                                               value="1"
                                               {{ old('featured', $story->featured) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="featured">
                                            <i class="fas fa-star text-warning"></i> Mark as Featured Story
                                        </label>
                                    </div>
                                    @error('featured')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i>
                                        Featured stories will be highlighted and prioritized in displays
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Current Image Display -->
                        @if($story->image)
                            <div class="form-group">
                                <label>Current Image</label>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $story->image }}"
                                         alt="{{ $story->title }}"
                                         class="current-image mr-3" height="300px" width="300px">
                                    <div>
                                        <p class="mb-1"><strong>Current Image:</strong></p>
                                        <small class="text-muted">{{ basename($story->getRawOriginal('image')) }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Current Video Display -->
                        @if($story->video)
                            <div class="form-group">
                                <label>Current Video</label>
                                <div class="d-flex align-items-center">
                                    <video class="current-video mr-3" height="200px" width="300px" controls>
                                        <source src="{{ $story->video }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                    <div>
                                        <p class="mb-1"><strong>Current Video:</strong></p>
                                        <small class="text-muted">{{ basename($story->getRawOriginal('video')) }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Image Preview -->
                        <div class="form-group">
                            <label>New Image Preview</label>
                            <div class="image-preview" id="imagePreview">
                                <i class="fas fa-image fa-3x text-muted"></i>
                                <p class="text-muted mt-2">No new image selected</p>
                            </div>
                        </div>

                        <!-- Video Preview -->
                        <div class="form-group">
                            <label>New Video Preview</label>
                            <div class="video-preview" id="videoPreview">
                                <i class="fas fa-video fa-3x text-muted"></i>
                                <p class="text-muted mt-2">No new video selected</p>
                            </div>
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('admin.stories.index') }}" class="btn btn-secondary btn-custom mr-2">
                                <i class="fas fa-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-custom">
                                <i class="fas fa-save"></i> Update Story
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const file = input.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="img-fluid" height="300px" width="300px">`;
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = `
            <i class="fas fa-image fa-3x text-muted"></i>
            <p class="text-muted mt-2">No new image selected</p>
        `;
    }
}

function previewVideo(input) {
    const preview = document.getElementById('videoPreview');
    const file = input.files[0];

    if (file) {
        const url = URL.createObjectURL(file);
        preview.innerHTML = `<video controls><source src="${url}" type="${file.type}">Your browser does not support the video tag.</video>`;
    } else {
        preview.innerHTML = `
            <i class="fas fa-video fa-3x text-muted"></i>
            <p class="text-muted mt-2">No new video selected</p>
        `;
    }
}

// Update custom file input label
document.querySelector('.custom-file-input').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || 'Choose new image file';
    e.target.nextElementSibling.textContent = fileName;
});

// Auto-hide alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        $(alert).fadeOut();
    });
}, 5000);
</script>
@endpush

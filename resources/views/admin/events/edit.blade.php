@extends('admin.layout.app')

@section('title', 'Edit Event')

@push('styles')
<style>
    .form-group label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    }
    .image-preview {
        max-width: 200px;
        max-height: 200px;
        border-radius: 0.5rem;
        border: 2px solid #dee2e6;
        margin-top: 10px;
    }
    .current-image {
        max-width: 200px;
        max-height: 200px;
        border-radius: 0.5rem;
        border: 2px solid #dee2e6;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-edit text-primary"></i>
                        Edit Event: {{ $event->title }}
                    </h3>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Events
                    </a>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" id="eventForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title">Event Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                           id="title" name="title" value="{{ old('title', $event->title) }}" required
                                           placeholder="Enter event title">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="event_date">Event Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('event_date') is-invalid @enderror"
                                           id="event_date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
                                    @error('event_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="6" required
                                      placeholder="Enter event description">{{ old('description', $event->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="category">Category <span class="text-danger">*</span></label>
                            <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Event" {{ old('category', $event->category) == 'Event' ? 'selected' : '' }}>
                                    <i class="fas fa-calendar-check"></i> Event
                                </option>
                                <option value="Blog" {{ old('category', $event->category) == 'Blog' ? 'selected' : '' }}>
                                    <i class="fas fa-blog"></i> Blog Post
                                </option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="image">Event Image</label>

                            @if($event->image)
                                <div class="mb-3">
                                    <label class="form-label">Current Image:</label>
                                    <div>
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="Current image" class="current-image">
                                    </div>
                                    <small class="form-text text-muted">Upload a new image to replace the current one</small>
                                </div>
                            @endif

                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('image') is-invalid @enderror"
                                       id="image" name="image" accept="image/*">
                                <label class="custom-file-label" for="image">Choose new image file</label>
                            </div>
                            <small class="form-text text-muted">
                                Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB
                            </small>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div id="imagePreview"></div>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $event->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <strong>Active</strong> - Show this {{ strtolower($event->category) }} on the website
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                Uncheck to hide this {{ strtolower($event->category) }} from the frontend
                            </small>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Event
                            </button>
                            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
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
document.addEventListener('DOMContentLoaded', function() {

    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                    <div class="mt-3">
                        <label class="form-label">New Image Preview:</label>
                        <img src="${e.target.result}" alt="Preview" class="image-preview">
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '';
        }
    });

    // Custom file input label
    imageInput.addEventListener('change', function() {
        const fileName = this.files[0] ? this.files[0].name : 'Choose new image file';
        this.nextElementSibling.textContent = fileName;
    });

    // Form validation
    document.getElementById('eventForm').addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const description = document.getElementById('description').value.trim();
        const eventDate = document.getElementById('event_date').value;
        const category = document.getElementById('category').value;

        if (!title || !description || !eventDate || !category) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }

        // Check if event date is not in the past
        const today = new Date().toISOString().split('T')[0];
        if (eventDate < today) {
            if (!confirm('The event date is in the past. Are you sure you want to update this event?')) {
                e.preventDefault();
                return false;
            }
        }
    });
});
</script>
@endpush

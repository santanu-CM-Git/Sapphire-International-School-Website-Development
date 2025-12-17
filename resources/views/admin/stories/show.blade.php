@extends('admin.layout.app')

@section('title', 'View Story')

@push('styles')
<style>
    .story-card {
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .story-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.35rem 0.35rem 0 0;
        padding: 2rem;
    }
    .story-image {
        width: 100%;
        max-width: 600px;
        height: 400px;
        object-fit: cover;
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border: 3px solid #e3e6f0;
        transition: all 0.3s ease;
    }
    .story-image:hover {
        transform: scale(1.02);
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.2);
    }
    .story-video {
        width: 100%;
        max-width: 600px;
        height: 400px;
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border: 3px solid #e3e6f0;
        transition: all 0.3s ease;
    }
    .story-video:hover {
        transform: scale(1.02);
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.2);
    }
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .status-active {
        background: linear-gradient(45deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    .status-inactive {
        background: linear-gradient(45deg, #6c757d 0%, #495057 100%);
        color: white;
    }
    .order-badge {
        background: linear-gradient(45deg, #007bff 0%, #6610f2 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .featured-badge {
        background: linear-gradient(45deg, #ffc107 0%, #ff8c00 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .info-card {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 0.5rem;
        padding: 1.5rem;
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
    .description-content {
        line-height: 1.8;
        font-size: 1.1rem;
        color: #5a5c69;
    }
    .meta-info {
        background: #fff;
        border: 1px solid #e3e6f0;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .meta-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    .meta-item:last-child {
        margin-bottom: 0;
    }
    .meta-icon {
        width: 20px;
        margin-right: 0.75rem;
        color: #5a5c69;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card story-card">
                <div class="story-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="mb-2">
                                <i class="fas fa-book-open mr-2"></i>
                                {{ $story->title }}
                            </h1>
                            <p class="mb-0 opacity-75">Story Details and Information</p>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="d-flex justify-content-end align-items-center flex-wrap">
                                @if($story->featured)
                                    <span class="featured-badge mr-2 mb-1">
                                        <i class="fas fa-star"></i> Featured
                                    </span>
                                @endif
                                <span class="status-badge {{ $story->status == 'active' ? 'status-active' : 'status-inactive' }} mr-2 mb-1">
                                    <i class="fas fa-{{ $story->status == 'active' ? 'check-circle' : 'times-circle' }}"></i>
                                    {{ ucfirst($story->status) }}
                                </span>
                                <span class="order-badge mb-1">
                                    <i class="fas fa-sort"></i>
                                    Order: {{ $story->order }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Story Image -->
                            @if($story->image)
                                <div class="mb-4">
                                    <img src="{{ $story->image }}"
                                         alt="{{ $story->title }}"
                                         class="story-image" height="400px" width="600px">
                                </div>
                            @endif

                            <!-- Story Video -->
                            @if($story->video)
                                <div class="mb-4">
                                    <video class="story-video" height="400px" width="600px" controls>
                                        <source src="{{ $story->video }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            @endif

                            <!-- Story Description -->
                            @if($story->description)
                                <div class="mb-4">
                                    <h4 class="mb-3">
                                        <i class="fas fa-align-left text-primary"></i>
                                        Story Description
                                    </h4>
                                    <div class="description-content">
                                        {!! $story->description !!}
                                    </div>
                                </div>
                            @endif

                            <!-- Story Content -->
                            <div class="info-card">
                                <h5 class="mb-3">
                                    <i class="fas fa-info-circle text-primary"></i>
                                    Story Information
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="meta-item">
                                            <i class="fas fa-tag meta-icon"></i>
                                            <strong>Slug:</strong> {{ $story->slug }}
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-sort meta-icon"></i>
                                            <strong>Display Order:</strong> {{ $story->order }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="meta-item">
                                            <i class="fas fa-calendar-plus meta-icon"></i>
                                            <strong>Created:</strong> {{ $story->created_at->format('M d, Y \a\t h:i A') }}
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-calendar-check meta-icon"></i>
                                            <strong>Updated:</strong> {{ $story->updated_at->format('M d, Y \a\t h:i A') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Quick Actions -->
                            <div class="info-card">
                                <h5 class="mb-3">
                                    <i class="fas fa-cogs text-primary"></i>
                                    Quick Actions
                                </h5>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.stories.edit', $story) }}"
                                       class="btn btn-warning btn-custom">
                                        <i class="fas fa-edit"></i> Edit Story
                                    </a>
                                    <a href="{{ route('admin.stories.index') }}"
                                       class="btn btn-secondary btn-custom">
                                        <i class="fas fa-arrow-left"></i> Back to Stories
                                    </a>
                                </div>
                            </div>

                            <!-- Story Statistics -->
                            <div class="info-card">
                                <h5 class="mb-3">
                                    <i class="fas fa-chart-bar text-primary"></i>
                                    Story Statistics
                                </h5>
                                <div class="meta-item">
                                    <i class="fas fa-image meta-icon"></i>
                                    <strong>Image:</strong>
                                    @if($story->image)
                                        <span class="text-success">Present</span>
                                    @else
                                        <span class="text-muted">Not uploaded</span>
                                    @endif
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-align-left meta-icon"></i>
                                    <strong>Description:</strong>
                                    @if($story->description)
                                        <span class="text-success">{{ strlen(strip_tags($story->description)) }} characters</span>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-clock meta-icon"></i>
                                    <strong>Last Modified:</strong>
                                    <span class="text-info">{{ $story->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <!-- Status Information -->
                            <div class="info-card">
                                <h5 class="mb-3">
                                    <i class="fas fa-info-circle text-primary"></i>
                                    Status Information
                                </h5>
                                <div class="meta-item">
                                    <i class="fas fa-eye meta-icon"></i>
                                    <strong>Visibility:</strong>
                                    @if($story->status == 'active')
                                        <span class="text-success">Visible to public</span>
                                    @else
                                        <span class="text-muted">Hidden from public</span>
                                    @endif
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-sort meta-icon"></i>
                                    <strong>Display Order:</strong>
                                    <span class="text-info">{{ $story->order }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="{{ route('admin.stories.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left"></i> Back to Stories
                                    </a>
                                </div>
                                <div>
                                    <a href="{{ route('admin.stories.edit', $story) }}" class="btn btn-warning mr-2">
                                        <i class="fas fa-edit"></i> Edit Story
                                    </a>
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">
                                        <i class="fas fa-trash"></i> Delete Story
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong>{{ $story->title }}</strong>?</p>
                <p class="text-muted">This action cannot be undone and will permanently remove the story and its associated image.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.stories.destroy', $story) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Story</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-hide alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        $(alert).fadeOut();
    });
}, 5000);
</script>
@endpush

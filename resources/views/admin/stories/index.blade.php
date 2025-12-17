@extends('admin.layout.app')

@section('title', 'Story Management')

@push('styles')
<style>
    .story-card {
        transition: all 0.3s ease;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .story-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-color: #5a5c69;
    }
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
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
    .action-btn {
        margin: 0 2px;
        border-radius: 0.25rem;
        transition: all 0.2s ease;
    }
    .action-btn:hover {
        transform: scale(1.05);
    }
    .search-box {
        border-radius: 0.5rem;
        border: 1px solid #d1d3e2;
        padding: 0.5rem 1rem;
        transition: all 0.2s ease;
    }
    .search-box:focus {
        border-color: #5a5c69;
        box-shadow: 0 0 0 0.2rem rgba(58, 59, 69, 0.25);
    }
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
        background: #f8f9fc;
        border-radius: 0.5rem;
        border: 2px dashed #d1d3e2;
    }
    .story-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 2px solid #e3e6f0;
        transition: all 0.3s ease;
    }
    .story-image:hover {
        transform: scale(1.05);
        border-color: #5a5c69;
    }
    .order-badge {
        background: linear-gradient(45deg, #007bff 0%, #6610f2 100%);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .featured-badge {
        background: linear-gradient(45deg, #ffc107 0%, #ff8c00 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .featured-row {
        background: linear-gradient(90deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 140, 0, 0.05) 100%);
        border-left: 4px solid #ffc107;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Stats Card -->
            <div class="stats-card">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="mb-1">Story Management</h4>
                        <p class="mb-0 opacity-75">Manage your school's success stories and testimonials</p>
                    </div>
                    <div class="col-md-4 text-right">
                        <h2 class="mb-0">{{ $stories->count() }}</h2>
                        <small class="opacity-75">Total Stories</small>
                    </div>
                </div>
            </div>

            <div class="card story-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-book-open text-primary"></i>
                        Success Stories
                    </h3>
                    <div class="d-flex align-items-center">
                        <div class="input-group" style="width: 300px;">
                            <input type="text" class="form-control search-box" id="searchInput"
                                   placeholder="Search by title...">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('admin.stories.create') }}" class="btn btn-primary ml-3">
                            <i class="fas fa-plus"></i> Add New Story
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($stories->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover" id="storyTable">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="10%">Media</th>
                                        <th width="25%">Title</th>
                                        <th width="15%">Status</th>
                                        <th width="10%">Order</th>
                                        <th width="15%">Created</th>
                                        <th width="20%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stories as $index => $story)
                                        <tr class="story-row {{ $story->featured ? 'featured-row' : '' }}" data-title="{{ strtolower($story->title) }}">
                                            <td class="align-middle">
                                                <span class="badge badge-light">{{ $index + 1 }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex flex-column align-items-center">
                                                    @if($story->image)
                                                        <img src="{{ $story->image }}" alt="{{ $story->title }}" class="story-image mb-2" height="60px" width="60px">
                                                    @else
                                                        <div class="story-image bg-light d-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                                                            <i class="fas fa-image text-muted"></i>
                                                        </div>
                                                    @endif

                                                    @if($story->video)
                                                        <div class="video-indicator">
                                                            <i class="fas fa-video text-primary" title="Has Video"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3">
                                                        <i class="fas fa-book-open text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <div class="d-flex align-items-center">
                                                            <strong class="text-dark">{{ $story->title }}</strong>
                                                            @if($story->featured)
                                                                <span class="featured-badge ml-2">
                                                                    <i class="fas fa-star"></i> Featured
                                                                </span>
                                                            @endif
                                                        </div>
                                                        @if($story->updated_at != $story->created_at)
                                                            <small class="text-muted d-block">Recently updated</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="status-badge {{ $story->status == 'active' ? 'status-active' : 'status-inactive' }}">
                                                    <i class="fas fa-{{ $story->status == 'active' ? 'check-circle' : 'times-circle' }}"></i>
                                                    {{ ucfirst($story->status) }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="order-badge">
                                                    <i class="fas fa-sort"></i>
                                                    {{ $story->order }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock"></i>
                                                    {{ $story->created_at->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.stories.show', $story) }}"
                                                       class="btn btn-info btn-sm action-btn"
                                                       title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.stories.edit', $story) }}"
                                                       class="btn btn-warning btn-sm action-btn"
                                                       title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm action-btn delete-btn"
                                                            data-id="{{ $story->id }}"
                                                            data-title="{{ $story->title }}"
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted mb-3">No Stories Found</h4>
                            <p class="text-muted mb-4">Get started by creating your first success story to inspire your school community.</p>
                            <a href="{{ route('admin.stories.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus"></i> Create First Story
                            </a>
                        </div>
                    @endif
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
                <p>Are you sure you want to delete <strong id="deleteTitle"></strong>?</p>
                <p class="text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('storyTable');
    const rows = document.querySelectorAll('.story-row');

    if (searchInput && table) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();

            rows.forEach(row => {
                const title = row.getAttribute('data-title');
                if (title.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Delete functionality
    const deleteButtons = document.querySelectorAll('.delete-btn');
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const deleteTitle = document.getElementById('deleteTitle');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');

            deleteTitle.textContent = title;
            deleteForm.action = `{{ route('admin.stories.destroy', ':id') }}`.replace(':id', id);

            $(deleteModal).modal('show');
        });
    });

    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            $(alert).fadeOut();
        });
    }, 5000);
});
</script>
@endpush

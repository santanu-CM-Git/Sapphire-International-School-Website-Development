@extends('admin.layout.app')

@section('title', 'Event Management')

@push('styles')
<style>
    .event-card {
        transition: all 0.3s ease;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .event-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-color: #5a5c69;
    }
    .category-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .category-event {
        background: linear-gradient(45deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    .category-blog {
        background: linear-gradient(45deg, #007bff 0%, #6610f2 100%);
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
    .event-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 0.5rem;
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
                        <h4 class="mb-1">Event Management</h4>
                        <p class="mb-0 opacity-75">Manage your school's events and blog posts</p>
                    </div>
                    <div class="col-md-4 text-right">
                        <h2 class="mb-0">{{ $events->count() }}</h2>
                        <small class="opacity-75">Total Events</small>
                    </div>
                </div>
            </div>

            <div class="card event-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-calendar-alt text-primary"></i>
                        Events & Blog Posts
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
                        <a href="{{ route('admin.events.create') }}" class="btn btn-primary ml-3">
                            <i class="fas fa-plus"></i> Add New Event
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

                    @if($events->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover" id="eventTable">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="10%">Image</th>
                                        <th width="20%">Title</th>
                                        <th width="12%">Category</th>
                                        <th width="12%">Event Date</th>
                                        <th width="8%">Status</th>
                                        <th width="13%">Created</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($events as $index => $event)
                                        <tr class="event-row" data-title="{{ strtolower($event->title) }}">
                                            <td class="align-middle">
                                                <span class="badge badge-light">{{ $index + 1 }}</span>
                                            </td>
                                            <td class="align-middle">
                                                @if($event->image)
                                                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="event-image" style="width:100px;">
                                                @else
                                                    <div class="event-image bg-light d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3">
                                                        <i class="fas fa-calendar-alt text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <strong class="text-dark">{{ $event->title }}</strong>
                                                        @if($event->updated_at != $event->created_at)
                                                            <small class="text-muted d-block">Recently updated</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="category-badge {{ $event->category == 'Event' ? 'category-event' : 'category-blog' }}">
                                                    <i class="fas fa-{{ $event->category == 'Event' ? 'calendar-check' : 'blog' }}"></i>
                                                    {{ $event->category }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar"></i>
                                                    {{ $event->event_date->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td class="align-middle">
                                                @if($event->is_active)
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-check-circle"></i> Active
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">
                                                        <i class="fas fa-times-circle"></i> Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock"></i>
                                                    {{ $event->created_at->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.events.show', $event) }}"
                                                       class="btn btn-info btn-sm action-btn"
                                                       title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.events.edit', $event) }}"
                                                       class="btn btn-warning btn-sm action-btn"
                                                       title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm action-btn delete-btn"
                                                            data-id="{{ $event->id }}"
                                                            data-title="{{ $event->title }}"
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
                            <i class="fas fa-calendar-alt fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted mb-3">No Events Found</h4>
                            <p class="text-muted mb-4">Get started by creating your first event or blog post to share with your school community.</p>
                            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus"></i> Create First Event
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
    const table = document.getElementById('eventTable');
    const rows = document.querySelectorAll('.event-row');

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
            deleteForm.action = `{{ route('admin.events.destroy', ':id') }}`.replace(':id', id);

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


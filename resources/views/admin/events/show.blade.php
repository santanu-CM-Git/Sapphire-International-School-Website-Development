@extends('admin.layout.app')

@section('title', 'Event Details')

@push('styles')
<style>
    .event-detail-card {
        border: 1px solid #e3e6f0;
        border-radius: 0.5rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .event-image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 0.5rem;
    }
    .category-badge {
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .category-event {
        background: linear-gradient(45deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    .category-blog {
        background: linear-gradient(45deg, #007bff 0%, #6610f2 100%);
        color: white;
    }
    .detail-item {
        padding: 1rem 0;
        border-bottom: 1px solid #e3e6f0;
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    .detail-value {
        color: #6c757d;
    }
    .action-buttons {
        position: sticky;
        top: 20px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card event-detail-card">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="fas fa-calendar-alt text-primary"></i>
                        Event Details
                    </h3>
                </div>
                <div class="card-body">
                    @if($event->image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="event-image">
                        </div>
                    @endif

                    <div class="detail-item">
                        <div class="detail-label">Title</div>
                        <div class="detail-value h4">{{ $event->title }}</div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Category</div>
                        <div class="detail-value">
                            <span class="category-badge {{ $event->category == 'Event' ? 'category-event' : 'category-blog' }}">
                                <i class="fas fa-{{ $event->category == 'Event' ? 'calendar-check' : 'blog' }}"></i>
                                {{ $event->category }}
                            </span>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Event Date</div>
                        <div class="detail-value">
                            <i class="fas fa-calendar text-primary"></i>
                            {{ $event->event_date->format('l, F d, Y') }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Description</div>
                        <div class="detail-value">
                            {!! nl2br(e($event->description)) !!}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Created</div>
                        <div class="detail-value">
                            <i class="fas fa-clock text-muted"></i>
                            {{ $event->created_at->format('M d, Y \a\t h:i A') }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">
                            <i class="fas fa-edit text-muted"></i>
                            {{ $event->updated_at->format('M d, Y \a\t h:i A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="action-buttons">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Event
                            </a>
                            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Events
                            </a>
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">
                                <i class="fas fa-trash"></i> Delete Event
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Event Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h4 class="text-primary mb-1">{{ $event->created_at->diffInDays(now()) }}</h4>
                                    <small class="text-muted">Days Ago</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h4 class="text-success mb-1">{{ $event->event_date->diffInDays(now()) }}</h4>
                                <small class="text-muted">Days {{ $event->event_date > now() ? 'Until' : 'Since' }} Event</small>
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
                <p>Are you sure you want to delete <strong>{{ $event->title }}</strong>?</p>
                <p class="text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


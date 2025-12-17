@extends('admin.layout.app')

@section('title', 'Contact Information')

@push('styles')
<style>
    .contact-card {
        transition: all 0.3s ease;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .contact-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-color: #5a5c69;
    }
    .location-badge {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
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
                        <h4 class="mb-1">Contact Information Management</h4>
                        <p class="mb-0 opacity-75">Manage your school's contact information and locations</p>
                    </div>
                    <div class="col-md-4 text-right">
                        <h2 class="mb-0">{{ $contactInfos->count() }}</h2>
                        <small class="opacity-75">Total Entries</small>
                    </div>
                </div>
            </div>

            <div class="card contact-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-address-book text-primary"></i>
                        Contact Information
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
                        @php $currentUser = auth()->user(); $isSuper = optional($currentUser)->school_id === null; @endphp
                        @if($isSuper)
                            <a href="{{ route('admin.contact-info.create') }}" class="btn btn-primary ml-3">
                                <i class="fas fa-plus"></i> Add New
                            </a>
                        @else
                            <button class="btn btn-secondary ml-3" disabled title="Only super admin can add">
                                <i class="fas fa-ban"></i> Add New
                            </button>
                        @endif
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

                    @if($contactInfos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover" id="contactTable">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="25%">Title</th>
                                        <th width="15%">Locations</th>
                                        <th width="20%">Created</th>
                                        <th width="20%">Updated</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contactInfos as $index => $contactInfo)
                                        @php
                                            $locations = json_decode($contactInfo->content, true) ?? [];
                                            $locationCount = count($locations);
                                        @endphp
                                        <tr class="contact-row" data-title="{{ strtolower($contactInfo->title) }}">
                                            <td class="align-middle">
                                                <span class="badge badge-light">{{ $index + 1 }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3">
                                                        <i class="fas fa-address-book text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <strong class="text-dark">{{ $contactInfo->title }}</strong>
                                                        @if($contactInfo->updated_at != $contactInfo->created_at)
                                                            <small class="text-muted d-block">Recently updated</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="location-badge">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    {{ $locationCount }} Location{{ $locationCount != 1 ? 's' : '' }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    {{ $contactInfo->created_at->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock"></i>
                                                    {{ $contactInfo->updated_at->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.contact-info.show', $contactInfo) }}"
                                                       class="btn btn-info btn-sm action-btn"
                                                       title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ $isSuper ? route('admin.contact-info.edit', $contactInfo) : '#' }}"
                                                       class="btn btn-warning btn-sm action-btn {{ $isSuper ? '' : 'disabled' }}"
                                                       title="{{ $isSuper ? 'Edit' : 'Only super admin can edit' }}" @if(!$isSuper) aria-disabled="true" tabindex="-1" @endif>
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-secondary btn-sm action-btn disabled" title="Deletion disabled" aria-disabled="true">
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
                            <i class="fas fa-address-book fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted mb-3">No Contact Information Found</h4>
                            <p class="text-muted mb-4">Get started by creating your first contact information entry to manage your school's locations and contact details.</p>
                            <a href="{{ route('admin.contact-info.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus"></i> Create Contact Information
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
    const table = document.getElementById('contactTable');
    const rows = document.querySelectorAll('.contact-row');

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
            deleteForm.action = `{{ route('admin.contact-info.destroy', ':id') }}`.replace(':id', id);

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

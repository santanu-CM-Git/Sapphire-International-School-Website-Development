@extends('admin.layout.app')

@section('title', 'Menu Management')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Menu Management</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="text-primary mb-1">
                        <i class="fas fa-bars me-2"></i>Menu Management
                    </h2>
                    <p class="text-muted mb-0">Manage navigation menu items</p>
                </div>
                <a href="{{ route('menus.create', ['school_slug' => $school_slug ?? null]) }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create Menu Item
                </a>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Menu Items Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">
                        <i class="fas fa-list me-2"></i>Menu Items
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($menus->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 py-3 px-4">
                                            <i class="fas fa-sort-numeric-up me-1 text-primary"></i>Order
                                        </th>
                                        <th class="border-0 py-3 px-4">
                                            <i class="fas fa-heading me-1 text-primary"></i>Title
                                        </th>
                                        <th class="border-0 py-3 px-4">
                                            <i class="fas fa-tag me-1 text-primary"></i>Sub Title
                                        </th>
                                        <th class="border-0 py-3 px-4">
                                            <i class="fas fa-link me-1 text-primary"></i>Page/URL
                                        </th>
                                        <th class="border-0 py-3 px-4">
                                            <i class="fas fa-icons me-1 text-primary"></i>Icon
                                        </th>
                                        <th class="border-0 py-3 px-4">
                                            <i class="fas fa-toggle-on me-1 text-primary"></i>Status
                                        </th>
                                        <th class="border-0 py-3 px-4 text-center">
                                            <i class="fas fa-cogs me-1 text-primary"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($menus as $menu)
                                        <tr>
                                            <td class="py-3 px-4">
                                                <span class="badge bg-primary rounded-pill">{{ $menu->order }}</span>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div class="d-flex align-items-center">
                                                    @if($menu->icon)
                                                        <i class="{{ $menu->icon }} me-2 text-primary"></i>
                                                    @endif
                                                    <span class="fw-semibold">{{ $menu->title }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4">
                                                <span class="text-muted">{{ $menu->sub_title ?: '-' }}</span>
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($menu->url)
                                                    <a href="{{ $menu->url }}" target="_blank" class="text-decoration-none">
                                                        <i class="fas fa-external-link-alt me-1"></i>Custom URL
                                                    </a>
                                                @else
                                                    <span class="text-muted">{{ $menu->page_slug }}</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($menu->icon)
                                                    <code class="text-primary">{{ $menu->icon }}</code>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($menu->status === 'Active')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check me-1"></i>Active
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-times me-1"></i>Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                @php
                                                    $currentUser = auth()->user();
                                                    $isSuper = optional($currentUser)->school_id === null;
                                                    $userSchoolSlug = optional(optional($currentUser)->school)->slug;
                                                    $canManage = $isSuper || ($userSchoolSlug && $menu->school_slug === $userSchoolSlug);
                                                @endphp
                                                <div class="btn-group" role="group">
                                                    <a href="{{ $canManage ? route('menus.edit', $menu->id) : '#' }}"
                                                       class="btn btn-outline-warning btn-sm {{ $canManage ? '' : 'disabled' }}"
                                                       title="{{ $canManage ? 'Edit' : 'Not allowed' }}" @if(!$canManage) aria-disabled="true" tabindex="-1" @endif>
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button"
                                                            class="btn btn-outline-danger btn-sm {{ $canManage ? '' : 'disabled' }}"
                                                            title="{{ $canManage ? 'Delete' : 'Not allowed' }}"
                                                            @if($canManage)
                                                                onclick="confirmDelete({{ $menu->id }}, '{{ $menu->title }}')"
                                                            @else disabled @endif>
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
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-bars text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <h5 class="text-muted mb-3">No Menu Items Found</h5>
                            <p class="text-muted mb-4">Start by creating your first menu item.</p>
                            <a href="{{ route('menus.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Menu Item
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the menu item <strong id="menuTitle"></strong>?</p>
                <p class="text-muted small">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-outline-info:hover,
.btn-outline-warning:hover,
.btn-outline-danger:hover {
    transform: translateY(-1px);
}

.table th {
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #e9ecef;
}

.table td {
    vertical-align: middle;
    border-bottom: 1px solid #f8f9fa;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #6c757d;
    font-weight: bold;
}

.breadcrumb-item a {
    color: #667eea;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #764ba2;
}

.breadcrumb-item.active {
    color: #6c757d;
}

.text-primary {
    color: #667eea !important;
}

code {
    background-color: #f8f9fa;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
}
</style>

<script>
function confirmDelete(menuId, menuTitle) {
    document.getElementById('menuTitle').textContent = menuTitle;
    document.getElementById('deleteForm').action = `/admin/menus/${menuId}`;

    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}
</script>
@endsection

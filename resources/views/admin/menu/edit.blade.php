 @extends('admin.layout.app')

@section('title', 'Edit Menu Item')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('menu.index') }}" class="text-decoration-none">Menu Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Menu Item</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-primary">
                                <i class="fas fa-edit"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Editing</h6>
                            <h4 class="mb-0">{{ $menu->title }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-info">
                                <i class="fas fa-sort"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Current Order</h6>
                            <h4 class="mb-0">#{{ $menu->order }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-{{ $menu->status === 'Active' ? 'success' : 'secondary' }}">
                                <i class="fas fa-toggle-{{ $menu->status === 'Active' ? 'on' : 'off' }}"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Status</h6>
                            <h4 class="mb-0">{{ $menu->status }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-warning">
                                <i class="fas fa-link"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Page Links</h6>
                            <h4 class="mb-0">{{ is_array($menu->page_slug) ? count($menu->page_slug) : 1 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header bg-gradient-primary text-white py-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-white bg-opacity-20 me-3">
                                <i class="fas fa-edit text-white"></i>
                            </div>
                            <div>
                                <h4 class="card-title mb-0 text-white">Edit Menu Item</h4>
                                <p class="mb-0 opacity-75">Update menu item details and settings</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-light">
                                <i class="fas fa-list me-1"></i>View All
                            </a>
                            <button type="button" class="btn btn-light" onclick="duplicateMenuItem()">
                                <i class="fas fa-copy me-1"></i>Duplicate
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body p-4">
                    <!-- Success/Error Messages -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('menu.update', $menu) }}" method="POST" id="menuForm">
                        @csrf
                        @method('PUT')

                        <!-- Menu Details Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Menu Item Details
                            </h5>

                        <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="fas fa-heading me-1 text-primary"></i>Title <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-heading text-muted"></i>
                                        </span>
                                    <input type="text"
                                           class="form-control @error('title') is-invalid @enderror"
                                           id="title"
                                           name="title"
                                           value="{{ old('title', $menu->title) }}"
                                           placeholder="Enter menu title"
                                           required>
                                    </div>
                                    @error('title')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="sub_title" class="form-label fw-semibold">
                                        <i class="fas fa-tag me-1 text-primary"></i>Sub Title
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-tag text-muted"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('sub_title') is-invalid @enderror"
                                               id="sub_title"
                                               name="sub_title"
                                               value="{{ old('sub_title', $menu->sub_title ?? '') }}"
                                               placeholder="Enter sub title (optional)">
                                    </div>
                                    <div class="form-text">
                                        <small class="text-muted">Optional subtitle for additional context</small>
                                    </div>
                                    @error('sub_title')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Page Selection Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-link me-2"></i>Page Links
                            </h5>

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="page_slug" class="form-label fw-semibold">
                                        <i class="fas fa-file-alt me-1 text-primary"></i>Select Pages <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control @error('page_slug') is-invalid @enderror"
                                            id="page_slug"
                                            name="page_slug[]"
                                            multiple
                                            required>
                                        @foreach($pages as $page)
                                            <option value="{{ $page->slug }}"
                                                    {{ in_array($page->slug, old('page_slug', is_array($menu->page_slug) ? $menu->page_slug : [$menu->page_slug])) ? 'selected' : '' }}>
                                                {{ $page->title }} ({{ $page->slug }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('page_slug')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Select multiple pages to create menu items. Hold Ctrl (or Cmd on Mac) to select multiple pages.
                                    </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order and Status Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-cogs me-2"></i>Settings
                            </h5>

                        <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="order" class="form-label fw-semibold">
                                        <i class="fas fa-sort me-1 text-primary"></i>Order <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-sort text-muted"></i>
                                        </span>
                                    <input type="number"
                                           class="form-control @error('order') is-invalid @enderror"
                                           id="order"
                                           name="order"
                                           value="{{ old('order', $menu->order) }}"
                                           min="0"
                                           required>
                                    </div>
                                    <div class="form-text">
                                        <small class="text-muted">Lower numbers appear first in the menu</small>
                                    </div>
                                    @error('order')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label fw-semibold">
                                        <i class="fas fa-toggle-on me-1 text-primary"></i>Status <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-toggle-on text-muted"></i>
                                        </span>
                                    <select class="form-control @error('status') is-invalid @enderror"
                                            id="status"
                                            name="status"
                                            required>
                                        <option value="Active" {{ old('status', $menu->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ old('status', $menu->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    </div>
                                    @error('status')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <!-- Live Preview Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-eye me-2"></i>Live Preview
                            </h5>
                            <div class="alert alert-info">
                                <div id="previewContent">
                                    <!-- Preview content will be generated here -->
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div class="d-flex gap-2">
                                <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Menu List
                                </a>
                                <button type="button" class="btn btn-outline-warning" onclick="resetForm()">
                                    <i class="fas fa-undo me-1"></i>Reset Changes
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-info" onclick="previewMenu()">
                                    <i class="fas fa-eye me-1"></i>Preview
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-save me-1"></i>Update Menu Item
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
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

.stats-card {
    border: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.stats-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
}

.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.input-group-text {
    border-radius: 0.375rem 0 0 0.375rem;
    border-right: none;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-outline-secondary, .btn-outline-warning, .btn-outline-info {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-secondary:hover, .btn-outline-warning:hover, .btn-outline-info:hover {
    transform: translateY(-1px);
}

.alert {
    border-radius: 10px;
    border: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.form-label {
    color: #495057;
    margin-bottom: 8px;
}

.text-primary {
    color: #667eea !important;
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

/* Enhanced form styling */
.form-control[multiple] {
    min-height: 120px;
    padding: 0.75rem;
}

.form-control[multiple] option {
    padding: 0.5rem;
    margin: 0.25rem 0;
    border-radius: 0.25rem;
    background: #f8f9fa;
}

.form-control[multiple] option:checked {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

/* Preview styling */
#previewContent {
    font-size: 0.9rem;
}

.preview-item {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1rem;
    margin: 0.5rem 0;
    border-left: 4px solid #667eea;
}

.preview-item h6 {
    color: #667eea;
    margin-bottom: 0.5rem;
}

.preview-item .badge {
    font-size: 0.75rem;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }

    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }

    .d-flex.justify-content-between > div {
        width: 100%;
        text-align: center;
    }

    .btn-group {
        flex-direction: column;
    }

    .btn-group .btn {
        margin-bottom: 0.25rem;
    }
}

</style>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('menuForm');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const order = document.getElementById('order').value.trim();
        const status = document.getElementById('status').value;
        const pageSlugs = Array.from(document.getElementById('page_slug').selectedOptions);

        if (!title) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Title',
                text: 'Please enter a menu title.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (!order) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Order',
                text: 'Please enter an order number.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (pageSlugs.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Page Links',
                text: 'Please select at least one page.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        // Show confirmation
        const selectedPages = pageSlugs.map(option => option.text).join(', ');
        if (!confirm(`Update menu item "${title}" with ${pageSlugs.length} page(s): ${selectedPages}?`)) {
            e.preventDefault();
            return false;
        }
    });

    // Update preview when form changes
    function updatePreview() {
        const title = document.getElementById('title').value;
        const subTitle = document.getElementById('sub_title').value;
        const order = document.getElementById('order').value;
        const status = document.getElementById('status').value;
        const pageSlugs = Array.from(document.getElementById('page_slug').selectedOptions);

        let previewHtml = '<div class="preview-item">';
        previewHtml += `<h6><i class="fas fa-list me-1"></i>Menu Item Preview</h6>`;
        previewHtml += `<div class="row">`;
        previewHtml += `<div class="col-md-6"><strong>Title:</strong> ${title || 'Not set'}</div>`;
        previewHtml += `<div class="col-md-6"><strong>Order:</strong> #${order || 'Not set'}</div>`;
        previewHtml += `<div class="col-md-6"><strong>Status:</strong> <span class="badge bg-${status === 'Active' ? 'success' : 'secondary'}">${status || 'Not set'}</span></div>`;
        previewHtml += `<div class="col-md-6"><strong>Pages:</strong> ${pageSlugs.length} selected</div>`;
        if (subTitle) {
            previewHtml += `<div class="col-12"><strong>Sub Title:</strong> ${subTitle}</div>`;
        }
        previewHtml += `</div>`;

        if (pageSlugs.length > 0) {
            previewHtml += '<div class="mt-3"><strong>Selected Pages:</strong><ul class="mb-0 mt-2">';
            pageSlugs.forEach((option, index) => {
                previewHtml += `<li>${option.text} <span class="text-muted">(Order: ${index + 1})</span></li>`;
            });
            previewHtml += '</ul></div>';
        }
        previewHtml += '</div>';

        document.getElementById('previewContent').innerHTML = previewHtml;
    }

    // Add event listeners for preview updates
    document.getElementById('title').addEventListener('input', updatePreview);
    document.getElementById('sub_title').addEventListener('input', updatePreview);
    document.getElementById('order').addEventListener('input', updatePreview);
    document.getElementById('status').addEventListener('change', updatePreview);
    document.getElementById('page_slug').addEventListener('change', updatePreview);

    // Initial preview update
    updatePreview();

});

// Reset form function
function resetForm() {
    Swal.fire({
        title: 'Reset Changes?',
        text: 'This will restore all fields to their original values. Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, reset!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('menuForm').reset();
            document.getElementById('title').value = '{{ $menu->title }}';
            document.getElementById('sub_title').value = '{{ $menu->sub_title ?? "" }}';
            document.getElementById('order').value = '{{ $menu->order }}';
            document.getElementById('status').value = '{{ $menu->status }}';

            // Reset page slugs to original values
            const pageSlugSelect = document.getElementById('page_slug');
            const originalSlugs = @json(is_array($menu->page_slug) ? $menu->page_slug : [$menu->page_slug]);

            // Clear all selections
            Array.from(pageSlugSelect.options).forEach(option => {
                option.selected = false;
            });

            // Select original values
            originalSlugs.forEach(slug => {
                const option = pageSlugSelect.querySelector(`option[value="${slug}"]`);
                if (option) {
                    option.selected = true;
                }
            });

            // Trigger change event to update preview
            pageSlugSelect.dispatchEvent(new Event('change'));

            Swal.fire({
                icon: 'success',
                title: 'Reset Complete!',
                text: 'All fields have been restored to their original values.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

// Preview menu function
function previewMenu() {
    const title = document.getElementById('title').value;
    const subTitle = document.getElementById('sub_title').value;
    const order = document.getElementById('order').value;
    const status = document.getElementById('status').value;
    const pageSlugs = Array.from(document.getElementById('page_slug').selectedOptions);

    let previewHtml = `
        <div class="text-center mb-3">
            <h5><i class="fas fa-eye me-2"></i>Menu Item Preview</h5>
        </div>
        <div class="row">
            <div class="col-md-6">
                <strong>Title:</strong> ${title || 'Not set'}<br>
                <strong>Order:</strong> #${order || 'Not set'}<br>
                <strong>Status:</strong> <span class="badge bg-${status === 'Active' ? 'success' : 'secondary'}">${status || 'Not set'}</span>
            </div>
            <div class="col-md-6">
                <strong>Sub Title:</strong> ${subTitle || 'None'}<br>
                <strong>Pages:</strong> ${pageSlugs.length} selected
            </div>
        </div>
    `;

    if (pageSlugs.length > 0) {
        previewHtml += '<div class="mt-3"><strong>Selected Pages:</strong><ul class="mb-0">';
        pageSlugs.forEach((option, index) => {
            previewHtml += `<li>${option.text} <span class="text-muted">(Order: ${index + 1})</span></li>`;
        });
        previewHtml += '</ul></div>';
    }

    Swal.fire({
        title: 'Menu Item Preview',
        html: previewHtml,
        icon: 'info',
        confirmButtonColor: '#667eea',
        width: '600px'
    });
}

// Duplicate menu item function
function duplicateMenuItem() {
    Swal.fire({
        title: 'Duplicate Menu Item?',
        text: 'This will create a copy of the current menu item. Continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, duplicate!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form to duplicate the menu item
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("menu.store") }}';

            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrfToken);

            // Add form data
            const titleField = document.createElement('input');
            titleField.type = 'hidden';
            titleField.name = 'title';
            titleField.value = document.getElementById('title').value + ' (Copy)';
            form.appendChild(titleField);

            const subTitleField = document.createElement('input');
            subTitleField.type = 'hidden';
            subTitleField.name = 'sub_title';
            subTitleField.value = document.getElementById('sub_title').value;
            form.appendChild(subTitleField);

            const orderField = document.createElement('input');
            orderField.type = 'hidden';
            orderField.name = 'order';
            orderField.value = parseInt(document.getElementById('order').value) + 1;
            form.appendChild(orderField);

            const statusField = document.createElement('input');
            statusField.type = 'hidden';
            statusField.name = 'status';
            statusField.value = document.getElementById('status').value;
            form.appendChild(statusField);

            // Add page slugs
            const pageSlugs = Array.from(document.getElementById('page_slug').selectedOptions);
            pageSlugs.forEach((option, index) => {
                const pageSlugField = document.createElement('input');
                pageSlugField.type = 'hidden';
                pageSlugField.name = 'page_slug[]';
                pageSlugField.value = option.value;
                form.appendChild(pageSlugField);
            });

            document.body.appendChild(form);
            form.submit();
        }
    });
}

</script>
@endsection

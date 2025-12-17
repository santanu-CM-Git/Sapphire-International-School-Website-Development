@extends('admin.layout.app')

@section('title', 'Create Submenu Item')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('menus.index') }}" class="text-decoration-none">Menu Management</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sub-menus.index') }}" class="text-decoration-none">Submenu Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Submenu Item</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header bg-gradient-success text-white py-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-white bg-opacity-20 me-3">
                            <i class="fas fa-plus text-white"></i>
                        </div>
                        <div>
                            <h4 class="card-title mb-0 text-white">Create Submenu Item</h4>
                            <p class="mb-0 opacity-75">Add a new submenu item to a parent menu</p>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body p-4">
                    <!-- Error Messages -->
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

                    <!-- Form -->
                    <form id="submenuForm" method="POST" action="{{ route('sub-menus.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-lg-8">
                                <!-- Parent Menu Selection -->
                                <div class="mb-4">
                                    <label for="menu_id" class="form-label fw-semibold">
                                        <i class="fas fa-sitemap me-2 text-primary"></i>Parent Menu <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('menu_id') is-invalid @enderror"
                                            id="menu_id"
                                            name="menu_id"
                                            required>
                                        <option value="">Choose a parent menu...</option>
                                        @foreach($menus as $menu)
                                            <option value="{{ $menu->id }}" {{ (old('menu_id') == $menu->id || request('menu_id') == $menu->id) ? 'selected' : '' }}>
                                                {{ $menu->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('menu_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Select the parent menu for this submenu item</div>
                                </div>

                                <!-- Submenu Title -->
                                <div class="mb-4">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="fas fa-heading me-2 text-primary"></i>Submenu Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control @error('title') is-invalid @enderror"
                                           id="title"
                                           name="title"
                                           value="{{ old('title') }}"
                                           placeholder="Enter submenu title"
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">This will be displayed as the submenu text</div>
                                </div>

                                <!-- Sub Title -->
                                <div class="mb-4">
                                    <label for="sub_title" class="form-label fw-semibold">
                                        <i class="fas fa-subscript me-2 text-secondary"></i>Sub Title
                                    </label>
                                    <input type="text"
                                           class="form-control @error('sub_title') is-invalid @enderror"
                                           id="sub_title"
                                           name="sub_title"
                                           value="{{ old('sub_title') }}"
                                           placeholder="Enter sub title (optional)">
                                    @error('sub_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Optional subtitle or description</div>
                                </div>

                                <!-- Link Configuration -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-link me-2 text-info"></i>Link Configuration
                                    </label>

                                    <!-- Select Page -->
                                    <div class="mb-3">
                                        <label for="page_slug" class="form-label">Select Page</label>
                                        <select class="form-select @error('page_slug') is-invalid @enderror"
                                                id="page_slug"
                                                name="page_slug">
                                            <option value="">Choose a page...</option>
                                            @foreach($pages as $page)
                                                <option value="{{ $page->slug }}" {{ old('page_slug') == $page->slug ? 'selected' : '' }}>
                                                    {{ $page->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('page_slug')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Select an existing page to link to</div>
                                    </div>

                                    <!-- Custom URL -->
                                    <div class="mb-3">
                                        <label for="url" class="form-label">Custom URL</label>
                                        <input type="url"
                                               class="form-control @error('url') is-invalid @enderror"
                                               id="url"
                                               name="url"
                                               value="{{ old('url') }}"
                                               placeholder="https://example.com">
                                        @error('url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Enter a custom URL (external link)</div>
                                    </div>
                                </div>

                                <!-- Icon Class -->
                                <div class="mb-4">
                                    <label for="icon" class="form-label fw-semibold">
                                        <i class="fas fa-icons me-2 text-warning"></i>Icon Class
                                    </label>
                                    <input type="text"
                                           class="form-control @error('icon') is-invalid @enderror"
                                           id="icon"
                                           name="icon"
                                           value="{{ old('icon') }}"
                                           placeholder="fas fa-home">
                                    @error('icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">FontAwesome icon class (e.g., fas fa-home)</div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-lg-4">
                                <!-- Order -->
                                <div class="mb-4">
                                    <label for="order" class="form-label fw-semibold">
                                        <i class="fas fa-sort-numeric-up me-2 text-success"></i>Order <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                           class="form-control @error('order') is-invalid @enderror"
                                           id="order"
                                           name="order"
                                           value="{{ old('order', 1) }}"
                                           min="1"
                                           required>
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Display order in submenu</div>
                                </div>

                                <!-- Status -->
                                <div class="mb-4">
                                    <label for="status" class="form-label fw-semibold">
                                        <i class="fas fa-toggle-on me-2 text-info"></i>Status <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('status') is-invalid @enderror"
                                            id="status"
                                            name="status"
                                            required>
                                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Submenu item visibility</div>
                                </div>

                                <!-- Preview Card -->
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="previewContent">
                                            <div class="d-flex align-items-center">
                                                <i id="previewIcon" class="me-2"></i>
                                                <div>
                                                    <div id="previewTitle" class="fw-semibold">Submenu Title</div>
                                                    <div id="previewSubTitle" class="text-muted small"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('sub-menus.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Submenu List
                                    </a>
                                    <div>
                                        <button type="button" class="btn btn-outline-danger me-2" onclick="resetForm()">
                                            <i class="fas fa-undo me-2"></i>Reset
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save me-2"></i>Create Submenu Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Include Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2
    $('#menu_id').select2({
        placeholder: 'Choose a parent menu...',
        allowClear: false,
        width: '100%'
    });

    $('#page_slug').select2({
        placeholder: 'Choose a page...',
        allowClear: true,
        width: '100%'
    });

    // Form validation
    const form = document.getElementById('submenuForm');
    form.addEventListener('submit', function(e) {
        const menuId = document.getElementById('menu_id').value;
        const title = document.getElementById('title').value.trim();
        const order = document.getElementById('order').value;

        if (!menuId) {
            e.preventDefault();
            alert('Please select a parent menu.');
            return false;
        }

        if (!title) {
            e.preventDefault();
            alert('Please enter a submenu title.');
            return false;
        }

        if (!order || order < 1) {
            e.preventDefault();
            alert('Please enter a valid order number (minimum 1).');
            return false;
        }

        // Form is valid, allow submission
    });

    // Real-time preview update
    function updatePreview() {
        const title = document.getElementById('title').value || 'Submenu Title';
        const subTitle = document.getElementById('sub_title').value;
        const icon = document.getElementById('icon').value;

        document.getElementById('previewTitle').textContent = title;

        if (subTitle) {
            document.getElementById('previewSubTitle').textContent = subTitle;
            document.getElementById('previewSubTitle').style.display = 'block';
        } else {
            document.getElementById('previewSubTitle').style.display = 'none';
        }

        if (icon) {
            document.getElementById('previewIcon').className = icon + ' me-2';
            document.getElementById('previewIcon').style.display = 'inline';
        } else {
            document.getElementById('previewIcon').style.display = 'none';
        }
    }

    // Add event listeners for preview
    document.getElementById('title').addEventListener('input', updatePreview);
    document.getElementById('sub_title').addEventListener('input', updatePreview);
    document.getElementById('icon').addEventListener('input', updatePreview);

    // Initial preview update
    updatePreview();
});

// Reset form function
function resetForm() {
    if (confirm('Are you sure you want to reset the form? All changes will be lost.')) {
        document.getElementById('submenuForm').reset();
        $('#menu_id').val('').trigger('change');
        $('#page_slug').val('').trigger('change');
        updatePreview();
    }
}
</script>

<style>
.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.form-control:focus, .form-select:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
    color: white;
}

#previewContent {
    min-height: 60px;
    display: flex;
    align-items: center;
}
</style>
@endsection

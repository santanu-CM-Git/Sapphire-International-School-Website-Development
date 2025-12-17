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
                    <li class="breadcrumb-item"><a href="{{ route('menus.index') }}" class="text-decoration-none">Menu Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Menu Item</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header bg-gradient-warning text-white py-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-white bg-opacity-20 me-3">
                            <i class="fas fa-edit text-white"></i>
                        </div>
                        <div>
                            <h4 class="card-title mb-0 text-white">Edit Menu Item</h4>
                            <p class="mb-0 opacity-75">Update menu item information</p>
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

                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Form -->
                    <form id="menuForm" method="POST" action="{{ route('menus.update', $menu->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="school_slug" class="form-label fw-semibold">
                                <i class="fas fa-school me-2 text-primary"></i>School <span class="text-danger">*</span>
                            </label>
                            @php
                                $currentUser = auth()->user();
                                $isSuper = optional($currentUser)->school_id === null;
                                $userSchoolSlug = optional(optional($currentUser)->school)->slug;
                            @endphp
                            <select class="form-select @error('school_slug') is-invalid @enderror" id="school_slug" name="school_slug" required>
                                @if($isSuper)
                                    <option value="">Choose a school...</option>
                                    @foreach(($schools ?? []) as $school)
                                        <option value="{{ $school->slug }}" {{ old('school_slug', $menu->school_slug) == $school->slug ? 'selected' : '' }}>
                                            {{ $school->name }} ({{ $school->slug }})
                                        </option>
                                    @endforeach
                                @else
                                    @foreach(($schools ?? []) as $school)
                                        @if($school->slug === $userSchoolSlug)
                                            <option value="{{ $school->slug }}" selected>{{ $school->name }} ({{ $school->slug }})</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            @error('school_slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-lg-8">
                                <!-- Menu Title -->
                                <div class="mb-4">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="fas fa-heading me-2 text-primary"></i>Menu Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control @error('title') is-invalid @enderror"
                                           id="title"
                                           name="title"
                                           value="{{ old('title', $menu->title) }}"
                                           placeholder="Enter menu title"
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">This will be displayed as the main menu text</div>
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
                                           value="{{ old('sub_title', $menu->sub_title) }}"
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
                                                <option value="{{ $page->slug }}"
                                                        {{ old('page_slug', $menu->page_slug) == $page->slug ? 'selected' : '' }}>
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
                                               value="{{ old('url', $menu->url) }}"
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
                                           value="{{ old('icon', $menu->icon) }}"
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
                                           value="{{ old('order', $menu->order) }}"
                                           min="1"
                                           required>
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Display order in menu</div>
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
                                        <option value="Active" {{ old('status', $menu->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ old('status', $menu->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Menu item visibility</div>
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
                                                    <div id="previewTitle" class="fw-semibold">Menu Title</div>
                                                    <div id="previewSubTitle" class="text-muted small"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submenu Management Section -->
                        <div class="row mt-5">
                            <div class="col-12">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-list me-2"></i>Submenu Items
                                            </h5>
                                            <a href="{{ route('sub-menus.create') }}?menu_id={{ $menu->id }}" class="btn btn-success btn-sm">
                                                <i class="fas fa-plus me-2"></i>Add Submenu
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        @php
                                            $sub_menus = \App\Models\sub_menu::where('menu_id', $menu->id)->orderBy('order')->get();
                                        @endphp

                                        @if($sub_menus->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-sm mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Title</th>
                                                            <th>Sub Title</th>
                                                            <th>Link</th>
                                                            <th>Order</th>
                                                            <th>Status</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($sub_menus as $sub_menu)
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        @if($sub_menu->icon)
                                                                            <i class="{{ $sub_menu->icon }} me-2 text-muted"></i>
                                                                        @endif
                                                                        <span class="fw-semibold">{{ $sub_menu->title }}</span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    @if($sub_menu->sub_title)
                                                                        <span class="text-muted">{{ $sub_menu->sub_title }}</span>
                                                                    @else
                                                                        <span class="text-muted">-</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($sub_menu->page_slug)
                                                                        <span class="badge bg-info">Page: {{ $sub_menu->page_slug }}</span>
                                                                    @elseif($sub_menu->url)
                                                                        <a href="{{ $sub_menu->url }}" target="_blank" class="text-decoration-none">
                                                                            <i class="fas fa-external-link-alt me-1"></i>External
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted">-</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-secondary">{{ $sub_menu->order }}</span>
                                                                </td>
                                                                <td>
                                                                    @if($sub_menu->status == 'Active')
                                                                        <span class="badge bg-success">Active</span>
                                                                    @else
                                                                        <span class="badge bg-danger">Inactive</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <div class="btn-group" role="group">
                                                                        <a href="{{ route('sub-menus.edit', $sub_menu->id) }}"
                                                                           class="btn btn-outline-warning btn-sm"
                                                                           title="Edit">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                        <button type="button"
                                                                                class="btn btn-outline-danger btn-sm"
                                                                                onclick="deleteSubmenu({{ $sub_menu->id }})"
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
                                            <div class="text-center py-4">
                                                <i class="fas fa-list fa-2x text-muted mb-3"></i>
                                                <h6 class="text-muted">No Submenu Items</h6>
                                                <p class="text-muted">This menu doesn't have any submenu items yet.</p>
                                                <a href="{{ route('sub-menus.create') }}?menu_id={{ $menu->id }}" class="btn btn-success btn-sm">
                                                    <i class="fas fa-plus me-2"></i>Add First Submenu
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ Route::has('admin.menus.' . $menu->school_slug) ? route('admin.menus.' . $menu->school_slug) : route('menus.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Menu List
                                    </a>
                                    <div>
                                        <button type="button" class="btn btn-outline-danger me-2" onclick="resetForm()">
                                            <i class="fas fa-undo me-2"></i>Reset
                                        </button>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="fas fa-save me-2"></i>Update Menu Item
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
    $('#page_slug').select2({
        placeholder: 'Choose a page...',
        allowClear: true,
        width: '100%'
    });

    // Form validation
    const form = document.getElementById('menuForm');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const order = document.getElementById('order').value;

        if (!title) {
            e.preventDefault();
            alert('Please enter a menu title.');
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
        const title = document.getElementById('title').value || 'Menu Title';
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
        document.getElementById('menuForm').reset();
        $('#page_slug').val('').trigger('change');
        updatePreview();
    }
}

// Delete submenu function
function deleteSubmenu(id) {
    if (confirm('Are you sure you want to delete this submenu item? This action cannot be undone.')) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("sub-menus.destroy", ":id") }}'.replace(':id', id);

        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add method override
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);

        document.body.appendChild(form);
        form.submit();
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

.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107 0%, #ff8f00 100%);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.form-control:focus, .form-select:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107 0%, #ff8f00 100%);
    border: none;
    color: white;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #ff8f00 0%, #ff6f00 100%);
    color: white;
}

#previewContent {
    min-height: 60px;
    display: flex;
    align-items: center;
}
</style>
@endsection

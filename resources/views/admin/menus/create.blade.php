@extends('admin.layout.app')

@section('title', 'Create Menu Item')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('menus.index') }}" class="text-decoration-none">Menu Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Menu Item</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header bg-gradient-primary text-white py-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-white bg-opacity-20 me-3">
                            <i class="fas fa-plus text-white"></i>
                        </div>
                        <div>
                            <h4 class="card-title mb-0 text-white">Create Menu Item</h4>
                            <p class="mb-0 opacity-75">Add a new menu item to the navigation</p>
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

                    <form action="{{ route('menus.store') }}" method="POST" id="menuForm">
                        @csrf
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-school me-2"></i>School
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="school_slug" class="form-label fw-semibold">Select School <span class="text-danger">*</span></label>
                                    @php
                                        $currentUser = auth()->user();
                                        $isSuper = optional($currentUser)->school_id === null;
                                        $userSchoolSlug = optional(optional($currentUser)->school)->slug;
                                    @endphp
                                    <select class="form-control @error('school_slug') is-invalid @enderror" id="school_slug" name="school_slug" required>
                                        @if($isSuper)
                                            <option value="">Choose a school...</option>
                                            @foreach(($schools ?? []) as $school)
                                                <option value="{{ $school->slug }}" {{ old('school_slug', $school_slug ?? '') == $school->slug ? 'selected' : '' }}>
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
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Menu Details Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Menu Item Details
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="fas fa-heading me-1 text-primary"></i>Menu Title <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-heading text-muted"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('title') is-invalid @enderror"
                                               id="title"
                                               name="title"
                                               value="{{ old('title') }}"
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
                                               value="{{ old('sub_title') }}"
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
                                <i class="fas fa-file-alt me-2"></i>Page Selection
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="page_slug" class="form-label fw-semibold">
                                        <i class="fas fa-link me-1 text-primary"></i>Select Page
                                    </label>
                                    <select class="form-control select2 @error('page_slug') is-invalid @enderror"
                                            id="page_slug"
                                            name="page_slug"
                                            data-placeholder="Type to search and select a page...">
                                        <option value="">Select a page...</option>
                                        @foreach($pages as $page)
                                            <option value="{{ $page->slug }}"
                                                    {{ old('page_slug') == $page->slug ? 'selected' : '' }}>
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
                                            Select the page this menu item will link to.
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="url" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-1 text-primary"></i>Custom URL
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-globe text-muted"></i>
                                        </span>
                                        <input type="url"
                                               class="form-control @error('url') is-invalid @enderror"
                                               id="url"
                                               name="url"
                                               value="{{ old('url') }}"
                                               placeholder="https://example.com">
                                    </div>
                                    @error('url')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Enter custom URL (optional)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Menu Configuration Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-cog me-2"></i>Menu Configuration
                            </h5>

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="order" class="form-label fw-semibold">
                                        <i class="fas fa-sort-numeric-up me-1 text-primary"></i>Order <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-sort-numeric-up text-muted"></i>
                                        </span>
                                        <input type="number"
                                               class="form-control @error('order') is-invalid @enderror"
                                               id="order"
                                               name="order"
                                               value="{{ old('order', 1) }}"
                                               min="1"
                                               placeholder="1"
                                               required>
                                    </div>
                                    @error('order')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="status" class="form-label fw-semibold">
                                        <i class="fas fa-toggle-on me-1 text-primary"></i>Status <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control @error('status') is-invalid @enderror"
                                            id="status"
                                            name="status"
                                            required>
                                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="icon" class="form-label fw-semibold">
                                        <i class="fas fa-icons me-1 text-primary"></i>Icon Class
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-icons text-muted"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('icon') is-invalid @enderror"
                                               id="icon"
                                               name="icon"
                                               value="{{ old('icon') }}"
                                               placeholder="fas fa-home (FontAwesome class)">
                                    </div>
                                    <div class="form-text">
                                        <small class="text-muted">FontAwesome icon class (e.g., fas fa-home)</small>
                                    </div>
                                    @error('icon')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="mb-4" id="previewSection" style="display: none;">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-eye me-2"></i>Preview
                            </h5>
                            <div class="alert alert-info">
                                <div id="previewContent">
                                    <!-- Preview content will be generated here -->
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ isset($school_slug) && Route::has('admin.menus.' . $school_slug) ? route('admin.menus.' . $school_slug) : route('menus.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Menu List
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="resetForm()">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-save me-1"></i>Create Menu Item
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card {
    border-radius: 15px;
    overflow: hidden;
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

.btn-outline-secondary {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-secondary:hover {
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

/* Radio Button Styling */
.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.form-check-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.form-check-label {
    cursor: pointer;
    transition: color 0.3s ease;
}

.form-check-label:hover {
    color: #667eea;
}

.form-check {
    padding: 0.75rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    background: #ffffff;
    transition: all 0.3s ease;
    margin-bottom: 0.5rem;
}

.form-check:hover {
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    transform: translateY(-1px);
}

.form-check-input:checked + .form-check-label {
    color: #667eea;
    font-weight: 600;
}

.form-check:has(.form-check-input:checked) {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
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

/* Modern Select2 Design */
.select2-container--bootstrap-5 .select2-selection--single {
    min-height: 60px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    background: #ffffff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
}

.select2-container--bootstrap-5 .select2-selection--single:hover {
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    transform: translateY(-1px);
}

.select2-container--bootstrap-5 .select2-selection--single:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    outline: none;
}

.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    padding: 12px 16px;
    font-size: 0.9rem;
    color: #495057;
}

.select2-container--bootstrap-5 .select2-selection--single .select2-selection__placeholder {
    color: #6c757d;
    font-style: italic;
}

/* Dropdown styling */
.select2-dropdown {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    margin-top: 4px;
}

.select2-results__option {
    padding: 12px 16px;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

.select2-results__option--highlighted {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #ffffff;
}

.select2-results__option--selected {
    background: #f8f9fa;
    color: #6c757d;
}

/* Search input styling */
.select2-search--dropdown .select2-search__field {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 0.9rem;
    margin: 8px;
    width: calc(100% - 16px);
    transition: all 0.2s ease;
}

.select2-search--dropdown .select2-search__field:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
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
}
</style>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 for page slug dropdown with search
    $('#page_slug').select2({
        theme: 'bootstrap-5',
        placeholder: 'Type to search and select a page...',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#page_slug').parent(),
        minimumInputLength: 0, // Allow search from first character
        language: {
            noResults: function() {
                return "No pages found matching your search.";
            },
            searching: function() {
                return "Searching pages...";
            }
        }
    });

    // Update preview when selection changes
    $('#page_slug, #url, #title, #sub_title, #icon').on('change input', function() {
        updatePreview();
    });

    // Set focus to title input for better UX
    const titleInput = document.getElementById('title');
    titleInput.focus();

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

    // Update preview function
    function updatePreview() {
        const title = document.getElementById('title').value;
        const subTitle = document.getElementById('sub_title').value;
        const pageSlug = $('#page_slug').val();
        const url = document.getElementById('url').value;
        const icon = document.getElementById('icon').value;
        const previewSection = document.getElementById('previewSection');
        const previewContent = document.getElementById('previewContent');

        if (title) {
            let previewHtml = '<h6 class="mb-2"><i class="fas fa-eye me-1"></i>Menu Item Preview:</h6>';
            previewHtml += '<div class="d-flex align-items-center p-2 bg-light rounded">';

            if (icon) {
                previewHtml += `<i class="${icon} me-2 text-primary"></i>`;
            }

            previewHtml += `<span class="fw-semibold">${title}</span>`;

            if (subTitle) {
                previewHtml += `<small class="text-muted ms-2">(${subTitle})</small>`;
            }

            if (pageSlug) {
                const selectedPage = $('#page_slug option:selected').text();
                previewHtml += `<small class="text-info ms-2">→ ${selectedPage}</small>`;
            } else if (url) {
                previewHtml += `<small class="text-info ms-2">→ ${url}</small>`;
            } else {
                previewHtml += `<small class="text-warning ms-2">→ Submenu</small>`;
            }

            previewHtml += '</div>';
            previewContent.innerHTML = previewHtml;
            previewSection.style.display = 'block';
        } else {
            previewSection.style.display = 'none';
        }
    }
});

// Reset form function
function resetForm() {
    document.getElementById('menuForm').reset();
    $('#page_slug').val(null).trigger('change');
    document.getElementById('previewSection').style.display = 'none';
}
</script>
@endsection

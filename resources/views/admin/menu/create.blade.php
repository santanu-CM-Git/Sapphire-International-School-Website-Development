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
                    <li class="breadcrumb-item"><a href="{{ route('menu.index') }}" class="text-decoration-none">Menu Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Menu Group</li>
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
                            <h4 class="card-title mb-0 text-white">Create Menu Group</h4>
                            <p class="mb-0 opacity-75">Add a new menu group with multiple page items</p>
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

                    <form action="{{ route('menu.store') }}" method="POST" id="menuForm">
                        @csrf

                        <!-- Menu Details Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Menu Group Details
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="fas fa-heading me-1 text-primary"></i>Group Title <span class="text-danger">*</span>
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
                                               placeholder="Enter menu group title"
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
                                <div class="col-12">
                                    <label for="page_slug" class="form-label fw-semibold">
                                        <i class="fas fa-link me-1 text-primary"></i>Select Pages <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control select2 @error('page_slug') is-invalid @enderror"
                                            id="page_slug"
                                            name="page_slug[]"
                                            multiple
                                            data-placeholder="Type to search and select pages..."
                                            required>
                                        @foreach($pages as $page)
                                            <option value="{{ $page->slug }}"
                                                    {{ in_array($page->slug, old('page_slug', [])) ? 'selected' : '' }}>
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
                                            Select multiple pages. Each selected page will create a separate menu item with order based on selection sequence.
                                        </small>
                                    </div>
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
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Menu List
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="resetForm()">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-save me-1"></i>Create Menu Group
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
.select2-container--bootstrap-5 .select2-selection--multiple {
    min-height: 60px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    background: #ffffff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
}

.select2-container--bootstrap-5 .select2-selection--multiple:hover {
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    transform: translateY(-1px);
}

.select2-container--bootstrap-5 .select2-selection--multiple:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    outline: none;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 20px;
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 6px 12px;
    margin: 4px;
    box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
    transition: all 0.2s ease;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
    color: #ffffff;
    margin-right: 6px;
    font-weight: bold;
    transition: all 0.2s ease;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ffc107;
    transform: scale(1.1);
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

/* Placeholder styling */
.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__placeholder {
    color: #6c757d;
    font-style: italic;
    padding: 8px 12px;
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
    // Initialize Select2 for page slug multi-select dropdown with search
    $('#page_slug').select2({
        theme: 'bootstrap-5',
        placeholder: 'Type to search and select pages...',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#page_slug').parent(),
        closeOnSelect: false, // Keep dropdown open for multiple selections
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
    $('#page_slug').on('select2:select select2:unselect', function() {
        updatePreview();
    });

    // Set focus to title input for better UX
    const titleInput = document.getElementById('title');
    titleInput.focus();

    // Form validation
    const form = document.getElementById('menuForm');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const pageSlugs = $('#page_slug').val();


        if (!title) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Group Title',
                text: 'Please enter a menu group title.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (!pageSlugs || pageSlugs.length === 0) {
            e.preventDefault();
            $('#page_slug').addClass('is-invalid');
            $('.select2-container').addClass('is-invalid');
            Swal.fire({
                icon: 'error',
                title: 'Missing Pages',
                text: 'Please select at least one page for the menu items.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }


        // Show confirmation with selected items and their order
        const selectedItems = pageSlugs.map((slug, index) => {
            const option = $('#page_slug option[value="' + slug + '"]');
            return `${index + 1}. ${option.text()}`;
        }).join('\n');

        // Prevent default submission for confirmation
        e.preventDefault();

        Swal.fire({
            title: 'Create Menu Group?',
            html: `You are about to create <strong>${pageSlugs.length}</strong> menu item(s):<br><br>${selectedItems.replace(/\n/g, '<br>')}<br><br>Continue?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#667eea',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, create them!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create a hidden form and submit it
                const hiddenForm = document.createElement('form');
                hiddenForm.method = 'POST';
                hiddenForm.action = form.action;
                hiddenForm.style.display = 'none';

                // Add CSRF token
                const csrfToken = document.querySelector('input[name="_token"]').value;
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                hiddenForm.appendChild(csrfInput);

                // Add title
                const titleInput = document.createElement('input');
                titleInput.type = 'hidden';
                titleInput.name = 'title';
                titleInput.value = title;
                hiddenForm.appendChild(titleInput);

                // Add sub_title
                const subTitle = document.getElementById('sub_title').value;
                if (subTitle) {
                    const subTitleInput = document.createElement('input');
                    subTitleInput.type = 'hidden';
                    subTitleInput.name = 'sub_title';
                    subTitleInput.value = subTitle;
                    hiddenForm.appendChild(subTitleInput);
                }

                // Add page slugs
                pageSlugs.forEach(slug => {
                    const slugInput = document.createElement('input');
                    slugInput.type = 'hidden';
                    slugInput.name = 'page_slug[]';
                    slugInput.value = slug;
                    hiddenForm.appendChild(slugInput);
                });

                // Submit the form
                document.body.appendChild(hiddenForm);
                hiddenForm.submit();
            }
        });
    });

    // Update preview function
    function updatePreview() {
        const pageSlugs = $('#page_slug').val();
        const previewSection = document.getElementById('previewSection');
        const previewContent = document.getElementById('previewContent');

        if (pageSlugs && pageSlugs.length > 0) {
            let previewHtml = '<h6 class="mb-2"><i class="fas fa-list me-1"></i>Selected Pages:</h6><ol class="mb-0">';
            pageSlugs.forEach((slug, index) => {
                const option = $('#page_slug option[value="' + slug + '"]');
                previewHtml += `<li><strong>${option.text()}</strong> <span class="text-muted">(Order: ${index + 1})</span></li>`;
            });
            previewHtml += '</ol>';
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

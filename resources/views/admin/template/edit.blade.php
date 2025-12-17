@extends('admin.layout.app')

@section('content')
    <div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.template.list') }}" class="text-decoration-none">Templates</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Template</li>
                        </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header bg-gradient-primary text-white py-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-white bg-opacity-20 me-3">
                            <i class="fas fa-edit text-white"></i>
                        </div>
                        <div>
                            <h4 class="card-title mb-0 text-white">Edit Template</h4>
                            <p class="mb-0 opacity-75">Update template information and view files</p>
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

                    <form action="{{ route('admin.template.update', $template->id) }}" method="POST" enctype="multipart/form-data" id="templateEditForm">
                            @csrf
                        @method('PUT')

                        <!-- Template Details Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Template Details
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">
                                        <i class="fas fa-file-code me-1 text-primary"></i>Template Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-file-code text-muted"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('name') is-invalid @enderror"
                                               id="name"
                                               name="name"
                                               placeholder="Enter template name"
                                               value="{{ old('name', $template->name) }}"
                                               required
                                               autocomplete="name">
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="slug" class="form-label fw-semibold">
                                        <i class="fas fa-link me-1 text-primary"></i>Template Slug <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-link text-muted"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('slug') is-invalid @enderror"
                                               id="slug"
                                               name="slug"
                                               placeholder="Enter template slug"
                                               value="{{ old('slug', $template->slug) }}"
                                               required
                                               autocomplete="off">
                                    </div>
                                    <div class="form-text">
                                        <small class="text-muted">URL-friendly version of the name (e.g., "about-page"). Will be auto-generated from template name.</small>
                                    </div>
                                    @error('slug')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- View Files Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-code me-2"></i>View Files
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="view_file" class="form-label fw-semibold">
                                        <i class="fas fa-cogs me-1 text-primary"></i>Admin View File <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-cogs text-muted"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('view_file') is-invalid @enderror"
                                               id="view_file"
                                               name="view_file"
                                               placeholder="e.g. templates.about"
                                               value="{{ old('view_file', $template->view_file) }}"
                                               required
                                               autocomplete="off">
                                    </div>
                                    <div class="form-text">
                                        <small class="text-muted">Admin panel view file path (e.g., templates.about)</small>
                                    </div>
                                    @error('view_file')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="frontend_view_file" class="form-label fw-semibold">
                                        <i class="fas fa-globe me-1 text-primary"></i>Frontend View File <span class="text-muted">(Optional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-globe text-muted"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('frontend_view_file') is-invalid @enderror"
                                               id="frontend_view_file"
                                               name="frontend_view_file"
                                               placeholder="e.g. frontend.about"
                                               value="{{ old('frontend_view_file', $template->frontend_view_file) }}"
                                               autocomplete="off">
                                    </div>
                                    <div class="form-text">
                                        <small class="text-muted">Frontend view file path (e.g., frontend.about)</small>
                                    </div>
                                    @error('frontend_view_file')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-lightbulb me-2"></i>Additional Information
                            </h5>

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="alert alert-info d-flex align-items-center" role="alert">
                                        <i class="fas fa-lightbulb me-2"></i>
                                        <div>
                                            <strong>Pro Tip:</strong> Template slugs will be auto-generated from the template name. View file paths should follow Laravel's dot notation (e.g., templates.about, frontend.about).
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('admin.template.list') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Templates
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="resetForm()">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-save me-1"></i>Update Template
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

.form-control:focus {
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

/* Form validation styles */
.is-valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.94-.94 1.89 1.89 3.78-3.78.94.94-4.72 4.72z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.is-invalid {
    border-color: #dc3545;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6 1.4 1.4 1.4-1.4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug from name
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const originalSlug = '{{ $template->slug }}';

    // Function to generate slug from text
    function generateSlug(text) {
        return text
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
            .replace(/\s+/g, '-') // Replace spaces with hyphens
            .replace(/-+/g, '-') // Replace multiple hyphens with single hyphen
            .replace(/^-+|-+$/g, '') // Remove leading/trailing hyphens
            .trim();
    }

    // Auto-generate slug on keyup from name field
    nameInput.addEventListener('keyup', function() {
        const name = this.value.trim();
        if (name) {
            const slug = generateSlug(name);
            slugInput.value = slug;
        }
    });

    // Also generate on input for better responsiveness
    nameInput.addEventListener('input', function() {
        const name = this.value.trim();
        if (name) {
            const slug = generateSlug(name);
            slugInput.value = slug;
        }
    });

    // Form validation
    const form = document.getElementById('templateEditForm');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const slug = document.getElementById('slug').value.trim();
        const viewFile = document.getElementById('view_file').value.trim();
        const frontendViewFile = document.getElementById('frontend_view_file').value.trim();

        if (!name) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Template Name',
                text: 'Please enter a template name.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (!slug) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Template Slug',
                text: 'Please enter a template slug.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (!viewFile) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Admin View File',
                text: 'Please enter an admin view file path.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        // Frontend view file is optional, so no validation needed
    });
});

// Reset form function
function resetForm() {
    document.getElementById('templateEditForm').reset();
    document.getElementById('name').value = '{{ $template->name }}';
    document.getElementById('slug').value = '{{ $template->slug }}';
    document.getElementById('view_file').value = '{{ $template->view_file }}';
    document.getElementById('frontend_view_file').value = '{{ $template->frontend_view_file }}';
}
</script>
@endsection

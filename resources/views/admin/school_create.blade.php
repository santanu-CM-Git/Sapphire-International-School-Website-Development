@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('school.list') }}">Schools</a></li>
                        <li class="breadcrumb-item active">Create School</li>
                    </ol>
                </div>
                <h4 class="page-title">
                    <i class="fas fa-school me-2"></i>Create New School
                </h4>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-school fa-2x"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="card-title mb-0">School Information</h4>
                            <p class="card-text mb-0 opacity-75">Fill in the details to create a new school</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('school.store') }}" id="schoolCreateForm" novalidate>
                        @csrf

                        <!-- School Information Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-school me-2"></i>School Details
                                </h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    School Name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-school text-muted"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control @error('name') is-invalid @enderror"
                                           id="name"
                                           name="name"
                                           placeholder="Enter school name"
                                           value="{{ old('name') }}"
                                           required
                                           autocomplete="organization">
                                </div>
                                <div class="form-text">
                                    <small class="text-muted">Enter the full name of the school</small>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="slug" class="form-label fw-semibold">
                                    School Slug <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-link text-muted"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control @error('slug') is-invalid @enderror"
                                           id="slug"
                                           name="slug"
                                           placeholder="Enter school slug"
                                           value="{{ old('slug') }}"
                                           required
                                           autocomplete="off">
                                </div>
                                <div class="form-text">
                                    <small class="text-muted">URL-friendly version of the name (e.g., "my-school"). Will be auto-generated from school name.</small>
                                </div>
                                @error('slug')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Additional Information Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-info-circle me-2"></i>Additional Information
                                </h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="fas fa-lightbulb me-2"></i>
                                    <div>
                                        <strong>Pro Tip:</strong> The slug will be used in URLs and must be unique. It will be automatically generated from the school name and checked for uniqueness.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <a href="{{ route('school.list') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Back to Schools
                                    </a>
                                    <div>
                                        <button type="reset" class="btn btn-outline-warning me-2">
                                            <i class="fas fa-undo me-2"></i>Reset
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>Create School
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

<style>
/* Modern Gradient Background */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.bg-gradient-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%);
    pointer-events: none;
}

/* Card Styling */
.card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: none;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* Form Controls */
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    transform: translateY(-1px);
}

.form-control {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    padding: 12px 16px;
    transition: all 0.3s ease;
}

.form-control:hover {
    border-color: #667eea;
}

/* Input Groups */
.input-group-text {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid #e9ecef;
    border-right: none;
    color: #667eea;
    font-weight: 600;
    border-radius: 10px 0 0 10px;
}

.input-group .form-control {
    border-left: none;
    border-radius: 0 10px 10px 0;
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 12px;
    padding: 14px 28px;
    font-weight: 700;
    font-size: 16px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-primary:hover::before {
    left: 100%;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-outline-secondary, .btn-outline-warning {
    border-radius: 12px;
    padding: 14px 28px;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    border-width: 2px;
}

.btn-outline-secondary:hover, .btn-outline-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Section Headers */
.text-primary {
    color: #667eea !important;
    font-weight: 700;
    font-size: 18px;
}

.border-bottom {
    border-bottom: 3px solid #667eea !important;
    position: relative;
}

.border-bottom::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

/* Labels */
.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
}

/* Error States */
.invalid-feedback {
    display: block !important;
    font-weight: 500;
    margin-top: 5px;
}

.form-control.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

/* Form Text */
.form-text {
    font-size: 0.875rem;
    color: #6c757d;
    font-weight: 500;
}

/* Card Header */
.card-header {
    padding: 2rem;
    border-bottom: none;
}

.card-body {
    padding: 2rem;
}

/* Page Title */
.page-title {
    font-weight: 700;
    color: #2c3e50;
    font-size: 28px;
}

/* Breadcrumb */
.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #764ba2;
}

/* Alert Styling */
.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    border: 1px solid #bee5eb;
    border-radius: 10px;
    color: #0c5460;
}

.alert-info i {
    color: #17a2b8;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.6s ease-out;
}

/* Responsive Design */
@media (max-width: 768px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }

    .d-flex.justify-content-between > div {
        width: 100%;
    }

    .btn {
        width: 100%;
    }

    .card-header {
        padding: 1.5rem;
    }

    .card-body {
        padding: 1.5rem;
    }

    .page-title {
        font-size: 24px;
    }
}

@media (max-width: 576px) {
    .card-header {
        padding: 1rem;
    }

    .card-body {
        padding: 1rem;
    }

    .btn {
        padding: 12px 20px;
        font-size: 14px;
    }
}

/* Loading State */
.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* Success States */
.form-control.is-valid {
    border-color: #28a745;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.94-.94 1.88 1.88 3.77-3.77.94.94L5.12 9.55z'/%3e%3c/svg%3e");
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

    // Function to check slug uniqueness
    async function checkSlugUniqueness(slug) {
        try {
            const response = await fetch(`/admin/schools/check-slug?slug=${encodeURIComponent(slug)}`);
            const data = await response.json();
            return data.available;
        } catch (error) {
            console.error('Error checking slug uniqueness:', error);
            return true; // Assume available if check fails
        }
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
    const form = document.getElementById('schoolCreateForm');
    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const name = document.getElementById('name').value.trim();
        const slug = document.getElementById('slug').value.trim();

        if (!name) {
            Swal.fire({
                icon: 'error',
                title: 'Missing School Name',
                text: 'Please enter a school name.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (!slug) {
            Swal.fire({
                icon: 'error',
                title: 'Missing School Slug',
                text: 'Please enter a school slug.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        // Validate slug format
        const slugPattern = /^[a-z0-9-]+$/;
        if (!slugPattern.test(slug)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Slug Format',
                text: 'Slug can only contain lowercase letters, numbers, and hyphens.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        // Check uniqueness only on submit
        try {
            const isAvailable = await checkSlugUniqueness(slug);
            if (!isAvailable) {
                Swal.fire({
                    icon: 'error',
                    title: 'Slug Already Exists',
                    text: 'This slug is already taken. Please modify the school name to generate a different slug.',
                    confirmButtonColor: '#667eea'
                });
                return false;
            }
        } catch (error) {
            console.error('Error checking slug uniqueness:', error);
            // Continue with submission if check fails
        }

        // If all validations pass, submit the form
        this.submit();
    });
});
</script>
@endsection

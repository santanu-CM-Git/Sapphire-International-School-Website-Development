@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.page.index') }}" class="text-decoration-none">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($page) ? 'Edit Page' : 'Create Page' }}</li>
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
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                        <div>
                            <h4 class="card-title mb-0 text-white">{{ isset($page) ? 'Edit Page' : 'Create Page' }}</h4>
                            <p class="mb-0 opacity-75">{{ isset($page) ? 'Update your page content and settings' : 'Add a new page to your website' }}</p>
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

                    @if(isset($page))
                        {{-- Edit Mode --}}
                        <form method="POST" action="{{ route('admin.page.update', $page) }}" enctype="multipart/form-data" id="pageForm">
                            @csrf
                            @method('PUT')
                    @else
                        {{-- Create Mode --}}
                        <form method="POST" action="{{ route('admin.page.store') }}" enctype="multipart/form-data" id="pageForm">
                            @csrf
                    @endif

                        <!-- Page Details Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Page Details
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="template_id" class="form-label fw-semibold">
                                        <i class="fas fa-file-code me-1 text-primary"></i>Select Template <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-file-code text-muted"></i>
                                        </span>
                                        <select name="template_id" id="template_id" class="form-control @error('template_id') is-invalid @enderror" onChange="template_on_change(this)" required>
                                            <option value="">Choose a template</option>
                                            @foreach ($templates as $template)
                                                <option value="{{ $template->id }}" data-slug="{{ $template->slug }}"
                                                    {{ (isset($page) && $template->id == ($page->template->id ?? null)) || (isset($template_slug) && $template->slug == $template_slug) ? 'selected' : '' }}>{{ $template->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input type="hidden" name="template_slug" id="template_slug_hidden" value="{{ isset($template_slug) ? $template_slug : ($page->template->slug ?? '') }}">
                                    @error('template_id')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="school_slug" class="form-label fw-semibold">
                                        <i class="fas fa-school me-1 text-primary"></i>School
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-school text-muted"></i>
                                        </span>
                                        @php
                                            $currentUser = auth()->user();
                                            $isSuper = optional($currentUser)->school_id === null;
                                            $userSchoolSlug = optional(optional($currentUser)->school)->slug;
                                        @endphp
                                        <select name="school_slug" id="school_slug" class="form-control @error('school_slug') is-invalid @enderror">
                                            @if($isSuper)
                                                <option value="">Select a school</option>
                                                @foreach ($schools as $school)
                                                    <option value="{{ $school->slug }}"
                                                        {{ old('school_slug', $page->school_slug ?? '') == $school->slug ? 'selected' : '' }}>
                                                        {{ $school->name }}
                                                    </option>
                                                @endforeach
                                            @else
                                                @foreach ($schools as $school)
                                                    @if($school->slug === $userSchoolSlug)
                                                        <option value="{{ $school->slug }}" selected>{{ $school->name }}</option>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    @error('school_slug')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="fas fa-heading me-1 text-primary"></i>Page Title <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-heading text-muted"></i>
                                        </span>
                                        <input type="text"
                                               name="title"
                                               id="title"
                                               value="{{ old('title', $page->title ?? '') }}"
                                               class="form-control @error('title') is-invalid @enderror"
                                               placeholder="Enter page title"
                                               required>
                                    </div>
                                    @error('title')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="slug" class="form-label fw-semibold">
                                        <i class="fas fa-link me-1 text-primary"></i>Page Slug <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-link text-muted"></i>
                                        </span>
                                        <input type="text"
                                               name="slug"
                                               id="slug"
                                               value="{{ old('slug', $page->slug ?? '') }}"
                                               class="form-control @error('slug') is-invalid @enderror"
                                               placeholder="page-slug"
                                               required
                                               readonly>
                                    </div>
                                    <div class="form-text">
                                        <small class="text-muted">URL-friendly version of the title. Will be auto-generated from page title.</small>
                                    </div>
                                    @error('slug')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label fw-semibold">
                                        <i class="fas fa-toggle-on me-1 text-primary"></i>Status
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-toggle-on text-muted"></i>
                                        </span>
                                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                            <option value="Active" {{ old('status', $page->status ?? 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                                            <option value="Inactive" {{ old('status', $page->status ?? 'Active') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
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

                        <!-- Template Content Section -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-edit me-2"></i>Page Content
                            </h5>

                            @if ($inputs)
                                <div class="template-content-wrapper">
                                    @include('admin.template.'.$inputs->view_file, ['page' => $page ?? null])
                                </div>
                            @else
                                <div id="template_content" class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Please select a template to see the content options.
                                </div>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('admin.page.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Pages
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="resetForm()">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-save me-1"></i>{{ isset($page) ? 'Update Page' : 'Create Page' }}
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

.template-content-wrapper {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    border: 1px solid #e9ecef;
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
function template_link(template_slug) {
    return window.location.href = "{{ route('admin.page.create') }}/" + template_slug;
}

function template_on_change(selectEl){
    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const slug = selectedOption.getAttribute('data-slug') || '';
    const hidden = document.getElementById('template_slug_hidden');
    if(hidden){ hidden.value = slug; }
    if(slug){ template_link(slug); }
}

// Auto-generate slug from title
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function() {
            // Generate slug from title
            let slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '') // Remove special characters
                .replace(/[\s_-]+/g, '-') // Replace spaces and underscores with hyphens
                .replace(/^-+|-+$/g, ''); // Remove leading/trailing hyphens

            slugInput.value = slug;
        });
    }

    // Form validation
    const form = document.getElementById('pageForm');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const slug = document.getElementById('slug').value.trim();
        const templateId = document.getElementById('template_id').value;

        if (!title) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Page Title',
                text: 'Please enter a page title.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (!slug) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Page Slug',
                text: 'Please enter a page slug.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }

        if (!templateId) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Missing Template',
                text: 'Please select a template.',
                confirmButtonColor: '#667eea'
            });
            return false;
        }
    });
});

// Reset form function
function resetForm() {
    document.getElementById('pageForm').reset();
    @if(isset($page))
        document.getElementById('title').value = '{{ $page->title }}';
        document.getElementById('slug').value = '{{ $page->slug }}';
        document.getElementById('template_id').value = '{{ $page->template->id }}';
        document.getElementById('status').value = '{{ $page->status }}';
    @endif
}
</script>
@endsection

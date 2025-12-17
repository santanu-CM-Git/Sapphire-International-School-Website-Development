@extends('admin.layout.app')

@section('content')
            <div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Templates</li>
                                </ol>
            </nav>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-primary">
                                <i class="fas fa-file-code"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Templates</h6>
                            <h4 class="mb-0">{{ $templates->count() }}</h4>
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
                            <div class="stats-icon bg-success">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Active Templates</h6>
                            <h4 class="mb-0">{{ $templates->where('view_file', '!=', null)->count() }}</h4>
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
                                <i class="fas fa-globe"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Frontend Views</h6>
                            <h4 class="mb-0">{{ $templates->where('frontend_view_file', '!=', null)->count() }}</h4>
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
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">This Month</h6>
                            <h4 class="mb-0">{{ $templates->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                </div>

    <!-- Main Content -->
                <div class="row">
                    <div class="col-12">
            <div class="card shadow-sm border-0">
                <!-- Card Header -->
                <div class="card-header bg-gradient-primary text-white py-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-white bg-opacity-20 me-3">
                                <i class="fas fa-file-code text-white"></i>
                            </div>
                            <div>
                                <h4 class="card-title mb-0 text-white">Template Management</h4>
                                <p class="mb-0 opacity-75">Manage your website templates and view files</p>
                            </div>
                        </div>
                        @php $currentUser = auth()->user(); $isSuper = optional($currentUser)->school_id === null; @endphp
                        @if($isSuper)
                            <a href="{{ route('admin.template.create') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-plus me-1"></i>Add Template
                            </a>
                        @else
                            <button class="btn btn-light btn-lg" disabled title="Only super admin can add templates">
                                <i class="fas fa-ban me-1"></i>Add Template
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Search and Filter Bar -->
                <div class="card-body border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search templates by name, slug, or view file...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-outline-secondary" id="resetFilters">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </button>
                                <button class="btn btn-outline-success" id="exportCsv">
                                    <i class="fas fa-download me-1"></i>Export CSV
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card-body p-0">
                                <div class="table-responsive">
                        <table class="table table-hover mb-0" id="templatesTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">
                                        <i class="fas fa-file-code me-1 text-primary"></i>Template Name
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-link me-1 text-primary"></i>Slug
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-code me-1 text-primary"></i>Admin View
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-globe me-1 text-primary"></i>Frontend View
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-calendar me-1 text-primary"></i>Created Date
                                    </th>
                                    <th class="border-0 text-center">
                                        <i class="fas fa-cogs me-1 text-primary"></i>Actions
                                    </th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                @forelse ($templates as $template)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="template-avatar me-3">
                                                @php
                                                    $name = trim($template->name);
                                                    $words = explode(' ', $name);
                                                    if (count($words) >= 2) {
                                                        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                                    } else {
                                                        $initials = strtoupper(substr($name, 0, 2));
                                                    }
                                                @endphp
                                                {{ $initials }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $template->name }}</h6>
                                                <small class="text-muted">Template ID: #{{ $template->id }}</small>
                                                @if($template->pages_count > 0)
                                                    <div class="mt-1">
                                                        <span class="badge bg-info">
                                                            <i class="fas fa-file-alt me-1"></i>{{ $template->pages_count }} page(s)
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="bg-light px-2 py-1 rounded">{{ $template->slug }}</code>
                                    </td>
                                    <td>
                                        @if($template->view_file)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>{{ $template->view_file }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times me-1"></i>Not Set
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($template->frontend_view_file)
                                            <span class="badge bg-info">
                                                <i class="fas fa-globe me-1"></i>{{ $template->frontend_view_file }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times me-1"></i>Not Set
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted">
                                            <i class="fas fa-clock me-1"></i>{{ $template->created_at->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="viewTemplate({{ $template->id }}, '{{ $template->name }}', '{{ $template->view_file }}', '{{ $template->frontend_view_file }}', {{ $template->pages_count }})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="{{ $isSuper ? route('admin.template.edit', $template->id) : '#' }}" class="btn btn-outline-warning btn-sm {{ $isSuper ? '' : 'disabled' }}" title="{{ $isSuper ? 'Edit' : 'Only super admin can edit' }}" @if(!$isSuper) aria-disabled="true" tabindex="-1" @endif>
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary btn-sm disabled" title="Deletion disabled for all" aria-disabled="true">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-file-code fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Templates Found</h5>
                                            <p class="text-muted">Get started by creating your first template.</p>
                                            @if($isSuper)
                                                <a href="{{ route('admin.template.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus me-1"></i>Create Template
                                                </a>
                                            @else
                                                <button class="btn btn-primary" disabled title="Only super admin can add templates">
                                                    <i class="fas fa-ban me-1"></i>Create Template
                                                </button>
                                            @endif
                                        </div>
                                                </td>
                                            </tr>
                                @endforelse
                                        </tbody>
                                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template Details Modal -->
<div class="modal fade" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="templateModalLabel">
                    <i class="fas fa-file-code me-2"></i>Template Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-info-circle me-1"></i>Basic Information
                        </h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Template Name:</strong></td>
                                <td id="modalTemplateName">-</td>
                            </tr>
                            <tr>
                                <td><strong>Slug:</strong></td>
                                <td><code id="modalTemplateSlug">-</code></td>
                            </tr>
                            <tr>
                                <td><strong>Template ID:</strong></td>
                                <td id="modalTemplateId">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-code me-1"></i>View Files
                        </h6>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Admin View File:</label>
                            <div id="modalAdminView" class="p-2 bg-light rounded">
                                <code class="text-success">-</code>
                            </div>
                                </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Frontend View File:</label>
                            <div id="modalFrontendView" class="p-2 bg-light rounded">
                                <code class="text-info">-</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

.template-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9rem;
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

.btn-outline-secondary, .btn-outline-success {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-secondary:hover, .btn-outline-success:hover {
    transform: translateY(-1px);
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

.empty-state {
    padding: 3rem 1rem;
}

.table th {
    font-weight: 600;
    color: #495057;
    border-top: none;
    padding: 1rem 0.75rem;
}

.table td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border-top: 1px solid #f1f3f4;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
}

code {
    font-size: 0.875rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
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
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const resetFilters = document.getElementById('resetFilters');
    const exportCsv = document.getElementById('exportCsv');
    const table = document.getElementById('templatesTable');
    const rows = table.querySelectorAll('tbody tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();

        rows.forEach(row => {
            const name = row.querySelector('h6')?.textContent.toLowerCase() || '';
            const slug = row.querySelector('code')?.textContent.toLowerCase() || '';
            const adminView = row.querySelector('td:nth-child(3) .badge')?.textContent.toLowerCase() || '';
            const frontendView = row.querySelector('td:nth-child(4) .badge')?.textContent.toLowerCase() || '';

            if (name.includes(searchTerm) || slug.includes(searchTerm) || adminView.includes(searchTerm) || frontendView.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Event listeners
    searchInput.addEventListener('input', filterTable);

    resetFilters.addEventListener('click', function() {
        searchInput.value = '';
        filterTable();
    });

    // Export CSV functionality
    exportCsv.addEventListener('click', function() {
        const table = document.getElementById('templatesTable');
        const rows = Array.from(table.querySelectorAll('tbody tr')).filter(row => row.style.display !== 'none');

        let csv = 'Template Name,Slug,Admin View File,Frontend View File,Created Date\n';
        rows.forEach(row => {
            const name = row.querySelector('h6').textContent;
            const slug = row.querySelector('code').textContent;
            const adminView = row.querySelector('td:nth-child(3) .badge').textContent;
            const frontendView = row.querySelector('td:nth-child(4) .badge').textContent;
            const date = row.querySelector('td:nth-child(5) span').textContent;
            csv += `"${name}","${slug}","${adminView}","${frontendView}","${date}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'templates.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    });

    // Delete functionality
                const deleteButtons = document.querySelectorAll('.delete-btn');
                deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const templateId = this.getAttribute('data-template-id');
            const templateName = this.getAttribute('data-template-name');
            const pageCount = parseInt(this.getAttribute('data-page-count'));

            let confirmMessage = `Are you sure you want to delete <strong>"${templateName}"</strong>?<br><br>`;

            if (pageCount > 0) {
                confirmMessage += `<div class="alert alert-warning text-start mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> This template is currently being used by <strong>${pageCount}</strong> page(s).
                    Deleting this template will cause errors on those pages.
                    Please reassign or delete those pages first.
                </div>`;
                confirmMessage += `<br>This action cannot be undone.`;
            } else {
                confirmMessage += `This action cannot be undone.`;
            }

                        Swal.fire({
                title: 'Delete Template',
                html: confirmMessage,
                icon: pageCount > 0 ? 'error' : 'warning',
                            showCancelButton: true,
                confirmButtonColor: pageCount > 0 ? '#dc3545' : '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: pageCount > 0 ? 'Delete Anyway' : 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                    // Create and submit delete form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/admin/template/${templateId}`;

                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';

                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';

                    form.appendChild(csrfToken);
                    form.appendChild(methodField);
                    document.body.appendChild(form);
                                form.submit();
                            }
                        });
                    });
                });
            });

// View template details
function viewTemplate(id, name, adminView, frontendView, pageCount) {
    document.getElementById('modalTemplateId').textContent = `#${id}`;
    document.getElementById('modalTemplateName').textContent = name;
    document.getElementById('modalTemplateSlug').textContent = adminView || 'Not set';

    const adminViewElement = document.getElementById('modalAdminView');
    const frontendViewElement = document.getElementById('modalFrontendView');

    if (adminView) {
        adminViewElement.innerHTML = `<code class="text-success">${adminView}</code>`;
    } else {
        adminViewElement.innerHTML = '<code class="text-muted">Not set</code>';
    }

    if (frontendView) {
        frontendViewElement.innerHTML = `<code class="text-info">${frontendView}</code>`;
    } else {
        frontendViewElement.innerHTML = '<code class="text-muted">Not set</code>';
    }

    // Add page count information to the modal
    const pageCountInfo = document.createElement('div');
    pageCountInfo.className = 'mt-3';
    if (pageCount > 0) {
        pageCountInfo.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-file-alt me-2"></i>
                <strong>Usage:</strong> This template is currently being used by <strong>${pageCount}</strong> page(s).
            </div>
        `;
    } else {
        pageCountInfo.innerHTML = `
            <div class="alert alert-secondary">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Usage:</strong> This template is not currently being used by any pages.
            </div>
        `;
    }

    // Remove existing page count info if any
    const existingPageCount = document.querySelector('.page-count-info');
    if (existingPageCount) {
        existingPageCount.remove();
    }

    pageCountInfo.className += ' page-count-info';
    document.querySelector('.modal-body .row').appendChild(pageCountInfo);

    const editLinkEl = document.getElementById('modalEditLink');
    if (editLinkEl) {
        editLinkEl.href = `/admin/template/${id}/edit`;
    }

    const modal = new bootstrap.Modal(document.getElementById('templateModal'));
    modal.show();
}
        </script>
@endsection

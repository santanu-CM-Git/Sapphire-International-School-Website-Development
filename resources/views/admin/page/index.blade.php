@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pages</li>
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
                                <i class="fas fa-file-alt"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Pages</h6>
                            <h4 class="mb-0">{{ $pages->count() }}</h4>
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
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Active Pages</h6>
                            <h4 class="mb-0">{{ $pages->where('status', 'Active')->count() }}</h4>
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
                                <i class="fas fa-file-code"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Templates Used</h6>
                            <h4 class="mb-0">{{ $pages->pluck('template.name')->unique()->count() }}</h4>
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
                            <h4 class="mb-0">{{ $pages->where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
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
                                <i class="fas fa-file-alt text-white"></i>
                            </div>
                            <div>
                                <h4 class="card-title mb-0 text-white">Page Management</h4>
                                <p class="mb-0 opacity-75">Manage your website pages and content</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.page.create') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-plus me-1"></i>Add Page
                        </a>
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
                                <input type="text" class="form-control" id="searchInput" placeholder="Search pages by title, slug, or template...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end gap-2">
                                <select class="form-select" id="statusFilter" style="max-width: 150px;">
                                    <option value="">All Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                                <select class="form-select" id="templateFilter" style="max-width: 200px;">
                                    <option value="">All Templates</option>
                                    @foreach($pages->pluck('template.name')->unique() as $templateName)
                                        <option value="{{ $templateName }}">{{ $templateName }}</option>
                                    @endforeach
                                </select>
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
                        <table class="table table-hover mb-0" id="pagesTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">
                                        <i class="fas fa-file-alt me-1 text-primary"></i>Page Title
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-link me-1 text-primary"></i>Slug
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-file-code me-1 text-primary"></i>Template
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-toggle-on me-1 text-primary"></i>Status
                                    </th>
                                    <th class="border-0">
                                        <i class="fas fa-school me-1 text-primary"></i>School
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
                                @forelse ($pages as $page)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="page-avatar me-3">
                                                @php
                                                    $title = trim($page->title);
                                                    $words = explode(' ', $title);
                                                    if (count($words) >= 2) {
                                                        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                                    } else {
                                                        $initials = strtoupper(substr($title, 0, 2));
                                                    }
                                                @endphp
                                                {{ $initials }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $page->title }}</h6>
                                                <small class="text-muted">Page ID: #{{ $page->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="bg-light px-2 py-1 rounded">{{ $page->slug }}</code>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <i class="fas fa-file-code me-1"></i>{{ $page->template->name }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($page->status === 'Active')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>{{ $page->status }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times-circle me-1"></i>{{ $page->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($page->school_slug)
                                            @php
                                                $school = \App\Models\School::where('slug', $page->school_slug)->first();
                                            @endphp
                                            @if($school)
                                                <span class="badge bg-info">
                                                    <i class="fas fa-school me-1"></i>{{ $school->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">
                                                    <i class="fas fa-question-circle me-1"></i>Unknown School
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-muted">
                                                <i class="fas fa-minus me-1"></i>No School
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted">
                                            <i class="fas fa-clock me-1"></i>{{ $page->created_at->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $currentUser = auth()->user();
                                            $isSuper = isset($isSuperAdmin) ? $isSuperAdmin : (optional($currentUser)->school_id === null);
                                            $userSchool = isset($userSchoolSlug) ? $userSchoolSlug : optional(optional($currentUser)->school)->slug;
                                            $canManage = $isSuper || ($userSchool && $page->school_slug === $userSchool);
                                        @endphp
                                        <div class="btn-group" role="group">
                                            <a href="{{ $canManage ? route('admin.page.edit', $page->id) : '#' }}" class="btn btn-outline-warning btn-sm {{ $canManage ? '' : 'disabled' }}" @if(!$canManage) aria-disabled="true" tabindex="-1" title="Not allowed" @endif>
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm delete-btn {{ $canManage ? '' : 'disabled' }}" @if($canManage) data-page-id="{{ $page->id }}" data-page-title="{{ $page->title }}" @else disabled title="Not allowed" @endif>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Pages Found</h5>
                                            <p class="text-muted">Get started by creating your first page.</p>
                                            <a href="{{ route('admin.page.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>Create Page
                                            </a>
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

.page-avatar {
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
    const statusFilter = document.getElementById('statusFilter');
    const templateFilter = document.getElementById('templateFilter');
    const resetFilters = document.getElementById('resetFilters');
    const exportCsv = document.getElementById('exportCsv');
    const table = document.getElementById('pagesTable');
    const rows = table.querySelectorAll('tbody tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value.toLowerCase();
        const selectedTemplate = templateFilter.value.toLowerCase();

        rows.forEach(row => {
            const title = row.querySelector('h6')?.textContent.toLowerCase() || '';
            const slug = row.querySelector('code')?.textContent.toLowerCase() || '';
            const template = row.querySelector('.badge')?.textContent.toLowerCase() || '';
            const status = row.querySelector('.badge')?.textContent.toLowerCase() || '';

            const matchesSearch = title.includes(searchTerm) || slug.includes(searchTerm) || template.includes(searchTerm);
            const matchesStatus = !selectedStatus || status.includes(selectedStatus);
            const matchesTemplate = !selectedTemplate || template.includes(selectedTemplate);

            if (matchesSearch && matchesStatus && matchesTemplate) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Event listeners
    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    templateFilter.addEventListener('change', filterTable);

    resetFilters.addEventListener('click', function() {
        searchInput.value = '';
        statusFilter.value = '';
        templateFilter.value = '';
        filterTable();
    });

    // Export CSV functionality
    exportCsv.addEventListener('click', function() {
        const table = document.getElementById('pagesTable');
        const rows = Array.from(table.querySelectorAll('tbody tr')).filter(row => row.style.display !== 'none');

        let csv = 'Page Title,Slug,Template,Status,School,Created Date\n';
        rows.forEach(row => {
            const title = row.querySelector('h6').textContent;
            const slug = row.querySelector('code').textContent;
            const template = row.querySelector('.badge').textContent;
            const status = row.querySelectorAll('.badge')[1]?.textContent || 'N/A';
            const school = row.querySelector('td:nth-child(5) span')?.textContent || 'No School';
            const date = row.querySelector('td:nth-child(6) span').textContent;
            csv += `"${title}","${slug}","${template}","${status}","${school}","${date}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'pages.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    });

    // Delete functionality
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const pageId = this.getAttribute('data-page-id');
            const pageTitle = this.getAttribute('data-page-title');

            Swal.fire({
                title: 'Delete Page',
                html: `Are you sure you want to delete <strong>"${pageTitle}"</strong>?<br><br>This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create and submit delete form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ url('/') }}/admin/page/${pageId}`;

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
</script>
@endsection

@extends('admin.layout.app')

@section('title', 'Menu Management')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Menu Management</li>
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
                                <i class="fas fa-list"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Menu Groups</h6>
                            <h4 class="mb-0">{{ $menus->count() }}</h4>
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
                            <h6 class="text-muted mb-1">Active Groups</h6>
                            <h4 class="mb-0">{{ $menus->where(function($group) { return $group->first()->status == 'Active'; })->count() }}</h4>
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
                                <i class="fas fa-file-alt"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Items</h6>
                            <h4 class="mb-0">{{ $menus->sum(function($group) { return $group->count(); }) }}</h4>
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
                            <h4 class="mb-0">{{ $menus->where(function($group) { return $group->first()->created_at >= now()->startOfMonth(); })->count() }}</h4>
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
                                <i class="fas fa-list text-white"></i>
                            </div>
                            <div>
                                <h4 class="card-title mb-0 text-white">Menu Management</h4>
                                <p class="mb-0 opacity-75">Organize and manage your website navigation menu</p>
                            </div>
                        </div>
                        <a href="{{ route('menu.create') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-plus me-1"></i>Add Menu Group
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
                                <input type="text" class="form-control" id="searchInput" placeholder="Search menu groups by title...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end gap-2">
                                <select class="form-select" id="statusFilter" style="max-width: 150px;">
                                    <option value="">All Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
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
                    @if($menus->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="menuTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">
                                            <i class="fas fa-sort me-1 text-primary"></i>Order
                                        </th>
                                        <th class="border-0">
                                            <i class="fas fa-list me-1 text-primary"></i>Menu Group
                                        </th>
                                        <th class="border-0">
                                            <i class="fas fa-link me-1 text-primary"></i>Page Slugs
                                        </th>
                                        <th class="border-0">
                                            <i class="fas fa-toggle-on me-1 text-primary"></i>Status
                                        </th>
                                        <th class="border-0">
                                            <i class="fas fa-calendar me-1 text-primary"></i>Created Date
                                        </th>
                                        <th class="border-0 text-center">
                                            <i class="fas fa-cogs me-1 text-primary"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="sortable">
                                    @foreach($menus as $title => $menuGroup)
                                        @php
                                            $firstMenu = $menuGroup->first();
                                            $allSlugs = $menuGroup->pluck('page_slug')->toArray();
                                            $allOrders = $menuGroup->pluck('order')->toArray();
                                            $minOrder = min($allOrders);
                                            $maxOrder = max($allOrders);
                                            $orderRange = $minOrder == $maxOrder ? $minOrder : $minOrder . '-' . $maxOrder;
                                        @endphp
                                        <tr data-group="{{ $title }}" class="group-row">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-grip-vertical text-muted handle me-2" style="cursor: move;"></i>
                                                    <span class="order-badge badge bg-secondary">{{ $orderRange }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="menu-avatar me-3">
                                                        @php
                                                            $title = trim($title);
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
                                                        <h6 class="mb-0 fw-semibold">{{ $title }}</h6>
                                                @if($firstMenu->sub_title)
                                                            <small class="text-muted">{{ $firstMenu->sub_title }}</small>
                                                @endif
                                                        <div class="mt-1">
                                                            <span class="badge bg-primary">
                                                                <i class="fas fa-list me-1"></i>{{ $menuGroup->count() }} items
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                @foreach($allSlugs as $slug)
                                                        <span class="badge bg-info">{{ $slug }}</span>
                                                @endforeach
                                                </div>
                                            </td>
                                            <td>
                                                @if($firstMenu->status === 'Active')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>{{ $firstMenu->status }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-times-circle me-1"></i>{{ $firstMenu->status }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>{{ $firstMenu->created_at->format('M d, Y') }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="toggleGroupDetails('{{ $title }}')" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="editGroup('{{ $title }}')" title="Edit Group">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteGroup('{{ $title }}')" title="Delete Group">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Hidden detailed rows for each item in the group -->
                                        @foreach($menuGroup as $menu)
                                            <tr data-group="{{ $title }}" class="group-detail" style="display: none;">
                                                <td>
                                                    <span class="text-muted ms-4">↳</span>
                                                    <span class="order-badge badge bg-light text-dark ms-2">{{ $menu->order }}</span>
                                                </td>
                                                <td>
                                                    <span class="text-muted ms-4">{{ $menu->title }}</span>
                                                </td>
                                                <td>
                                                    <code class="bg-light px-2 py-1 rounded">{{ $menu->page_slug }}</code>
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $menu->status == 'Active' ? 'success' : 'secondary' }}">
                                                        {{ $menu->status }}
                                                    </span>
                                                </td>
                                                <td>{{ $menu->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <span class="text-muted">-</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state">
                            <i class="fas fa-list fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Menu Groups Found</h5>
                                <p class="text-muted">Get started by creating your first menu group.</p>
                            <a href="{{ route('menu.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Create Menu Group
                            </a>
                            </div>
                        </div>
                    @endif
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

.menu-avatar {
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

/* Group styling */
.group-row {
    background-color: #f8f9fa;
    border-left: 4px solid #667eea;
    font-weight: 500;
}

.group-row td {
    border-top: 2px solid #dee2e6;
    vertical-align: middle;
}

.group-detail {
    background-color: #ffffff;
    border-left: 4px solid transparent;
}

.group-detail td:first-child {
    border-left: 4px solid transparent;
}

.group-detail:hover {
    background-color: #f8f9fa;
}

.group-row:hover {
    background-color: #e9ecef;
}

/* Visual hierarchy */
.group-detail .text-muted {
    font-size: 0.9em;
}

.group-row h6 {
    color: #667eea;
    font-size: 1.1em;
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
    const resetFilters = document.getElementById('resetFilters');
    const exportCsv = document.getElementById('exportCsv');
    const table = document.getElementById('menuTable');
    const rows = table ? table.querySelectorAll('tbody tr') : [];

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value.toLowerCase();

        rows.forEach(row => {
            const title = row.querySelector('h6')?.textContent.toLowerCase() || '';
            const status = row.querySelector('.badge')?.textContent.toLowerCase() || '';

            const matchesSearch = title.includes(searchTerm);
            const matchesStatus = !selectedStatus || status.includes(selectedStatus);

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Event listeners
    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);

    resetFilters.addEventListener('click', function() {
        searchInput.value = '';
        statusFilter.value = '';
        filterTable();
    });

    // Export CSV functionality
    exportCsv.addEventListener('click', function() {
        const table = document.getElementById('menuTable');
        const rows = Array.from(table.querySelectorAll('tbody tr')).filter(row => row.style.display !== 'none' && row.classList.contains('group-row'));

        let csv = 'Menu Group,Page Slugs,Status,Item Count,Created Date\n';
        rows.forEach(row => {
            const title = row.querySelector('h6').textContent;
            const slugs = Array.from(row.querySelectorAll('.badge.bg-info')).map(badge => badge.textContent).join('; ');
            const status = row.querySelector('.badge.bg-success, .badge.bg-secondary').textContent;
            const itemCount = row.querySelector('.badge.bg-primary').textContent;
            const date = row.querySelector('td:nth-child(5) span').textContent;
            csv += `"${title}","${slugs}","${status}","${itemCount}","${date}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'menu-groups.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    });


    // Group management functions
    window.toggleGroupDetails = function(groupTitle) {
        const detailRows = document.querySelectorAll(`tr[data-group="${groupTitle}"].group-detail`);
        const isVisible = detailRows[0] && detailRows[0].style.display !== 'none';

        detailRows.forEach(row => {
            row.style.display = isVisible ? 'none' : 'table-row';
        });

        // Update button icon
        const button = event.target.closest('button');
        const icon = button.querySelector('i');
        icon.className = isVisible ? 'fas fa-eye' : 'fas fa-eye-slash';
    };

    window.editGroup = function(groupTitle) {
        window.location.href = `{{ url('admin/menu/group') }}/${encodeURIComponent(groupTitle)}/edit`;
    };

    window.deleteGroup = function(groupTitle) {
        Swal.fire({
            title: 'Delete Menu Group',
            html: `Are you sure you want to delete the entire group <strong>"${groupTitle}"</strong>?<br><br>This will delete all items in this group.<br><br>This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create a form to submit DELETE request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ url('admin/menu/group') }}/${encodeURIComponent(groupTitle)}`;

                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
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
        });
    };
});
</script>
@endsection

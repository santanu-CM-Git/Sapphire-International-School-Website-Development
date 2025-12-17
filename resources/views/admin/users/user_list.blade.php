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
                        <li class="breadcrumb-item active">Users</li>
                                </ol>
                </div>
                <h4 class="page-title">
                    <i class="fas fa-users me-2"></i>User Management
                </h4>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-primary">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Users</h6>
                            <h4 class="mb-0">{{ $users->total() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-success">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Active Users</h6>
                            <h4 class="mb-0">{{ $users->total() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-info">
                                <i class="fas fa-school"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Schools</h6>
                            <h4 class="mb-0">{{ \App\Models\School::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stats-icon bg-warning">
                                <i class="fas fa-user-plus"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">This Month</h6>
                            <h4 class="mb-0">{{ \App\Models\User::where('created_at', '>=', now()->startOfMonth())->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                </div>

    <!-- Main Content -->
                <div class="row">
                    <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">
                                <i class="fas fa-list me-2"></i>Users List
                            </h4>
                            <p class="card-text mb-0 opacity-75">Manage and monitor all system users</p>
                        </div>
                        @php $currentUser = auth()->user(); $isSuper = optional($currentUser)->school_id === null; @endphp
                        @if($isSuper)
                            <a href="{{ route('admin.user.create') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-plus me-2"></i>Add New User
                            </a>
                        @else
                            <button class="btn btn-light btn-lg" disabled title="Only super admin can add users">
                                <i class="fas fa-ban me-2"></i>Add New User
                            </button>
                        @endif
                    </div>
                </div>

                <div class="card-body p-0">
                    <!-- Search and Filter Bar -->
                    <div class="search-filter-bar p-4 border-bottom">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="search-box">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control" id="searchInput" placeholder="Search users by name, email, or school...">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-end gap-2">
                                    <select class="form-select" id="schoolFilter" style="max-width: 200px;">
                                        <option value="">All Schools</option>
                                        @foreach(\App\Models\School::all() as $school)
                                            <option value="{{ $school->name }}">{{ $school->name }}</option>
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
                                <div class="table-responsive">
                        <table class="table table-hover mb-0" id="usersTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user me-2 text-primary"></i>User
                                        </div>
                                    </th>
                                    <th class="border-0">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope me-2 text-primary"></i>Email
                                        </div>
                                    </th>
                                    <th class="border-0">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-school me-2 text-primary"></i>School
                                        </div>
                                    </th>
                                    <th class="border-0">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar me-2 text-primary"></i>Created
                                        </div>
                                    </th>
                                    <th class="border-0 text-center">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <i class="fas fa-cogs me-2 text-primary"></i>Actions
                                        </div>
                                    </th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                @forelse ($users as $user)
                                <tr class="user-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3">
                                                <div class="avatar-title bg-primary text-white rounded-circle" title="{{ $user->name }}">
                                                    @php
                                                        $name = trim($user->name);
                                                        $words = explode(' ', $name);
                                                        if (count($words) >= 2) {
                                                            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                                        } else {
                                                            $initials = strtoupper(substr($name, 0, 2));
                                                        }
                                                        // Debug: Log the name and initials
                                                        \Log::info("User: {$name}, Initials: {$initials}");
                                                    @endphp
                                                    {{ $initials }}
                                                </div>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $user->name }}</h6>
                                                <small class="text-muted">ID: #{{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-envelope text-muted me-2"></i>
                                            <span>{{ $user->email }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-school text-muted me-2"></i>
                                            <span class="badge bg-light text-dark">
                                                {{ $user->school->name ?? 'All Schools' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold">{{ $user->created_at->format('M d, Y') }}</span>
                                            <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php $canManage = $isSuper; @endphp
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ $canManage ? route('admin.user.edit', $user->id) : '#' }}"
                                               class="btn btn-sm btn-outline-primary {{ $canManage ? '' : 'disabled' }}"
                                               data-bs-toggle="tooltip"
                                               title="{{ $canManage ? 'Edit User' : 'Only super admin can edit' }}"
                                               @if(!$canManage) aria-disabled="true" tabindex="-1" @endif>
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button type="button"
                                                    class="btn btn-sm btn-outline-info"
                                                    data-bs-toggle="tooltip"
                                                    title="View Details"
                                                    onclick="viewUser({{ $user->id }})">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger delete-btn {{ $canManage ? '' : 'disabled' }}"
                                                        data-bs-toggle="tooltip"
                                                        title="{{ $canManage ? 'Delete User' : 'Only super admin can delete' }}"
                                                        @if(!$canManage) disabled @endif>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Users Found</h5>
                                            <p class="text-muted">Get started by creating your first user.</p>
                                            <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-2"></i>Add First User
                                            </a>
                                        </div>
                                                </td>
                                            </tr>
                                @endforelse
                                        </tbody>
                                    </table>
                                </div>

                    <!-- Pagination -->
                    @if($users->hasPages())
                    <div class="d-flex justify-content-between align-items-center p-4 border-top">
                        <div class="text-muted">
                            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                            </div>
                        <div>
                            {{ $users->appends(request()->query())->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Details Modal -->
<div class="modal fade" id="userDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user me-2"></i>User Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="userDetailsContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary" id="editUserBtn">
                    <i class="fas fa-edit me-2"></i>Edit User
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Modern Card Styling */
.card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

/* Gradient Header */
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

/* Stats Cards */
.stats-card {
    border-left: 4px solid transparent;
    transition: all 0.3s ease;
}

.stats-card:hover {
    border-left-color: #667eea;
    transform: translateY(-3px);
}

.stats-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
}

/* Search and Filter Bar */
.search-filter-bar {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.search-box .form-control {
    border-radius: 25px;
    border: 2px solid #e9ecef;
    padding: 12px 20px;
    transition: all 0.3s ease;
}

.search-box .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Table Styling */
.table {
    margin-bottom: 0;
}

.table thead th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    font-weight: 600;
    color: #495057;
    border: none;
    padding: 20px 15px;
}

.table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f1f3f4;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
}

.table tbody td {
    padding: 20px 15px;
    vertical-align: middle;
    border: none;
}

/* Avatar */
.avatar-sm {
    width: 40px;
    height: 40px;
}

.avatar-title {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
}

/* Badges */
.badge {
    font-size: 0.75rem;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 500;
}

/* Buttons */
.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.btn-outline-primary:hover {
    background-color: #667eea;
    border-color: #667eea;
}

.btn-outline-info:hover {
    background-color: #17a2b8;
    border-color: #17a2b8;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
}

/* Empty State */
.empty-state {
    padding: 3rem 2rem;
}

.empty-state i {
    opacity: 0.5;
}

/* Modal */
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    border-radius: 15px 15px 0 0;
    border-bottom: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .search-filter-bar .row {
        flex-direction: column;
        gap: 1rem;
    }

    .search-filter-bar .col-md-6 {
        width: 100%;
    }

    .d-flex.justify-content-end {
        justify-content: start !important;
    }

    .table-responsive {
        font-size: 0.875rem;
    }

    .btn-sm {
        padding: 6px 10px;
        font-size: 0.75rem;
    }
}

/* Loading Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.user-row {
    animation: fadeInUp 0.3s ease-out;
}

/* Custom Scrollbar */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #667eea;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #5a6fd8;
}
</style>
@endsection


@push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Delete functionality
                const deleteButtons = document.querySelectorAll('.delete-btn');
                deleteButtons.forEach(button => {
                    button.addEventListener('click', function (e) {
                        const form = this.closest('form');
            const userName = this.closest('tr').querySelector('h6').textContent;

                        Swal.fire({
                title: 'Delete User',
                html: `Are you sure you want to delete <strong>${userName}</strong>?<br><br>This action cannot be undone.`,
                            icon: 'warning',
                            showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-2"></i>Yes, Delete',
                cancelButtonText: '<i class="fas fa-times me-2"></i>Cancel',
                reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                    // Show loading state
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while we delete the user.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                                form.submit();
                            }
                        });
                    });
                });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const schoolFilter = document.getElementById('schoolFilter');
    const resetFilters = document.getElementById('resetFilters');
    const exportCsv = document.getElementById('exportCsv');
    const table = document.getElementById('usersTable');
    const rows = table.querySelectorAll('tbody tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedSchool = schoolFilter.value.toLowerCase();

        rows.forEach(row => {
            const name = row.querySelector('h6').textContent.toLowerCase();
            const email = row.querySelector('td:nth-child(2) span').textContent.toLowerCase();
            const school = row.querySelector('td:nth-child(3) .badge').textContent.toLowerCase();

            const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
            const matchesSchool = !selectedSchool || school.includes(selectedSchool);

            if (matchesSearch && matchesSchool) {
                row.style.display = '';
                row.classList.add('fade-in');
            } else {
                row.style.display = 'none';
            }
        });

        // Update empty state
        const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
        const emptyRow = table.querySelector('tbody tr td[colspan]');

        if (visibleRows.length === 0 && rows.length > 0) {
            if (!emptyRow) {
                const newEmptyRow = document.createElement('tr');
                newEmptyRow.innerHTML = `
                    <td colspan="5" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Users Found</h5>
                            <p class="text-muted">Try adjusting your search or filter criteria.</p>
                            <button class="btn btn-outline-primary" onclick="resetFilters.click()">
                                <i class="fas fa-undo me-2"></i>Reset Filters
                            </button>
                        </div>
                    </td>
                `;
                table.querySelector('tbody').appendChild(newEmptyRow);
            }
        } else if (emptyRow && visibleRows.length > 0) {
            emptyRow.closest('tr').remove();
        }
    }

    // Event listeners
    searchInput.addEventListener('input', filterTable);
    schoolFilter.addEventListener('change', filterTable);

    resetFilters.addEventListener('click', function() {
        searchInput.value = '';
        schoolFilter.value = '';
        filterTable();
    });

    // Export CSV functionality
    exportCsv.addEventListener('click', function() {
        const table = document.getElementById('usersTable');
        const rows = Array.from(table.querySelectorAll('tbody tr')).filter(row => row.style.display !== 'none');

        let csv = 'Name,Email,School,Created Date\n';
        rows.forEach(row => {
            const name = row.querySelector('h6').textContent;
            const email = row.querySelector('td:nth-child(2)').textContent.trim();
            const school = row.querySelector('td:nth-child(3)').textContent.trim();
            const date = row.querySelector('td:nth-child(4) span').textContent;
            csv += `"${name}","${email}","${school}","${date}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'users.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    });

    // Function to generate initials from name
    function getInitials(name) {
        const trimmedName = name.trim();
        const words = trimmedName.split(' ');

        if (words.length >= 2) {
            return (words[0].charAt(0) + words[1].charAt(0)).toUpperCase();
        } else {
            return trimmedName.substring(0, 2).toUpperCase();
        }
    }

    // View user details function
    window.viewUser = function(userId) {
        // This would typically make an AJAX call to get user details
        // For now, we'll show a placeholder
        const userRow = document.querySelector(`button[onclick="viewUser(${userId})"]`).closest('tr');
        const userName = userRow.querySelector('h6').textContent;
        const userEmail = userRow.querySelector('td:nth-child(2) span').textContent;
        const userSchool = userRow.querySelector('td:nth-child(3) .badge').textContent;
        const createdAt = userRow.querySelector('td:nth-child(4) span').textContent;

        document.getElementById('userDetailsContent').innerHTML = `
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="avatar-lg mx-auto mb-3">
                        <div class="avatar-title bg-primary text-white rounded-circle" style="width: 80px; height: 80px; font-size: 32px;">
                            ${getInitials(userName)}
                        </div>
                    </div>
                    <h5 class="mb-1">${userName}</h5>
                    <p class="text-muted mb-0">User ID: #${userId}</p>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <p class="mb-0">${userEmail}</p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label fw-semibold">School</label>
                            <p class="mb-0"><span class="badge bg-light text-dark">${userSchool}</span></p>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label fw-semibold">Member Since</label>
                            <p class="mb-0">${createdAt}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('editUserBtn').href = `/admin/users/${userId}/edit`;

        const modal = new bootstrap.Modal(document.getElementById('userDetailsModal'));
        modal.show();
    };

    // Add smooth animations
    const style = document.createElement('style');
    style.textContent = `
        .fade-in {
            animation: fadeInUp 0.3s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
            });
        </script>
    @endpush

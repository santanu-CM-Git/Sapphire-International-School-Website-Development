@extends('admin.layout.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .stats-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .bg-gradient-danger {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    .recent-item {
        padding: 15px;
        border-bottom: 1px solid #f1f3f4;
        transition: background-color 0.3s ease;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    .recent-item:hover {
        background-color: #f8f9fa;
    }

    .page-title-box {
        margin-bottom: 30px;
    }

    .card-title {
        font-weight: 600;
        color: #495057;
    }

    .badge-status {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Error Message -->
    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Sapphire School</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
                <h4 class="page-title">Dashboard</h4>
                <p class="text-muted mb-0">Welcome back, {{ $user->name }}!</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <!-- Pages Stats -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-primary text-white me-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Total Pages</h6>
                            <h3 class="mb-0">{{ $totalPages }}</h3>
                            <small class="text-success"><i class="fas fa-check-circle"></i> {{ $activePages }} Active</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Stats -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-success text-white me-3">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Total Events</h6>
                            <h3 class="mb-0">{{ $totalEvents }}</h3>
                            <small class="text-info"><i class="fas fa-arrow-up"></i> {{ $upcomingEvents }} Upcoming</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blogs Stats -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-warning text-white me-3">
                            <i class="fas fa-blog"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Total Blogs</h6>
                            <h3 class="mb-0">{{ $totalBlogs }}</h3>
                            <small class="text-success"><i class="fas fa-check"></i> {{ $activeBlogs }} Published</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stories Stats -->
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-info text-white me-3">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Total Stories</h6>
                            <h3 class="mb-0">{{ $totalStories }}</h3>
                            <small class="text-warning"><i class="fas fa-star"></i> {{ $featuredStories }} Featured</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats Row -->
    <div class="row mt-3">
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-danger text-white me-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Total Users</h6>
                            <h3 class="mb-0">{{ $totalUsers }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-primary text-white me-3">
                            <i class="fas fa-bars"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Menus</h6>
                            <h3 class="mb-0">{{ $totalMenus }}</h3>
                            <small class="text-muted">{{ $totalSubMenus }} Sub-menus</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-success text-white me-3">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Active Content</h6>
                            <h3 class="mb-0">{{ $activePages + $activeEvents + $activeBlogs }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-gradient-warning text-white me-3">
                            <i class="fas fa-eye-slash"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-1">Inactive Content</h6>
                            <h3 class="mb-0">{{ $inactivePages + ($totalEvents - $activeEvents) + ($totalBlogs - $activeBlogs) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row mt-4">
        <!-- Recent Events -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-calendar-alt text-primary me-2"></i>Recent Events</h5>
                        <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                </div>
                <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                    @forelse($recentEvents as $event)
                        <div class="recent-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($event->title, 40) }}</h6>
                                    <small class="text-muted">
                                        <i class="far fa-calendar"></i> {{ $event->event_date->format('M d, Y') }}
                                    </small>
                                </div>
                                <span class="badge badge-status {{ $event->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $event->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">No events yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Blogs -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-blog text-warning me-2"></i>Recent Blogs</h5>
                        <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-warning">View All</a>
                    </div>
                </div>
                <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                    @forelse($recentBlogs as $blog)
                        <div class="recent-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($blog->title, 40) }}</h6>
                                    <small class="text-muted">
                                        <i class="far fa-clock"></i> {{ $blog->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <span class="badge badge-status {{ $blog->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $blog->is_active ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">No blogs yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Pages -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-file-alt text-info me-2"></i>Recent Pages</h5>
                        <a href="{{ route('admin.page.index') }}" class="btn btn-sm btn-info">View All</a>
                    </div>
                </div>
                <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                    @forelse($recentPages as $page)
                        <div class="recent-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($page->title, 40) }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-code"></i> {{ isset($page->template) ? $page->template->name : 'N/A' }}
                                    </small>
                                </div>
                                <span class="badge badge-status {{ $page->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $page->status }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">No pages yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="card-title mb-0 text-white"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('admin.page.create') }}" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-plus-circle me-2"></i>Create Page
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('admin.events.create') }}" class="btn btn-outline-success btn-lg w-100">
                                <i class="fas fa-calendar-plus me-2"></i>Add Event
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('admin.events.create') }}" class="btn btn-outline-warning btn-lg w-100">
                                <i class="fas fa-blog me-2"></i>Write Blog
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('settings.index') }}" class="btn btn-outline-info btn-lg w-100">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

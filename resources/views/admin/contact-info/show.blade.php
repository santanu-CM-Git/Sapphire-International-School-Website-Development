@extends('admin.layout.app')

@section('title', 'View Contact Information')

@push('styles')
<style>
    .info-card {
        border: none;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-radius: 0.5rem;
    }
    .location-card {
        transition: all 0.3s ease;
        border: 1px solid #e3e6f0;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
    }
    .location-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-color: #5a5c69;
    }
    .map-container {
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .info-badge {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .contact-detail {
        padding: 0.75rem 0;
        border-bottom: 1px solid #f8f9fc;
    }
    .contact-detail:last-child {
        border-bottom: none;
    }
    .detail-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }
    .detail-icon.phone {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: white;
    }
    .detail-icon.email {
        background: linear-gradient(45deg, #dc3545, #fd7e14);
        color: white;
    }
    .detail-icon.address {
        background: linear-gradient(45deg, #6f42c1, #e83e8c);
        color: white;
    }
    .detail-icon.map {
        background: linear-gradient(45deg, #17a2b8, #6c757d);
        color: white;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card info-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">
                            <i class="fas fa-address-book text-primary"></i>
                            Contact Information Details
                        </h3>
                        <small class="text-muted">View and manage contact information</small>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('admin.contact-info.edit', $contactInfo) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.contact-info.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Basic Information -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-3">
                                <div class="detail-icon address">
                                    <i class="fas fa-address-book"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1">{{ $contactInfo->title }}</h4>
                                    <small class="text-muted">Contact Information Entry</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="info-badge">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ count($locations) }} Location{{ count($locations) != 1 ? 's' : '' }}
                            </div>
                        </div>
                    </div>

                    <!-- Map Section -->
                    @if($contactInfo->map_iframe)
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="detail-icon map">
                                    <i class="fas fa-map"></i>
                                </div>
                                <h5 class="mb-0">Map View</h5>
                            </div>
                            <div class="map-container">
                                {!! $contactInfo->map_iframe !!}
                            </div>
                        </div>
                    @endif

                    <!-- Locations Section -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="detail-icon address">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h5 class="mb-0">Location Details</h5>
                        </div>

                        @if(count($locations) > 0)
                            <div class="row">
                                @foreach($locations as $index => $location)
                                    <div class="col-lg-6 mb-4">
                                        <div class="card location-card">
                                            <div class="card-header bg-gradient-primary text-white">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    {{ $location['name'] ?? 'Location ' . ($index + 1) }}
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <!-- Address -->
                                                <div class="contact-detail">
                                                    <div class="d-flex align-items-start">
                                                        <div class="detail-icon address">
                                                            <i class="fas fa-map-marker-alt"></i>
                                                        </div>
                                                        <div>
                                                            <strong>Address</strong>
                                                            <p class="text-muted mb-0">{{ $location['address'] ?? 'N/A' }}</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Phone -->
                                                <div class="contact-detail">
                                                    <div class="d-flex align-items-center">
                                                        <div class="detail-icon phone">
                                                            <i class="fas fa-phone"></i>
                                                        </div>
                                                        <div>
                                                            <strong>Phone</strong>
                                                            @if(!empty($location['phone']))
                                                                <p class="mb-0">
                                                                    <a href="tel:{{ $location['phone'] }}" class="text-primary">
                                                                        {{ $location['phone'] }}
                                                                    </a>
                                                                </p>
                                                            @else
                                                                <p class="text-muted mb-0">N/A</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Email -->
                                                <div class="contact-detail">
                                                    <div class="d-flex align-items-center">
                                                        <div class="detail-icon email">
                                                            <i class="fas fa-envelope"></i>
                                                        </div>
                                                        <div>
                                                            <strong>Email</strong>
                                                            @if(!empty($location['email']))
                                                                <p class="mb-0">
                                                                    <a href="mailto:{{ $location['email'] }}" class="text-primary">
                                                                        {{ $location['email'] }}
                                                                    </a>
                                                                </p>
                                                            @else
                                                                <p class="text-muted mb-0">N/A</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Map Preview -->
                                                @if(!empty($location['map_iframe']))
                                                    <div class="contact-detail">
                                                        <div class="d-flex align-items-start">
                                                            <div class="detail-icon map">
                                                                <i class="fas fa-map"></i>
                                                            </div>
                                                            <div class="w-100">
                                                                <strong>Map</strong>
                                                                <div class="mt-2 map-container" style="max-height: 200px;">
                                                                    {!! $location['map_iframe'] !!}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Locations Found</h5>
                                <p class="text-muted">This contact information doesn't have any locations yet.</p>
                                <a href="{{ route('admin.contact-info.edit', $contactInfo) }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Locations
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Metadata -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-calendar-plus"></i>
                                Created: {{ $contactInfo->created_at->format('M d, Y \a\t h:i A') }}
                            </small>
                        </div>
                        <div class="col-md-6 text-right">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i>
                                Last Updated: {{ $contactInfo->updated_at->format('M d, Y \a\t h:i A') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

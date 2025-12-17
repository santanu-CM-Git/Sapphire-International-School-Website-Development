@extends('admin.layout.app')

@section('title', 'Edit Contact Information')

@push('styles')
<style>
    .location-item {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        background-color: #f8f9fa;
        transition: all 0.3s ease;
        position: relative;
    }
    .location-item:hover {
        border-color: #007bff;
        box-shadow: 0 2px 4px rgba(0,123,255,0.1);
    }
    .location-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #dee2e6;
    }
    .location-header h6 {
        color: #495057;
        font-weight: 600;
    }
    .remove-location {
        margin-left: auto;
    }
    .location-number {
        background-color: #007bff;
        color: white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        margin-right: 8px;
    }
    .form-group label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Edit Contact Information</h3>
                    <a href="{{ route('admin.contact-info.index') }}" class="btn btn-secondary" style="max-width:200px;">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php $currentUser = auth()->user(); $isSuper = optional($currentUser)->school_id === null; @endphp
                    <form action="{{ $isSuper ? route('admin.contact-info.update', $contactInfo) : '#' }}" method="POST" id="contactForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                           id="title" name="title" value="{{ old('title', $contactInfo->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Header Settings Section -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-header"></i>
                                    Header Settings
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="header_logo">Header Logo</label>
                                            <input type="file" class="form-control @error('header_logo') is-invalid @enderror"
                                                   id="header_logo" name="header_logo" accept="image/*">
                                            @error('header_logo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Upload the main header logo (recommended: 200x60px)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sub_logo">Sub Logo Image</label>
                                            <input type="file" class="form-control @error('sub_logo') is-invalid @enderror"
                                                   id="sub_logo" name="sub_logo" accept="image/*">
                                            @error('sub_logo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Upload a secondary logo or sub-brand image</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="header_contact_number">Header Contact Number</label>
                                            <input type="text" class="form-control @error('header_contact_number') is-invalid @enderror"
                                                   id="header_contact_number" name="header_contact_number"
                                                   value="{{ old('header_contact_number') }}" placeholder="+91 12345 67890">
                                            @error('header_contact_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="header_video_url">Header Video URL</label>
                                            <input type="url" class="form-control @error('header_video_url') is-invalid @enderror"
                                                   id="header_video_url" name="header_video_url"
                                                   value="{{ old('header_video_url') }}" placeholder="https://www.youtube.com/watch?v=...">
                                            @error('header_video_url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media Links Section -->
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-share-alt"></i>
                                    Social Media Links
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="facebook_url">
                                                <i class="fab fa-facebook text-primary"></i>
                                                Facebook URL
                                            </label>
                                            <input type="url" class="form-control @error('facebook_url') is-invalid @enderror"
                                                   id="facebook_url" name="facebook_url"
                                                   value="{{ old('facebook_url') }}" placeholder="https://www.facebook.com/yourpage">
                                            @error('facebook_url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="linkedin_url">
                                                <i class="fab fa-linkedin text-info"></i>
                                                LinkedIn URL
                                            </label>
                                            <input type="url" class="form-control @error('linkedin_url') is-invalid @enderror"
                                                   id="linkedin_url" name="linkedin_url"
                                                   value="{{ old('linkedin_url') }}" placeholder="https://www.linkedin.com/company/yourcompany">
                                            @error('linkedin_url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="twitter_url">
                                                <i class="fab fa-twitter text-primary"></i>
                                                X (Twitter) URL
                                            </label>
                                            <input type="url" class="form-control @error('twitter_url') is-invalid @enderror"
                                                   id="twitter_url" name="twitter_url"
                                                   value="{{ old('twitter_url') }}" placeholder="https://twitter.com/yourhandle">
                                            @error('twitter_url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="instagram_url">
                                                <i class="fab fa-instagram text-danger"></i>
                                                Instagram URL
                                            </label>
                                            <input type="url" class="form-control @error('instagram_url') is-invalid @enderror"
                                                   id="instagram_url" name="instagram_url"
                                                   value="{{ old('instagram_url') }}" placeholder="https://www.instagram.com/yourhandle">
                                            @error('instagram_url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Locations</h5>
                            <button type="button" class="btn btn-success" id="addLocation" style="max-width: 150px;">
                                <i class="fas fa-plus"></i> Add Location
                            </button>
                        </div>

                        <div id="locationsContainer">
                            <!-- Locations will be populated by JavaScript -->
                        </div>

                        <div class="form-group mt-4">
                            @if($isSuper)
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Contact Info
                                </button>
                            @else
                                <button type="button" class="btn btn-primary" disabled title="Only super admin can update">
                                    <i class="fas fa-ban"></i> Update Contact Info
                                </button>
                            @endif
                            <a href="{{ route('admin.contact-info.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Location Template -->
<template id="locationTemplate">
    <div class="location-item" data-location-index="">
        <div class="location-header">
            <h6 class="mb-0"><span class="location-number"></span>Location Details</h6>
            <button type="button" class="btn btn-danger btn-sm remove-location">
                <i class="fas fa-times"></i> Remove
            </button>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Location Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="locations[][name]" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Phone <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="locations[][phone]" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="locations[][email]" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Address <span class="text-danger">*</span></label>
                    <textarea class="form-control no-editor" name="locations[][address]" rows="3" required></textarea>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Map Iframe Code</label>
            <textarea class="form-control map-iframe-input no-editor" name="locations[][map_iframe]" rows="4"
                      placeholder="Paste your Google Maps iframe embed code here..."></textarea>
            <small class="form-text text-muted">
                To get iframe code: Go to Google Maps → Search location → Share → Embed a map → Copy HTML
            </small>
            <div class="map-preview mt-2" style="display: none;">
                <label class="form-label">Map Preview:</label>
                <div class="map-preview-container border rounded p-2" style="max-height: 200px; overflow: hidden;">
                    <!-- Map preview will be inserted here -->
                </div>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let locationIndex = 0;
    const locationsContainer = document.getElementById('locationsContainer');
    const addLocationBtn = document.getElementById('addLocation');
    const locationTemplate = document.getElementById('locationTemplate');

    // Get existing locations
    const existingLocations = @json(old('locations', $locations));

    // Add existing locations or add empty one if none exist
    if (existingLocations && existingLocations.length > 0) {
        existingLocations.forEach(function(location) {
            addLocation(location);
        });
    } else {
        addLocation();
    }

    addLocationBtn.addEventListener('click', function() {
        addLocation();
    });

    function addLocation(locationData = null) {
        const template = locationTemplate.content.cloneNode(true);
        const locationItem = template.querySelector('.location-item');

        locationIndex++;
        locationItem.setAttribute('data-location-index', locationIndex);

        // Update location number
        const locationNumber = template.querySelector('.location-number');
        locationNumber.textContent = locationIndex;

        // Update input names with proper indexing
        const inputs = template.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            input.setAttribute('name', name.replace('[]', '[' + (locationIndex - 1) + ']'));
        });

        // Populate with existing data if provided
        if (locationData) {
            template.querySelector('input[name$="[name]"]').value = locationData.name || '';
            template.querySelector('input[name$="[phone]"]').value = locationData.phone || '';
            template.querySelector('input[name$="[email]"]').value = locationData.email || '';
            template.querySelector('textarea[name$="[address]"]').value = locationData.address || '';
            const mapIframeTextarea = template.querySelector('textarea[name$="[map_iframe]"]');
            mapIframeTextarea.value = locationData.map_iframe || '';

            // Show map preview if iframe code exists
            if (locationData.map_iframe) {
                showMapPreview(mapIframeTextarea);
            }
        }

        // Add remove functionality
        const removeBtn = template.querySelector('.remove-location');
        removeBtn.addEventListener('click', function() {
            removeLocation(locationItem);
        });

        locationsContainer.appendChild(template);
        updateLocationNumbers();

        // Add map preview functionality
        const mapIframeTextarea = template.querySelector('.map-iframe-input');
        if (mapIframeTextarea) {
            mapIframeTextarea.addEventListener('input', function() {
                showMapPreview(this);
            });
        }
    }

    function removeLocation(locationItem) {
        if (locationsContainer.children.length > 1) {
            locationItem.remove();
            updateLocationNumbers();
        } else {
            alert('At least one location is required.');
        }
    }

    function updateLocationNumbers() {
        const locationItems = locationsContainer.querySelectorAll('.location-item');
        locationItems.forEach((item, index) => {
            const numberSpan = item.querySelector('.location-number');
            numberSpan.textContent = index + 1;

            // Update input names
            const inputs = item.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                const newName = name.replace(/\[\d+\]/, '[' + index + ']');
                input.setAttribute('name', newName);
            });
        });
    }

    function showMapPreview(textarea) {
        const iframeCode = textarea.value.trim();
        const locationItem = textarea.closest('.location-item');
        const previewContainer = locationItem.querySelector('.map-preview-container');
        const previewDiv = locationItem.querySelector('.map-preview');

        if (iframeCode && iframeCode.includes('<iframe')) {
            // Extract iframe src and other attributes
            const iframeMatch = iframeCode.match(/<iframe[^>]*src="([^"]*)"[^>]*>/i);
            if (iframeMatch) {
                const src = iframeMatch[1];
                const iframe = document.createElement('iframe');
                iframe.src = src;
                iframe.width = '100%';
                iframe.height = '150';
                iframe.style.border = '0';
                iframe.style.borderRadius = '4px';

                previewContainer.innerHTML = '';
                previewContainer.appendChild(iframe);
                previewDiv.style.display = 'block';
            } else {
                previewDiv.style.display = 'none';
            }
        } else {
            previewDiv.style.display = 'none';
        }
    }

    // Add form validation
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        const locationItems = document.querySelectorAll('.location-item');
        let isValid = true;

        locationItems.forEach((item, index) => {
            const name = item.querySelector('input[name$="[name]"]').value.trim();
            const phone = item.querySelector('input[name$="[phone]"]').value.trim();
            const email = item.querySelector('input[name$="[email]"]').value.trim();
            const address = item.querySelector('textarea[name$="[address]"]').value.trim();

            if (!name || !phone || !email || !address) {
                isValid = false;
                item.style.borderColor = '#dc3545';
                item.style.backgroundColor = '#f8d7da';
            } else {
                item.style.borderColor = '#dee2e6';
                item.style.backgroundColor = '#f8f9fa';
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields for all locations.');
        }
    });
});
</script>
@endpush

@extends('admin.layout.app')

@section('title', 'Create Contact Information')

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
                    <h3 class="mb-0">Create Contact Information</h3>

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
                    <form action="{{ $isSuper ? route('admin.contact-info.store') : '#' }}" method="POST" id="contactForm">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                           id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                            <!-- Default location will be added by JavaScript -->
                        </div>

                        <div class="form-group mt-4">
                            @if($isSuper)
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Create Contact Info
                                </button>
                            @else
                                <button type="button" class="btn btn-primary" disabled title="Only super admin can create">
                                    <i class="fas fa-ban"></i> Create Contact Info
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

    // Add first location by default
    addLocation();

    addLocationBtn.addEventListener('click', addLocation);

    function addLocation() {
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

    // Handle old input values if validation fails
    @if(old('locations'))
        const oldLocations = @json(old('locations'));

        // Clear the default location
        locationsContainer.innerHTML = '';
        locationIndex = 0;

        // Add locations with old values
        oldLocations.forEach(function(location, index) {
            addLocation();
            const locationItem = locationsContainer.children[index];

            locationItem.querySelector('input[name$="[name]"]').value = location.name || '';
            locationItem.querySelector('input[name$="[phone]"]').value = location.phone || '';
            locationItem.querySelector('input[name$="[email]"]').value = location.email || '';
            locationItem.querySelector('textarea[name$="[address]"]').value = location.address || '';
            locationItem.querySelector('textarea[name$="[map_iframe]"]').value = location.map_iframe || '';
        });
    @endif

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

@extends('admin.layout.app')

@section('title', 'Website Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Website Settings</h3>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @php $currentUser = auth()->user(); $isSuper = optional($currentUser)->school_id === null; @endphp
                <form action="{{ $isSuper ? route('settings.update') : '#' }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <!-- Header Settings -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Noida Header Settings</h4>
                                <hr>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="header_logo" class="form-label">Header Logo</label>
                                @if(isset($settings['header_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $settings['header_logo']) }}" alt="Header Logo" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                    <input type="hidden" name="header_logo_existing" value="{{ $settings['header_logo'] }}">
                                @endif
                                <input type="file" class="form-control" id="header_logo" name="header_logo" accept="image/*">
                                <small class="form-text text-muted">Upload the main header logo (recommended: 200x60px)</small>
                            </div>
                            <div class="col-md-6">
                                <label for="sub_logo" class="form-label">Sub Logo Image</label>
                                @if(isset($settings['sub_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $settings['sub_logo']) }}" alt="Sub Logo" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                    <input type="hidden" name="sub_logo_existing" value="{{ $settings['sub_logo'] }}">
                                @endif
                                <input type="file" class="form-control" id="sub_logo" name="sub_logo" accept="image/*">
                                <small class="form-text text-muted">Upload a secondary logo or sub-brand image</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="header_contact_number" class="form-label">Header Contact Number</label>
                                <input type="text" class="form-control" id="header_contact_number" name="header_contact_number"
                                       value="{{ old('header_contact_number', $settings['header_contact_number'] ?? '') }}" placeholder="+91 12345 67890">
                            </div>
                            <div class="col-md-6">
                                <label for="header_video_url" class="form-label">Header Video URL</label>
                                <input type="url" class="form-control" id="header_video_url" name="header_video_url"
                                       value="{{ old('header_video_url', $settings['header_video_url'] ?? '') }}" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>


                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Crossings Republik Header Settings</h4>
                                <hr>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="header_logo" class="form-label">Header Logo</label>
                                @if(isset($settings['cross_header_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $settings['cross_header_logo']) }}" alt="Header Logo" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                    <input type="hidden" name="cross_header_logo_existing" value="{{ $settings['cross_header_logo'] }}">
                                @endif
                                <input type="file" class="form-control" id="cross_header_logo" name="cross_header_logo" accept="image/*">
                                <small class="form-text text-muted">Upload the main header logo (recommended: 200x60px)</small>
                            </div>
                            <div class="col-md-6">
                                <label for="sub_logo" class="form-label">Sub Logo Image</label>
                                @if(isset($settings['cross_sub_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $settings['cross_sub_logo']) }}" alt="Sub Logo" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                    <input type="hidden" name="cross_sub_logo_existing" value="{{ $settings['cross_sub_logo'] }}">
                                @endif
                                <input type="file" class="form-control" id="cross_sub_logo" name="cross_sub_logo" accept="image/*">
                                <small class="form-text text-muted">Upload a secondary logo or sub-brand image</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="cross_header_contact_number" class="form-label">Header Contact Number</label>
                                <input type="text" class="form-control" id="cross_header_contact_number" name="cross_header_contact_number"
                                       value="{{ old('cross_header_contact_number', $settings['cross_header_contact_number'] ?? '') }}" placeholder="+91 12345 67890">
                            </div>
                            <div class="col-md-6">
                                <label for="cross_header_video_url" class="form-label">Header Video URL</label>
                                <input type="url" class="form-control" id="cross_header_video_url" name="cross_header_video_url"
                                       value="{{ old('cross_header_video_url', $settings['cross_header_video_url'] ?? '') }}" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>


                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Anand Vihar Delhi Header Settings</h4>
                                <hr>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="header_logo" class="form-label">Header Logo</label>
                                @if(isset($settings['anand_header_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $settings['anand_header_logo']) }}" alt="Header Logo" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                    <input type="hidden" name="anand_header_logo_existing" value="{{ $settings['anand_header_logo'] }}">
                                @endif
                                <input type="file" class="form-control" id="anand_header_logo" name="anand_header_logo" accept="image/*">
                                <small class="form-text text-muted">Upload the main header logo (recommended: 200x60px)</small>
                            </div>
                            <div class="col-md-6">
                                <label for="sub_logo" class="form-label">Sub Logo Image</label>
                                @if(isset($settings['anand_sub_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $settings['anand_sub_logo']) }}" alt="Sub Logo" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                    <input type="hidden" name="anand_sub_logo_existing" value="{{ $settings['anand_sub_logo'] }}">
                                @endif
                                <input type="file" class="form-control" id="anand_sub_logo" name="anand_sub_logo" accept="image/*">
                                <small class="form-text text-muted">Upload a secondary logo or sub-brand image</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="anand_header_contact_number" class="form-label">Header Contact Number</label>
                                <input type="text" class="form-control" id="anand_header_contact_number" name="anand_header_contact_number"
                                       value="{{ old('anand_header_contact_number', $settings['anand_header_contact_number'] ?? '') }}" placeholder="+91 12345 67890">
                            </div>
                            <div class="col-md-6">
                                <label for="anand_header_video_url" class="form-label">Header Video URL</label>
                                <input type="url" class="form-control" id="anand_header_video_url" name="anand_header_video_url"
                                       value="{{ old('anand_header_video_url', $settings['anand_header_video_url'] ?? '') }}" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>


                        <!-- Footer Settings -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Footer Settings</h4>
                                <hr>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="footer_logo" class="form-label">Footer Logo</label>
                                @if(isset($settings['footer_logo']))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $settings['footer_logo']) }}" alt="Footer Logo" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                    <input type="hidden" name="footer_logo_existing" value="{{ $settings['footer_logo'] }}">
                                @endif
                                <input type="file" class="form-control" id="footer_logo" name="footer_logo" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label for="footer_about_text" class="form-label">Footer About Text</label>
                                <input type="text" class="form-control" id="footer_about_text" name="footer_about_text" rows="4">{{ old('footer_about_text', $settings['footer_about_text'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <!-- Social Media Settings -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Social Media Links</h4>
                                <hr>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="facebook_url" class="form-label">
                                    <i class="fab fa-facebook text-primary"></i>
                                    Facebook URL
                                </label>
                                <input type="url" class="form-control" id="facebook_url" name="facebook_url"
                                       value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" placeholder="https://www.facebook.com/yourpage">
                            </div>
                            <div class="col-md-6">
                                <label for="linkedin_url" class="form-label">
                                    <i class="fab fa-linkedin text-info"></i>
                                    LinkedIn URL
                                </label>
                                <input type="url" class="form-control" id="linkedin_url" name="linkedin_url"
                                       value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}" placeholder="https://www.linkedin.com/company/yourcompany">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="twitter_url" class="form-label">
                                    <i class="fab fa-twitter text-primary"></i>
                                    X (Twitter) URL
                                </label>
                                <input type="url" class="form-control" id="twitter_url" name="twitter_url"
                                       value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}" placeholder="https://twitter.com/yourhandle">
                            </div>
                            <div class="col-md-6">
                                <label for="instagram_url" class="form-label">
                                    <i class="fab fa-instagram text-danger"></i>
                                    Instagram URL
                                </label>
                                <input type="url" class="form-control" id="instagram_url" name="instagram_url"
                                       value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" placeholder="https://www.instagram.com/yourhandle">
                            </div>
                        </div>

                        <!-- Quick Links One -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Quick Links Section One</h4>
                                <hr>
                            </div>
                        </div>

                        <div id="quick-link-one-container" class="mb-4">
                            @if(isset($settings['quick_link_one']) && count($settings['quick_link_one']) > 0)
                                @foreach($settings['quick_link_one'] as $index => $link)
                                    <div class="quick-link-item border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Menu Name</label>
                                                <input type="text" class="form-control" name="quick_link_one[{{ $index }}][name]"
                                                       value="{{ $link['name'] ?? '' }}" placeholder="Menu Name">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">URL <span class="text-danger">*</span></label>
                                                <input type="url" class="form-control url-input" name="quick_link_one[{{ $index }}][url]"
                                                       value="{{ $link['url'] ?? '' }}" placeholder="https://example.com" required>
                                                <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-menu-item" data-menu="quick_link_one" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Empty row -->
                                <div class="quick-link-item border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label class="form-label">Menu Name</label>
                                            <input type="text" class="form-control" name="quick_link_one[0][name]" placeholder="Menu Name">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">URL <span class="text-danger">*</span></label>
                                            <input type="url" class="form-control url-input" name="quick_link_one[0][url]" placeholder="https://example.com" required>
                                            <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="btn btn-success btn-sm mb-4" id="add-quick-link-one">Add Quick Link One</button>

                        <!-- Quick Links Two -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Quick Links Section Two</h4>
                                <hr>
                            </div>
                        </div>

                        <div id="quick-link-two-container" class="mb-4">
                            @if(isset($settings['quick_link_two']) && count($settings['quick_link_two']) > 0)
                                @foreach($settings['quick_link_two'] as $index => $link)
                                    <div class="quick-link-item border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Menu Name</label>
                                                <input type="text" class="form-control" name="quick_link_two[{{ $index }}][name]"
                                                       value="{{ $link['name'] ?? '' }}" placeholder="Menu Name">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">URL <span class="text-danger">*</span></label>
                                                <input type="url" class="form-control url-input" name="quick_link_two[{{ $index }}][url]"
                                                       value="{{ $link['url'] ?? '' }}" placeholder="https://example.com" required>
                                                <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-menu-item" data-menu="quick_link_two" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="quick-link-item border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label class="form-label">Menu Name</label>
                                            <input type="text" class="form-control" name="quick_link_two[0][name]" placeholder="Menu Name">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">URL <span class="text-danger">*</span></label>
                                            <input type="url" class="form-control url-input" name="quick_link_two[0][url]" placeholder="https://example.com" required>
                                            <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="btn btn-success btn-sm mb-4" id="add-quick-link-two">Add Quick Link Two</button>

                        <!-- Crossings Republik - Quick Links One -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Crossings Republik - Quick Links Section One</h4>
                                <hr>
                            </div>
                        </div>

                        <div id="quick-link-one-crossings-container" class="mb-4">
                            @if(isset($settings['quick_link_one_crossings']) && count($settings['quick_link_one_crossings']) > 0)
                                @foreach($settings['quick_link_one_crossings'] as $index => $link)
                                    <div class="quick-link-item border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Menu Name</label>
                                                <input type="text" class="form-control" name="quick_link_one_crossings[{{ $index }}][name]"
                                                       value="{{ $link['name'] ?? '' }}" placeholder="Menu Name">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">URL <span class="text-danger">*</span></label>
                                                <input type="url" class="form-control url-input" name="quick_link_one_crossings[{{ $index }}][url]"
                                                       value="{{ $link['url'] ?? '' }}" placeholder="https://example.com" required>
                                                <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-menu-item" data-menu="quick_link_one_crossings" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Empty row -->
                                <div class="quick-link-item border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label class="form-label">Menu Name</label>
                                            <input type="text" class="form-control" name="quick_link_one_crossings[0][name]" placeholder="Menu Name">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">URL <span class="text-danger">*</span></label>
                                            <input type="url" class="form-control url-input" name="quick_link_one_crossings[0][url]" placeholder="https://example.com" required>
                                            <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="btn btn-success btn-sm mb-4" id="add-quick-link-one-crossings">Add Quick Link One (Crossings)</button>

                        <!-- Crossings Republik - Quick Links Two -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Crossings Republik - Quick Links Section Two</h4>
                                <hr>
                            </div>
                        </div>

                        <div id="quick-link-two-crossings-container" class="mb-4">
                            @if(isset($settings['quick_link_two_crossings']) && count($settings['quick_link_two_crossings']) > 0)
                                @foreach($settings['quick_link_two_crossings'] as $index => $link)
                                    <div class="quick-link-item border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Menu Name</label>
                                                <input type="text" class="form-control" name="quick_link_two_crossings[{{ $index }}][name]"
                                                       value="{{ $link['name'] ?? '' }}" placeholder="Menu Name">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">URL <span class="text-danger">*</span></label>
                                                <input type="url" class="form-control url-input" name="quick_link_two_crossings[{{ $index }}][url]"
                                                       value="{{ $link['url'] ?? '' }}" placeholder="https://example.com" required>
                                                <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-menu-item" data-menu="quick_link_two_crossings" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="quick-link-item border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label class="form-label">Menu Name</label>
                                            <input type="text" class="form-control" name="quick_link_two_crossings[0][name]" placeholder="Menu Name">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">URL <span class="text-danger">*</span></label>
                                            <input type="url" class="form-control url-input" name="quick_link_two_crossings[0][url]" placeholder="https://example.com" required>
                                            <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="btn btn-success btn-sm mb-4" id="add-quick-link-two-crossings">Add Quick Link Two (Crossings)</button>

                        <!-- Anand Vihar Delhi - Quick Links One -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Anand Vihar Delhi - Quick Links Section One</h4>
                                <hr>
                            </div>
                        </div>

                        <div id="quick-link-one-anand-container" class="mb-4">
                            @if(isset($settings['quick_link_one_anand']) && count($settings['quick_link_one_anand']) > 0)
                                @foreach($settings['quick_link_one_anand'] as $index => $link)
                                    <div class="quick-link-item border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Menu Name</label>
                                                <input type="text" class="form-control" name="quick_link_one_anand[{{ $index }}][name]"
                                                       value="{{ $link['name'] ?? '' }}" placeholder="Menu Name">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">URL <span class="text-danger">*</span></label>
                                                <input type="url" class="form-control url-input" name="quick_link_one_anand[{{ $index }}][url]"
                                                       value="{{ $link['url'] ?? '' }}" placeholder="https://example.com" required>
                                                <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-menu-item" data-menu="quick_link_one_anand" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Empty row -->
                                <div class="quick-link-item border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label class="form-label">Menu Name</label>
                                            <input type="text" class="form-control" name="quick_link_one_anand[0][name]" placeholder="Menu Name">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">URL <span class="text-danger">*</span></label>
                                            <input type="url" class="form-control url-input" name="quick_link_one_anand[0][url]" placeholder="https://example.com" required>
                                            <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="btn btn-success btn-sm mb-4" id="add-quick-link-one-anand">Add Quick Link One (Anand Vihar)</button>

                        <!-- Anand Vihar Delhi - Quick Links Two -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Anand Vihar Delhi - Quick Links Section Two</h4>
                                <hr>
                            </div>
                        </div>

                        <div id="quick-link-two-anand-container" class="mb-4">
                            @if(isset($settings['quick_link_two_anand']) && count($settings['quick_link_two_anand']) > 0)
                                @foreach($settings['quick_link_two_anand'] as $index => $link)
                                    <div class="quick-link-item border p-3 mb-3 rounded">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Menu Name</label>
                                                <input type="text" class="form-control" name="quick_link_two_anand[{{ $index }}][name]"
                                                       value="{{ $link['name'] ?? '' }}" placeholder="Menu Name">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label">URL <span class="text-danger">*</span></label>
                                                <input type="url" class="form-control url-input" name="quick_link_two_anand[{{ $index }}][url]"
                                                       value="{{ $link['url'] ?? '' }}" placeholder="https://example.com" required>
                                                <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-menu-item" data-menu="quick_link_two_anand" data-index="{{ $index }}">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="quick-link-item border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label class="form-label">Menu Name</label>
                                            <input type="text" class="form-control" name="quick_link_two_anand[0][name]" placeholder="Menu Name">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">URL <span class="text-danger">*</span></label>
                                            <input type="url" class="form-control url-input" name="quick_link_two_anand[0][url]" placeholder="https://example.com" required>
                                            <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="btn btn-success btn-sm mb-4" id="add-quick-link-two-anand">Add Quick Link Two (Anand Vihar)</button>

                        <!-- Bottom Footer Menu -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Bottom Footer Menu</h4>
                                <hr>
                            </div>
                        </div>

                        <!-- Static Footer Menu Items -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-file-contract"></i>
                                            Terms & Conditions
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label class="form-label">Terms & Conditions URL</label>
                                            <input type="text" class="form-control" name="terms_conditions_url"
                                                   value="{{ old('terms_conditions_url', $settings['terms_conditions_url'] ?? '') }}"
                                                   placeholder="/terms-conditions or https://example.com/terms">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-shield-alt"></i>
                                            Privacy Policy
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label class="form-label">Privacy Policy URL</label>
                                            <input type="text" class="form-control" name="privacy_policy_url"
                                                   value="{{ old('privacy_policy_url', $settings['privacy_policy_url'] ?? '') }}"
                                                   placeholder="/privacy-policy or https://example.com/privacy">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Copyright Text -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="text-primary mb-3">Copyright</h4>
                                <hr>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="copyright_text" class="form-label">Copyright Text</label>
                                <input type="text" class="form-control" id="copyright_text" name="copyright_text"
                                       value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}"
                                       placeholder="© 2025 Your Company Name. All rights reserved.">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        @if($isSuper)
                            <button type="submit" class="btn btn-primary">Update Settings</button>
                        @else
                            <button type="button" class="btn btn-primary" disabled title="Only super admin can update settings">Update Settings</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let quickLinkOneIndex = {{ count($settings['quick_link_one'] ?? []) > 0 ? count($settings['quick_link_one']) : 1 }};
    let quickLinkTwoIndex = {{ count($settings['quick_link_two'] ?? []) > 0 ? count($settings['quick_link_two']) : 1 }};
    let quickLinkOneCrossingsIndex = {{ count($settings['quick_link_one_crossings'] ?? []) > 0 ? count($settings['quick_link_one_crossings']) : 1 }};
    let quickLinkTwoCrossingsIndex = {{ count($settings['quick_link_two_crossings'] ?? []) > 0 ? count($settings['quick_link_two_crossings']) : 1 }};
    let quickLinkOneAnandIndex = {{ count($settings['quick_link_one_anand'] ?? []) > 0 ? count($settings['quick_link_one_anand']) : 1 }};
    let quickLinkTwoAnandIndex = {{ count($settings['quick_link_two_anand'] ?? []) > 0 ? count($settings['quick_link_two_anand']) : 1 }};

    // Add Quick Link One
    document.getElementById('add-quick-link-one').addEventListener('click', function() {
        const container = document.getElementById('quick-link-one-container');
        const html = `
            <div class="quick-link-item border p-3 mb-3 rounded">
                <div class="row">
                    <div class="col-md-5">
                        <label class="form-label">Menu Name</label>
                        <input type="text" class="form-control" name="quick_link_one[${quickLinkOneIndex}][name]" placeholder="Menu Name">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">URL <span class="text-danger">*</span></label>
                        <input type="url" class="form-control url-input" name="quick_link_one[${quickLinkOneIndex}][url]" placeholder="https://example.com" required>
                        <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        quickLinkOneIndex++;
    });

    // Add Quick Link Two
    document.getElementById('add-quick-link-two').addEventListener('click', function() {
        const container = document.getElementById('quick-link-two-container');
        const html = `
            <div class="quick-link-item border p-3 mb-3 rounded">
                <div class="row">
                    <div class="col-md-5">
                        <label class="form-label">Menu Name</label>
                        <input type="text" class="form-control" name="quick_link_two[${quickLinkTwoIndex}][name]" placeholder="Menu Name">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">URL <span class="text-danger">*</span></label>
                        <input type="url" class="form-control url-input" name="quick_link_two[${quickLinkTwoIndex}][url]" placeholder="https://example.com" required>
                        <small class="form-text text-muted">Only URLs starting with http:// or https:// are allowed</small>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-sm remove-menu-item-new">Remove</button>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        quickLinkTwoIndex++;
    });

        // Add Quick Link One (Crossings)
        document.getElementById('add-quick-link-one-crossings').addEventListener('click', function() {
            const container = document.getElementById('quick-link-one-crossings-container');
            const html = `
                <div class=\"quick-link-item border p-3 mb-3 rounded\">
                    <div class=\"row\">
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">Menu Name</label>
                            <input type=\"text\" class=\"form-control\" name=\"quick_link_one_crossings[${quickLinkOneCrossingsIndex}][name]\" placeholder=\"Menu Name\">
                        </div>
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">URL <span class=\"text-danger\">*</span></label>
                            <input type=\"url\" class=\"form-control url-input\" name=\"quick_link_one_crossings[${quickLinkOneCrossingsIndex}][url]\" placeholder=\"https://example.com\" required>
                            <small class=\"form-text text-muted\">Only URLs starting with http:// or https:// are allowed</small>
                        </div>
                        <div class=\"col-md-2 d-flex align-items-end\">
                            <button type=\"button\" class=\"btn btn-danger btn-sm remove-menu-item-new\">Remove</button>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            quickLinkOneCrossingsIndex++;
        });

        // Add Quick Link Two (Crossings)
        document.getElementById('add-quick-link-two-crossings').addEventListener('click', function() {
            const container = document.getElementById('quick-link-two-crossings-container');
            const html = `
                <div class=\"quick-link-item border p-3 mb-3 rounded\">
                    <div class=\"row\">
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">Menu Name</label>
                            <input type=\"text\" class=\"form-control\" name=\"quick_link_two_crossings[${quickLinkTwoCrossingsIndex}][name]\" placeholder=\"Menu Name\">
                        </div>
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">URL <span class=\"text-danger\">*</span></label>
                            <input type=\"url\" class=\"form-control url-input\" name=\"quick_link_two_crossings[${quickLinkTwoCrossingsIndex}][url]\" placeholder=\"https://example.com\" required>
                            <small class=\"form-text text-muted\">Only URLs starting with http:// or https:// are allowed</small>
                        </div>
                        <div class=\"col-md-2 d-flex align-items-end\">
                            <button type=\"button\" class=\"btn btn-danger btn-sm remove-menu-item-new\">Remove</button>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            quickLinkTwoCrossingsIndex++;
        });

        // Add Quick Link One (Anand Vihar)
        document.getElementById('add-quick-link-one-anand').addEventListener('click', function() {
            const container = document.getElementById('quick-link-one-anand-container');
            const html = `
                <div class=\"quick-link-item border p-3 mb-3 rounded\">
                    <div class=\"row\">
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">Menu Name</label>
                            <input type=\"text\" class=\"form-control\" name=\"quick_link_one_anand[${quickLinkOneAnandIndex}][name]\" placeholder=\"Menu Name\">
                        </div>
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">URL <span class=\"text-danger\">*</span></label>
                            <input type=\"url\" class=\"form-control url-input\" name=\"quick_link_one_anand[${quickLinkOneAnandIndex}][url]\" placeholder=\"https://example.com\" required>
                            <small class=\"form-text text-muted\">Only URLs starting with http:// or https:// are allowed</small>
                        </div>
                        <div class=\"col-md-2 d-flex align-items-end\">
                            <button type=\"button\" class=\"btn btn-danger btn-sm remove-menu-item-new\">Remove</button>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            quickLinkOneAnandIndex++;
        });

        // Add Quick Link Two (Anand Vihar)
        document.getElementById('add-quick-link-two-anand').addEventListener('click', function() {
            const container = document.getElementById('quick-link-two-anand-container');
            const html = `
                <div class=\"quick-link-item border p-3 mb-3 rounded\">
                    <div class=\"row\">
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">Menu Name</label>
                            <input type=\"text\" class=\"form-control\" name=\"quick_link_two_anand[${quickLinkTwoAnandIndex}][name]\" placeholder=\"Menu Name\">
                        </div>
                        <div class=\"col-md-5\">
                            <label class=\"form-label\">URL <span class=\"text-danger\">*</span></label>
                            <input type=\"url\" class=\"form-control url-input\" name=\"quick_link_two_anand[${quickLinkTwoAnandIndex}][url]\" placeholder=\"https://example.com\" required>
                            <small class=\"form-text text-muted\">Only URLs starting with http:// or https:// are allowed</small>
                        </div>
                        <div class=\"col-md-2 d-flex align-items-end\">
                            <button type=\"button\" class=\"btn btn-danger btn-sm remove-menu-item-new\">Remove</button>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            quickLinkTwoAnandIndex++;
        });


    // Remove items
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-menu-item-new')) {
            e.target.closest('.quick-link-item').remove();
        } else if (e.target.classList.contains('remove-menu-item')) {
            e.target.closest('.quick-link-item').remove();
        }
    });

    // URL Validation for Quick Links
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('url-input')) {
            const urlInput = e.target;
            const url = urlInput.value.trim();

            // Remove any existing validation classes
            urlInput.classList.remove('is-valid', 'is-invalid');

            if (url && !url.startsWith('http://') && !url.startsWith('https://')) {
                urlInput.classList.add('is-invalid');
                urlInput.setCustomValidity('URL must start with http:// or https://');
            } else if (url) {
                urlInput.classList.add('is-valid');
                urlInput.setCustomValidity('');
            } else {
                urlInput.setCustomValidity('');
            }
        }
    });

    // Form submission validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const urlInputs = document.querySelectorAll('.url-input');
        let hasInvalidUrls = false;

        urlInputs.forEach(input => {
            const url = input.value.trim();
            if (url && !url.startsWith('http://') && !url.startsWith('https://')) {
                input.classList.add('is-invalid');
                input.setCustomValidity('URL must start with http:// or https://');
                hasInvalidUrls = true;
            }
        });

        if (hasInvalidUrls) {
            e.preventDefault();
            alert('Please ensure all URLs start with http:// or https://');
        }
    });
});
</script>
@endsection

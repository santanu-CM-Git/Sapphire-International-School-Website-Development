<div class="mb-3">
    <label>Title</label>
    <input type="text" name="banner[title]" class="form-control"
        value="{{ $page->content['banner']['title'] ?? '' }}">
</div>
{{-- <div class="mb-3">
    <label>Sub Title</label>
    <input type="text" name="banner[subtitle]" class="form-control"
        value="{{ $page->content['banner']['subtitle'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Link Text</label>
    <input type="text" name="banner[linktext]" class="form-control"
        value="{{ $page->content['banner']['linktext'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Link</label>
    <input type="text" name="banner[link]" class="form-control"
        value="{{ $page->content['banner']['link'] ?? '' }}">
</div> --}}
<div class="mb-3">
    <label>Video</label>
    <input type="file" name="banner[image]" class="form-control">
    @if(isset($page->content['banner']['image']) && !empty($page->content['banner']['image']))
        <div class="mt-2">
            @php
                $fileExtension = strtolower(pathinfo($page->content['banner']['image'], PATHINFO_EXTENSION));
                $isVideo = in_array($fileExtension, ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm']);
            @endphp

            @if($isVideo)
                <label class="form-label text-muted">Current Video:</label>
                <div class="current-video-preview">
                    <video controls class="img-thumbnail" style="max-width: 200px; max-height: 150px; object-fit: cover;">
                        <source src="{{ asset('storage/' . $page->content['banner']['image']) }}" type="video/{{ $fileExtension }}">
                        Your browser does not support the video tag.
                    </video>
                </div>
            @else
                <label class="form-label text-muted">Current Image:</label>
                <div class="current-image-preview">
                    <img src="{{ asset('storage/' . $page->content['banner']['image']) }}"
                         alt="Current banner image"
                         class="img-thumbnail"
                         style="max-width: 200px; max-height: 150px; object-fit: cover;">
                </div>
            @endif

            <input type="hidden"
                   name="banner[existing_image]"
                   value="{{ $page->content['banner']['image'] }}">
        </div>
    @endif
</div>
{{-- <div class="mb-3">
    <label>Small Image</label>
    <input type="file" name="banner[sm_image]" class="form-control">
    @if(isset($page->content['banner']['sm_image']) && !empty($page->content['banner']['sm_image']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Small Image:</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $page->content['banner']['sm_image']) }}"
                     alt="Current banner small image"
                     class="img-thumbnail"
                     style="max-width: 200px; max-height: 150px; object-fit: cover;">
            </div>
            <input type="hidden"
                   name="banner[existing_sm_image]"
                   value="{{ $page->content['banner']['sm_image'] }}">
        </div>
    @endif
</div> --}}

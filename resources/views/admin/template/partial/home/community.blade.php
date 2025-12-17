<div id="community">
    <h4>Community</h4>

    {{-- Section Title --}}
    <div class="mb-3">
        <label>Section Title</label>
        <input type="text" name="community[title]" class="form-control"
            value="{{ $page->content['community']['title'] ?? 'A Community of Educators Creating Meaningfull Learning' }}">
    </div>

    {{-- Optional Section Subtitle --}}
    <div class="mb-3">
        <label>Section Subtitle (optional)</label>
        <input type="text" name="community[subtitle]" class="form-control"
            value="{{ $page->content['community']['subtitle'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Section Description</label>
        <textarea name="community[description]" class="form-control"> {{ $page->content['community']['description'] ?? '' }} </textarea>
    </div>

    <div class="mb-3">
        <label>Link Text</label>
        <input type="text" name="community[link_text]" class="form-control"
            value="{{ $page->content['community']['link_text'] ?? '' }}">
    </div>
    <div class="mb-3">
        <label>Link</label>
        <input type="text" name="community[link]" class="form-control"
            value="{{ $page->content['community']['link'] ?? '' }}">
    </div>

    {{-- Gallery Images --}}
    <h5>Image</h5>
    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="community[images]" class="form-control">
        @if(isset($page->content['community']['images']) && !empty($page->content['community']['images']))
            <div class="mt-2">
                <label class="form-label text-muted">Current Image:</label>
                <div class="current-image-preview">
                    <img src="{{ asset('storage/' . $page->content['community']['images']) }}"
                         alt="Current community image"
                         class="img-thumbnail"
                         style="max-width: 200px; max-height: 150px; object-fit: cover;">
                </div>
                <input type="hidden"
                       name="community[existing_images]"
                       value="{{ $page->content['community']['images'] }}">
            </div>
        @endif
    </div>
</div>

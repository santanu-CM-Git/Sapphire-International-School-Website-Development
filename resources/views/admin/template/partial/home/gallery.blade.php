<div id="gallery">
    <h4>Life at Sapphire – Photo Gallery</h4>

    {{-- Section Title --}}
    <div class="mb-3">
        <label>Section Title</label>
        <input type="text" name="gallery[title]" class="form-control"
            value="{{ $page->content['gallery']['title'] ?? 'Life at Sapphire' }}">
    </div>

    {{-- Optional Section Subtitle --}}
    <div class="mb-3">
        <label>Section Subtitle (optional)</label>
        <input type="text" name="gallery[subtitle]" class="form-control"
            value="{{ $page->content['gallery']['subtitle'] ?? '' }}">
    </div>

    {{-- Gallery Images --}}
    <h5>Gallery Images</h5>
    @for ($i = 0; $i < 12; $i++)
        <div class="mb-3">
            <label>Image {{ $i + 1 }}</label>
            <input type="file" name="gallery[images][{{ $i }}]" class="form-control">
            @if(isset($page->content['gallery']['images'][$i]) && !empty($page->content['gallery']['images'][$i]))
                <div class="mt-2">
                    <label class="form-label text-muted">Current Image:</label>
                    <div class="current-image-preview">
                        <img src="{{ asset('storage/' . $page->content['gallery']['images'][$i]) }}"
                             alt="Current gallery image"
                             class="img-thumbnail"
                             style="max-width: 150px; max-height: 150px; object-fit: cover;">
                    </div>
                    <input type="hidden"
                           name="gallery[images][{{ $i }}][existing_image]"
                           value="{{ $page->content['gallery']['images'][$i] }}">
                </div>
            @endif
        </div>
    @endfor

</div>

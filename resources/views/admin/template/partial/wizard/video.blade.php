<div class="mb-3">
    <label>Heading</label>
    <input type="text" name="{{ $parametar }}[heading]" class="form-control"
        value="{{ old("$parametar.heading", $page->content[$parametar]['heading'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Video</label>
    <input type="file" name="{{ $parametar }}[video]" class="form-control">
    @if(isset($page->content[$parametar]['video']) && !empty($page->content[$parametar]['video']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Video:</label>
            <div class="current-video-preview">
                <video src="{{ asset('storage/' . $page->content[$parametar]['video']) }}"
                       controls
                       style="max-width: 200px; max-height: 150px; object-fit: cover;">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    @endif
</div>

<div class="mb-3">
    <label>Video Overlay Image</label>
    <input type="file" name="{{ $parametar }}[video_overlay]" class="form-control">
    @if(isset($page->content[$parametar]['video_overlay']) && !empty($page->content[$parametar]['video_overlay']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Video Overlay:</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $page->content[$parametar]['video_overlay']) }}"
                     alt="Current {{ $parametar }} video overlay"
                     class="img-thumbnail"
                     style="max-width: 200px; max-height: 150px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>

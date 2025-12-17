<div class="mb-3">
    <label>Heading</label>
    <input type="text" name="{{ $parametar }}[heading]" class="form-control"
        value="{{ old("$parametar.heading", $page->content[$parametar]['heading'] ?? '') }}">
</div>


<div class="mb-3">
    <label>Image</label>
    <input type="file" name="{{ $parametar }}[image]" class="form-control">
    @if(isset($page->content[$parametar]['image']) && !empty($page->content[$parametar]['image']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Image:</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $page->content[$parametar]['image']) }}"
                     alt="Current {{ $parametar }} image"
                     class="img-thumbnail"
                     style="max-width: 200px; max-height: 150px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>

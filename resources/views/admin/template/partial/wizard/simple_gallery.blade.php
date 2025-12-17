<div class="mb-3">
    <label>Section Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control" value="{{ $page->content[$parametar]['title'] ?? '' }}">
</div>

@php
    $existingImage = $page->content[$parametar]['image'] ?? null;
@endphp

<div class="mb-3">
    <label>Image</label>
    <input type="file" class="form-control" name="{{ $parametar }}[image]">
    @if (!empty($existingImage))
        <div class="mt-2">
            <label class="form-label text-muted">Current Image:</label>
            <img src="{{ asset('storage/' . $existingImage) }}" class="img-thumbnail" style="max-width: 200px; max-height: 150px; object-fit: cover;">
            <input type="hidden" name="{{ $parametar }}[existing_image]" value="{{ $existingImage }}">
        </div>
    @endif
</div>



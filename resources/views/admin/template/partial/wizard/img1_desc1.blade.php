<div class="mb-3">
    <label>Image</label>
    <input type="file" name="{{ $parametar }}[{{ $index }}][image]" class="form-control">
</div>
<div class="mb-3">
    <label>Title</label>
    <input type="text" name="{{ $parametar }}[{{ $index }}][title]" class="form-control"
        value="{{ $page->content[$parametar][$index]['title'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Description</label>
    <input type="text" name="{{ $parametar }}[{{ $index }}][description]" class="form-control"
        value="{{ $page->content[$parametar][$index]['description'] ?? '' }}">
</div>

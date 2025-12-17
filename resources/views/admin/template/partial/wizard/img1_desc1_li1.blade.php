<div class="mb-3">
    <label>Image</label>
    <input type="file" name="{{ $parametar }}[image]" class="form-control">
</div>
<div class="mb-3">
    <label>Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control"
        value="{{ $page->content[$parametar]['title'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Description</label>
    <input type="text" name="{{ $parametar }}[description]" class="form-control"
        value="{{ $page->content[$parametar]['description'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Lable Icon</label>
    <input type="file" name="{{ $parametar }}[lable_icon]" class="form-control">
</div>
<div class="mb-3">
    <label>Lable Description</label>
    <input type="text" name="{{ $parametar }}[lable_desc]" class="form-control"
        value="{{ $page->content[$parametar]['lable_desc'] ?? '' }}">
</div>
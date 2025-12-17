<div class="mb-3">
    <label>Link</label>
    <input type="text" name="{{ $parametar }}[link]" class="form-control"
        value="{{ old("$parametar.link", $page->content[$parametar]['link'] ?? '') }}">
</div>

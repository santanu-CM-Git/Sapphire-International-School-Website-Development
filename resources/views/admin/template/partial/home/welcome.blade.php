<div class="mb-3">
    <label>Heading</label>
    <input type="text" name="welcome[heading]" class="form-control"
        value="{{ $page->content['welcome']['heading'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Content</label>
    <input type="text" name="welcome[content]" class="form-control"
        value="{{ $page->content['welcome']['content'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Image</label>
    <input type="file" name="welcome[image]" class="form-control">
    @if(isset($page->content['welcome']['image']) && !empty($page->content['welcome']['image']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Image:</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $page->content['welcome']['image']) }}"
                     alt="Current welcome image"
                     class="img-thumbnail"
                     style="max-width: 200px; max-height: 150px; object-fit: cover;">
            </div>
            <input type="hidden"
                   name="welcome[existing_image]"
                   value="{{ $page->content['welcome']['image'] }}">
        </div>
    @endif
</div>
<div class="mb-3">
    <label>Small Image</label>
    <input type="file" name="welcome[sm_image]" class="form-control">
    @if(isset($page->content['welcome']['sm_image']) && !empty($page->content['welcome']['sm_image']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Small Image:</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $page->content['welcome']['sm_image']) }}"
                     alt="Current welcome small image"
                     class="img-thumbnail"
                     style="max-width: 200px; max-height: 150px; object-fit: cover;">
            </div>
            <input type="hidden"
                   name="welcome[existing_sm_image]"
                   value="{{ $page->content['welcome']['sm_image'] }}">
        </div>
    @endif
</div>

<h5>Labels</h5>
@for ($i = 0; $i < 2; $i++)
    <div class="mb-2 border p-2">
        <label>Label {{ $i + 1 }}</label>
        <input type="text" name="welcome[label][{{ $i }}][label]" class="form-control"
            value="{{ $page->content['welcome']['label'][$i]['label'] ?? '' }}">

        <label>Details {{ $i + 1 }}</label>
        <input type="text" name="welcome[label][{{ $i }}][details]" class="form-control"
            value="{{ $page->content['welcome']['label'][$i]['details'] ?? '' }}">
    </div>
@endfor

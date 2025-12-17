{{-- Big Content Section --}}
<div class="mb-3">
    <label>Heading</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[heading]"
           value="{{ old("$parametar.heading", $page->content[$parametar]['heading'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea class="form-control"
              name="{{ $parametar }}[description]">{{ old("$parametar.description", $page->content[$parametar]['description'] ?? '') }}</textarea>
</div>

{{-- Image Upload --}}
<div class="mb-3">
    <label>Image</label>
    <input type="file" class="form-control" name="{{ $parametar }}[image]">
    @if(!empty($page->content[$parametar]['image']))
        <div class="mt-2">
            <img src="{{ asset('storage/'.$page->content[$parametar]['image']) }}"
                 alt="Section Image" style="max-width:200px;">
        </div>
        <input type="hidden" name="{{ $parametar }}[existing_image]" value="{{ $page->content[$parametar]['image'] }}">
        <button type="button" class="btn btn-danger btn-sm mt-2 remove-section-image" data-target="{{ $parametar }}">Remove Image</button>
    @endif
</div>

{{-- Image Position --}}
<div class="mb-3">
    <label>Image Position</label>
    <select class="form-control" name="{{ $parametar }}[image_position]">
        <option value="left"  {{ old("$parametar.image_position", $page->content[$parametar]['image_position'] ?? '') == 'left' ? 'selected' : '' }}>Left</option>
        <option value="right" {{ old("$parametar.image_position", $page->content[$parametar]['image_position'] ?? '') == 'right' ? 'selected' : '' }}>Right</option>
    </select>
</div>

<hr>
<h4>Content Blocks (Title + Description)</h4>

<div id="tech-blocks-wrapper">
    @php
        $blocks = old("$parametar.blocks", $page->content[$parametar]['blocks'] ?? []);
    @endphp

    @forelse($blocks as $i => $block)
        <div class="tech-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][{{ $i }}][title]"
                       value="{{ $block['title'] ?? '' }}">
            </div>
            <div class="mb-2">
                <label>Description</label>
                <textarea class="form-control"
                          name="{{ $parametar }}[blocks][{{ $i }}][description]">{{ $block['description'] ?? '' }}</textarea>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        </div>
    @empty
        <div class="tech-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][0][title]">
            </div>
            <div class="mb-2">
                <label>Description</label>
                <textarea class="form-control"
                          name="{{ $parametar }}[blocks][0][description]"></textarea>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        </div>
    @endforelse
</div>

<button type="button" class="btn btn-primary btn-sm" id="add-tech-block">+ Add Block</button>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let blockIndex = {{ isset($blocks) ? count($blocks) : 1 }};

    document.getElementById('add-tech-block').addEventListener('click', function () {
        let wrapper = document.getElementById('tech-blocks-wrapper');
        let div = document.createElement('div');
        div.classList.add('tech-block-item', 'border', 'p-3', 'mb-3');
        div.innerHTML = `
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][${blockIndex}][title]">
            </div>
            <div class="mb-2">
                <label>Description</label>
                <textarea class="form-control"
                          name="{{ $parametar }}[blocks][${blockIndex}][description]"></textarea>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        `;
        wrapper.appendChild(div);
        blockIndex++;
    });

    document.getElementById('tech-blocks-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-block')) {
            e.target.closest('.tech-block-item').remove();
        }
    });

    // Remove image for big_content_image (flag + hide)
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-section-image')) {
            const base = e.target.getAttribute('data-target');
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = base + '[remove_image]';
            hidden.value = '1';
            e.target.parentElement.appendChild(hidden);
            e.target.previousElementSibling?.classList?.add('d-none');
            e.target.classList.add('d-none');
        }
    });
});
</script>

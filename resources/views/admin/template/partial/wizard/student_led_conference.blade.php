{{-- SLC: STUDENT-LED CONFERENCE --}}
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

<hr>
<h4>Content Blocks (Title + Description)</h4>

<div id="slc-blocks-wrapper">
    @php
        $blocks = old("$parametar.blocks", $page->content[$parametar]['blocks'] ?? []);
    @endphp

    @forelse($blocks as $i => $block)
        <div class="slc-block-item border p-3 mb-3">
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
        <div class="slc-block-item border p-3 mb-3">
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

<button type="button" class="btn btn-primary btn-sm" id="add-slc-block">+ Add Block</button>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let blockIndex = {{ isset($blocks) ? count($blocks) : 1 }};

    document.getElementById('add-slc-block').addEventListener('click', function () {
        let wrapper = document.getElementById('slc-blocks-wrapper');
        let div = document.createElement('div');
        div.classList.add('slc-block-item', 'border', 'p-3', 'mb-3');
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

    document.getElementById('slc-blocks-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-block')) {
            e.target.closest('.slc-block-item').remove();
        }
    });
});
</script>

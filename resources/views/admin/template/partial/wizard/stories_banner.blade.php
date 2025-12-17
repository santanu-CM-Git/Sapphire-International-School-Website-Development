{{-- INCREDIBLE STORIES --}}
@php
    $pageContent = $page ? $page->content : [];
    $sectionData = $pageContent[$parametar] ?? [];
@endphp

<div class="mb-3">
    <label>Sub Title</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[sub_title]"
           value="{{ old("$parametar.sub_title", $sectionData['sub_title'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Main Title</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[main_title]"
           value="{{ old("$parametar.main_title", $sectionData['main_title'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Short Details</label>
    <textarea class="form-control"
              name="{{ $parametar }}[short_details]">{{ old("$parametar.short_details", $sectionData['short_details'] ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Background Image</label>
    <input type="file" class="form-control"
           name="{{ $parametar }}[image]">
    @if(!empty($sectionData['image']))
        <div class="mt-2">
            <img src="{{ asset('storage/' . $sectionData['image']) }}"
                 alt="Background Image"
                 style="max-width:200px; height:auto;">
        </div>
    @endif
</div>

<div class="mb-3">
    <label>Button Text</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[button_text]"
           value="{{ old("$parametar.button_text", $sectionData['button_text'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Button Link</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[button_link]"
           value="{{ old("$parametar.button_link", $sectionData['button_link'] ?? '') }}">
</div>

<hr>
<h4>Series Video Links</h4>

<div id="series-blocks-wrapper">
    @php
        $blocks = old("$parametar.blocks", $sectionData['blocks'] ?? []);
    @endphp

    @forelse($blocks as $i => $block)
        <div class="series-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Video Link</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][{{ $i }}][video_link]"
                       value="{{ $block['video_link'] ?? '' }}">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        </div>
    @empty
        <div class="series-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Video Link</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][0][video_link]">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        </div>
    @endforelse
</div>

<button type="button" class="btn btn-primary btn-sm" id="add-series-block">+ Add Video Link</button>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let blockIndex = {{ isset($blocks) ? count($blocks) : 1 }};

    document.getElementById('add-series-block').addEventListener('click', function () {
        let wrapper = document.getElementById('series-blocks-wrapper');
        let div = document.createElement('div');
        div.classList.add('series-block-item', 'border', 'p-3', 'mb-3');
        div.innerHTML = `
            <div class="mb-2">
                <label>Video Link</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][${blockIndex}][video_link]">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        `;
        wrapper.appendChild(div);
        blockIndex++;
    });

    document.getElementById('series-blocks-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-block')) {
            e.target.closest('.series-block-item').remove();
        }
    });
});
</script>

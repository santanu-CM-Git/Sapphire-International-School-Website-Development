{{-- FEATURED STORIES --}}
<div class="mb-3">
    <label>Heading</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[heading]"
           value="{{ old("$parametar.heading", $page->content[$parametar]['heading'] ?? '') }}">
</div>

<hr>
<h4>Story Blocks</h4>

<div id="featured-blocks-wrapper">
    @php
        $blocks = old("$parametar.blocks", $page->content[$parametar]['blocks'] ?? []);
    @endphp

    @forelse($blocks as $i => $block)
        <div class="featured-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][{{ $i }}][title]"
                       value="{{ $block['title'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[blocks][{{ $i }}][image]">
                @if(!empty($block['image']))
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $block['image']) }}"
                             alt="Story Image"
                             style="max-width:150px; height:auto;">
                    </div>
                @endif
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][{{ $i }}][video_url]"
                       value="{{ $block['video_url'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Tag</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][{{ $i }}][tag]"
                       value="{{ $block['tag'] ?? '' }}">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        </div>
    @empty
        <div class="featured-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][0][title]">
            </div>

            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[blocks][0][image]">
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][0][video_url]">
            </div>

            <div class="mb-2">
                <label>Tag</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][0][tag]">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        </div>
    @endforelse
</div>

<button type="button" class="btn btn-primary btn-sm" id="add-featured-block">+ Add Story Block</button>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let blockIndex = {{ isset($blocks) ? count($blocks) : 1 }};

    document.getElementById('add-featured-block').addEventListener('click', function () {
        let wrapper = document.getElementById('featured-blocks-wrapper');
        let div = document.createElement('div');
        div.classList.add('featured-block-item', 'border', 'p-3', 'mb-3');
        div.innerHTML = `
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][${blockIndex}][title]">
            </div>

            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[blocks][${blockIndex}][image]">
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][${blockIndex}][video_url]">
            </div>

            <div class="mb-2">
                <label>Tag</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[blocks][${blockIndex}][tag]">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-block">Remove</button>
        `;
        wrapper.appendChild(div);
        blockIndex++;
    });

    document.getElementById('featured-blocks-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-block')) {
            e.target.closest('.featured-block-item').remove();
        }
    });
});
</script>

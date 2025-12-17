{{-- STORIES WITH DETAILS --}}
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
<h4>Story Blocks</h4>

<div id="stories-blocks-wrapper">
    @php
        $stories = old("$parametar.stories", $page->content[$parametar]['stories'] ?? []);
    @endphp

    @forelse($stories as $i => $story)
        <div class="stories-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[stories][{{ $i }}][image]">
                @if(!empty($story['image']))
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $story['image']) }}"
                             alt="Story Image"
                             style="max-width:150px; height:auto;">
                    </div>
                @endif
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][{{ $i }}][video_url]"
                       value="{{ $story['video_url'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][{{ $i }}][title]"
                       value="{{ $story['title'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Details</label>
                <textarea class="form-control"
                          name="{{ $parametar }}[stories][{{ $i }}][details]">{{ $story['details'] ?? '' }}</textarea>
            </div>

            <div class="mb-2">
                <label>Tag</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][{{ $i }}][tag]"
                       value="{{ $story['tag'] ?? '' }}">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-stories-block">Remove</button>
        </div>
    @empty
        <div class="stories-block-item border p-3 mb-3">
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[stories][0][image]">
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][0][video_url]">
            </div>

            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][0][title]">
            </div>

            <div class="mb-2">
                <label>Details</label>
                <textarea class="form-control"
                          name="{{ $parametar }}[stories][0][details]"></textarea>
            </div>

            <div class="mb-2">
                <label>Tag</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][0][tag]">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-stories-block">Remove</button>
        </div>
    @endforelse
</div>

<button type="button" class="btn btn-primary btn-sm" id="add-stories-block">+ Add Story Block</button>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let storiesIndex = {{ isset($stories) ? count($stories) : 1 }};

    document.getElementById('add-stories-block').addEventListener('click', function () {
        let wrapper = document.getElementById('stories-blocks-wrapper');
        let div = document.createElement('div');
        div.classList.add('stories-block-item', 'border', 'p-3', 'mb-3');
        div.innerHTML = `
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[stories][${storiesIndex}][image]">
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][${storiesIndex}][video_url]">
            </div>

            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][${storiesIndex}][title]">
            </div>

            <div class="mb-2">
                <label>Details</label>
                <textarea class="form-control"
                          name="{{ $parametar }}[stories][${storiesIndex}][details]"></textarea>
            </div>

            <div class="mb-2">
                <label>Tag</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories][${storiesIndex}][tag]">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-stories-block">Remove</button>
        `;
        wrapper.appendChild(div);
        storiesIndex++;
    });

    document.getElementById('stories-blocks-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-stories-block')) {
            e.target.closest('.stories-block-item').remove();
        }
    });
});
</script>

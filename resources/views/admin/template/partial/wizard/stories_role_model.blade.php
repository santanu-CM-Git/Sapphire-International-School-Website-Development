{{-- STORIES WITH TAGLINE --}}
@php
    $pageContent = $page ? $page->content : [];
    $sectionData = $pageContent[$parametar] ?? [];
@endphp

<div class="mb-3">
    <label>Heading</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[heading_tagline]"
           value="{{ old("$parametar.heading_tagline", $sectionData['heading_tagline'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea class="form-control"
              name="{{ $parametar }}[description_tagline]">{{ old("$parametar.description_tagline", $sectionData['description_tagline'] ?? '') }}</textarea>
</div>

<hr>
<h4>Story Blocks</h4>

<div id="stories-tagline-wrapper">
    @php
        $storiesTagline = old("$parametar.stories_tagline", $sectionData['stories_tagline'] ?? []);
    @endphp

    @forelse($storiesTagline as $i => $story)
        <div class="stories-tagline-item border p-3 mb-3">
            <input type="hidden" name="{{ $parametar }}[stories_tagline][{{ $i }}][remove]" class="stories-remove-flag" value="0">
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[stories_tagline][{{ $i }}][image]">
                @if(!empty($story['image']))
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $story['image']) }}"
                             alt="Story Image"
                             style="max-width:150px; height:auto;">
                    </div>
                    <input type="hidden" name="{{ $parametar }}[stories_tagline][{{ $i }}][existing_image]" value="{{ $story['image'] }}">
                @endif
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][{{ $i }}][video_url]"
                       value="{{ $story['video_url'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][{{ $i }}][title]"
                       value="{{ $story['title'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Tag Line</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][{{ $i }}][tagline]"
                       value="{{ $story['tagline'] ?? '' }}">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-stories-tagline" onclick="window.handleStoriesTaglineRemove && window.handleStoriesTaglineRemove(this)">Remove</button>
        </div>
    @empty
        <div class="stories-tagline-item border p-3 mb-3">
            <input type="hidden" name="{{ $parametar }}[stories_tagline][0][remove]" class="stories-remove-flag" value="0">
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[stories_tagline][0][image]">
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][0][video_url]">
            </div>

            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][0][title]">
            </div>

            <div class="mb-2">
                <label>Tag Line</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][0][tagline]">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-stories-tagline" onclick="window.handleStoriesTaglineRemove && window.handleStoriesTaglineRemove(this)">Remove</button>
        </div>
    @endforelse
</div>

<button type="button" class="btn btn-primary btn-sm" id="add-stories-tagline">+ Add Story Block</button>


<script>
document.addEventListener("DOMContentLoaded", function () {
    let storiesTaglineIndex = {{ isset($storiesTagline) ? count($storiesTagline) : 1 }};

    // Add new block
    document.getElementById('add-stories-tagline').addEventListener('click', function () {
        let wrapper = document.getElementById('stories-tagline-wrapper');
        let div = document.createElement('div');
        div.classList.add('stories-tagline-item', 'border', 'p-3', 'mb-3');
        div.innerHTML = `
            <input type="hidden" name="{{ $parametar }}[stories_tagline][${storiesTaglineIndex}][remove]" class="stories-remove-flag" value="0">
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[stories_tagline][${storiesTaglineIndex}][image]">
            </div>

            <div class="mb-2">
                <label>Video URL</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][${storiesTaglineIndex}][video_url]">
            </div>

            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][${storiesTaglineIndex}][title]">
            </div>

            <div class="mb-2">
                <label>Tag Line</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[stories_tagline][${storiesTaglineIndex}][tagline]">
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-stories-tagline" onclick="window.handleStoriesTaglineRemove && window.handleStoriesTaglineRemove(this)">Remove</button>
        `;
        wrapper.appendChild(div);
        storiesTaglineIndex++;
    });

    // Global fallback so inline onclick always works
    if (!window.handleStoriesTaglineRemove) {
        window.handleStoriesTaglineRemove = function(btn){
            try {
                const item = btn.closest('.stories-tagline-item');
                if (!item) return;
                const flag = item.querySelector('.stories-remove-flag');
                if (flag) flag.value = '1';
                item.style.display = 'none';
            } catch(e) {}
        };
    }

    // Remove block: set hidden flag and hide, do not reindex (delegated)
    document.getElementById('stories-tagline-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-stories-tagline')) {
            window.handleStoriesTaglineRemove(e.target);
        }
    });
});
</script>

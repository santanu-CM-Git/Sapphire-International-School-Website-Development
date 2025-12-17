{{-- DIFFERENTIATORS / WHAT IS UNIQUE ABOUT US --}}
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
<h4>Ginie Section</h4>

<div class="mb-3">
    <label>Ginie Title</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[ginie_title]"
           value="{{ old("$parametar.ginie_title", $page->content[$parametar]['ginie_title'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Introduction & Vision Description</label>
    <textarea class="form-control"
              name="{{ $parametar }}[intro_vision]">{{ old("$parametar.intro_vision", $page->content[$parametar]['intro_vision'] ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>What Makes Ginie Unique (Description)</label>
    <textarea class="form-control"
              name="{{ $parametar }}[ginie_unique_desc]">{{ old("$parametar.ginie_unique_desc", $page->content[$parametar]['ginie_unique_desc'] ?? '') }}</textarea>
</div>

{{-- DYNAMIC UNIQUE POINTS --}}
<div class="mb-3">
    <label>Unique Points</label>
    <div id="unique-points-wrapper">
        @php
            $points = old("$parametar.unique_points", $page->content[$parametar]['unique_points'] ?? []);
        @endphp

        @forelse($points as $i => $point)
            <div class="unique-point-item mb-2 d-flex gap-2">
                <input type="text" class="form-control"
                       name="{{ $parametar }}[unique_points][{{ $i }}]"
                       value="{{ $point }}">
                <button type="button" class="btn btn-danger btn-sm remove-point">Remove</button>
            </div>
        @empty
            <div class="unique-point-item mb-2 d-flex gap-2">
                <input type="text" class="form-control"
                       name="{{ $parametar }}[unique_points][0]">
                <button type="button" class="btn btn-danger btn-sm remove-point">Remove</button>
            </div>
        @endforelse
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="add-point">+ Add Point</button>
</div>

<div class="mb-3">
    <label>Empowering Educators & Learners Alike Description</label>
    <textarea class="form-control"
              name="{{ $parametar }}[empowering_desc]">{{ old("$parametar.empowering_desc", $page->content[$parametar]['empowering_desc'] ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Image</label>
    <input type="file" name="{{ $parametar }}[image]" class="form-control">

    @if(isset($page->content[$parametar]['image']) && $page->content[$parametar]['image'])
        <div class="mt-2">
            <label>Current Image:</label>
            <div class="mt-1">
                <img src="{{ asset('storage/' . $page->content[$parametar]['image']) }}"
                     alt="Current Image"
                     style="max-width: 200px; max-height: 200px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px;">
            </div>
        </div>
        <input type="hidden" name="{{ $parametar }}[existing_image]" value="{{ $page->content[$parametar]['image'] }}">
        <button type="button" class="btn btn-danger btn-sm mt-2 remove-section-image" data-target="{{ $parametar }}">Remove Image</button>
    @endif
</div>


{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let pointIndex = {{ isset($points) ? count($points) : 1 }};

    document.getElementById('add-point').addEventListener('click', function () {
        let wrapper = document.getElementById('unique-points-wrapper');
        let div = document.createElement('div');
        div.classList.add('unique-point-item', 'mb-2', 'd-flex', 'gap-2');
        div.innerHTML = `
            <input type="text" class="form-control"
                   name="{{ $parametar }}[unique_points][${pointIndex}]">
            <button type="button" class="btn btn-danger btn-sm remove-point">Remove</button>
        `;
        wrapper.appendChild(div);
        pointIndex++;
    });

    document.getElementById('unique-points-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-point')) {
            e.target.closest('.unique-point-item').remove();
        }
    });

    // Remove image for our_differentiator (flag + hide)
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

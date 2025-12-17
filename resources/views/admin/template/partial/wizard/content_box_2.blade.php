@php
    $pageContent = $page ? $page->content : [];
    $sectionData = $pageContent[$parametar] ?? [];
@endphp

<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Title --}}
    <div class="mb-3">
        <label>Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[title]"
               value="{{ old("$parametar.title", $sectionData['title'] ?? '') }}">
    </div>

    {{-- Image --}}
    <div class="mb-3">
        <label>Image</label>
        <input type="file" class="form-control"
               name="{{ $parametar }}[image]">
        @if(!empty($sectionData['image']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$sectionData['image']) }}"
                     alt="Uploaded Image" width="120">
            </div>
            <input type="hidden" name="{{ $parametar }}[existing_image]" value="{{ $sectionData['image'] }}">
            <button type="button" class="btn btn-sm btn-danger mt-2 remove-section-image" data-target="{{ $parametar }}">Remove Image</button>
        @endif
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="{{ $parametar }}[description]">{{ old("$parametar.description", $sectionData['description'] ?? '') }}</textarea>
    </div>

    {{-- Points (Repeatable) --}}
    <div class="mb-3">
        <label>Points</label>
        <div id="points-wrapper-{{ $parametar }}">
            @php
                $points = old("$parametar.points", $sectionData['points'] ?? ['']); // always show at least one input
            @endphp

            @foreach($points as $i => $point)
                <div class="d-flex mb-2">
                    <input type="text" class="form-control me-2"
                           name="{{ $parametar }}[points][]"
                           value="{{ $point }}">
                    <button type="button" class="btn btn-danger remove-point">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button"
                class="btn btn-primary add-point"
                data-wrapper="points-wrapper-{{ $parametar }}"
                data-name="{{ $parametar }}[points][]">
            Add Point
        </button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    // Add Point
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("add-point")) {
            let wrapperId = e.target.getAttribute("data-wrapper");
            let inputName = e.target.getAttribute("data-name");
            let wrapper = document.getElementById(wrapperId);

            if(wrapper){
                let div = document.createElement("div");
                div.classList.add("d-flex", "mb-2");
                div.innerHTML = `
                    <input type="text" class="form-control me-2" name="${inputName}" value="">
                    <button type="button" class="btn btn-danger remove-point">Remove</button>
                `;
                wrapper.appendChild(div);
            }
        }
    });

    // Remove Point
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("remove-point")) {
            e.target.closest(".d-flex").remove();
        }
    });

    // Remove current image (flag + hide preview)
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("remove-section-image")) {
            const param = e.target.getAttribute('data-target');
            // add hidden remove flag
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = param + '[remove_image]';
            hidden.value = '1';
            e.target.parentElement.appendChild(hidden);
            // hide preview/button
            e.target.previousElementSibling?.classList?.add('d-none');
            e.target.classList.add('d-none');
        }
    });

});
</script>

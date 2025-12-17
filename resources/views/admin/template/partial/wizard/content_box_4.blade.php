<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Title --}}
    <div class="mb-3">
        <label>Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[title]"
               value="{{ $page->content[$parametar]['title'] ?? '' }}">
    </div>

    {{-- Image --}}
    <div class="mb-3">
        <label>Image</label>
        <input type="file" class="form-control"
               name="{{ $parametar }}[image]">
        @if(!empty($page->content[$parametar]['image']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$page->content[$parametar]['image']) }}" 
                     alt="Uploaded Image" width="120">
            </div>
        @endif
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="{{ $parametar }}[description]">{{ $page->content[$parametar]['description'] ?? '' }}</textarea>
    </div>

    {{-- Sub Title --}}
    <div class="mb-3">
        <label>Sub Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[subtitle]"
               value="{{ $page->content[$parametar]['subtitle'] ?? '' }}">
    </div>

    {{-- Short Description --}}
    <div class="mb-3">
        <label>Short Description</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[shortdesc]"
               value="{{ $page->content[$parametar]['shortdesc'] ?? '' }}">
    </div>


    {{-- Points (Repeatable) --}}
    <div class="mb-3">
        <label>Points</label>
        <div id="points-wrapper-{{ $parametar }}">
            @php
                $points = $page->content[$parametar]['points'] ?? ['']; // always show at least one input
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

});
</script>

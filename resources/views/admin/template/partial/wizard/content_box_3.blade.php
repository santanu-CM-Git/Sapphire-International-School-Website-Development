<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Title --}}
    <div class="mb-3">
        <label>Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[title]"
               value="{{ $page->content[$parametar]['title'] ?? '' }}">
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

    {{-- Points (Repeatable) --}}
    <div class="mb-3">
        <label>Points</label>
        <div id="points-wrapper-{{ $parametar }}">
            @php
                // Existing points OR at least one blank field
                $points = $page->content[$parametar]['points'] ?? [''];
            @endphp

            @foreach($points as $i => $point)
                <div class="d-flex mb-2">
                    <input type="text" class="form-control me-2"
                           name="{{ $parametar }}[points][{{ $i+1 }}]"
                           value="{{ $point }}">
                    <button type="button" class="btn btn-danger remove-point">Remove</button>
                </div>
            @endforeach
        </div>

        <button type="button"
                class="btn btn-primary add-point"
                data-wrapper="points-wrapper-{{ $parametar }}"
                data-name="{{ $parametar }}[points]">
            Add Point
        </button>
    </div>
</div>

<script>
if (!window.contentBoxScriptLoaded) {
    window.contentBoxScriptLoaded = true;

    document.addEventListener("DOMContentLoaded", function() {

        // Add Point
        document.addEventListener("click", function(e) {
            if (e.target && e.target.classList.contains("add-point")) {
                let wrapperId = e.target.getAttribute("data-wrapper");
                let baseName = e.target.getAttribute("data-name"); // e.g. parent_partners_content_box_3[points]
                let wrapper = document.getElementById(wrapperId);

                if (wrapper) {
                    // Count how many inputs already exist
                    let count = wrapper.querySelectorAll("input").length;
                    let nextIndex = count + 1;

                    let div = document.createElement("div");
                    div.classList.add("d-flex", "mb-2");
                    div.innerHTML = `
                        <input type="text" class="form-control me-2" 
                               name="${baseName}[${nextIndex}]" value="">
                        <button type="button" class="btn btn-danger remove-point">Remove</button>
                    `;
                    wrapper.appendChild(div);
                }
            }
        });

        // Remove Point + Reindex
        document.addEventListener("click", function(e) {
            if (e.target && e.target.classList.contains("remove-point")) {
                let wrapper = e.target.closest("[id^='points-wrapper']");
                e.target.closest(".d-flex").remove();

                if (wrapper) {
                    wrapper.querySelectorAll("input").forEach((input, i) => {
                        let baseName = input.name.split("[points]")[0] + "[points]";
                        input.name = `${baseName}[${i+1}]`;
                    });
                }
            }
        });

    });
}
</script>
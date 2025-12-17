<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Title --}}
    <div class="mb-3">
        <label>Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[title]"
               value="{{ $page->content[$parametar]['title'] ?? '' }}">
    </div>

    {{-- Points (Repeatable) --}}
    <div class="mb-3">
        <label>Points</label>
        <div id="points-wrapper-{{ $parametar }}">
            @php
                $points = $page->content[$parametar]['points'] ?? [''];
            @endphp

            @foreach($points as $i => $point)
                <div class="point-item mb-2">
                    <input type="text" class="form-control me-2"
                           name="{{ $parametar }}[points][{{ $i+1 }}]"
                           value="{{ $point }}">
                    <button type="button"
                            class="btn btn-danger remove-point-{{ $parametar }}">
                        Remove
                    </button>
                </div>
            @endforeach
        </div>

        <button type="button"
                class="btn btn-primary add-point-{{ $parametar }}"
                data-wrapper="points-wrapper-{{ $parametar }}"
                data-name="{{ $parametar }}[points]">
            Add Point
        </button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Scoped Add Point
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("add-point-{{ $parametar }}")) {
            let wrapperId = e.target.getAttribute("data-wrapper");
            let baseName = e.target.getAttribute("data-name"); 
            let wrapper = document.getElementById(wrapperId);

            if (wrapper) {
                let count = wrapper.querySelectorAll("input").length;
                let nextIndex = count + 1;

                let div = document.createElement("div");
                div.classList.add("point-item", "mb-2");
                div.innerHTML = `
                    <input type="text" class="form-control me-2" 
                           name="${baseName}[${nextIndex}]" value="">
                    <button type="button" class="btn btn-danger remove-point-{{ $parametar }}">Remove</button>
                `;
                wrapper.appendChild(div);
            }
        }
    });

    // Scoped Remove Point + Reindex
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("remove-point-{{ $parametar }}")) {
            let wrapper = e.target.closest("#points-wrapper-{{ $parametar }}");
            let row = e.target.closest(".point-item");
            if (row) row.remove();

            if (wrapper) {
                wrapper.querySelectorAll("input").forEach((input, i) => {
                    let baseName = "{{ $parametar }}[points]";
                    input.name = `${baseName}[${i+1}]`;
                });
            }
        }
    });
});
</script>
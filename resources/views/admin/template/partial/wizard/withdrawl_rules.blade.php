<div class="withdrawal-rules-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Heading --}}
    <div class="mb-3">
        <label>Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[heading]"
               value="{{ $page->content[$parametar]['heading'] ?? '' }}">
    </div>

    {{-- Sections (Title + Points) --}}
    <div class="mb-3">
        <label>Sections (Title + Points)</label>
        <div class="sections-repeater">
            @php
                $sections = $page->content[$parametar]['sections'] ?? [];
            @endphp
            @foreach($sections as $sIndex => $section)
                <div class="section-item border p-2 mb-3">
                    {{-- Title --}}
                    <input type="text" class="form-control mb-2"
                           name="{{ $parametar }}[sections][{{ $sIndex }}][title]"
                           value="{{ $section['title'] ?? '' }}"
                           placeholder="Enter Section Title">

                    {{-- Points --}}
                    <div class="points-repeater">
                        @php
                            $points = $section['points'] ?? [];
                        @endphp
                        @foreach($points as $pIndex => $point)
                            <div class="d-flex mb-2 point-item">
                                <input type="text" class="form-control me-2"
                                       name="{{ $parametar }}[sections][{{ $sIndex }}][points][{{ $pIndex }}]"
                                       value="{{ $point }}"
                                       placeholder="Enter point">
                                <button type="button" class="btn btn-danger remove-point">Remove</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-primary add-point">Add Point</button>

                    {{-- Remove Section --}}
                    <button type="button" class="btn btn-warning mt-2 remove-section">Remove Section</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-success add-section">Add Section</button>
    </div>
</div>

{{-- Script for Add/Remove functionality --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let wrapper = document.querySelector("#wrapper-{{ $parametar }}");

    // Add Section
    wrapper.querySelector(".add-section").addEventListener("click", function () {
        let sIndex = wrapper.querySelectorAll(".section-item").length;
        let newSection = document.createElement("div");
        newSection.classList.add("section-item", "border", "p-2", "mb-3");
        newSection.innerHTML = `
            <input type="text" class="form-control mb-2"
                   name="{{ $parametar }}[sections][${sIndex}][title]"
                   placeholder="Enter Section Title">

            <div class="points-repeater"></div>
            <button type="button" class="btn btn-primary add-point">Add Point</button>
            <button type="button" class="btn btn-warning mt-2 remove-section">Remove Section</button>
        `;
        wrapper.querySelector(".sections-repeater").appendChild(newSection);
    });

    // Event delegation
    wrapper.addEventListener("click", function (e) {
        // Remove Section
        if (e.target.classList.contains("remove-section")) {
            e.target.closest(".section-item").remove();
        }

        // Add Point
        if (e.target.classList.contains("add-point")) {
            let section = e.target.closest(".section-item");
            let repeater = section.querySelector(".points-repeater");
            let sIndex = Array.from(wrapper.querySelectorAll(".section-item")).indexOf(section);
            let pIndex = repeater.querySelectorAll(".point-item").length;
            let newPoint = document.createElement("div");
            newPoint.classList.add("d-flex", "mb-2", "point-item");
            newPoint.innerHTML = `
                <input type="text" class="form-control me-2"
                       name="{{ $parametar }}[sections][${sIndex}][points][${pIndex}]"
                       placeholder="Enter point">
                <button type="button" class="btn btn-danger remove-point">Remove</button>
            `;
            repeater.appendChild(newPoint);
        }

        // Remove Point
        if (e.target.classList.contains("remove-point")) {
            e.target.closest(".point-item").remove();
        }
    });
});
</script>
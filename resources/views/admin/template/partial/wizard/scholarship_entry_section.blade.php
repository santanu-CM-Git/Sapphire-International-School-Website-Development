<div class="scholarship-entry-section-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Heading --}}
    <div class="mb-3">
        <label>Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[heading]"
               value="{{ $page->content[$parametar]['heading'] ?? '' }}">
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="{{ $parametar }}[description]">{{ $page->content[$parametar]['description'] ?? '' }}</textarea>
    </div>

    {{-- Second Heading --}}
    <div class="mb-3">
        <label>Second Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[second_heading]"
               value="{{ $page->content[$parametar]['second_heading'] ?? '' }}">
    </div>

    {{-- Points --}}
    <div class="mb-3">
        <label>Points</label>
        <div class="scholarship-entry-points-repeater">
            @php
                $points = $page->content[$parametar]['points'] ?? [];
            @endphp
            @foreach($points as $index => $point)
                <div class=" mb-2 scholarship-entry-point-item">
                    <input type="text" class="form-control me-2"
                           name="{{ $parametar }}[points][{{ $index }}]"
                           value="{{ $point }}">
                    <button type="button" class="btn btn-danger remove-scholarship-entry-point" onclick="window.handleScholarshipEntryRemove && window.handleScholarshipEntryRemove(this)">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary add-scholarship-entry-point">Add Point</button>
    </div>

    {{-- Image --}}
    <div class="mb-3">
        <label>Image</label>
        <input type="file" class="form-control"
               name="{{ $parametar }}[image]">
        @if(!empty($page->content[$parametar]['image']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$page->content[$parametar]['image']) }}"
                     alt="Scholarship Image" class="img-thumbnail" style="max-width: 200px;">
            </div>
            <input type="hidden" name="{{ $parametar }}[existing_image]" value="{{ $page->content[$parametar]['image'] }}">
            <button type="button" class="btn btn-danger btn-sm mt-2 remove-section-image" data-target="{{ $parametar }}">Remove Image</button>
        @endif
    </div>
</div>

{{-- Script for Add/Remove Points --}}
<script>
// Define a global fallback so inline onclick works even if other code fails
(function () {
    if (!window.handleScholarshipEntryRemove) {
        window.handleScholarshipEntryRemove = function (el) {
            try {
                const item = el.closest(".scholarship-entry-point-item");
                if (!item) return;
                const input = item.querySelector('input[name^="{{ $parametar }}[points]"]');
                if (input) {
                    const m = (input.getAttribute('name') || '').match(/\[points\]\[(\d+)\]/);
                    if (m) {
                        const idx = m[1];
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = "{{ $parametar }}[points_remove][" + idx + "]";
                        hidden.value = '1';
                        item.appendChild(hidden);
                    }
                }
                item.style.display = 'none';
            } catch (e) {}
        };
    }
})();

document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.querySelector("#wrapper-{{ $parametar }}");
    if (!wrapper) return;

    const pointsRepeater = wrapper.querySelector(".scholarship-entry-points-repeater");
    const addBtn = wrapper.querySelector(".add-scholarship-entry-point");

    if (addBtn && pointsRepeater) {
        addBtn.addEventListener("click", function () {
            // Compute next unique index from existing input names to avoid clashes
            const inputs = Array.from(pointsRepeater.querySelectorAll('input[name^="{{ $parametar }}[points]"]'));
            let maxIdx = -1;
            inputs.forEach(function(inp){
                const m = (inp.getAttribute('name') || '').match(/\[points\]\[(\d+)\]/);
                if (m) {
                    const n = parseInt(m[1], 10);
                    if (!isNaN(n) && n > maxIdx) maxIdx = n;
                }
            });
            const index = maxIdx + 1;
            const newPoint = document.createElement("div");
            newPoint.classList.add("", "mb-2", "scholarship-entry-point-item");
            newPoint.innerHTML = `
                <input type="text" class="form-control me-2"
                       name="{{ $parametar }}[points][${index}]" value="">
                <button type="button" class="btn btn-danger remove-scholarship-entry-point" onclick="window.handleScholarshipEntryRemove && window.handleScholarshipEntryRemove(this)">Remove</button>
            `;
            pointsRepeater.appendChild(newPoint);
        });
    }

    function handleRemovePoint(target) {
        const item = target.closest(".scholarship-entry-point-item");
        if (!item) return;
        const input = item.querySelector('input[name^="{{ $parametar }}[points]"]');
        if (input) {
            const name = input.getAttribute('name') || '';
            const m = name.match(/\[points\]\[(\d+)\]/);
            if (m) {
                const idx = m[1];
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = "{{ $parametar }}[points_remove][" + idx + "]";
                hidden.value = '1';
                item.appendChild(hidden);
            }
        }
        item.style.display = 'none';
    }

    // Ensure global handler points to the same logic
    window.handleScholarshipEntryRemove = function (el) { handleRemovePoint(el); };

    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-scholarship-entry-point')) {
            e.preventDefault();
            handleRemovePoint(e.target);
        }
    });

    if (window.jQuery) {
        (function ($) {
            $(document)
                .off('click.schEntry', '.remove-scholarship-entry-point')
                .on('click.schEntry', '.remove-scholarship-entry-point', function (ev) {
                    ev.preventDefault();
                    handleRemovePoint(this);
                });
        })(jQuery);
    }

    // Remove image (flag + hide)
    document.addEventListener('click', function (e) {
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

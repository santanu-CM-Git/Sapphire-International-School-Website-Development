<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Title --}}
    <div class="mb-3">
        <label for="{{ $parametar }}-title">Title</label>
        <input type="text"
               id="{{ $parametar }}-title"
               class="form-control"
               name="{{ $parametar }}[title]"
               value="{{ $page->content[$parametar]['title'] ?? '' }}">
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label for="{{ $parametar }}-description">Description</label>
        <textarea id="{{ $parametar }}-description"
                  class="form-control" rows="4"
                  name="{{ $parametar }}[description]">{{ $page->content[$parametar]['description'] ?? '' }}</textarea>
    </div>

    {{-- Main Image --}}
    <div class="mb-3">
        <label for="{{ $parametar }}-main-image">Main Image</label>
        <input type="file"
               id="{{ $parametar }}-main-image"
               class="form-control"
               name="{{ $parametar }}[main_image]">
        @if(!empty($page->content[$parametar]['main_image']))
            <img src="{{ asset('storage/' . $page->content[$parametar]['main_image']) }}"
                 alt="Main Image" class="img-fluid mt-2" style="max-height: 200px;">
        @endif
    </div>

    {{-- Sub Title --}}
    <div class="mb-3">
        <label for="{{ $parametar }}-subtitle">Sub Title</label>
        <input type="text"
               id="{{ $parametar }}-subtitle"
               class="form-control"
               name="{{ $parametar }}[subtitle]"
               value="{{ $page->content[$parametar]['subtitle'] ?? '' }}">
    </div>

    {{-- Alumni Grid (Repeatable Images + Text) --}}
    <div class="mb-3">
        <label>Alumni Cards</label>
        <div id="alumni-wrapper-{{ $parametar }}">
            @php
                $alumnis = $page->content[$parametar]['alumnis'] ?? [['image'=>'','text'=>'']];
            @endphp

            @foreach($alumnis as $i => $alumni)
                <div class="border p-3 mb-2  flex-column gap-2 alumni-item">
                    <input type="file"
                           class="form-control mb-2"
                           name="{{ $parametar }}[alumnis][{{ $i+1 }}][image]">
                    @if(!empty($alumni['image']))
                        <img src="{{ asset('storage/' . $alumni['image']) }}"
                             alt="Alumni" class="img-fluid mb-2" style="max-height: 150px;">
                        <input type="hidden"
                               name="{{ $parametar }}[alumnis][{{ $i+1 }}][existing_image]"
                               value="{{ $alumni['image'] }}">
                    @endif

                    <textarea class="form-control mb-2"
                              name="{{ $parametar }}[alumnis][{{ $i+1 }}][text]"
                              rows="2">{{ $alumni['text'] ?? '' }}</textarea>

                    <button type="button"
                            class="btn btn-danger remove-alumni-{{ $parametar }}">
                        Remove
                    </button>
                </div>
            @endforeach
        </div>

        <button type="button"
                class="btn btn-primary add-alumni-{{ $parametar }}">
            Add Alumni
        </button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Add Alumni Card
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("add-alumni-{{ $parametar }}")) {
            const wrapper = document.getElementById("alumni-wrapper-{{ $parametar }}");
            // Find the highest existing numeric index to avoid collisions after hides
            const inputs = Array.from(wrapper.querySelectorAll('input[name^="{{ $parametar }}[alumnis]"]'));
            let maxIdx = 0;
            inputs.forEach(inp => {
                const m = (inp.getAttribute('name') || '').match(/\[alumnis\]\[(\d+)\]/);
                if (m) {
                    const n = parseInt(m[1], 10);
                    if (!isNaN(n) && n > maxIdx) maxIdx = n;
                }
            });
            const nextIndex = maxIdx + 1;

            const div = document.createElement("div");
            div.classList.add("border", "p-3", "mb-2", "", "flex-column", "gap-2", "alumni-item");
            div.innerHTML = `
                <input type=\"file\" class=\"form-control mb-2\"
                       name=\"{{ $parametar }}[alumnis][${nextIndex}][image]\">
                <textarea class=\"form-control mb-2\"
                          name=\"{{ $parametar }}[alumnis][${nextIndex}][text]\"
                          rows=\"2\"></textarea>
                <button type=\"button\" class=\"btn btn-danger remove-alumni-{{ $parametar }}\">Remove</button>
            `;
            wrapper.appendChild(div);
        }
    });

    // Remove Alumni Card: set hidden remove flag and hide, do NOT reindex
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("remove-alumni-{{ $parametar }}")) {
            const item = e.target.closest(".alumni-item");
            if (!item) return;
            const anyInput = item.querySelector('input[name], textarea[name]');
            if (anyInput) {
                const name = anyInput.getAttribute('name') || '';
                const m = name.match(/\[alumnis\]\[(\d+)\]/);
                if (m) {
                    const idx = m[1];
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = "{{ $parametar }}[alumnis]["+idx+"][remove]";
                    hidden.value = '1';
                    item.appendChild(hidden);
                }
            }
            item.style.display = 'none';
        }
    });
});
</script>

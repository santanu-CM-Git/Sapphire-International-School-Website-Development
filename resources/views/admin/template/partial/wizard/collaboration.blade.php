<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Section Heading --}}
    <div class="mb-3">
        <label>Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[heading]"
               value="{{ $page->content[$parametar]['heading'] ?? '' }}">
    </div>

    {{-- Collaborations (Repeatable) --}}
    <div class="mb-3">
        <label>Collaborations</label>
        <div id="collaborations-wrapper-{{ $parametar }}">
            @php
                $collaborations = $page->content[$parametar]['items'] ?? [['image'=>'','title'=>'','description'=>'']];
            @endphp

            @foreach($collaborations as $i => $item)
                <div class="border p-3 mb-3 collaboration-item">
                    {{-- Image --}}
                    <div class="mb-2">
                        <label>Image</label>
                        <input type="file" class="form-control"
                               name="{{ $parametar }}[items][{{ $i }}][image]">
                        @if(!empty($item['image']))
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$item['image']) }}" alt="" height="60">
                            </div>
                            <input type="hidden" name="{{ $parametar }}[items][{{ $i }}][existing_image]" value="{{ $item['image'] }}">
                        @endif
                    </div>

                    {{-- Title --}}
                    <div class="mb-2">
                        <label>Title</label>
                        <input type="text" class="form-control"
                               name="{{ $parametar }}[items][{{ $i }}][title]"
                               value="{{ $item['title'] ?? '' }}">
                    </div>

                    {{-- Description --}}
                    <div class="mb-2">
                        <label>Description</label>
                        <textarea class="form-control"
                                  name="{{ $parametar }}[items][{{ $i }}][description]">{{ $item['description'] ?? '' }}</textarea>
                    </div>

                    <button type="button" class="btn btn-danger remove-collab">Remove</button>
                </div>
            @endforeach
        </div>

        <button type="button"
                class="btn btn-primary add-collab"
                data-wrapper="collaborations-wrapper-{{ $parametar }}"
                data-name="{{ $parametar }}[items]">
            Add Collaboration
        </button>
    </div>
</div>

<script>
if (!window.collaborationsScriptLoaded) {
    window.collaborationsScriptLoaded = true;

    document.addEventListener("DOMContentLoaded", function() {

        // Add Collaboration
        document.addEventListener("click", function(e) {
            if (e.target && e.target.classList.contains("add-collab")) {
                let wrapperId = e.target.getAttribute("data-wrapper");
                let baseName = e.target.getAttribute("data-name");
                let wrapper = document.getElementById(wrapperId);

                if (wrapper) {
                    // Compute next index from existing input names to avoid clashes
                    let inputs = Array.from(wrapper.querySelectorAll(".collaboration-item input, .collaboration-item textarea"));
                    let maxIdx = -1;
                    inputs.forEach(function(inp){
                        let m = (inp.getAttribute('name') || '').match(/\[items\]\[(\d+)\]/);
                        if (m) {
                            let n = parseInt(m[1], 10);
                            if (!isNaN(n) && n > maxIdx) maxIdx = n;
                        }
                    });
                    let nextIndex = maxIdx + 1;

                    let div = document.createElement("div");
                    div.classList.add("border", "p-3", "mb-3", "collaboration-item");
                    div.innerHTML = `
                        <div class="mb-2">
                            <label>Image</label>
                            <input type="file" class="form-control"
                                   name="${baseName}[${nextIndex}][image]">
                        </div>
                        <div class="mb-2">
                            <label>Title</label>
                            <input type="text" class="form-control"
                                   name="${baseName}[${nextIndex}][title]">
                        </div>
                        <div class="mb-2">
                            <label>Description</label>
                            <textarea class="form-control"
                                      name="${baseName}[${nextIndex}][description]"></textarea>
                        </div>
                        <button type="button" class="btn btn-danger remove-collab">Remove</button>
                    `;
                    wrapper.appendChild(div);
                }
            }
        });

        // Remove Collaboration: set hidden remove flag and hide, do NOT reindex
        document.addEventListener("click", function(e) {
            if (e.target && e.target.classList.contains("remove-collab")) {
                const item = e.target.closest(".collaboration-item");
                if (!item) return;
                const anyInput = item.querySelector('input[name], textarea[name]');
                if (anyInput) {
                    const name = anyInput.getAttribute('name') || '';
                    const m = name.match(/\[items\]\[(\d+)\]/);
                    if (m) {
                        const idx = m[1];
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = "{{ $parametar }}[items]["+idx+"][remove]";
                        hidden.value = '1';
                        item.appendChild(hidden);
                    }
                }
                item.style.display = 'none';
            }
        });
    });
}
</script>

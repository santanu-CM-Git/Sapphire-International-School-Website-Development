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

    {{-- Items (Repeatable: Title, Description) --}}
    <div class="mb-3">
        <label>Items</label>
        <div id="items-wrapper-{{ $parametar }}">
            @php
                $items = $page->content[$parametar]['items'] ?? [['title' => '', 'description' => '']];
            @endphp

            @foreach($items as $i => $item)
                <div class="border rounded p-3 mb-3 item-item">
                    <div class="mb-2">
                        <label>Title</label>
                        <input type="text" class="form-control"
                               name="{{ $parametar }}[items][{{ $i }}][title]"
                               value="{{ $item['title'] ?? '' }}">
                    </div>
                    <div class="mb-2">
                        <label>Description</label>
                        <textarea class="form-control"
                                  name="{{ $parametar }}[items][{{ $i }}][description]">{{ $item['description'] ?? '' }}</textarea>
                    </div>
                    <button type="button" class="btn btn-danger remove-item">Remove</button>
                </div>
            @endforeach
        </div>

        <button type="button"
                class="btn btn-primary add-item"
                data-wrapper="items-wrapper-{{ $parametar }}"
                data-name="{{ $parametar }}[items]">
            Add Item
        </button>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    // Add Item
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("add-item")) {
            let wrapperId = e.target.getAttribute("data-wrapper");
            let inputName = e.target.getAttribute("data-name");
            let wrapper = document.getElementById(wrapperId);

            if(wrapper){
                let index = wrapper.querySelectorAll(".item-item").length;
                let div = document.createElement("div");
                div.classList.add("border","rounded","p-3","mb-3","item-item");
                div.innerHTML = `
                    <div class="mb-2">
                        <label>Title</label>
                        <input type="text" class="form-control" name="${inputName}[${index}][title]" value="">
                    </div>
                    <div class="mb-2">
                        <label>Description</label>
                        <textarea class="form-control" name="${inputName}[${index}][description]"></textarea>
                    </div>
                    <button type="button" class="btn btn-danger remove-item">Remove</button>
                `;
                wrapper.appendChild(div);
            }
        }
    });

    // Remove Item
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("remove-item")) {
            e.target.closest(".item-item").remove();
        }
    });

});
</script>

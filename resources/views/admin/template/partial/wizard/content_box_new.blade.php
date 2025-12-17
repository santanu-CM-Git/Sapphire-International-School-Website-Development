<div class="kosha-item-wrapper border p-3 mb-4" data-index="{{ $index }}">
    {{-- Title --}}
    <div class="mb-3">
        <label>Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar.'['.$index.'][title]' }}"
               value="{{ $page->content[$parametar][$index]['title'] ?? '' }}">
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="{{ $parametar.'['.$index.'][description]' }}">{{ $page->content[$parametar][$index]['description'] ?? '' }}</textarea>
    </div>

    {{-- Image --}}
    <div class="mb-3">
        <label>Image</label>
        <input type="file" class="form-control"
               name="{{ $parametar.'['.$index.'][image]' }}">

        @if(!empty($page->content[$parametar][$index]['image']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$page->content[$parametar][$index]['image']) }}"
                     alt="Uploaded Image" style="max-width:150px; border:1px solid #ddd; padding:3px;">
            </div>
        @endif
    </div>

    {{-- Extra Points Title --}}
    <div class="mb-3">
        <label>Extra Points Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar.'['.$index.'][points_title]' }}"
               value="{{ $page->content[$parametar][$index]['points_title'] ?? '' }}">
    </div>

    {{-- Points --}}
    <div class="points-wrapper">
        @foreach(($page->content[$parametar][$index]['points'] ?? []) as $p => $point)
            <div class="point-item d-flex mb-2">
                <input type="text" class="form-control me-2"
                       name="{{ $parametar.'['.$index.'][points]['.$p.']' }}"
                       value="{{ $point }}">
                <button type="button" class="btn btn-danger btn-sm remove-point">X</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-success btn-sm add-point">+ Add Point</button>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    // Get the specific wrapper for this instance
    const koshaWrapper = document.querySelector('.kosha-item-wrapper[data-index="{{ $index }}"]');
    if (koshaWrapper) {
        koshaWrapper.addEventListener("click", function(e) {
            // Add Point
            if (e.target.classList.contains("add-point")) {
                let wrapper = e.target.closest(".kosha-item-wrapper").querySelector(".points-wrapper");
                let pIndex = wrapper.querySelectorAll(".point-item").length;

                let div = document.createElement("div");
                div.classList.add("point-item","d-flex","mb-2");
                div.innerHTML = `
                    <input type="text" class="form-control me-2"
                           name="{{ $parametar.'['.$index.'][points]' }}[${pIndex}]">
                    <button type="button" class="btn btn-danger btn-sm remove-point">X</button>
                `;
                wrapper.appendChild(div);
            }

            // Remove Point
            if (e.target.classList.contains("remove-point")) {
                e.target.closest(".point-item").remove();
            }
        });
    }
});
</script>

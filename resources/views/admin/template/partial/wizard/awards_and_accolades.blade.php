<div class="pick-drop-wrapper border p-3 mb-4" id="sections-wrapper-{{ $parametar }}">
    @php
        $sections = $page->content[$parametar]['sections'] ?? [
            ['title' => '', 'description' => '', 'images' => [['file' => '']]]
        ];
    @endphp

    @foreach($sections as $sIndex => $section)
        <div class="pick-drop-wrapper border p-3 mb-4 section-item">
            <input type="hidden" name="{{ $parametar }}[sections][{{ $sIndex }}][remove]" value="0" class="section-remove-flag">

            {{-- Title --}}
            <div class="mb-3">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[sections][{{ $sIndex }}][title]"
                       value="{{ $section['title'] ?? '' }}">
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control summernote"
                          name="{{ $parametar }}[sections][{{ $sIndex }}][description]">{{ $section['description'] ?? '' }}</textarea>
            </div>

            {{-- Images (Repeatable) --}}
            <div class="mb-3">
                <label>Images</label>
                <div id="images-wrapper-{{ $parametar }}-{{ $sIndex }}">
                    @php
                        $images = $section['images'] ?? [['file' => '']];
                    @endphp
                    @foreach($images as $i => $image)
                        <div class="border rounded p-3 mb-3 image-item">
                            <div class="mb-2">
                                <input type="file" class="form-control"
                                       name="{{ $parametar }}[sections][{{ $sIndex }}][images][{{ $i }}][file]">
                                @if(!empty($image['file']))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $image['file']) }}" alt="Image" width="120">
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="btn btn-danger remove-image">Remove Image</button>
                        </div>
                    @endforeach
                </div>

                <button type="button"
                        class="btn btn-primary add-image"
                        data-wrapper="images-wrapper-{{ $parametar }}-{{ $sIndex }}"
                        data-name="{{ $parametar }}[sections][{{ $sIndex }}][images]">
                    Add Image
                </button>
            </div>

            <button type="button" class="btn btn-danger remove-section">Remove Section</button>
        </div>
    @endforeach
</div>

{{-- Add Section Button --}}
<button type="button"
        class="btn btn-success add-section"
        data-wrapper="sections-wrapper-{{ $parametar }}"
        data-name="{{ $parametar }}[sections]">
    Add Section
</button>

<script>
document.addEventListener("DOMContentLoaded", function() {

    // Add Section
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("add-section")) {
            let wrapperId = e.target.getAttribute("data-wrapper");
            let inputName = e.target.getAttribute("data-name");
            let wrapper = document.getElementById(wrapperId);

            if(wrapper){
                let index = wrapper.querySelectorAll(".section-item").length;
                let div = document.createElement("div");
                div.classList.add("pick-drop-wrapper","border","p-3","mb-4","section-item");

                div.innerHTML = `
                    <input type="hidden" name="${inputName}[${index}][remove]" value="0" class="section-remove-flag">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" class="form-control" name="${inputName}[${index}][title]" value="">
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea class="form-control summernote" name="${inputName}[${index}][description]"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Images</label>
                        <div id="images-wrapper-${inputName.replace(/\[|\]/g,"")}-${index}">
                            <div class="border rounded p-3 mb-3 image-item">
                                <div class="mb-2">
                                    <input type="file" class="form-control" name="${inputName}[${index}][images][0][file]">
                                </div>
                                <button type="button" class="btn btn-danger remove-image">Remove Image</button>
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-primary add-image"
                                data-wrapper="images-wrapper-${inputName.replace(/\[|\]/g,"")}-${index}"
                                data-name="${inputName}[${index}][images]">
                            Add Image
                        </button>
                    </div>
                    <button type="button" class="btn btn-danger remove-section">Remove Section</button>
                `;
                wrapper.appendChild(div);
            }
        }
    });

    // Remove Section (mark for backend and hide visually)
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("remove-section")) {
            const section = e.target.closest(".section-item");
            if (!section) return;
            const flag = section.querySelector('.section-remove-flag');
            if (flag) { flag.value = '1'; }
            section.style.display = 'none';
        }
    });

    // Add Image
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("add-image")) {
            let wrapperId = e.target.getAttribute("data-wrapper");
            let inputName = e.target.getAttribute("data-name");
            let wrapper = document.getElementById(wrapperId);

            if(wrapper){
                let index = wrapper.querySelectorAll(".image-item").length;
                let div = document.createElement("div");
                div.classList.add("border","rounded","p-3","mb-3","image-item");
                div.innerHTML = `
                    <div class="mb-2">
                        <input type="file" class="form-control" name="${inputName}[${index}][file]">
                    </div>
                    <button type="button" class="btn btn-danger remove-image">Remove Image</button>
                `;
                wrapper.appendChild(div);
            }
        }
    });

    // Remove Image (mark for backend and hide visually)
    document.addEventListener("click", function(e) {
        if (e.target && e.target.classList.contains("remove-image")) {
            const imageItem = e.target.closest(".image-item");
            if (!imageItem) return;
            const fileInput = imageItem.querySelector('input[type="file"]');
            if (fileInput) {
                const name = fileInput.getAttribute('name');
                if (name) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = name.replace('[file]', '[remove]');
                    hidden.value = '1';
                    imageItem.appendChild(hidden);
                }
            }
            imageItem.style.display = 'none';
        }
    });

});
</script>

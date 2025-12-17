{{-- Infrastructure Section --}}
<div class="infrastructure-wrapper">
    @php
        $tabs = $page->content[$parametar]['tabs'] ?? [];
    @endphp

    <div id="infra-tabs-wrapper">
        @forelse($tabs as $tabIndex => $tab)
            <div class="infra-tab border p-3 mb-4">
                <h5>Tab {{ $tabIndex + 1 }}</h5>

                {{-- Tab Title --}}
                <div class="mb-3">
                    <label>Tab Name</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[tabs][{{ $tabIndex }}][name]"
                           value="{{ $tab['name'] ?? '' }}">
                </div>

                {{-- Tab Description --}}
                <div class="mb-3">
                    <label>Description</label>
                    <textarea class="form-control"
                              name="{{ $parametar }}[tabs][{{ $tabIndex }}][description]">{{ $tab['description'] ?? '' }}</textarea>
                </div>

                <hr>
                <h6>Gallery Section</h6>
                <div class="infra-galleries">
                    @php $galleries = $tab['galleries'] ?? []; @endphp
                    @forelse($galleries as $galleryIndex => $gallery)
                        <div class="infra-gallery border p-3 mb-3">
                            <div class="mb-2">
                                <label>Gallery Name</label>
                                <input type="text" class="form-control"
                                       name="{{ $parametar }}[tabs][{{ $tabIndex }}][galleries][{{ $galleryIndex }}][name]"
                                       value="{{ $gallery['name'] ?? '' }}">
                            </div>

                            <div class="gallery-images">
                                @php $images = $gallery['images'] ?? []; @endphp
                                @forelse($images as $imgIndex => $img)
                                    <div class="gallery-image mb-2">
                                        <input type="file" class="form-control"
                                               name="{{ $parametar }}[tabs][{{ $tabIndex }}][galleries][{{ $galleryIndex }}][images][{{ $imgIndex }}]">
                                        @if(!empty($img))
                                            <img src="{{ asset('storage/' . $img) }}" class="img-thumbnail mt-1" width="120">
                                        @endif
                                        <button type="button" class="btn btn-danger btn-sm remove-image">Remove Image</button>
                                    </div>
                                @empty
                                    <div class="gallery-image mb-2">
                                        <input type="file" class="form-control"
                                               name="{{ $parametar }}[tabs][{{ $tabIndex }}][galleries][{{ $galleryIndex }}][images][0]">
                                        <button type="button" class="btn btn-danger btn-sm remove-image">Remove Image</button>
                                    </div>
                                @endforelse
                            </div>

                            <button type="button" class="btn btn-primary btn-sm add-image" data-tab="{{ $tabIndex }}" data-gallery="{{ $galleryIndex }}">+ Add Image</button>
                            <hr>
                            <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove Gallery</button>
                        </div>
                    @empty
                        <div class="infra-gallery border p-3 mb-3">
                            <div class="mb-2">
                                <label>Gallery Name</label>
                                <input type="text" class="form-control"
                                       name="{{ $parametar }}[tabs][0][galleries][0][name]">
                            </div>

                            <div class="gallery-images">
                                <div class="gallery-image mb-2">
                                    <input type="file" class="form-control"
                                           name="{{ $parametar }}[tabs][0][galleries][0][images][0]">
                                    <button type="button" class="btn btn-danger btn-sm remove-image">Remove Image</button>
                                </div>
                            </div>

                            <button type="button" class="btn btn-primary btn-sm add-image" data-tab="0" data-gallery="0">+ Add Image</button>
                            <hr>
                            <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove Gallery</button>
                        </div>
                    @endforelse
                </div>

                <button type="button" class="btn btn-success btn-sm add-gallery" data-tab="{{ $tabIndex }}">+ Add Gallery</button>
                <hr>
                <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
            </div>
        @empty
            {{-- Default Tab --}}
            <div class="infra-tab border p-3 mb-4">
                <h5>Tab 1</h5>

                <div class="mb-3">
                    <label>Tab Name</label>
                    <input type="text" class="form-control" name="{{ $parametar }}[tabs][0][name]">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea class="form-control" name="{{ $parametar }}[tabs][0][description]"></textarea>
                </div>

                <hr>
                <h6>Gallery Section</h6>
                <div class="infra-galleries">
                    <div class="infra-gallery border p-3 mb-3">
                        <div class="mb-2">
                            <label>Gallery Name</label>
                            <input type="text" class="form-control" name="{{ $parametar }}[tabs][0][galleries][0][name]">
                        </div>

                        <div class="gallery-images">
                            <div class="gallery-image mb-2">
                                <input type="file" class="form-control" name="{{ $parametar }}[tabs][0][galleries][0][images][0]">
                                <button type="button" class="btn btn-danger btn-sm remove-image">Remove Image</button>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary btn-sm add-image" data-tab="0" data-gallery="0">+ Add Image</button>
                        <hr>
                        <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove Gallery</button>
                    </div>
                </div>

                <button type="button" class="btn btn-success btn-sm add-gallery" data-tab="0">+ Add Gallery</button>
                <hr>
                <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
            </div>
        @endforelse
    </div>

    <button type="button" class="btn btn-primary btn-sm" id="add-infra-tab">+ Add Tab</button>
</div>



<script>
document.addEventListener("DOMContentLoaded", function () {

    // Add Tab
    document.getElementById("add-infra-tab").addEventListener("click", function () {
        let wrapper = document.getElementById("infra-tabs-wrapper");
        let index = wrapper.querySelectorAll(".infra-tab").length;

        let template = `
        <div class="infra-tab border p-3 mb-4">
            <h5>Tab ${index + 1}</h5>

            <div class="mb-3">
                <label>Tab Name</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][${index}][name]">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" name="{{ $parametar }}[tabs][${index}][description]"></textarea>
            </div>

            <hr>
            <h6>Gallery Section</h6>
            <div class="infra-galleries">
                <div class="infra-gallery border p-3 mb-3">
                    <div class="mb-2">
                        <label>Gallery Name</label>
                        <input type="text" class="form-control" name="{{ $parametar }}[tabs][${index}][galleries][0][name]">
                    </div>

                    <div class="gallery-images">
                        <div class="gallery-image mb-2">
                            <input type="file" class="form-control" name="{{ $parametar }}[tabs][${index}][galleries][0][images][0]">
                            <button type="button" class="btn btn-danger btn-sm remove-image">Remove Image</button>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm add-image" data-tab="${index}" data-gallery="0">+ Add Image</button>
                    <hr>
                    <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove Gallery</button>
                </div>
            </div>

            <button type="button" class="btn btn-success btn-sm add-gallery" data-tab="${index}">+ Add Gallery</button>
            <hr>
            <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
        </div>`;

        wrapper.insertAdjacentHTML("beforeend", template);
    });

    // Delegated events
    document.addEventListener("click", function (e) {

        // Remove Tab (flag + hide)
        if (e.target.classList.contains("remove-tab")) {
            const tab = e.target.closest(".infra-tab");
            if (!tab) return;
            const tIndex = Array.from(document.querySelectorAll('.infra-tab')).indexOf(tab);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][remove]";
            hidden.value = '1';
            tab.appendChild(hidden);
            tab.style.display = 'none';
        }

        // Add Gallery
        if (e.target.classList.contains("add-gallery")) {
            let tabIndex = e.target.getAttribute("data-tab");
            let galleryWrapper = e.target.closest(".infra-tab").querySelector(".infra-galleries");
            let galleryIndex = galleryWrapper.querySelectorAll(".infra-gallery").length;

            let galleryTemplate = `
            <div class="infra-gallery border p-3 mb-3">
                <div class="mb-2">
                    <label>Gallery Name</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[tabs][${tabIndex}][galleries][${galleryIndex}][name]">
                </div>

                <div class="gallery-images">
                    <div class="gallery-image mb-2">
                        <input type="file" class="form-control"
                               name="{{ $parametar }}[tabs][${tabIndex}][galleries][${galleryIndex}][images][0]">
                        <button type="button" class="btn btn-danger btn-sm remove-image">Remove Image</button>
                    </div>
                </div>

                <button type="button" class="btn btn-primary btn-sm add-image" data-tab="${tabIndex}" data-gallery="${galleryIndex}">+ Add Image</button>
                <hr>
                <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove Gallery</button>
            </div>`;

            galleryWrapper.insertAdjacentHTML("beforeend", galleryTemplate);
        }

        // Remove Gallery (flag + hide)
        if (e.target.classList.contains("remove-gallery")) {
            const gal = e.target.closest(".infra-gallery");
            if (!gal) return;
            const tab = e.target.closest('.infra-tab');
            const tIndex = Array.from(document.querySelectorAll('.infra-tab')).indexOf(tab);
            const gIndex = Array.from(tab.querySelectorAll('.infra-gallery')).indexOf(gal);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][galleries]["+gIndex+"][remove]";
            hidden.value = '1';
            gal.appendChild(hidden);
            gal.style.display = 'none';
        }

        // Add Image
        if (e.target.classList.contains("add-image")) {
            let tabIndex = e.target.getAttribute("data-tab");
            let galleryIndex = e.target.getAttribute("data-gallery");
            let imageWrapper = e.target.closest(".infra-gallery").querySelector(".gallery-images");
            let imageIndex = imageWrapper.querySelectorAll(".gallery-image").length;

            let imgTemplate = `
            <div class="gallery-image mb-2">
                <input type="file" class="form-control"
                       name="{{ $parametar }}[tabs][${tabIndex}][galleries][${galleryIndex}][images][${imageIndex}]">
                <button type="button" class="btn btn-danger btn-sm remove-image">Remove Image</button>
            </div>`;

            imageWrapper.insertAdjacentHTML("beforeend", imgTemplate);
        }

        // Remove Image (mark for backend and hide visually)
        if (e.target.classList.contains("remove-image")) {
            const imageItem = e.target.closest(".gallery-image");
            if (!imageItem) return;
            const fileInput = imageItem.querySelector('input[type="file"]');
            if (fileInput) {
                const name = fileInput.getAttribute('name');
                if (name) {
                    // Convert [images][i] -> [images][i][remove]
                    const removeName = name + "[remove]".replace('[file]','');
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = name.replace(/\]$/, "][remove]");
                    hidden.value = '1';
                    imageItem.appendChild(hidden);
                }
            }
            imageItem.style.display = 'none';
        }
    });
});
</script>

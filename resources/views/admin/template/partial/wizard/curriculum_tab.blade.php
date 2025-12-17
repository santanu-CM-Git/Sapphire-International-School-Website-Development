<div id="tabs-wrapper">
    @php $tabs = $page->content[$parametar]['tabs'] ?? []; @endphp

    @foreach($tabs as $t => $tab)
        <div class="tab-item border p-3 mb-4">
            <h5>Tab {{ $t+1 }}</h5>

            {{-- Tab Name --}}
            <div class="mb-2">
                <label>Tab Name</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[tabs][{{ $t }}][name]"
                       value="{{ $tab['name'] ?? '' }}">
            </div>

            {{-- Tab Contents --}}
            <div class="contents-wrapper">
                @foreach(($tab['contents'] ?? []) as $c => $content)
                    <div class="content-item border p-2 mb-3">
                        <label>Heading</label>
                        <input type="text" class="form-control mb-1"
                               name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][heading]"
                               value="{{ $content['heading'] ?? '' }}">

                        <label>Heading Icon</label>
                        <input type="file" class="form-control mb-1"
                               name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][icon]"
                               accept="image/*">
                        @if(!empty($content['icon']))
                            <img src="{{ asset('storage/'.$content['icon']) }}"
                                 class="img-fluid mt-1" style="max-height:50px;">
                        @endif

                        <label>Description</label>
                        <textarea class="form-control mb-2"
                                  name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][description]">{{ $content['description'] ?? '' }}</textarea>

                        {{-- Points Section --}}
                        <label>Points</label>
                        <div class="points-wrapper mb-2">
                            @foreach(($content['points'] ?? []) as $p => $point)
                                <div class="point-item d-flex mb-2">
                                    <input type="text" class="form-control me-2"
                                           name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][points][{{ $p }}]"
                                           value="{{ $point }}">
                                    <button type="button" class="btn btn-danger btn-sm remove-point">x</button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-success btn-sm add-point mb-2">+ Add Point</button>

                        <div class="mb-2">
                            <label>Image</label>
                            <input type="file" class="form-control"
                                   name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][image]"
                                   accept="image/*">
                            @if(!empty($content['image']))
                                <img src="{{ asset('storage/'.$content['image']) }}"
                                     class="img-fluid mt-1" style="max-height:120px;">
                            @endif
                        </div>

                        <label>Image Position</label>
                        <select class="form-control mb-1"
                                name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][image_position]">
                            <option value="left" {{ ($content['image_position'] ?? '')=='left'?'selected':'' }}>Left</option>
                            <option value="right" {{ ($content['image_position'] ?? '')=='right'?'selected':'' }}>Right</option>
                        </select>

                        <label>Background Color?</label>
                        <select class="form-control mb-2"
                                name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][bg_color]">
                            <option value="no" {{ ($content['bg_color'] ?? '')=='no'?'selected':'' }}>No</option>
                            <option value="yes" {{ ($content['bg_color'] ?? '')=='yes'?'selected':'' }}>Yes</option>
                        </select>

                        <button type="button" class="btn btn-danger btn-sm remove-content">Remove Content</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-success btn-sm add-content">+ Add Content</button>

            {{-- Gallery Section --}}
            <div class="gallery-wrapper mt-3 border p-2">
                <label>Enable Gallery?</label>
                <select class="form-control mb-2"
                        name="{{ $parametar }}[tabs][{{ $t }}][gallery][enable]">
                    <option value="no" {{ ($tab['gallery']['enable'] ?? '')=='no'?'selected':'' }}>No</option>
                    <option value="yes" {{ ($tab['gallery']['enable'] ?? '')=='yes'?'selected':'' }}>Yes</option>
                </select>

                <label>Gallery Heading</label>
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[tabs][{{ $t }}][gallery][heading]"
                       value="{{ $tab['gallery']['heading'] ?? '' }}">

                <div class="gallery-items-wrapper">
                    @foreach(($tab['gallery']['items'] ?? []) as $g => $gallery)
                        <div class="gallery-item border p-2 mb-2">
                            <label>Image</label>
                            <input type="file" class="form-control"
                                   name="{{ $parametar }}[tabs][{{ $t }}][gallery][items][{{ $g }}][image]"
                                   accept="image/*">
                            @if(!empty($gallery['image']))
                                <img src="{{ asset('storage/'.$gallery['image']) }}"
                                     class="img-fluid mt-1" style="max-height:120px;">
                            @endif

                            <label>Title</label>
                            <input type="text" class="form-control mb-1"
                                   name="{{ $parametar }}[tabs][{{ $t }}][gallery][items][{{ $g }}][title]"
                                   value="{{ $gallery['title'] ?? '' }}">

                            <button type="button" class="btn btn-danger btn-sm remove-gallery-item">Remove</button>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success btn-sm add-gallery-item">+ Add Gallery Item</button>
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-tab mt-3">Remove Tab</button>
        </div>
    @endforeach
</div>

<button type="button" class="btn btn-primary btn-sm mt-3" id="add-tab">+ Add Tab</button>


{{-- ======================== SCRIPT ======================== --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let tabIndex = {{ count($tabs) ?? 0 }};

    document.body.addEventListener("click", function(e) {

        // ========================
        // Add Tab
        // ========================
        if (e.target.id === "add-tab") {
            let wrapper = document.getElementById("tabs-wrapper");
            let div = document.createElement("div");
            div.classList.add("tab-item","border","p-3","mb-4");
            div.innerHTML = `
                <h5>Tab ${tabIndex+1}</h5>
                <div class="mb-2">
                    <label>Tab Name</label>
                    <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][name]">
                </div>

                <div class="contents-wrapper"></div>
                <button type="button" class="btn btn-success btn-sm add-content">+ Add Content</button>

                <div class="gallery-wrapper mt-3 border p-2">
                    <label>Enable Gallery?</label>
                    <select class="form-control mb-2" name="{{ $parametar }}[tabs][${tabIndex}][gallery][enable]">
                        <option value="no">No</option>
                        <option value="yes">Yes</option>
                    </select>
                    <label>Gallery Heading</label>
                    <input type="text" class="form-control mb-2" name="{{ $parametar }}[tabs][${tabIndex}][gallery][heading]">
                    <div class="gallery-items-wrapper"></div>
                    <button type="button" class="btn btn-success btn-sm add-gallery-item">+ Add Gallery Item</button>
                </div>

                <button type="button" class="btn btn-danger btn-sm remove-tab mt-3">Remove Tab</button>
            `;
            wrapper.appendChild(div);
            tabIndex++;
        }

        // Remove Tab (flag + hide)
        if (e.target.classList.contains("remove-tab")) {
            const tab = e.target.closest(".tab-item");
            if (!tab) return;
            const tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][remove]";
            hidden.value = '1';
            tab.appendChild(hidden);
            tab.style.display = 'none';
        }

        // ========================
        // Add Content
        // ========================
        if (e.target.classList.contains("add-content")) {
            let tab = e.target.closest(".tab-item");
            let wrapper = tab.querySelector(".contents-wrapper");
            let tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            let cIndex = wrapper.querySelectorAll(".content-item").length;

            let div = document.createElement("div");
            div.classList.add("content-item","border","p-2","mb-2");
            div.innerHTML = `
                <label>Heading</label>
                <input type="text" class="form-control mb-1"
                       name="{{ $parametar }}[tabs][${tIndex}][contents][${cIndex}][heading]">

                <label>Heading Icon</label>
                <input type="file" class="form-control mb-1"
                       name="{{ $parametar }}[tabs][${tIndex}][contents][${cIndex}][icon]" accept="image/*">

                <label>Description</label>
                <textarea class="form-control mb-2"
                          name="{{ $parametar }}[tabs][${tIndex}][contents][${cIndex}][description]"></textarea>

                <label>Points</label>
                <div class="points-wrapper mb-2"></div>
                <button type="button" class="btn btn-success btn-sm add-point mb-2">+ Add Point</button>

                <label>Image</label>
                <input type="file" class="form-control mb-1"
                       name="{{ $parametar }}[tabs][${tIndex}][contents][${cIndex}][image]" accept="image/*">

                <label>Image Position</label>
                <select class="form-control mb-1"
                        name="{{ $parametar }}[tabs][${tIndex}][contents][${cIndex}][image_position]">
                    <option value="left">Left</option>
                    <option value="right">Right</option>
                </select>

                <label>Background Color?</label>
                <select class="form-control mb-2"
                        name="{{ $parametar }}[tabs][${tIndex}][contents][${cIndex}][bg_color]">
                    <option value="no">No</option>
                    <option value="yes">Yes</option>
                </select>

                <button type="button" class="btn btn-danger btn-sm remove-content">Remove Content</button>
            `;
            wrapper.appendChild(div);
        }

        // Remove Content (flag + hide)
        if (e.target.classList.contains("remove-content")) {
            const content = e.target.closest(".content-item");
            if (!content) return;
            const tab = e.target.closest(".tab-item");
            const tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            const cIndex = Array.from(tab.querySelectorAll('.content-item')).indexOf(content);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][contents]["+cIndex+"][remove]";
            hidden.value = '1';
            content.appendChild(hidden);
            content.style.display = 'none';
        }

        // ========================
        // Add Point
        // ========================
        if (e.target.classList.contains("add-point")) {
            let content = e.target.closest(".content-item");
            let wrapper = content.querySelector(".points-wrapper");
            let tab = e.target.closest(".tab-item");
            let tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            let cIndex = Array.from(tab.querySelectorAll(".content-item")).indexOf(content);
            let pIndex = wrapper.querySelectorAll(".point-item").length;

            let div = document.createElement("div");
            div.classList.add("point-item","d-flex","mb-2");
            div.innerHTML = `
                <input type="text" class="form-control me-2"
                       name="{{ $parametar }}[tabs][${tIndex}][contents][${cIndex}][points][${pIndex}]">
                <button type="button" class="btn btn-danger btn-sm remove-point">x</button>
            `;
            wrapper.appendChild(div);
        }

        // Remove Point (flag + hide)
        if (e.target.classList.contains("remove-point")) {
            const point = e.target.closest(".point-item");
            if (!point) return;
            const tab = e.target.closest(".tab-item");
            const content = e.target.closest(".content-item");
            const tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            const cIndex = Array.from(tab.querySelectorAll('.content-item')).indexOf(content);
            const pIndex = Array.from(content.querySelectorAll('.point-item')).indexOf(point);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][contents]["+cIndex+"][points]["+pIndex+"][remove]";
            hidden.value = '1';
            point.appendChild(hidden);
            point.style.display = 'none';
        }

        // ========================
        // Add Gallery Item
        // ========================
        if (e.target.classList.contains("add-gallery-item")) {
            let tab = e.target.closest(".tab-item");
            let wrapper = tab.querySelector(".gallery-items-wrapper");
            let tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            let gIndex = wrapper.querySelectorAll(".gallery-item").length;

            let div = document.createElement("div");
            div.classList.add("gallery-item","border","p-2","mb-2");
            div.innerHTML = `
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[tabs][${tIndex}][gallery][items][${gIndex}][image]" accept="image/*">

                <label>Title</label>
                <input type="text" class="form-control mb-1"
                       name="{{ $parametar }}[tabs][${tIndex}][gallery][items][${gIndex}][title]">

                <button type="button" class="btn btn-danger btn-sm remove-gallery-item">Remove</button>
            `;
            wrapper.appendChild(div);
        }

        // Remove Gallery Item (flag + hide)
        if (e.target.classList.contains("remove-gallery-item")) {
            const gi = e.target.closest(".gallery-item");
            if (!gi) return;
            const tab = e.target.closest(".tab-item");
            const tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            const gIndex = Array.from(tab.querySelectorAll('.gallery-item')).indexOf(gi);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][gallery][items]["+gIndex+"][remove]";
            hidden.value = '1';
            gi.appendChild(hidden);
            gi.style.display = 'none';
        }
    });
});
</script>

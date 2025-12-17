{{-- SAFETY & SECURITY --}}
<div class="mb-3">
    <label>Heading</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[heading]"
           value="{{ $page->content[$parametar]['heading'] ?? '' }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea class="form-control"
              name="{{ $parametar }}[description]">{{ $page->content[$parametar]['description'] ?? '' }}</textarea>
</div>

<div class="mb-3">
    <label>Video URL</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[video_url]"
           value="{{ $page->content[$parametar]['video_url'] ?? '' }}">
</div>

<div class="mb-3">
    <label>Video Overlay Image</label>
    <input type="file" class="form-control"
           name="{{ $parametar }}[video_overlay]">
    @if(!empty($page->content[$parametar]['video_overlay']))
        <div class="mt-2">
            <img src="{{ asset('storage/' . $page->content[$parametar]['video_overlay']) }}" alt="Overlay" style="max-width:200px;">
        </div>
    @endif
</div>

<div class="mb-3">
    <label>Gallery Heading</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[gallery_heading]"
           value="{{ $page->content[$parametar]['gallery_heading'] ?? '' }}">
</div>

<hr>
<h4>Gallery Items (Image + Title)</h4>

<div id="gallery-items-wrapper">
    @php
        $galleryItems = $page->content[$parametar]['gallery'] ?? [];
    @endphp

    @forelse($galleryItems as $i => $gallery)
        <div class="gallery-item border p-3 mb-3">
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[gallery][{{ $i }}][image]">
                @if(!empty($gallery['image']))
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $gallery['image']) }}" alt="Gallery Image" style="max-width:150px;">
                    </div>
                @endif
            </div>
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[gallery][{{ $i }}][title]"
                       value="{{ $gallery['title'] ?? '' }}">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove</button>
        </div>
    @empty
        <div class="gallery-item border p-3 mb-3">
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[gallery][0][image]">
            </div>
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[gallery][0][title]">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove</button>
        </div>
    @endforelse
</div>

<button type="button" class="btn btn-primary btn-sm" id="add-gallery-item">+ Add Gallery Item</button>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let galleryIndex = {{ isset($galleryItems) ? count($galleryItems) : 1 }};

    document.getElementById('add-gallery-item').addEventListener('click', function () {
        let wrapper = document.getElementById('gallery-items-wrapper');
        let div = document.createElement('div');
        div.classList.add('gallery-item', 'border', 'p-3', 'mb-3');
        div.innerHTML = `
            <div class="mb-2">
                <label>Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[gallery][${galleryIndex}][image]">
            </div>
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[gallery][${galleryIndex}][title]">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-gallery">Remove</button>
        `;
        wrapper.appendChild(div);
        galleryIndex++;
    });

    document.getElementById('gallery-items-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-gallery')) {
            const item = e.target.closest('.gallery-item');
            if (!item) return;
            const fileInput = item.querySelector('input[type="file"][name^="{{ $parametar }}[gallery]"]');
            if (fileInput) {
                const name = fileInput.getAttribute('name');
                const match = name.match(/\[gallery\]\[(\d+)\]/);
                if (match) {
                    const idx = match[1];
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = "{{ $parametar }}[gallery]["+idx+"][remove]";
                    hidden.value = '1';
                    item.appendChild(hidden);
                }
            }
            item.style.display = 'none';
        }
    });
});
</script>
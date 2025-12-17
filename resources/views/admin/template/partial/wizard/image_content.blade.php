<div class="mb-3">
    <label>Image</label>
    <input type="file" name="{{ $parametar }}[image]" class="form-control">
    @if(isset($page->content[$parametar]['image']) && !empty($page->content[$parametar]['image']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Image:</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $page->content[$parametar]['image']) }}"
                     alt="Current {{ $parametar }} image"
                     class="img-thumbnail"
                     style="max-width: 200px; max-height: 150px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>


<div class="mb-3">
    <label>Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control"
        value="{{ old('$parametar.title', $page->content[$parametar]['title'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="{{ $parametar }}[description]" class="form-control">{{ old("$parametar.description", $page->content[$parametar]['description'] ?? '') }}</textarea>
</div>




{{-- DYNAMIC LABELS --}}
<div class="mb-3">
    <label>Labels (Icon + Title + Description)</label>
    <div id="labels-wrapper-{{ $parametar }}">
        @php
            $labels = old("$parametar.labels", $page->content[$parametar]['labels'] ?? []);
        @endphp

        @forelse($labels as $index => $label)
            <div class="label-item border p-3 mb-2">
                <div class="mb-2">
                    <label>Label Icon</label>
                    <input type="file" class="form-control" name="{{ $parametar }}[labels][{{ $index }}][icon]">
                    @if(!empty($label['icon']))
                        <div class="mt-2">
                            <label class="form-label text-muted">Current Icon:</label>
                            <img src="{{ asset('storage/' . $label['icon']) }}" alt="icon" class="img-thumbnail" style="width:40px; height:40px; object-fit: cover;">
                        </div>
                    @endif
                </div>
                <div class="mb-2">
                    <label>Label Title</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[labels][{{ $index }}][title]"
                           value="{{ $label['title'] ?? '' }}">
                </div>
                <div class="mb-2">
                    <label>Label Description</label>
                    <textarea class="form-control"
                              name="{{ $parametar }}[labels][{{ $index }}][desc]">{{ $label['desc'] ?? '' }}</textarea>
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-label">Remove</button>
            </div>
        @empty
            <div class="label-item border p-3 mb-2">
                <div class="mb-2">
                    <label>Label Icon</label>
                    <input type="file" class="form-control" name="{{ $parametar }}[labels][0][icon]">
                </div>
                <div class="mb-2">
                    <label>Label Title</label>
                    <input type="text" class="form-control" name="{{ $parametar }}[labels][0][title]">
                </div>
                <div class="mb-2">
                    <label>Label Description</label>
                    <textarea class="form-control" name="{{ $parametar }}[labels][0][desc]"></textarea>
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-label">Remove</button>
            </div>
        @endforelse
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="add-label-{{ $parametar }}">+ Add Label</button>
</div>


{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrapperId = 'labels-wrapper-{{ $parametar }}';
    const addBtnId = 'add-label-{{ $parametar }}';
    let labelIndex = {{ isset($labels) ? count($labels) : 1 }};

    const addBtn = document.getElementById(addBtnId);
    if (addBtn) {
        addBtn.addEventListener('click', function () {
            const wrapper = document.getElementById(wrapperId);
            if (!wrapper) return;
            const div = document.createElement('div');
            div.classList.add('label-item', 'border', 'p-3', 'mb-2');
            div.innerHTML = `
                <div class="mb-2">
                    <label>Label Icon</label>
                    <input type="file" class="form-control" name="{{ $parametar }}[labels][${labelIndex}][icon]">
                </div>
                <div class="mb-2">
                    <label>Label Title</label>
                    <input type="text" class="form-control" name="{{ $parametar }}[labels][${labelIndex}][title]">
                </div>
                <div class="mb-2">
                    <label>Label Description</label>
                    <textarea class="form-control" name="{{ $parametar }}[labels][${labelIndex}][desc]"></textarea>
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-label">Remove</button>
            `;
            wrapper.appendChild(div);
            labelIndex++;
        });
    }

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-label')) {
            const item = e.target.closest('.label-item');
            if (!item) return;
            const anyInput = item.querySelector('input[name^="{{ $parametar }}[labels]"]');
            if (anyInput) {
                const name = anyInput.getAttribute('name');
                const match = name.match(/\[labels\]\[(\d+)\]/);
                if (match) {
                    const idx = match[1];
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = "{{ $parametar }}[labels]["+idx+"][remove]";
                    hidden.value = '1';
                    item.appendChild(hidden);
                }
            }
            item.style.display = 'none';
        }
    });
});
</script>

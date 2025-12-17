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
    <label>Section Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control"
           value="{{ old("$parametar.title", $page->content[$parametar]['title'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Section Description</label>
    <textarea name="{{ $parametar }}[description]" class="form-control">{{ old("$parametar.description", $page->content[$parametar]['description'] ?? '') }}</textarea>
</div>

{{-- Dynamic Core Values --}}
<div class="mb-3">
    <label>Core Values (Icon + Title)</label>
    <div id="core-values-wrapper">

        @php
            $values = old("$parametar.values", $page->content[$parametar]['values'] ?? []);
        @endphp

        @forelse($values as $i => $value)
            <div class="core-value-item border p-3 mb-2">
                <div class="mb-2">
                    <label>Icon</label>
                    <input type="file" class="form-control" name="{{ $parametar }}[values][{{ $i }}][icon]">
                    @if(!empty($value['icon']))
                        <div class="mt-2">
                            <label class="form-label text-muted">Current Icon:</label>
                            <img src="{{ asset('storage/' . $value['icon']) }}" alt="icon" class="img-thumbnail" style="width:40px; height:40px; object-fit: cover;">
                        </div>
                    @endif
                </div>
                <div class="mb-2">
                    <label>Title</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[values][{{ $i }}][title]"
                           value="{{ $value['title'] ?? '' }}">
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-value">Remove</button>
            </div>
        @empty
            <div class="core-value-item border p-3 mb-2">
                <div class="mb-2">
                    <label>Icon</label>
                    <input type="file" class="form-control" name="{{ $parametar }}[values][0][icon]">
                </div>
                <div class="mb-2">
                    <label>Title</label>
                    <input type="text" class="form-control" name="{{ $parametar }}[values][0][title]">
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-value">Remove</button>
            </div>
        @endforelse
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="add-value">+ Add Core Value</button>
</div>


{{-- Script --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let valueIndex = {{ isset($values) ? count($values) : 1 }};

    document.getElementById('add-value').addEventListener('click', function () {
        let wrapper = document.getElementById('core-values-wrapper');
        let div = document.createElement('div');
        div.classList.add('core-value-item', 'border', 'p-3', 'mb-2');
        div.innerHTML = `
            <div class="mb-2">
                <label>Icon</label>
                <input type="file" class="form-control" name="{{ $parametar }}[values][${valueIndex}][icon]">
            </div>
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control" name="{{ $parametar }}[values][${valueIndex}][title]">
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-value">Remove</button>
        `;
        wrapper.appendChild(div);
        valueIndex++;
    });

    document.getElementById('core-values-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-value')) {
            const item = e.target.closest('.core-value-item');
            if (!item) return;
            const anyInput = item.querySelector('input[name^="{{ $parametar }}[values]"]');
            if (anyInput) {
                const name = anyInput.getAttribute('name');
                // Extract index between [values][X]
                const match = name.match(/\[values\]\[(\d+)\]/);
                if (match) {
                    const idx = match[1];
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = "{{ $parametar }}[values]["+idx+"][remove]";
                    hidden.value = '1';
                    item.appendChild(hidden);
                }
            }
            item.style.display = 'none';
        }
    });
});
</script>

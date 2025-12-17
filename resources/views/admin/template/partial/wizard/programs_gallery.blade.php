<div class="mb-3">
    <label>Section Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control" value="{{ $page->content[$parametar]['title'] ?? '' }}">
</div>

<div class="mb-3">
    <label>Section Description</label>
    <textarea name="{{ $parametar }}[description]" class="form-control">{{ $page->content[$parametar]['description'] ?? '' }}</textarea>
</div>

@php
    $items = $page->content[$parametar]['items'] ?? [];
    $count = max(count($items), 1);
@endphp

<div id="{{ $parametar }}-items-wrapper">
    @for ($i = 0; $i < $count; $i++)
        <div class="border p-3 mb-3 {{ $parametar }}-item">
            <h6>Program {{ $i + 1 }}</h6>

            <div class="mb-3">
                <label>Title</label>
                <input type="text" class="form-control" name="{{ $parametar }}[items][{{ $i }}][title]" value="{{ $items[$i]['title'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Years</label>
                <input type="text" class="form-control" name="{{ $parametar }}[items][{{ $i }}][years]" value="{{ $items[$i]['years'] ?? '' }}" placeholder="e.g., 2019-2021">
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" class="form-control" name="{{ $parametar }}[items][{{ $i }}][image]">
                @if (!empty($items[$i]['image']))
                    <div class="mt-2">
                        <label class="form-label text-muted">Current Image:</label>
                        <img src="{{ asset('storage/' . $items[$i]['image']) }}" class="img-thumbnail" style="max-width: 200px; max-height: 150px; object-fit: cover;">
                        <input type="hidden" name="{{ $parametar }}[items][{{ $i }}][existing_image]" value="{{ $items[$i]['image'] }}">
                    </div>
                @endif
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-item">Remove</button>
        </div>
    @endfor
</div>

<button type="button" class="btn btn-primary btn-sm" id="{{ $parametar }}-add-item">+ Add Program</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('{{ $parametar }}-items-wrapper');
    let index = wrapper.querySelectorAll('.{{ $parametar }}-item').length;

    document.getElementById('{{ $parametar }}-add-item').addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'border p-3 mb-3 {{ $parametar }}-item';
        div.innerHTML = `
            <h6>Program ${index + 1}</h6>
            <div class=\"mb-3\">
                <label>Title</label>
                <input type=\"text\" class=\"form-control\" name=\"{{ $parametar }}[items][${index}][title]\">
            </div>
            <div class=\"mb-3\">
                <label>Years</label>
                <input type=\"text\" class=\"form-control\" name=\"{{ $parametar }}[items][${index}][years]\" placeholder=\"e.g., 2019-2021\">
            </div>
            <div class=\"mb-3\">
                <label>Image</label>
                <input type=\"file\" class=\"form-control\" name=\"{{ $parametar }}[items][${index}][image]\">
            </div>
            <button type=\"button\" class=\"btn btn-danger btn-sm remove-item\">Remove</button>
        `;
        wrapper.appendChild(div);
        index++;
    });

    wrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.{{ $parametar }}-item').remove();
        }
    });
});
</script>



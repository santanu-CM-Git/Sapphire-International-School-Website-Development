<div class="mb-3">
    <label>Section Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control" value="{{ $page->content[$parametar]['title'] ?? '' }}">
</div>

<div class="mb-3">
    <label>Section Description</label>
    <textarea name="{{ $parametar }}[description]" class="form-control">{{ $page->content[$parametar]['description'] ?? '' }}</textarea>
</div>

@php
    $counters = $page->content[$parametar]['counters'] ?? [];
    $count = max(count($counters), 3);
@endphp

<div id="{{ $parametar }}-counters-wrapper">
    @for ($i = 0; $i < $count; $i++)
        <div class="border p-3 mb-3 {{ $parametar }}-counter-item">
            <h6>Counter {{ $i + 1 }}</h6>

            <div class="mb-3">
                <label>Counter Head</label>
                <input type="text" class="form-control" name="{{ $parametar }}[counters][{{ $i }}][head]" value="{{ $counters[$i]['head'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Counter Title</label>
                <input type="text" class="form-control" name="{{ $parametar }}[counters][{{ $i }}][title]" value="{{ $counters[$i]['title'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Counter Description</label>
                <textarea class="form-control" name="{{ $parametar }}[counters][{{ $i }}][description]">{{ $counters[$i]['description'] ?? '' }}</textarea>
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-counter">Remove</button>
        </div>
    @endfor
</div>

<button type="button" class="btn btn-primary btn-sm" id="{{ $parametar }}-add-counter">+ Add Counter</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('{{ $parametar }}-counters-wrapper');
    let index = wrapper.querySelectorAll('.{{ $parametar }}-counter-item').length;

    document.getElementById('{{ $parametar }}-add-counter').addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'border p-3 mb-3 {{ $parametar }}-counter-item';
        div.innerHTML = `
            <h6>Counter ${index + 1}</h6>
            <div class=\"mb-3\">
                <label>Counter Head</label>
                <input type=\"text\" class=\"form-control\" name=\"{{ $parametar }}[counters][${index}][head]\">
            </div>
            <div class=\"mb-3\">
                <label>Counter Title</label>
                <input type=\"text\" class=\"form-control\" name=\"{{ $parametar }}[counters][${index}][title]\">
            </div>
            <div class=\"mb-3\">
                <label>Counter Description</label>
                <textarea class=\"form-control\" name=\"{{ $parametar }}[counters][${index}][description]\"></textarea>
            </div>
            <button type=\"button\" class=\"btn btn-danger btn-sm remove-counter\">Remove</button>
        `;
        wrapper.appendChild(div);
        index++;
    });

    wrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-counter')) {
            e.target.closest('.{{ $parametar }}-counter-item').remove();
        }
    });
});
</script>



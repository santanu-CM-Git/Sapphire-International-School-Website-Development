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
    $count = max(count($items), 3);
@endphp

<div id="{{ $parametar }}-items-wrapper">
    @for ($i = 0; $i < $count; $i++)
        <div class="border p-3 mb-3 {{ $parametar }}-item">
            <h6>Testimonial {{ $i + 1 }}</h6>

            <div class="mb-3">
                <label>Student Name</label>
                <input type="text" class="form-control" name="{{ $parametar }}[items][{{ $i }}][student_name]" value="{{ $items[$i]['student_name'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Father Name</label>
                <input type="text" class="form-control" name="{{ $parametar }}[items][{{ $i }}][father_name]" value="{{ $items[$i]['father_name'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Message</label>
                <textarea class="form-control" name="{{ $parametar }}[items][{{ $i }}][message]">{{ $items[$i]['message'] ?? '' }}</textarea>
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

<button type="button" class="btn btn-primary btn-sm" id="{{ $parametar }}-add-item">+ Add Testimonial</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('{{ $parametar }}-items-wrapper');
    let index = wrapper.querySelectorAll('.{{ $parametar }}-item').length;

    document.getElementById('{{ $parametar }}-add-item').addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'border p-3 mb-3 {{ $parametar }}-item';
        div.innerHTML = `
            <h6>Testimonial ${index + 1}</h6>
            <div class=\"mb-3\">
                <label>Student Name</label>
                <input type=\"text\" class=\"form-control\" name=\"{{ $parametar }}[items][${index}][student_name]\">
            </div>
            <div class=\"mb-3\">
                <label>Father Name</label>
                <input type=\"text\" class=\"form-control\" name=\"{{ $parametar }}[items][${index}][father_name]\">
            </div>
            <div class=\"mb-3\">
                <label>Message</label>
                <textarea class=\"form-control\" name=\"{{ $parametar }}[items][${index}][message]\"></textarea>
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



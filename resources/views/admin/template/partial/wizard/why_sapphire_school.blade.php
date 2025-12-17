{{-- Why Sapphire Section --}}
<div class="mb-3">
    <label>Heading</label>
    <input type="text" class="form-control"
           name="{{ $parametar }}[heading]"
           value="{{ old("$parametar.heading", $page->content[$parametar]['heading'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea class="form-control"
              name="{{ $parametar }}[description]">{{ old("$parametar.description", $page->content[$parametar]['description'] ?? '') }}</textarea>
</div>

<hr>
<h4>Items (3 Fixed)</h4>

@for($i=0; $i<3; $i++)
    <div class="item border p-3 mb-3">
        <h5>Item {{ $i+1 }}</h5>

        <div class="mb-2">
            <label>Title</label>
            <input type="text" class="form-control"
                   name="{{ $parametar }}[items][{{ $i }}][title]"
                   value="{{ old("$parametar.items.$i.title", $page->content[$parametar]['items'][$i]['title'] ?? '') }}">
        </div>

        <div class="mb-2">
            <label>Image</label>
            <input type="file" class="form-control"
                   name="{{ $parametar }}[items][{{ $i }}][image]">
            @if(!empty($page->content[$parametar]['items'][$i]['image']))
                <img src="{{ asset('storage/' . $page->content[$parametar]['items'][$i]['image']) }}" style="max-width:100px; margin-top:5px;">
                <input type="hidden" name="{{ $parametar }}[items][{{ $i }}][existing_image]" value="{{ $page->content[$parametar]['items'][$i]['image'] }}">
                <button type="button" class="btn btn-sm btn-danger mt-2 remove-item-image" data-target="{{ $parametar }}[items][{{ $i }}]">Remove Image</button>
            @endif
        </div>

        <div class="mb-2">
            <label>Link URL</label>
            <input type="url" class="form-control"
                   name="{{ $parametar }}[items][{{ $i }}][link]"
                   value="{{ old("$parametar.items.$i.link", $page->content[$parametar]['items'][$i]['link'] ?? '') }}">
        </div>
    </div>
@endfor

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-item-image')) {
            const base = e.target.getAttribute('data-target');
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = base + '[remove_image]';
            hidden.value = '1';
            e.target.parentElement.appendChild(hidden);
            e.target.previousElementSibling?.classList?.add('d-none');
            e.target.classList.add('d-none');
        }
    });
});
</script>


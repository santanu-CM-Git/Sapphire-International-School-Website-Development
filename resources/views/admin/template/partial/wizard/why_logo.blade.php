<div class="mb-3">
    <label>Logo</label>
    <input type="file" name="{{ $parametar }}[logo]" class="form-control">
    @if(isset($page->content[$parametar]['logo']) && !empty($page->content[$parametar]['logo']))
        <div class="mt-2">
            <label class="form-label text-muted">Current Logo:</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $page->content[$parametar]['logo']) }}"
                     alt="Current {{ $parametar }} logo"
                     class="img-thumbnail"
                     style="max-width: 200px; max-height: 150px; object-fit: cover;">
            </div>
        </div>
    @endif
</div>

<div class="mb-3">
    <label>Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control"
        value="{{ old("$parametar.title", $page->content[$parametar]['title'] ?? '') }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="{{ $parametar }}[description]" class="form-control">{{ old("$parametar.description", $page->content[$parametar]['description'] ?? '') }}</textarea>
</div>


{{-- WHY THIS LOGO (Dynamic fields) --}}
<div class="mb-3">
    <label>Why this logo?</label>
    <div id="why-logo-wrapper">
        @php
            $whyLogo = old("$parametar.why_logo", $page->content[$parametar]['why_logo'] ?? []);
        @endphp

        @forelse($whyLogo as $index => $item)
            <div class="why-logo-item border p-2 mb-2">
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[why_logo][{{ $index }}][title]"
                       value="{{ $item['title'] ?? '' }}" placeholder="Title">
                <textarea class="form-control mb-2"
                          name="{{ $parametar }}[why_logo][{{ $index }}][description]"
                          placeholder="Description">{{ $item['description'] ?? '' }}</textarea>
                <button type="button" class="btn btn-danger btn-sm remove-why-logo">Remove</button>
            </div>
        @empty
            <div class="why-logo-item border p-2 mb-2">
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[why_logo][0][title]" placeholder="Title">
                <textarea class="form-control mb-2"
                          name="{{ $parametar }}[why_logo][0][description]" placeholder="Description"></textarea>
                <button type="button" class="btn btn-danger btn-sm remove-why-logo">Remove</button>
            </div>
        @endforelse
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="add-why-logo">+ Add Item</button>
</div>


{{-- WHAT IT REPRESENTS (Dynamic checkboxes/texts) --}}
<div class="mb-3">
    <label>What it represents?</label>
    <div id="represents-wrapper">
        {{-- TEST ITEMS --}}
        <div class="represents-item border p-2 mb-2">
            <input type="text" class="form-control mb-2"
                   name="{{ $parametar }}[represents][0]" value="Test Item" placeholder="Enter text">
        </div>

        @php
            $represents = old("$parametar.represents", $page->content[$parametar]['represents'] ?? []);
        @endphp

        @forelse($represents as $index => $value)
            <div class="represents-item border p-2 mb-2">
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[represents][{{ $index }}]"
                       value="{{ $value }}" placeholder="Enter text">
                <button type="button" class="btn btn-danger btn-sm remove-represents">Remove</button>
            </div>
        @empty
            <div class="represents-item border p-2 mb-2">
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[represents][0]" value="Test Item 1" placeholder="Enter text">
                <button type="button" class="btn btn-danger btn-sm remove-represents">Remove</button>
            </div>
            <div class="represents-item border p-2 mb-2">
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[represents][1]" value="Test Item 2" placeholder="Enter text">
                <button type="button" class="btn btn-danger btn-sm remove-represents">Remove</button>
            </div>
        @endforelse
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="add-represents">+ Add Item</button>
</div>


{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    // WHY LOGO
    let whyIndex = {{ isset($whyLogo) ? count($whyLogo) : 1 }};
    document.getElementById('add-why-logo').addEventListener('click', function () {
        let wrapper = document.getElementById('why-logo-wrapper');
        let div = document.createElement('div');
        div.classList.add('why-logo-item', 'border', 'p-2', 'mb-2');
        div.innerHTML = `
            <input type="text" class="form-control mb-2" name="{{ $parametar }}[why_logo][${whyIndex}][title]" placeholder="Title">
            <textarea class="form-control mb-2" name="{{ $parametar }}[why_logo][${whyIndex}][description]" placeholder="Description"></textarea>
            <button type="button" class="btn btn-danger btn-sm remove-why-logo">Remove</button>
        `;
        wrapper.appendChild(div);
        whyIndex++;
    });

    document.getElementById('why-logo-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-why-logo')) {
            e.target.closest('.why-logo-item').remove();
        }
    });

    // REPRESENTS
    let repIndex = {{ isset($represents) ? count($represents) : 2 }};
    document.getElementById('add-represents').addEventListener('click', function () {
        let wrapper = document.getElementById('represents-wrapper');
        let div = document.createElement('div');
        div.classList.add('represents-item', 'border', 'p-2', 'mb-2');
        div.innerHTML = `
            <input type="text" class="form-control mb-2" name="{{ $parametar }}[represents][${repIndex}]" placeholder="Enter text">
            <button type="button" class="btn btn-danger btn-sm remove-represents">Remove</button>
        `;
        wrapper.appendChild(div);
        repIndex++;
    });

    document.getElementById('represents-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-represents')) {
            e.target.closest('.represents-item').remove();
        }
    });
});
</script>

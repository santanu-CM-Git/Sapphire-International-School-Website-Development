<div class="mb-3">
    <label>Section Title</label>
    <input type="text" name="education_facilities[title]" class="form-control"
        value="{{ $page->content['education_facilities']['title'] ?? '' }}">
</div>
<div class="mb-3">
    <label>Section Description</label>
    <textarea name="education_facilities[description]" class="form-control" rows="4">{{ $page->content['education_facilities']['description'] ?? '' }}</textarea>
</div>

<h5>Facilities (Icons + Labels)</h5>
@for ($i = 0; $i < 8; $i++)
    <div class="mb-2 border p-2">
        <label>Facility {{ $i + 1 }} Icon</label>
        <input type="file" name="education_facilities[facilities][{{ $i }}][icon]" class="form-control">
        @if(isset($page->content['education_facilities']['facilities'][$i]['icon']) && !empty($page->content['education_facilities']['facilities'][$i]['icon']))
            <div class="mt-2">
                <label class="form-label text-muted">Current Icon:</label>
                <div class="current-image-preview">
                    <img src="{{ asset('storage/' . $page->content['education_facilities']['facilities'][$i]['icon']) }}"
                         alt="Current facility icon"
                         class="img-thumbnail"
                         style="max-width: 100px; max-height: 100px; object-fit: cover;">
                </div>
                <input type="hidden"
                       name="education_facilities[facilities][{{ $i }}][existing_icon]"
                       value="{{ $page->content['education_facilities']['facilities'][$i]['icon'] }}">
            </div>
        @endif

        <label>Facility {{ $i + 1 }} Label</label>
        <input type="text" name="education_facilities[facilities][{{ $i }}][label]" class="form-control"
            value="{{ $page->content['education_facilities']['facilities'][$i]['label'] ?? '' }}">
    </div>
@endfor

<h5>Highlight Stats</h5>
@for ($i = 0; $i < 3; $i++)
    <div class="mb-2 border p-2">
        <label>Stat Number</label>
        <input type="text" name="education_facilities[stats][{{ $i }}][number]" class="form-control"
            value="{{ $page->content['education_facilities']['stats'][$i]['number'] ?? '' }}">

        <label>Stat Description</label>
        <textarea name="education_facilities[stats][{{ $i }}][description]" class="form-control" rows="2">{{ $page->content['education_facilities']['stats'][$i]['description'] ?? '' }}</textarea>
    </div>
@endfor

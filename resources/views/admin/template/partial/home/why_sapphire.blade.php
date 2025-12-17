<div class="mb-3">
    <label>Section Heading</label>
    <input type="text" name="why_sapphire[heading]" class="form-control"
        value="{{ $page->content['why_sapphire']['heading'] ?? 'Why Sapphire International School?' }}">
</div>

{{-- Feature Slides --}}
@for ($i = 0; $i < 4; $i++)
    <div class="border p-3 mb-3">
        <h6>Feature Box {{ $i + 1 }}</h6>

        <div class="mb-2">
            <label>Feature Number (e.g., 01, 02)</label>
            <input type="text" name="why_sapphire[features][{{ $i }}][number]"
                class="form-control"
                value="{{ $page->content['why_sapphire']['features'][$i]['number'] ?? '' }}">
        </div>

        <div class="mb-2">
            <label>Feature Title</label>
            <input type="text" name="why_sapphire[features][{{ $i }}][title]"
                class="form-control"
                value="{{ $page->content['why_sapphire']['features'][$i]['title'] ?? '' }}">
        </div>

        <div class="mb-2">
            <label>Description</label>
            <textarea name="why_sapphire[features][{{ $i }}][description]" class="form-control" rows="3">{{ $page->content['why_sapphire']['features'][$i]['description'] ?? '' }}</textarea>
        </div>

        <div class="mb-2">
            <label>Image</label>
            <input type="file" name="why_sapphire[features][{{ $i }}][image]"
                class="form-control">
            @if(isset($page->content['why_sapphire']['features'][$i]['image']) && !empty($page->content['why_sapphire']['features'][$i]['image']))
                <div class="mt-2">
                    <label class="form-label text-muted">Current Image:</label>
                    <div class="current-image-preview">
                        <img src="{{ asset('storage/' . $page->content['why_sapphire']['features'][$i]['image']) }}"
                             alt="Current feature image"
                             class="img-thumbnail"
                             style="max-width: 150px; max-height: 150px; object-fit: cover;">
                    </div>
                    <input type="hidden"
                           name="why_sapphire[features][{{ $i }}][existing_image]"
                           value="{{ $page->content['why_sapphire']['features'][$i]['image'] }}">
                </div>
            @endif
        </div>
    </div>
@endfor

<div id="curriculum">
    {{-- SECTION 13: Curriculum Section --}}
    <h4>Curriculum Section</h4>

    {{-- Section Title --}}
    <div class="mb-3">
        <label>Section Title</label>
        <input type="text" name="curriculum[title]" class="form-control"
            value="{{ $page->content['curriculum']['title'] ?? 'Our Curriculum: Nurturing Minds, Shaping Futures' }}">
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label>Main Description</label>
        <textarea name="curriculum[description]" class="form-control" rows="4">{{ $page->content['curriculum']['description'] ?? '' }}</textarea>
    </div>

    {{-- CTA Button --}}
    <div class="mb-3">
        <label>CTA Button Text</label>
        <input type="text" name="curriculum[cta_text]" class="form-control"
            value="{{ $page->content['curriculum']['cta_text'] ?? 'Admission Open 2025-2026' }}">
    </div>

    <div class="mb-3">
        <label>CTA Button Link</label>
        <input type="text" name="curriculum[cta_link]" class="form-control"
            value="{{ $page->content['curriculum']['cta_link'] ?? '' }}">
    </div>

    {{-- Curriculum Tabs & Cards --}}
    <h5>Curriculum Levels (Tabs + Cards)</h5>
    @for ($i = 0; $i < 4; $i++)
        <div class="border p-3 mb-3">
            <h6>Level {{ $i + 1 }}</h6>

            <div class="mb-2">
                <label>Tab Label (e.g., EYPL)</label>
                <input type="text" name="curriculum[levels][{{ $i }}][tab_label]"
                    class="form-control"
                    value="{{ $page->content['curriculum']['levels'][$i]['tab_label'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Tab Sub-label (e.g., Early Years to Grade II)</label>
                <input type="text" name="curriculum[levels][{{ $i }}][tab_sub]"
                    class="form-control"
                    value="{{ $page->content['curriculum']['levels'][$i]['tab_sub'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Card Heading (e.g., EYFS)</label>
                <input type="text" name="curriculum[levels][{{ $i }}][card_heading]"
                    class="form-control"
                    value="{{ $page->content['curriculum']['levels'][$i]['card_heading'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Age Group (e.g., 03 - 05 YEARS OLD)</label>
                <input type="text" name="curriculum[levels][{{ $i }}][age_range]"
                    class="form-control"
                    value="{{ $page->content['curriculum']['levels'][$i]['age_range'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Card Description</label>
                <textarea name="curriculum[levels][{{ $i }}][description]" class="form-control" rows="3">{{ $page->content['curriculum']['levels'][$i]['description'] ?? '' }}</textarea>
            </div>

            <div class="mb-2">
                <label>Card Image</label>
                <input type="file" name="curriculum[levels][{{ $i }}][image]"
                    class="form-control">
                @if(isset($page->content['curriculum']['levels'][$i]['image']) && !empty($page->content['curriculum']['levels'][$i]['image']))
                    <div class="mt-2">
                        <label class="form-label text-muted">Current Image:</label>
                        <div class="current-image-preview">
                            <img src="{{ asset('storage/' . $page->content['curriculum']['levels'][$i]['image']) }}"
                                 alt="Current level image"
                                 class="img-thumbnail"
                                 style="max-width: 150px; max-height: 150px; object-fit: cover;">
                        </div>
                        <input type="hidden"
                               name="curriculum[levels][{{ $i }}][existing_image]"
                               value="{{ $page->content['curriculum']['levels'][$i]['image'] }}">
                    </div>
                @endif
            </div>

            <div class="mb-2">
                <label>Card Button Text</label>
                <input type="text" name="curriculum[levels][{{ $i }}][button]"
                    class="form-control"
                    value="{{ $page->content['curriculum']['levels'][$i]['button'] ?? 'Admission Now' }}">
            </div>
        </div>
    @endfor
</div>

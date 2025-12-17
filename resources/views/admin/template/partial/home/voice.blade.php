
<div id="voices_of_sapphire">
    <h4>Voices of Sapphire</h4>

    {{-- Section Heading --}}
    <div class="mb-3">
        <label>Section Title</label>
        <input type="text" name="voices[title]" class="form-control"
               value="{{ $page->content['voices']['title'] ?? 'Voices of Sapphire' }}">
    </div>

    {{-- Section Description --}}
    <div class="mb-3">
        <label>Description</label>
        <textarea name="voices[description]" class="form-control" rows="4">{{ $page->content['voices']['description'] ?? '' }}</textarea>
    </div>

    {{-- CTA Button --}}
    <div class="mb-3">
        <label>CTA Button Text</label>
        <input type="text" name="voices[cta_text]" class="form-control"
               value="{{ $page->content['voices']['cta_text'] ?? 'Read More' }}">
    </div>

    {{-- Entries / Testimonials --}}
    <h5>Voices Entries</h5>
    @for ($i = 0; $i < 6; $i++)
        <div class="border p-3 mb-3">
            <h6>Voice {{ $i + 1 }}</h6>

            <div class="mb-2">
                <label>Name</label>
                <input type="text" name="voices[items][{{ $i }}][name]" class="form-control"
                       value="{{ $page->content['voices']['items'][$i]['name'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Designation</label>
                <input type="text" name="voices[items][{{ $i }}][designation]" class="form-control"
                       value="{{ $page->content['voices']['items'][$i]['designation'] ?? '' }}">
            </div>

            <div class="mb-2">
                <label>Image</label>
                <input type="file" name="voices[items][{{ $i }}][image]" class="form-control">
                @if(isset($page->content['voices']['items'][$i]['image']) && !empty($page->content['voices']['items'][$i]['image']))
                    <div class="mt-2">
                        <label class="form-label text-muted">Current Image:</label>
                        <div class="current-image-preview">
                            <img src="{{ asset('storage/' . $page->content['voices']['items'][$i]['image']) }}"
                                 alt="Current voice image"
                                 class="img-thumbnail"
                                 style="max-width: 100px; max-height: 100px; object-fit: cover;">
                        </div>
                        <input type="hidden"
                               name="voices[items][{{ $i }}][existing_image]"
                               value="{{ $page->content['voices']['items'][$i]['image'] }}">
                    </div>
                @endif
            </div>

            <div class="mb-2">
                <label>Video Upload</label>
                <input type="file" name="voices[items][{{ $i }}][video_file]" class="form-control">

            @if (!empty($page->content['voices']['items'][$i]['video_file']))
                <div class="mt-2">
                    <label class="form-label text-muted">Current Video:</label>
                    <div class="current-video-preview">
                        <video controls class="img-thumbnail" style="max-width: 200px; max-height: 150px; object-fit: cover;">
                            <source src="{{ asset('storage/' . $page->content['voices']['items'][$i]['video_file']) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <input type="hidden"
                           name="voices[items][{{ $i }}][existing_video_file]"
                           value="{{ $page->content['voices']['items'][$i]['video_file'] }}">
                </div>
            @endif
            </div>
        </div>
    @endfor
</div>

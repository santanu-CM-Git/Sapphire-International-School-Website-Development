<div id="testimonials">
    {{-- SECTION: Parent Testimonials --}}
    <h4>Parent Testimonials</h4>

    {{-- Section Title --}}
    <div class="mb-3">
        <label>Section Title</label>
        <input type="text" name="testimonials[title]" class="form-control"
            value="{{ $page->content['testimonials']['title'] ?? 'Hear from our Parents' }}">
    </div>

    {{-- Testimonials (Max 6) --}}
    @for ($i = 0; $i < 6; $i++)
        <hr>
        <h5>Testimonial {{ $i + 1 }}</h5>

        {{-- Name --}}
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="testimonials[items][{{ $i }}][name]" class="form-control"
                value="{{ $page->content['testimonials']['items'][$i]['name'] ?? '' }}">
        </div>

        {{-- Relation (e.g. Father of XYZ) --}}
        <div class="mb-3">
            <label>Relation with Student</label>
            <input type="text" name="testimonials[items][{{ $i }}][relation]" class="form-control"
                value="{{ $page->content['testimonials']['items'][$i]['relation'] ?? '' }}">
        </div>

        {{-- Video Thumbnail Upload --}}
        <div class="mb-3">
            <label>Video Thumbnail</label>
            <input type="file" name="testimonials[items][{{ $i }}][thumbnail]"
                class="form-control">

            @if (!empty($page->content['testimonials']['items'][$i]['thumbnail']))
                <div class="mt-2">
                    <label class="form-label text-muted">Current Thumbnail:</label>
                    <div class="current-image-preview">
                        <img src="{{ asset('storage/' . $page->content['testimonials']['items'][$i]['thumbnail']) }}"
                            alt="Thumbnail" class="img-thumbnail" style="max-height: 80px;">
                    </div>
                    <input type="hidden"
                           name="testimonials[items][{{ $i }}][existing_thumbnail]"
                           value="{{ $page->content['testimonials']['items'][$i]['thumbnail'] }}">
                </div>
            @endif
        </div>

        {{-- Video URL --}}
        <div class="mb-3">
            <label>Video Upload</label>
            <input type="file" name="testimonials[items][{{ $i }}][video_file]"
                class="form-control">

            @if (!empty($page->content['testimonials']['items'][$i]['video_file']))
                <div class="mt-2">
                    <label class="form-label text-muted">Current Video:</label>
                    <div class="current-video-preview">
                        <video controls class="img-thumbnail" style="max-width: 200px; max-height: 150px; object-fit: cover;">
                            <source src="{{ asset('storage/' . $page->content['testimonials']['items'][$i]['video_file']) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <input type="hidden"
                           name="testimonials[items][{{ $i }}][existing_video_file]"
                           value="{{ $page->content['testimonials']['items'][$i]['video_file'] }}">
                </div>
            @endif

        </div>
    @endfor
</div>

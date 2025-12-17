<div id="collaborations">
    {{-- SECTION: Community Collaborations --}}
    <h4>Community Collaborations</h4>

    {{-- Logos Upload --}}
    <h5>Collaboration Logos</h5>
    @for ($i = 0; $i < 20; $i++)
        <div class="mb-3">
            <label>Logo {{ $i + 1 }}</label>
            <input type="file" name="collaborations[logos][{{ $i }}]" class="form-control">

            {{-- Optional: Display existing image --}}
            @if (!empty($page->content['collaborations']['logos'][$i]))
                <div class="mt-2">
                    <label class="form-label text-muted">Current Logo:</label>
                    <div class="current-image-preview">
                        <img src="{{ asset('storage/' . $page->content['collaborations']['logos'][$i]) }}"
                            alt="Logo {{ $i + 1 }}" class="img-thumbnail" style="max-height: 60px;">
                    </div>
                    <input type="hidden"
                           name="collaborations[logos][{{ $i }}][existing_logo]"
                           value="{{ $page->content['collaborations']['logos'][$i] }}">
                </div>
            @endif
        </div>
    @endfor
</div>

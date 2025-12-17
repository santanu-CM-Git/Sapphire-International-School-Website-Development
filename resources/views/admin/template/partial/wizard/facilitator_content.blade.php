<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- FIRST SECTION --}}
    <h4 class="mb-3">First Section</h4>
    <div class="mb-3">
        <label>Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[first][heading]"
               value="{{ $page->content[$parametar]['first']['heading'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="{{ $parametar }}[first][description]">{{ $page->content[$parametar]['first']['description'] ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" class="form-control"
               name="{{ $parametar }}[first][image]">
        @if(!empty($page->content[$parametar]['first']['image']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$page->content[$parametar]['first']['image']) }}" alt="" height="100">
            </div>
        @endif
    </div>

    <hr>

    {{-- SECOND SECTION --}}
    <h4 class="mb-3">Second Section</h4>
    <div class="mb-3">
        <label>Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[second][title]"
               value="{{ $page->content[$parametar]['second']['title'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[second][description]"
               value="{{ $page->content[$parametar]['second']['description'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Sub Title</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[second][subtitle]"
               value="{{ $page->content[$parametar]['second']['subtitle'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Text Area</label>
        <textarea class="form-control"
                  name="{{ $parametar }}[second][text_area]">{{ $page->content[$parametar]['second']['text_area'] ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" class="form-control"
               name="{{ $parametar }}[second][image]">
        @if(!empty($page->content[$parametar]['second']['image']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$page->content[$parametar]['second']['image']) }}" alt="" height="100">
            </div>
        @endif
    </div>

    <hr>

    {{-- THIRD SECTION --}}
    <h4 class="mb-3">Third Section</h4>
    <div class="mb-3">
        <label>Content</label>
        <textarea class="form-control"
                  name="{{ $parametar }}[third][content]">{{ $page->content[$parametar]['third']['content'] ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image One</label>
        <input type="file" class="form-control"
               name="{{ $parametar }}[third][image_one]">
        @if(!empty($page->content[$parametar]['third']['image_one']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$page->content[$parametar]['third']['image_one']) }}" alt="" height="100">
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label>Image Two</label>
        <input type="file" class="form-control"
               name="{{ $parametar }}[third][image_two]">
        @if(!empty($page->content[$parametar]['third']['image_two']))
            <div class="mt-2">
                <img src="{{ asset('storage/'.$page->content[$parametar]['third']['image_two']) }}" alt="" height="100">
            </div>
        @endif
    </div>
</div>
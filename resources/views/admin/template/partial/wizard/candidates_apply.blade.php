<div class="pick-drop-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Title --}}
    <div class="mb-3">
        <label for="{{ $parametar }}-title">Title</label>
        <input type="text" 
               id="{{ $parametar }}-title" 
               class="form-control"
               name="{{ $parametar }}[title]"
               value="{{ $page->content[$parametar]['title'] ?? '' }}">
    </div>

    {{-- Button Link --}}
    <div class="mb-3">
        <label for="{{ $parametar }}-button">Button Link</label>
        <input type="url" 
               id="{{ $parametar }}-button" 
               class="form-control"
               name="{{ $parametar }}[button_link]"
               value="{{ $page->content[$parametar]['button_link'] ?? '' }}">
    </div>

    {{-- Content --}}
    <div class="mb-3">
        <label for="{{ $parametar }}-content">Content</label>
        <textarea id="{{ $parametar }}-content"
                  class="form-control" rows="5"
                  name="{{ $parametar }}[content]">{{ $page->content[$parametar]['content'] ?? '' }}</textarea>
    </div>
</div>
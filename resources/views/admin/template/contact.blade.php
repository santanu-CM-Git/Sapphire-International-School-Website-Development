
<div class="container mt-4">
    <h2>Edit Contact Page Sections</h2>

    {{-- <form method="POST" action="{{ route('admin.pagecontent.update', $page->id) }}" enctype="multipart/form-data"> --}}
        @csrf

        {{-- Banner Section --}}
        <h4>Banner Section</h4>
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="banner[title]" class="form-control" value="{{ $page->content['banner']['title'] ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="banner[image]" class="form-control">
        </div>

        {{-- Contact Section --}}
        <h4>Contact Section</h4>
        <div class="mb-3">
            <label>Intro Text</label>
            <textarea name="contact[text]" class="form-control">{{ $page->content['contact']['text'] ?? '' }}</textarea>
        </div>

        {{-- Submit --}}
        {{-- <button type="submit" class="btn btn-success">Save Sections</button> --}}
    {{-- </form> --}}
</div>


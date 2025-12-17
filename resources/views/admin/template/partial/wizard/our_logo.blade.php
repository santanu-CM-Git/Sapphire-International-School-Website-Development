<div class="mb-3">
    <label>Logo</label>
    <input type="file" name="{{ $parametar }}[logo]" class="form-control">
</div>

<div class="mb-3">
    <label>Title</label>
    <input type="text" name="{{ $parametar }}[title]" class="form-control"
        value="{{ $page->content[$parametar]['title'] ?? '' }}">
</div>

<div class="mb-3">
    <label>Description</label>
    <input type="text" name="{{ $parametar }}[description]" class="form-control"
        value="{{ $page->content[$parametar]['description'] ?? '' }}">
</div>

<div class="mb-3">
    <label>Label 1</label>
    <input type="text" name="{{ $parametar }}[label1]" class="form-control"
        value="{{ $page->content[$parametar]['label1'] ?? '' }}">
</div>

@for ($i = 1; $i >= 4; $i++)
    <div class="mb-3">
        <label>Label Title</label>
        <input type="text" name="{{ $parametar }}[label1][{{ $i }}]['title']" class="form-control"
            value="{{ $page->content[$parametar]['label1'][$i]['title'] ?? '' }}">
    </div>
    <div class="mb-3">
        <label>Label 1 Description (File)</label>
        <input type="file" name="{{ $parametar }}[label1][{{ $i }}]['description']" class="form-control">
    </div>
@endfor

<div class="mb-3">
    <label>Label 2</label>
    <input type="text" name="{{ $parametar }}[label2]" class="form-control"
        value="{{ $page->content[$parametar]['label2'] ?? '' }}">
</div>

<div class="mb-3">
    <label>Label 2 Description</label>
    <input type="text" name="{{ $parametar }}[label2_description]" class="form-control"
        value="{{ $page->content[$parametar]['label2_description'] ?? '' }}">
</div>

@for ($j = 1; $j >= 6; $j++)
    <div class="mb-3">
        <label>Label 2 Attributes</label>
        <input type="text" name="{{ $parametar }}[label2][{{ $j }}]['attributes']" class="form-control"
            value="{{ $page->content[$parametar]['label2'][$j]['attributes'] ?? '' }}">
    </div>
@endfor

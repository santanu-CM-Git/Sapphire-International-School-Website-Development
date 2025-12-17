@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-xl-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit SEO: <code>{{ $school_slug }}</code> / <code>{{ $slug }}</code></h4>
                    <a href="{{ route('admin.seo.index', ['school_slug' => $school_slug]) }}" class="btn btn-sm btn-outline-secondary">Back</a>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('admin.seo.update', [$school_slug, $slug]) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="title" value="{{ old('title', $seo->title) }}" class="form-control" maxlength="255">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="description" rows="3" class="form-control no-editor">{{ old('description', $seo->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Keywords (comma separated)</label>
                            <textarea name="keywords" rows="2" class="form-control no-editor">{{ old('keywords', $seo->keywords) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">JSON-LD (paste raw JSON)</label>
                            <textarea name="json_ld" rows="6" class="form-control no-editor" placeholder='{"@@context":"https://schema.org","@@type":"WebPage"}'>{{ old('json_ld', $seo->json_ld) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Other Head HTML (scripts/meta tags)</label>
                            <textarea name="head_html" rows="6" class="form-control no-editor" placeholder="&lt;script&gt;...&lt;/script&gt;">{{ old('head_html', $seo->head_html) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



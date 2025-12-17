@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">SEO Manager</h4>
                    <form method="get" action="{{ route('admin.seo.index') }}" class="d-flex align-items-center">
                        <label class="me-2 mb-0">School:</label>
                        <select name="school_slug" class="form-select" style="width:auto" onchange="this.form.submit()">
                            @foreach($schools as $school)
                                <option value="{{ $school->slug }}" @if($schoolSlug===$school->slug) selected @endif>{{ $school->name }} ({{ $school->slug }})</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>SEO Title</th>
                                    <th>Has Description</th>
                                    <th>Has Keywords</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    @php $seo = $seoBySlug[$item['slug']] ?? null; @endphp
                                    <tr>
                                        <td>{{ $item['title'] }}</td>
                                        <td><code>{{ $item['slug'] }}</code></td>
                                        <td>{{ $seo->title ?? '-' }}</td>
                                        <td>{!! !empty($seo?->description) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' !!}</td>
                                        <td>{!! !empty($seo?->keywords) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' !!}</td>
                                        <td>
                                            <a href="{{ route('admin.seo.edit', [$schoolSlug, $item['slug']]) }}" class="btn btn-sm btn-primary">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No menu items found for this school.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



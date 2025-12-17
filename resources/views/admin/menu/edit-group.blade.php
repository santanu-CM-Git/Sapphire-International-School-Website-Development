@extends('admin.layout.app')

@section('title', 'Edit Menu Group')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Menu Group: {{ $title }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('menu.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Menu List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.menu.group.update', $title) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control @error('title') is-invalid @enderror"
                                           id="title"
                                           name="title"
                                           value="{{ old('title', $title) }}"
                                           placeholder="Enter menu title"
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sub_title">Sub Title</label>
                                    <input type="text"
                                           class="form-control @error('sub_title') is-invalid @enderror"
                                           id="sub_title"
                                           name="sub_title"
                                           value="{{ old('sub_title', $menus->first()->sub_title) }}"
                                           placeholder="Enter sub title (optional)">
                                    @error('sub_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="page_slug" class="form-label font-weight-bold">
                                        Page Slugs <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control select2 @error('page_slug') is-invalid @enderror"
                                            id="page_slug"
                                            name="page_slug[]"
                                            multiple
                                            data-placeholder="Select pages to create menu items..."
                                            required>
                                        @foreach($pages as $page)
                                            <option value="{{ $page->slug }}"
                                                    {{ in_array($page->slug, old('page_slug', $menus->pluck('page_slug')->toArray())) ? 'selected' : '' }}>
                                                {{ $page->title }} ({{ $page->slug }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('page_slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Select multiple pages. Each selected page will create a separate menu item with order based on selection sequence.
                                    </small>
                                </div>
                            </div>
                        </div>


                        <!-- Current Group Items Display -->
                        <div class="form-group">
                            <label>Current Group Items:</label>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Page Slug</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($menus as $menu)
                                            <tr>
                                                <td><code>{{ $menu->page_slug }}</code></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Menu Group
                            </button>
                            <a href="{{ route('menu.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
/* Modern Select2 Design */
.select2-container--bootstrap-5 .select2-selection--multiple {
    min-height: 60px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    background: #ffffff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
}

.select2-container--bootstrap-5 .select2-selection--multiple:hover {
    border-color: #007bff;
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
    transform: translateY(-1px);
}

.select2-container--bootstrap-5 .select2-selection--multiple:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
    outline: none;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
    background: linear-gradient(135deg, #007bff, #0056b3);
    border: none;
    border-radius: 20px;
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 6px 12px;
    margin: 4px;
    box-shadow: 0 2px 4px rgba(0, 123, 255, 0.3);
    transition: all 0.2s ease;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.4);
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
    color: #ffffff;
    margin-right: 6px;
    font-weight: bold;
    transition: all 0.2s ease;
}

.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ffc107;
    transform: scale(1.1);
}

/* Dropdown styling */
.select2-dropdown {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    margin-top: 4px;
}

.select2-results__option {
    padding: 12px 16px;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

.select2-results__option--highlighted {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #ffffff;
}

.select2-results__option--selected {
    background: #f8f9fa;
    color: #6c757d;
}

/* Search input styling */
.select2-search--dropdown .select2-search__field {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 0.9rem;
    margin: 8px;
    width: calc(100% - 16px);
    transition: all 0.2s ease;
}

.select2-search--dropdown .select2-search__field:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    outline: none;
}

/* Label styling */
.form-label.font-weight-bold {
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 1rem;
    font-weight: 600;
}

/* Placeholder styling */
.select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__placeholder {
    color: #6c757d;
    font-style: italic;
    padding: 8px 12px;
}
</style>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 for page slug multi-select dropdown with search
    $('#page_slug').select2({
        theme: 'bootstrap-5',
        placeholder: 'Type to search and select pages...',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#page_slug').parent(),
        closeOnSelect: false, // Keep dropdown open for multiple selections
        minimumInputLength: 0, // Allow search from first character
        language: {
            noResults: function() {
                return "No pages found matching your search.";
            },
            searching: function() {
                return "Searching pages...";
            }
        }
    });

    // Update order indicators when selection changes
    $('#page_slug').on('select2:select select2:unselect', function() {
        // Trigger template update
        $('#page_slug').trigger('change');
    });

    // Set focus to title input for better UX
    document.getElementById('title').focus();

    // Handle form validation with Select2
    $('form').on('submit', function(e) {
        const pageSlugs = $('#page_slug').val();
        if (!pageSlugs || pageSlugs.length === 0) {
            e.preventDefault();
            $('#page_slug').addClass('is-invalid');
            $('.select2-container').addClass('is-invalid');
            alert('Please select at least one page for the menu items.');
            return false;
        }

        // Show confirmation with selected items and their order
        const selectedItems = pageSlugs.map((slug, index) => {
            const option = $('#page_slug option[value="' + slug + '"]');
            return `${index + 1}. ${option.text()}`;
        }).join('\n');

        if (!confirm(`You are about to update the group with ${pageSlugs.length} menu item(s):\n\n${selectedItems}\n\nThis will replace all current items in this group. Continue?`)) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endsection

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-book-open text-primary me-2"></i>
                    Incredible Stories Template
                </h4>
                <div>
                    <a href="{{ route('admin.stories.index') }}" class="btn btn-outline-primary btn-sm me-2">
                        <i class="fas fa-list"></i> Manage Stories
                    </a>
                    <a href="{{ route('admin.stories.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add New Story
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="accordion" id="pageContentAccordion">

        {{-- 1. Banner Section --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingBanner">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                    <i class="fas fa-image me-2"></i>Banner Section
                </button>
            </h2>
            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.stories_banner',['parametar'=>'stories_banner', 'page' => $page ?? null])
                </div>
            </div>
        </div>

        {{-- 2. Content Section --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="img1_desc1_1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_1" aria-expanded="false" aria-controls="collapse_content_1">
                    <i class="fas fa-align-left me-2"></i>Content Section
                </button>
            </h2>
            <div id="collapse_content_1" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.content_box_2',['parametar'=>'stories_content_box_2', 'page' => $page ?? null])
                </div>
            </div>
        </div>

        {{-- 3. Role Models Section --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="img1_desc1_4">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_4" aria-expanded="false" aria-controls="collapse_content_4">
                    <i class="fas fa-users me-2"></i>Meet Our Role Models
                </button>
            </h2>
            <div id="collapse_content_4" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.stories_role_model',['parametar'=>'stories_role_model', 'page' => $page ?? null])
                </div>
            </div>
        </div>

    </div>
</div>

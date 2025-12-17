<div class="container mt-4">

    {{-- <form method="POST" action="#" enctype="multipart/form-data">
    @csrf --}}

    <div class="accordion" id="pageContentAccordion">

        {{-- 1. Banner Section (banner2) --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingBanner">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                    Banner Section
                </button>
            </h2>
            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.banner2', ['parametar' => 'ananad_vihar_home_banner', 'page' => $page ?? null])
                </div>
            </div>
        </div>

        {{-- 2. Section 2 (Section Title + 4x Title+Banner) --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSection2">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                    Section 2 (Title + 4 Items)
                </button>
            </h2>
            <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="headingSection2" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.title_banner_list', ['parametar' => 'ananad_vihar_home_section2', 'page' => $page ?? null])
                </div>
            </div>
        </div>

        {{-- 3. Programs Gallery (multiple images with title and years) --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingProgramsGallery">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="true" aria-controls="collapse3">
                    Programs Gallery
                </button>
            </h2>
            <div id="collapse3" class="accordion-collapse collapse show" aria-labelledby="headingProgramsGallery" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.programs_gallery', ['parametar' => 'ananad_vihar_home_programs_gallery', 'page' => $page ?? null])
                </div>
            </div>
        </div>

        {{-- 4. Main Gallery (title + multiple images) --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingMainGallery">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="true" aria-controls="collapse4">
                    Main Gallery
                </button>
            </h2>
            <div id="collapse4" class="accordion-collapse collapse show" aria-labelledby="headingMainGallery" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.simple_gallery', ['parametar' => 'ananad_vihar_home_main_gallery', 'page' => $page ?? null])
                </div>
            </div>
        </div>

        {{-- 5. Testimonial (title + description + student name + message + father name) --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTestimonial">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="true" aria-controls="collapse5">
                    Testimonials
                </button>
            </h2>
            <div id="collapse5" class="accordion-collapse collapse show" aria-labelledby="headingTestimonial" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.text_testimonial', ['parametar' => 'ananad_vihar_home_testimonial', 'page' => $page ?? null])
                </div>
            </div>
        </div>

        {{-- 6. Counters (title, description, and items) --}}
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingCounters">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="true" aria-controls="collapse6">
                    Counters
                </button>
            </h2>
            <div id="collapse6" class="accordion-collapse collapse show" aria-labelledby="headingCounters" data-bs-parent="#pageContentAccordion">
                <div class="accordion-body">
                    @include('admin.template.partial.wizard.counters', ['parametar' => 'ananad_vihar_home_counters', 'page' => $page ?? null])
                </div>
            </div>
        </div>

    </div>
    {{-- </form> --}}

</div>



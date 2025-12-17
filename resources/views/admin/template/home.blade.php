<div class="container mt-4">
    {{-- <form method="POST" action="#" enctype="multipart/form-data">
        @csrf --}}

        <div class="accordion" id="pageContentAccordion">

            {{-- Banner Section --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBanner" aria-expanded="true" aria-controls="collapseBanner">
                        Banner Section
                    </button>
                </h2>
                <div id="collapseBanner" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.banner', ['page' => $page ?? null])
                    </div>
                </div>
            </div>

            {{-- Welcome Section --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingWelcome">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseWelcome" aria-expanded="false" aria-controls="collapseWelcome">
                        Welcome Section
                    </button>
                </h2>
                <div id="collapseWelcome" class="accordion-collapse collapse" aria-labelledby="headingWelcome" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.welcome', ['page' => $page ?? null])
                    </div>
                </div>
            </div>

            {{-- Education & Facilities --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingEducation">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEducation" aria-expanded="false" aria-controls="collapseEducation">
                        Education & Facilities Section
                    </button>
                </h2>
                <div id="collapseEducation" class="accordion-collapse collapse" aria-labelledby="headingEducation" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.education', ['page' => $page ?? null])
                    </div>
                </div>
            </div>


            {{-- Why Sapphire Section --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingSapphire">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSapphire" aria-expanded="false" aria-controls="collapseSapphire">
                        Why Sapphire International School
                    </button>
                </h2>
                <div id="collapseSapphire" class="accordion-collapse collapse" aria-labelledby="headingSapphire" data-bs-parent="#designAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.why_sapphire', ['page' => $page ?? null]) {{-- Paste your Why Sapphire HTML here --}}
                    </div>
                </div>
            </div>


            <div class="accordion-item">
                <h2 class="accordion-header" id="headingCurriculum">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCurriculum" aria-expanded="false" aria-controls="collapseCurriculum">
                        Curriculum Section
                    </button>
                </h2>
                <div id="collapseCurriculum" class="accordion-collapse collapse" aria-labelledby="headingCurriculum" data-bs-parent="#designAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.curriculum', ['page' => $page ?? null]) {{-- Paste Curriculum HTML --}}
                    </div>
                </div>
            </div>


            {{-- Gallery Section --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingGallery">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGallery" aria-expanded="false" aria-controls="collapseGallery">
                        Photo Gallery
                    </button>
                </h2>
                <div id="collapseGallery" class="accordion-collapse collapse" aria-labelledby="headingGallery" data-bs-parent="#designAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.gallery', ['page' => $page ?? null]) {{-- Paste Gallery HTML --}}
                    </div>
                </div>
            </div>


            {{-- Community Section --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingCommunity">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCommunity" aria-expanded="false" aria-controls="collapseCommunity">
                        Community Section
                    </button>
                </h2>
                <div id="collapseCommunity" class="accordion-collapse collapse" aria-labelledby="headingCommunity" data-bs-parent="#designAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.community', ['page' => $page ?? null]) {{-- Paste Community HTML --}}
                    </div>
                </div>
            </div>


            {{-- Collaborations --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingCollab">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseCollab" aria-expanded="false" aria-controls="collapseCollab">
                        Community Collaborations
                    </button>
                </h2>
                <div id="collapseCollab" class="accordion-collapse collapse" aria-labelledby="headingCollab"
                    data-bs-parent="#pageAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.collaboration', ['page' => $page ?? null])
                        {{-- @includeWhen(true, 'admin.page_sections.collaborations') --}}
                    </div>
                </div>
            </div>

            {{-- Testimonials --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTestimonials">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTestimonials" aria-expanded="false" aria-controls="collapseTestimonials">
                        Parent Testimonials
                    </button>
                </h2>
                <div id="collapseTestimonials" class="accordion-collapse collapse" aria-labelledby="headingTestimonials"
                    data-bs-parent="#pageAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.testimonial', ['page' => $page ?? null])
                        {{-- @includeWhen(true, 'admin.page_sections.testimonials') --}}
                    </div>
                </div>
            </div>

            {{-- Voices of Sapphire --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingVoices">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseVoices" aria-expanded="false" aria-controls="collapseVoices">
                        Voices of Sapphire
                    </button>
                </h2>
                <div id="collapseVoices" class="accordion-collapse collapse" aria-labelledby="headingVoices"
                    data-bs-parent="#pageAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.home.voice', ['page' => $page ?? null])
                        {{-- @includeWhen(true, 'admin.page_sections.voices_of_sapphire') --}}
                    </div>
                </div>
            </div>


        </div>



    {{-- </form> --}}
</div>

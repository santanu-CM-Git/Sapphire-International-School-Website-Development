<div class="container mt-4">

{{-- <form method="POST" action="#" enctype="multipart/form-data">
        @csrf --}}

    <div class="accordion" id="pageContentAccordion">

                {{-- 1. Banner Section (banner2)--}}
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingBanner">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                            Banner Section
                        </button>
                    </h2>
                    <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                        <div class="accordion-body">
                            @include('admin.template.partial.wizard.banner2',['parametar'=>'why_sapphire_banner', 'page' => $page ?? null])
                        </div>
                    </div>
                </div>


         <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_1">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_1" aria-expanded="false" aria-controls="collapse_content_1">
                        Why Sapphire School
                    </button>
                </h2>
                <div id="collapse_content_1" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.why_sapphire_school',['parametar'=>'why_sapphire_school', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="our_differentiator">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_2" aria-expanded="false" aria-controls="collapse_content_2">
                        Our Differentiators / What is unique about us?
                    </button>
                </h2>
                <div id="collapse_content_2" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.our_differentiator',['parametar'=>'our_differentiator', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="slc">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_3" aria-expanded="false" aria-controls="collapse_content_3">
                       Student-Led Conference
                    </button>
                </h2>
                <div id="collapse_content_3" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.student_led_conference',['parametar'=>'why_sapphire_student_led_conference', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="big-content">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_4" aria-expanded="false" aria-controls="collapse_content_4">
                       Big Content
                    </button>
                </h2>
                <div id="collapse_content_4" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.big_content_image',['parametar'=>'why_sapphire_big_content_image', 'page' => $page ?? null])
                    </div>
                </div>
            </div>


    </div>

{{-- </form> --}}

</div>

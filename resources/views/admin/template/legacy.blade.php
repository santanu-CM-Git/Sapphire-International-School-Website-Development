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
                        @include('admin.template.partial.wizard.banner2',['parametar'=>'lagacy_banner', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            {{-- about_legacy (\resources\views\admin\template\partial\wizard\image_content.blade.php)--}}

            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_1">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_1" aria-expanded="false" aria-controls="collapse_content_1">
                        Content 1
                    </button>
                </h2>
                <div id="collapse_content_1" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.image_content',['parametar'=>'lagacy_image_content_1', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_2" aria-expanded="false" aria-controls="collapse_content_2">
                        Content 2
                    </button>
                </h2>
                <div id="collapse_content_2" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.image_content',['parametar'=>'lagacy_image_content_2', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_3" aria-expanded="false" aria-controls="collapse_content_3">
                        Content 3
                    </button>
                </h2>
                <div id="collapse_content_3" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.image_content',['parametar'=>'lagacy_image_content_3', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_4" aria-expanded="false" aria-controls="collapse_content_4">
                        Content 4
                    </button>
                </h2>
                <div id="collapse_content_4" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.image_content',['parametar'=>'lagacy_image_content_4', 'page' => $page ?? null])
                    </div>
                </div>
            </div>



            {{-- Why Logo--}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        Why Logo
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.why_logo',['parametar'=>'lagacy_why_logo', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            {{-- Image Section--}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                       Image
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.image',['parametar'=>'lagacy_image', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            {{-- Video Section--}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                       Video
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.video',['parametar'=>'lagacy_video', 'page' => $page ?? null])
                    </div>
                </div>
            </div>




        </div>

    {{-- </form> --}}

</div>

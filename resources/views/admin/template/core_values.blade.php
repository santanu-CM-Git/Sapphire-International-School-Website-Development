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
                        @include('admin.template.partial.wizard.banner2',['parametar'=>'corevalue_banner', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            {{-- about_corevalues (\resources\views\admin\template\partial\wizard\image_content.blade.php)--}}

            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_1">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_1" aria-expanded="false" aria-controls="collapse_content_1">
                        Content 1
                    </button>
                </h2>
                <div id="collapse_content_1" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.image_content',['parametar'=>'corevalue_image_content', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_2" aria-expanded="false" aria-controls="collapse_content_2">
                        Core Value - What we stand for
                    </button>
                </h2>
                <div id="collapse_content_2" class="accordion-collapse collapse" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.what_we_standfor',['parametar'=>'corevalue_what_stand_for', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

        </div>

    {{-- </form> --}}

</div>

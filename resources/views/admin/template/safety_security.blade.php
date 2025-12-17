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
                            @include('admin.template.partial.wizard.banner2',['parametar'=>'safety_security_banner', 'page' => $page ?? null])
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_1" aria-expanded="true" aria-controls="collapse_content_1">
                        Safety And Security
                    </button>
                </h2>
                <div id="collapse_content_1" class="accordion-collapse collapse show" aria-labelledby="image_content" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.safety_and_security',['parametar'=>'safety_and_security', 'page' => $page ?? null])
                    </div>
                </div>
            </div>


            </div>


    {{-- </form> --}}

</div>

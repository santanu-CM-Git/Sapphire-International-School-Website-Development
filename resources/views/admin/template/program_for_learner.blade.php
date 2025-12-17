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
                            @include('admin.template.partial.wizard.banner2',['parametar'=>'learner_program_banner', 'page' => $page ?? null])
                        </div>
                    </div>
                </div>


                <div class="accordion-item">
                    <h2 class="accordion-header" id="tabsection">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse2" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                            Tab Section
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                        <div class="accordion-body">
                            @include('admin.template.partial.wizard.curriculum_tab',['parametar'=>'learner_program_curriculum_tab', 'page' => $page ?? null])
                        </div>
                    </div>
                </div>



            </div>


    {{-- </form> --}}

</div>

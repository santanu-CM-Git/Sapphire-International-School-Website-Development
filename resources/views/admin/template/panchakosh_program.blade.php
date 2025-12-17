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
                        @include('admin.template.partial.wizard.banner2',['parametar'=>'panchakosh_banner', 'page' => $page ?? null])
                    </div>
                </div>
            </div>


            <div class="accordion-item">
                <h2 class="accordion-header" id="panchakosh-table">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                        Panchakosh Table
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.panchkosh_table',['parametar'=>'panchkosh_table', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="panchakosh-table">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="true" aria-controls="collapse3">
                        Content Box
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box',['parametar'=>'panchkosh_content_box', 'page' => $page ?? null])
                    </div>
                </div>
            </div>

            @for ($i=1; $i < 7; $i++)
            <div class="accordion-item">
                <h2 class="accordion-header" id="panchakosh-table">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1_{{ $i }}" aria-expanded="true" aria-controls="collapse1_{{ $i }}">
                        Panchkosh Details
                    </button>
                </h2>
                <div id="collapse1_{{ $i }}" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box_new',['parametar'=>'panchkosh_content_box_new','index'=>$i, 'page' => $page ?? null])
                    </div>
                </div>
            </div>
            @endfor

        </div>

    {{-- </form> --}}

</div>

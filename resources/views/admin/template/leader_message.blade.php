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
                        @include('admin.template.partial.wizard.banner2',['parametar'=>'leader_msg_banner', 'page' => $page ?? null])
                    </div>
                </div>
            </div>


             {{-- 2. Message From Leader --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                        Leader Message
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.message_from_leader',['parametar'=>'leader_message_from_leader', 'page' => $page ?? null])
                    </div>
                </div>
            </div>


        </div>

    {{-- </form> --}}

</div>

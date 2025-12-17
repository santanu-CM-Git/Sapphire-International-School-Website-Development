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
                        @include('admin.template.partial.wizard.banner2',['parametar'=>'transport_banner'])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                        Heading Section
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box',['parametar'=>'transport_content_box'])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="true" aria-controls="collapse3">
                        Content Section One
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box_2',['parametar'=>'transport_content_box_2_one'])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="true" aria-controls="collapse4">
                        Content Section Two
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box_2',['parametar'=>'transport_content_box_2_two'])
                    </div>
                </div>
            </div>


            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="true" aria-controls="collapse5">
                        Content Section Three
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box_2',['parametar'=>'transport_content_box_2_three'])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="true" aria-controls="collapse6">
                        Content Section Four
                    </button>
                </h2>
                <div id="collapse6" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box_2',['parametar'=>'transport_content_box_2_four'])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingBanner">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="true" aria-controls="collapse7">
                        Content Section Five
                    </button>
                </h2>
                <div id="collapse7" class="accordion-collapse collapse show" aria-labelledby="headingBanner" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.content_box_2',['parametar'=>'transport_content_box_2_five'])
                    </div>
                </div>
            </div>


        </div>
    {{-- </form> --}}
</div>    
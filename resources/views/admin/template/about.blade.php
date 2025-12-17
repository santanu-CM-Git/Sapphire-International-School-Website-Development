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
                        @include('admin.template.partial.wizard.banner2',['parametar'=>'banner'])
                    </div>
                </div>
            </div>

            {{-- about_welcome (\resources\views\admin\template\partial\wizard\img1_desc1_li1.blade.php)--}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_li1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                        Welcome Section
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="img1_desc1_li1" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.img1_desc1_li1',['parametar'=>'about_welcome'])
                    </div>
                </div>
            </div>


            {{-- about_welcome (\resources\views\admin\template\partial\wizard\img1_desc1.blade.php)--}}
            @for ($i=1; $i<4; $i++)
                
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="img1_desc1_{{ $i }}">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_content_{{ $i }}" aria-expanded="true" aria-controls="collapse_content_{{ $i }}">
                        Content {{ $i }}
                    </button>
                </h2>
                <div id="collapse_content_{{ $i }}" class="accordion-collapse collapse show" aria-labelledby="img1_desc1_{{$i}}" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.img1_desc1',['parametar'=>'img1_desc1','index'=>$i])
                    </div>
                </div>
            </div>

            @endfor


            {{-- about_welcome (\resources\views\admin\template\partial\wizard\img1_desc1_li1.blade.php)--}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="our_logo">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_our_logo" aria-expanded="true" aria-controls="collapse_our_logo">
                        Logo Section
                    </button>
                </h2>
                <div id="collapse_our_logo" class="accordion-collapse collapse show" aria-labelledby="our_logo" data-bs-parent="#pageContentAccordion">
                    <div class="accordion-body">
                        @include('admin.template.partial.wizard.our_logo',['parametar'=>'our_logo'])
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Photo</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <div class="mb-3">
                <label>Video</label>
                <input type="file" name="video" class="form-control">
            </div>

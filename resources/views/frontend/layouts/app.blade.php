<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    @php
        $seoMeta = null;
        if (\Illuminate\Support\Facades\Route::currentRouteName() === 'front.cms_pages') {
            try {
                $seoMeta = \App\Models\SeoMeta::where('school_slug', request()->route('school_slug'))
                    ->where('slug', request()->route('slug'))
                    ->first();
            } catch (\Throwable $e) { $seoMeta = null; }
        }
        $computedTitle = $seoMeta && $seoMeta->title ? $seoMeta->title : trim($__env->yieldContent('title', 'Sapphire International | Legacy'));
        $computedDescription = $seoMeta && $seoMeta->description ? $seoMeta->description : trim($__env->yieldContent('meta_description', ''));
    @endphp
    <meta name="description" content="{{ $computedDescription }}" />
    @if($seoMeta && !empty($seoMeta->keywords))
    <meta name="keywords" content="{{ $seoMeta->keywords }}" />
    @endif
    <meta name="author" content="" />
    <title>{{ $computedTitle }}</title>
    @if($seoMeta && !empty($seoMeta->json_ld))
    <script type="application/ld+json">{!! $seoMeta->json_ld !!}</script>
    @endif
    @if($seoMeta && !empty($seoMeta->head_html))
    {!! $seoMeta->head_html !!}
    @endif

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/assets/favicon.ico') }}" />

    <!-- External CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prefixfree/1.0.7/prefixfree.min.js">

    <!-- Local CSS -->
    <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />

    @stack('styles')
</head>

<body>
    <!-- Include Header/Navigation -->
    @include('frontend.partials.header')

    <!-- Main Content Area -->
    @yield('content')

    <!-- Include Map Section -->
    @include('frontend.partials.map-section')

    <!-- Include Footer -->
    @include('frontend.partials.footer')

    <!-- Include Modals -->
    @include('frontend.partials.modals')

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                    const modals = document.querySelectorAll('.modal');
                    
                    modals.forEach(function(modal) {
                        // When modal is hiding/closing
                        modal.addEventListener('hide.bs.modal', function () {
                            const videos = modal.querySelectorAll('video');
                            videos.forEach(function(video) {
                                video.pause();
                                video.currentTime = 0;
                            });
                        });
                        
                        // Backup: Also stop when modal is completely hidden
                        modal.addEventListener('hidden.bs.modal', function () {
                            const videos = modal.querySelectorAll('video');
                            videos.forEach(function(video) {
                                video.pause();
                                video.currentTime = 0;
                            });
                        });
                    });
                });
        </script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.js"></script> 
    <script src="{{ asset('frontend/js/scripts.js') }}"></script>


    <script type="text/javascript"> var s=document.createElement("script"); s.type="text/javascript"; s.async=true; s.src="https://widgets.in5.nopaperforms.com/emwgts.js"; if(!document.querySelector('script[src=\"https://widgets.in5.nopaperforms.com/emwgts.js\"]')){ document.body.appendChild(s);} </script>

    <script>
       $(document).ready(function () {
        // Get the first .two__col__wrapp inside #experiential
        var $firstWrap = $("#experiential .two__col__wrapp").first();

        // Find the first UL inside that wrap
        var $ul = $firstWrap.find(".experiment__list.spacing__24").first();
        var $lis = $ul.find("li");

        if ($lis.length > 2) {
            // Clone the UL structure for the second group
            var $secondUl = $ul.clone().empty();

            // Move remaining <li> to the new UL
            $lis.slice(2).appendTo($secondUl);

            // Insert new UL right after .content__wid__520 inside the first wrap
            $firstWrap.after($secondUl);
        }
    });
    </script>

    <style>
    .floating-enquiry-btn{position:fixed; right: -35px; top: 200px; z-index:9999;}
    .floating-enquiry-btn a{ transform: rotate(90deg); display:inline-flex; align-items:center; justify-content:center; padding:12px 18px; background:linear-gradient(135deg,#ff9900,#8a20af); color:#fff; border-radius:28px; text-decoration:none; font-weight:600; box-shadow:0 6px 18px rgba(0,0,0,0.2);}
    .floating-enquiry-btn a:hover{opacity:.9; right: 0px;}
    .modal-npf .modal-dialog{max-width:720px;}
    .modal-npf .modal-body{padding:0;}
    </style>
    <div class="floating-enquiry-btn">
        <a href="#" id="enquiryNowBtn">Enquire Now</a>
    </div>
    <!-- Enquiry Modal (loads NPF form inside to avoid page blank space) -->
    <div class="modal fade modal-npf" id="enquiryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Enquire Now</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>
                <div class="modal-body">

                    @if (request()->segment(1) === 'crossings-republik')
                        <div class="npf_wgts"
                             data-height="400px"
                             data-w="8bef7b7046615028dcc3b8a8aae9c707">
                        </div>
                    @elseif (request()->segment(1) === 'noida')
                        <div class="npf_wgts"
                             data-height="400px"
                             data-w="10d0e32ebcf4b1599149b9cd6a8b1035">
                        </div>
                    @elseif (request()->segment(1) === 'anand-vihar-delhi')
                    <div class="npf_wgts"
                         data-height="400px"
                         data-w="76d5697119a7a88be0254c7602a6989c">
                    </div>
                    @endif
                
                </div>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        var btn = document.getElementById('enquiryNowBtn');
        if(!btn) return;
        btn.addEventListener('click', function(e){
            e.preventDefault();
            // Load NPF embed inside modal to avoid blank section on page
            var container = document.getElementById('npfContainer');
            if (container) {
                // Placeholder to avoid perceived blank while widget initializes
                container.innerHTML = '<div class="npf_wgts" data-height="400px" data-w="f41d5ce59a15c1be12ddb95865dd9c97"></div>';
                // Ensure widget script is present once, and initialize after load
                // var initNPF = function(){
                //     if (typeof window.npf_init === 'function') {
                //         try { window.npf_init(); } catch(err) {}
                //     }
                // };
                // var existing = document.querySelector('script[src="https://widgets.in5.nopaperforms.com/emwgts.js"]');
                // if(!existing){
                //     var sc = document.createElement('script');
                //     sc.type='text/javascript'; sc.async=true; sc.src='https://widgets.in5.nopaperforms.com/emwgts.js';
                //     sc.onload = function(){ setTimeout(initNPF, 50); };
                //     document.body.appendChild(sc);
                // } else {
                //     // Re-inject to force re-scan if needed
                //     if (typeof window.npf_init !== 'function') {
                //         var clone = existing.cloneNode();
                //         clone.onload = function(){ setTimeout(initNPF, 50); };
                //         document.body.appendChild(clone);
                //     } else {
                //         setTimeout(initNPF, 50);
                //     }
                // }
            }
            var modal = new bootstrap.Modal(document.getElementById('enquiryModal'));
            modal.show();
        });
    });
    </script>

<script type="text/javascript"> var s=document.createElement("script"); s.type="text/javascript"; s.async=true; s.src="https://widgets.in5.nopaperforms.com/emwgts.js"; document.body.appendChild(s); </script>


<script>
(function(){
  var wrapper = document.getElementById('img__slider__wrapp');
  if (!wrapper) return;
  // If slick is present and initialized, do not run custom slider logic
  try { if (window.jQuery && jQuery(wrapper).hasClass('slick-initialized')) { return; } } catch(e) {}

  var nextBtn = document.querySelector('.slider-nav.next');
  var prevBtn = document.querySelector('.slider-nav.prev');
  if (!nextBtn || !prevBtn) { return; }

  var slides = wrapper.querySelectorAll('.slide-item');
  if (!slides.length) return;

  var itemsPerView = 2;
  var currentIndex = 0;

  function updateSliderPosition() {
    var slideWidth = slides[0].getBoundingClientRect().width + 20; // Add gap
    var offset = currentIndex * slideWidth;
    wrapper.style.transform = 'translateX(-' + offset + 'px)';
  }

  var maxIndex = Math.ceil(slides.length / itemsPerView) - 1;

  nextBtn.addEventListener('click', function(){
    if (currentIndex < maxIndex) { currentIndex++; } else { currentIndex = 0; }
    updateSliderPosition();
  });
  prevBtn.addEventListener('click', function(){
    if (currentIndex > 0) { currentIndex--; } else { currentIndex = maxIndex; }
    updateSliderPosition();
  });
})();
</script>
      <script>
  $(".vertical-tab .each-tab").on("click", function(e) {
    var dis = $(this),
        dataTarget = dis.data("target"),
        newBg = dis.data("bg");
    // Update tab active state
    dis.addClass("active").siblings(".each-tab").removeClass("active");
    // Show the corresponding tab content
    $(".vertical-tab-wrapper .vertical-tab-content").hide();
    $(dataTarget).show().addClass("active").siblings().removeClass("active");
    // Change background of the container
    $(".vertical-tab-wrapper").css("background", newBg);
  });
</script>



<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NST23R3');</script>
<!-- End Google Tag Manager -->

<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NST23R3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    @stack('scripts')
</body>
</html>

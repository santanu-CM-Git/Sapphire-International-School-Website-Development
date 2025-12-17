<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">

      <title>Sapphire  | Landing page</title>
      <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css">
      <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prefixfree/1.0.7/prefixfree.min.js">
      
        <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
   </head>
   <body>
      
      <div class="land__header">
         <video class="video__wrapper" loop="" muted="" autoplay="" class="wrapper__video" id="wrapper__video">
            <source src="{{ asset('frontend/assets/images/sapphire-banner-video.mp4') }}" type="video/mp4">
         </video>
         <div class="video__overlay">
            <div class="header__logo__wrapp">
               <div class="logo__main">
                  <a href="#"> <img src="{{ asset('frontend/assets/images/logo-white.png') }}" alt="Sapphire International School"></a>
               </div>
               <div class="logo__child">
                  <a href="#"><img src="{{ asset('frontend/assets/images/logo-external.png') }}" alt="Every Child is a Leader"></a>
               </div>
            </div>
         </div>
         
      </div>
      <div class="land__banner spacing__bottom__80">
         <div class="container">
            <div class="banner__wrapp spacing__80">
               <div class="banner__heading') }}">
                  <h2 class="f__h2__medium">OUR CAMPUSES </h2>
                  <p class="spacing__24">Fostering holistic development with innovative education, experienced faculty, and a vibrant learning environment. Excellence in education awaits.</p>
               </div>
               <div class="grid__wrapp spacing__40">
                  <div class="grid__item">
                     <a href="{{ route('front.cms_pages', ['school_slug' => 'noida', 'slug' => 'home']) }}" target="_blank">
                        <div class="image__box">
                           <img src="{{ asset('frontend/assets/images/noidab.jpg') }}" alt="" />                     
                        </div>
                        <div class="content__box spacing__24">
                           <h3 class="f__h4">Sapphire International School</h3>
                           <h4 class="f__h4">Noida</h4>
                           <p class="spacing__16"><i class="icon__box"><img src="{{ asset('frontend/assets/images/location-small.svg') }}" alt="" /></i> SS-1, Sec. 70, Noida</p>
                           <button class="visit__btn">Visit Website</button>
                        </div>
                     </a>
                  </div>
                  <div class="grid__item">
                     <a href="{{ route('front.cms_pages', ['school_slug' => 'crossings-republik', 'slug' => 'home']) }}" target="_blank">
                        <div class="image__box">
                           <img src="{{ asset('frontend/assets/images/crossingb.jpg') }}" alt="" />                     
                        </div>
                        <div class="content__box spacing__24">
                           <h3 class="f__h4">Sapphire International School</h3>
                           <h4 class="f__h4">Crossings Republik</h4>
                           <p class="spacing__16"><i class="icon__box"><img src="{{ asset('frontend/assets/images/location-small.svg') }}" alt="" /></i> Plot no. EF 7&8, Adjoining to GH-07 Gate no. 2, Crossings Republik, Ghaziabad</p>
                           <button class="visit__btn">Visit Website</button>
                        </div>
                     </a>
                  </div>
                  <div class="grid__item">
                     <a href="{{ route('front.cms_pages', ['school_slug' => 'anand-vihar-delhi', 'slug' => 'home']) }}" target="_blank">
                        <div class="image__box">
                           <img src="{{ asset('frontend/assets/images/anandviharb.jpg') }}" alt="" />                     
                        </div>
                        <div class="content__box spacing__24">
                           <h3 class="f__h4">Sapphire International School</h3>
                           <h4 class="f__h4">Anand Vihar</h4>
                           <p class="spacing__16"><i class="icon__box"><img src="{{ asset('frontend/assets/images/location-small.svg') }}" alt="" /></i> B-Block, Anand Vihar, Delhi-92</p>
                           <button class="visit__btn">Visit Website</button>
                           
                           
                        </div>
                     </a>
                  </div>
               </div>
            </div>
            
         </div>
      </div>
      <div class="land__logo__wrapp">
         <div class="container">
            <div class="footer__logo__wrapp spacing__80">
               <div class="logo__box">
                  <img src="{{ asset('frontend/assets/images/f-logo-1.png') }}" alt="" />
               </div>
               <div class="logo__box">
                  <img src="{{ asset('frontend/assets/images/google.png') }}" alt="" />
               </div>
               <div class="logo__box">
                  <img src="{{ asset('frontend/assets/images/f-logo-3.png') }}" alt="" />
               </div>
               <div class="logo__box">
                  <img src="{{ asset('frontend/assets/images/f-logo-4.png') }}" alt="" />
               </div>
               <div class="logo__box">
                  <img src="{{ asset('frontend/assets/images/idc-logo.png') }}" alt="" />
               </div>
               <div class="logo__box">
                  <img src="{{ asset('frontend/assets/images/f-logo-6.png') }}" alt="" />
               </div>
            </div>
         </div>
      </div>
      <div class="land__footer">
         <div class="container">
            <div class="footer__top spacing__40 spacing__bottom__40">
               <a class="footer__logo" href="#">
                  <img src="{{ asset('frontend/assets/images/logo-white.png') }}" alt="Sapphire International School">
               </a>
               <div class="land__social__wrap">
                  <p>Social Links</p>
                  <ul class="land__social__share spacing__16">
                     <li><a href="https://www.facebook.com/sapphireschoolnoida/" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/facebook-white.svg') }}" alt="Facebook"></i></a></li>
                     <li><a href="https://www.linkedin.com/company/sapphireinternationalschool/" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/linkedin-white.svg') }}" alt="LinkedIn"></i></a></li>
                     <li><a href="https://www.instagram.com/sapphireinternationalschool/" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/instagram-white.svg') }}" alt="Instagram"></i></a></li>
                     <li><a href="https://www.youtube.com/@sapphireinternationalschoo9062" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/youtube-white.svg') }}" alt="Instagram"></i></a></li>
                  </ul>
               </div>
               <div class="land__contact__info">
                  <div class="contact__info__details">
                     <i class="icon__box"><img src="{{ asset('frontend/assets/images/ph-call.svg') }}" alt=""></i>
                     <p class="text__base__white"><a href="tel:9560600016">9560600016</a> - Noida</p>
                  </div>
                  
                  <div class="contact__info__details">
                     <i class="icon__box"><img src="{{ asset('frontend/assets/images/ph-call.svg') }}" alt=""></i>
                     <p class="text__base__white"><a href="tel:9650546546">9650546546</a> - Crossings Republik</p>
                  </div>
                  
                  <div class="contact__info__details">
                     <i class="icon__box"><img src="{{ asset('frontend/assets/images/ph-call.svg') }}" alt=""></i>
                     <p class="text__base__white"><a href="tel:987654321">987654321</a> - Anand Vihar</p>
                  </div>
                  <!--<div class="contact__info__details">-->
                  <!--   <i class="icon__box"><img src="{{ asset('frontend/assets/images/mail.svg') }}" alt=""></i>-->
                  <!--   <p class="text__base__white"><a href="mailto:info@sapphireschool.in">info@sapphireschool.in</a></p>-->
                  <!--</div>-->
               </div>
            </div>
            <div class="footer__bottom">
               <p>All rights reserved.</p>
               <ul>
                  <li><a href="#">Terms &amp; Conditions</a></li>
                  <li><a href="#">Privacy Policy</a></li>
               </ul>
            </div>
         </div>
      </div>
      

      
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.js"></script> 
      <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script> 
      <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.js"></script> 
      <script src="{{ asset('frontend/js/scripts.js') }}"></script>
      
   </body>
</html>

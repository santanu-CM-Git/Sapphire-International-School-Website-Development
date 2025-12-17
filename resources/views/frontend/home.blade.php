@extends('frontend.layouts.app')

@section('title', 'Sapphire International School')
@section('meta_description', '')

@php
    $page = $page->content;
@endphp

@section('content')

{{-- Dynamic Banner Section --}}
<div class="main__banner main__banner__border__rad">
   <div class="main__banner__inner">
      <div class="video__box">
         @if(isset($page['banner']['image']))
         <video autoplay="true" muted loop>
            <source src="{{ asset('storage/' . $page['banner']['image']) }}" type="video/mp4">
         </video>
         @else
         <video autoplay="true" muted>
            <source src="assets/images/sapphire-banner-video.mp4" type="video/mp4">
         </video>
         @endif
      </div>
   </div>
   <div class="bannre__content home__banner__content">
      <div class="container">
         <div class="bannre__content__inner__wrapp">
            <div class="content__wrap">
               <h1 class="f__h1">{{ $page['banner']['title'] ?? 'A COMMUNITY OF EDUCATORS CREATING MEANINGFUL LEARNING FOR EVERY CHILD' }}</h1>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="body__container spacing__bottom__80">
   {{-- Welcome Section --}}
   @if(isset($page['welcome']))
   <div class="large__block spacing__80">
      <div class="container">
         <div class="two__col__wrapp">
            <div class="image__box">
               <div class="image__box__single">
                  @if(isset($page['welcome']['image']))
                  <img src="{{ asset('storage/' . $page['welcome']['image']) }}" alt="" />
                  @else
                  <img src="assets/images/body-bg.jpg" alt="" />
                  @endif
               </div>
               <div class="oberlap__image__box">
                  @if(isset($page['welcome']['sm_image']))
                  <img src="{{ asset('storage/' . $page['welcome']['sm_image']) }}" alt="" />
                  @else
                  <img src="assets/images/banner-bg-1.jpg" alt="" />
                  @endif
               </div>
            </div>
            <div class="content__wrap">
               <h2 class="f__h2">{{ $page['welcome']['heading'] ?? 'A place where imagination thrives and innovation begins' }}</h2>

               @if(isset($page['welcome']['label']) && is_array($page['welcome']['label']))
                  @foreach($page['welcome']['label'] as $index => $label)
                     @if($index == 0)
                     <div class="header__icon__wrap spacing__32">
                        <div class="heading__wrapp">
                           <i class="icon__box"><img src="{{ asset('assets/images/arrow1.png') }}" alt="" /></i>
                           <h3 class="f__h3">{{ $label['label'] ?? 'Our Vision' }}</h3>
                        </div>
                     </div>
                     <p class="spacing__24">{{ $label['details'] ?? 'To raise future-ready global citizens grounded in values who explore, enjoy and realize their potential' }}</p>
                     @elseif($index == 1)
                     <div class="header__icon__wrap spacing__32">
                        <div class="heading__wrapp">
                           <i class="icon__box"><img src="{{ asset('assets/images/rocket1.png') }}" alt="" /></i>
                           <h3 class="f__h3">{{ $label['label'] ?? 'Our Mission' }}</h3>
                        </div>
                     </div>
                     <div class="list__with__border spacing__24">
                        <ul>
                           @if(is_array($label['details']))
                              @foreach($label['details'] as $detail)
                                 <li>{!! $detail !!}</li>
                              @endforeach
                           @else
                              <li>{!! $label['details'] !!}</li>
                           @endif
                        </ul>
                     </div>
                     @endif
                  @endforeach
               @else
                  {{-- Fallback to static content if no dynamic data --}}
                  <div class="header__icon__wrap spacing__32">
                     <div class="heading__wrapp">
                        <i class="icon__box"><img src="{{ asset('assets/images/arrow.svg') }}" alt="" /></i>
                        <h3 class="f__h3">Our Vision</h3>
                     </div>
                  </div>
                  <p class="spacing__24">To raise future-ready global citizens grounded in values who explore, enjoy and realize their potential</p>
                  <div class="header__icon__wrap spacing__32">
                     <div class="heading__wrapp">
                        <i class="icon__box"><img src="{{ asset('assets/images/rocket.svg') }}" alt="" /></i>
                        <h3 class="f__h3">Our Mission</h3>
                     </div>
                  </div>
                  <div class="list__with__border spacing__24">
                     <ul>
                        <li>To offer a safe and caring environment for the happy and healthy growth of our learners.</li>
                        <li>To create a research-based robust curriculum supported by technology.</li>
                        <li>To have a dedicated and passionate faculty.</li>
                        <li>To make parents partners.</li>
                     </ul>
                  </div>
               @endif

               @if(isset($page['welcome']['content']))
                  <div class="spacing__24">{!! $page['welcome']['content'] !!}</div>
               @endif
            </div>
         </div>
      </div>
   </div>
   @endif

   {{-- Education Facilities Section --}}
   <div class="large__block spacing__64">
      <div class="block__inner block__inner__with__bg">
         <div class="container">
            <div class="facilities__wrap">
               <div class="content__wrap__inner__large">
                  <h2 class="f__h2 text__base__white content__wid__450">{{ $page['education_facilities']['title'] ?? 'Providing World Class Education and Facilities' }}</h2>
                  @if(isset($page['education_facilities']['description']))
                     <div class="spacing__24 text__base__white">{!! $page['education_facilities']['description'] !!}</div>
                  @else
                     <p class="spacing__24 text__base__white">We are committed to delivering world-class education that blends academic excellence with holistic development. Our curriculum is designed to meet global standards while nurturing critical thinking, creativity, and character. Supported by state-of-the-art facilities, including smart classrooms, modern laboratories, libraries, and sports infrastructure, we create an environment where students can thrive intellectually, physically, and emotionally.</p>
                  @endif

                  <div id="slider__wrapp" class="slider__wrapp">
                     @if(isset($page['education_facilities']['facilities']) && is_array($page['education_facilities']['facilities']))
                        @foreach($page['education_facilities']['facilities'] as $facility)
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              @if(isset($facility['icon']))
                              <img class="f__image__size corner__radius__32" src="{{ asset('storage/' . $facility['icon']) }}" alt="">
                              @else
                              <img class="f__image__size corner__radius__32" src="{{ asset('assets/images/facilities-icon.svg') }}" alt="">
                              @endif
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">{{ $facility['label'] ?? 'FACILITY' }}</h3>
                           </div>
                        </div>
                        @endforeach
                     @else
                        {{-- Fallback static facilities --}}
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="{{ asset('assets/images/facilities-icon.svg') }}" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">SWIMMING POOL</h3>
                           </div>
                        </div>
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="{{ asset('assets/images/facilities-icon.svg') }}" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">LIBRARY</h3>
                           </div>
                        </div>
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="{{ asset('assets/images/facilities-icon.svg') }}" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">DRAMA STUDIO</h3>
                           </div>
                        </div>
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="{{ asset('assets/images/facilities-icon.svg') }}" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">GYM</h3>
                           </div>
                        </div>
                     @endif
                  </div>
               </div>

               <div class="content__wrap">
                  @if(isset($page['education_facilities']['stats']) && is_array($page['education_facilities']['stats']))
                     @foreach($page['education_facilities']['stats'] as $stat)
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="{{ $stat['number'] ?? '0' }}">0</span><span>+</span>
                        </div>
                        @if(isset($stat['description']))
                           <div class="text__base__white">{!! $stat['description'] !!}</div>
                        @endif
                     </div>
                     @endforeach
                  @else
                     {{-- Fallback static stats --}}
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="4">0</span><span>+</span>
                        </div>
                        <p class="text__base__white">Sapphire School is a distinguished member of one of the finest educational systems set up in the </p>
                     </div>
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="16">0</span><span>+</span>
                        </div>
                        <p class="text__base__white">Sapphire School is a distinguished member of one of the finest educational systems set up in the </p>
                     </div>
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="20">0</span><span>+</span>
                        </div>
                        <p class="text__base__white">Sapphire School is a distinguished member of one of the finest educational systems set up in the</p>
                     </div>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Why Sapphire Section --}}
   <div class="large__block spacing__80">
      <div class="full__wid__bg spacing__72 spacing__bottom__72">
         <div class="container">
            <div class="two__col__heading">
               <h2 class="f__h2">{{ $page['why_sapphire']['heading'] ?? 'WHY Sapphire International School?' }}</h2>
            </div>
         </div>
         <div id="agenda" class="custom__slider">
            <div class="container">
               <div class="swiper__container why__sapphire__container spacing__48">
                  <div class="swiper-wrapper swiper__wrapper">
                     @if(isset($page['why_sapphire']['features']) && is_array($page['why_sapphire']['features']))
                        @foreach($page['why_sapphire']['features'] as $feature)

                        <div class="swiper-slide swiper__slide">
                            <div class="two__col__wrapp">
                                <div class="img__content__card__list">
                                <div class="flip-card flip__card" tabIndex="0">
                                    <div class="flip-card-inner">
                                        <div class="flip-card-front flip__front">
                                            <div class="content__box">
                                            <div class="number__wrap">{{ $feature['number'] ?? '' }}</div>
                                            <h3 class="f__h3__medium">{{ $feature['title'] ?? 'Feature Title' }}</h3>
                                            <p class="body__copy__small spacing__24">@if(isset($feature['description']))
                                                <div class="body__copy__small spacing__24">{!! $feature['description'] !!}</div>
                                             @endif</p>
                                            </div>
                                        </div>
                                        <div class="flip-card-back flip__back" style="background-image: url('{{ asset('storage/' . $feature['image']) }}')"></div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="swiper-slide swiper__slide">
                           <div class="content__box">
                              <div class="number__wrap">{{ $feature['number'] ?? '01' }}</div>
                              <h3 class="f__h3__medium">{{ $feature['title'] ?? 'Feature Title' }}</h3>
                              @if(isset($feature['description']))
                                 <div class="body__copy__small spacing__24">{!! $feature['description'] !!}</div>
                              @endif
                           </div>
                        </div>
                        <div class="swiper-slide swiper__slide">
                           <div class="image__box">
                              @if(isset($feature['image']))
                              <img src="{{ asset('storage/' . $feature['image']) }}" alt="" />
                              @else
                              <img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="" />
                              @endif
                           </div>
                        </div> --}}
                        @endforeach
                     @else
                        {{-- Fallback static content --}}
                        <div class="swiper-slide swiper__slide">
                           <div class="content__box">
                              <div class="number__wrap">01</div>
                              <h3 class="f__h3__medium">Holistic, Future-Ready Education</h3>
                              <p class="body__copy__small spacing__24">Sapphire International School offers a balanced blend of academics, values, and life skills, preparing students to thrive in a global, ever-changing world with confidence and competence.</p>
                           </div>
                        </div>
                        <div class="swiper-slide swiper__slide">
                           <div class="image__box"><img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="" /></div>
                        </div>
                        <div class="swiper-slide swiper__slide">
                           <div class="content__box">
                              <div class="number__wrap">02</div>
                              <h3 class="f__h3__medium">World-Class Infrastructure</h3>
                              <p class="body__copy__small spacing__24">With state-of-the-art facilities and a safe, inclusive campus, the school provides an ideal environment where students can explore their potential and grow intellectually, emotionally, and socially.</p>
                           </div>
                        </div>
                        <div class="swiper-slide swiper__slide">
                           <div class="image__box"><img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="" /></div>
                        </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Curriculum Section --}}
   <div class="large__block spacing__80">
      <div class="curriculum__wrapp">
         <div class="container">
            <div class="two__col__wrapp">
               <div class="content__box">
                  <h2 class="f__h2">{{ $page['curriculum']['title'] ?? 'Our Curriculum: Nurturing Minds, Shaping Futures' }}</h2>

                  <ul class="nav nav-tabs curriculum__nav__tabs spacing__32" id="myTabHome" role="tablist">
                     @if(isset($page['curriculum']['levels']) && is_array($page['curriculum']['levels']))
                        @foreach($page['curriculum']['levels'] as $index => $level)
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link {{ $index == 0 ? 'active' : '' }}" id="{{ Str::slug($level['tab_label'] ?? 'level-' . $index) }}-tab" data-bs-toggle="tab" data-bs-target="#{{ Str::slug($level['tab_label'] ?? 'level-' . $index) }}" type="button" role="tab" aria-controls="{{ Str::slug($level['tab_label'] ?? 'level-' . $index) }}" aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                              {{ strtoupper($level['tab_label'] ?? 'Level') }}<span>{{ $level['tab_sub'] ?? 'Age Range' }}</span>
                           </button>
                        </li>
                        @endforeach
                     @else
                        {{-- Fallback static tabs --}}
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link active" id="eyfs-tab" data-bs-toggle="tab" data-bs-target="#eyfs" type="button" role="tab" aria-controls="eyfs" aria-selected="true">EYFS<span>Early Years to Grade II</span></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link" id="primary-tab" data-bs-toggle="tab" data-bs-target="#primary" type="button" role="tab" aria-controls="primary" aria-selected="false">PRIMARY<span>Grades III till Grade V</span></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link" id="middle-tab" data-bs-toggle="tab" data-bs-target="#middle" type="button" role="tab" aria-controls="middle" aria-selected="false">Middle<span>Grades VI till Grade VIII</span></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link" id="secondery-tab" data-bs-toggle="tab" data-bs-target="#secondery" type="button" role="tab" aria-controls="secondery" aria-selected="false">SECONDARY<span>Grades IX to Grade XII</span></button>
                        </li>
                     @endif
                  </ul>

                  <div class="tab-content tab__content spacing__32" id="myTabContent">
                     @if(isset($page['curriculum']['levels']) && is_array($page['curriculum']['levels']))
                        @foreach($page['curriculum']['levels'] as $index => $level)
                        <div class="tab-pane tab__pane fade {{ $index == 0 ? 'show active' : '' }}" id="{{ Str::slug($level['tab_label'] ?? 'level-' . $index) }}" role="tabpanel" aria-labelledby="{{ Str::slug($level['tab_label'] ?? 'level-' . $index) }}-tab">
                           <div class="content__box">
                              @if(isset($level['description']))
                                 <div class="body__copy__small">{!! $level['description'] !!}</div>
                              @else
                                 <p class="body__copy__small">At Sapphire International School, our curriculum goes beyond textbooks — it's a dynamic blend of academic excellence, value-based learning, and real-world readiness.</p>
                              @endif

                              <!-- @if(isset($page['curriculum']['cta_text']) && isset($page['curriculum']['cta_link']))
                              <div class="button__wrapp spacing__48">
                                 <a href="{{ $page['curriculum']['cta_link'] }}"><span>{{ $page['curriculum']['cta_text'] }}<i class="icon__box"><img src="assets/images/arrow-black.svg" alt="" /></i></span></a>
                              </div>
                              @else
                              <div class="button__wrapp spacing__48">
                                 <a href="#"><span>ADMISSION OPEN 2025-2026<i class="icon__box"><img src="assets/images/arrow-black.svg" alt="" /></i></span></a>
                              </div>
                              @endif -->

                              @php $currentSchoolSlug = $school_slug ?? request()->segment(1) ?? 'noida'; @endphp
                              <div class="button__wrapp spacing__48">
                                 <a href="{{ route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => 'learning-stages']) }}#{{ Str::slug($level['tab_label'] ?? 'level-' . $index) }}" style="padding: 0px 20px; color: #fff;">View More<i class="icon__box"><img src="{{ asset('assets/images/btn-arrow.svg') }}" alt="" /></i></a>
                              </div>
                              
                           </div>
                           <div class="data__box">
                              <div class="data__box__inner">
                                 <div class="image__box">
                                    @if(isset($level['image']))
                                    <img src="{{ asset('storage/' . $level['image']) }}" alt="" />
                                    @else
                                    <img src="{{ asset('assets/images/sapphire-png-1.png') }}" alt="" />
                                    @endif
                                 </div>
                                 <h3 class="f__h2">{{ strtoupper($level['card_heading'] ?? $level['tab_label'] ?? 'Level') }}</h3>
                                 <div class="age__group spacing__margin__32">{{ $level['age_range'] ?? '03 - 05 Years Old' }}</div>
                              </div>
                           </div>
                        </div>
                        @endforeach
                     @else
                        {{-- Fallback static content --}}
                        <div class="tab-pane tab__pane fade show active" id="eyfs" role="tabpanel" aria-labelledby="eyfs-tab">
                           <div class="content__box">
                              <p class="body__copy__small">At Sapphire International School, our curriculum goes beyond textbooks — it's a dynamic blend of academic excellence, value-based learning, and real-world readiness. Designed to meet global education standards, our program encourages curiosity, critical thinking, and creativity across all age groups.</p>
                              <div class="button__wrapp spacing__48">
                                 <a href="#"><span>ADMISSION OPEN 2025-2026<i class="icon__box"><img src="{{ asset('assets/images/arrow-black.svg') }}" alt="" /></i></span></a>
                              </div>
                           </div>
                           <div class="data__box">
                              <div class="data__box__inner">
                                 <div class="image__box"><img src="{{ asset('assets/images/sapphire-png-1.png') }}" alt="" /></div>
                                 <h3 class="f__h2">EYFS</h3>
                                 <div class="age__group spacing__margin__32">03 - 05 Years Old</div>
                              </div>
                           </div>
                        </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Gallery Section --}}
   <div class="large__block spacing__80">
      @if(isset($page['gallery']['title']) || isset($page['gallery']['subtitle']))
         <div class="container spacing__bottom__48">
            <div class="heading__wrapp text__center">
               @if(isset($page['gallery']['title']))
                  <h2 class="f__h2">{{ $page['gallery']['title'] }}</h2>
               @endif
               @if(isset($page['gallery']['subtitle']))
                  <p class="spacing__24">{{ $page['gallery']['subtitle'] }}</p>
               @endif
            </div>
         </div>
      @endif
      <div class="swiper gallery__swiper spacing__48">
         <div class="swiper-wrapper swiper__wrapper">
            @if(isset($page['gallery']['images']) && is_array($page['gallery']['images']))
               @php
                  $imageChunks = array_chunk($page['gallery']['images'], 2);
               @endphp
               @foreach($imageChunks as $chunk)
               <div class="swiper-slide swiper__slide">
                  @foreach($chunk as $image)
                  <div class="image__box">
                     <a href="{{ asset('storage/' . $image) }}" data-fancybox="gallery">
                        <img src="{{ asset('storage/' . $image) }}" alt="">
                     </a>
                  </div>
                  @endforeach
               </div>
               @endforeach
            @else
               {{-- Fallback static gallery --}}
               <div class="swiper-slide swiper__slide">
                  <div class="image__box">
                     <a href="assets/images/gallery-img-1.png" data-fancybox="gallery">
                     <img src="assets/images/gallery-img-1.png" alt="">
                     </a>
                  </div>
                  <div class="image__box">
                     <a href="assets/images/gallery-img-2.png" data-fancybox="gallery">
                     <img src="assets/images/gallery-img-2.png" alt="">
                     </a>
                  </div>
               </div>
               <div class="swiper-slide swiper__slide">
                  <div class="image__box">
                     <a href="assets/images/gallery-img-3.png" data-fancybox="gallery">
                     <img src="assets/images/gallery-img-3.png" alt="">
                     </a>
                  </div>
               </div>
            @endif
         </div>
         <div class="swiper-pagination"></div>
      </div>
   </div>

   {{-- Community Section --}}
   <div class="large__block spacing__80">
      <div class="educators__community">
         <div class="container">
            <div class="two__col__wrapp">
               <div class="image__box">
                  @if(isset($page['community']['images']))
                  <img src="{{ asset('storage/' . $page['community']['images']) }}" alt="" />
                  @else
                  <img src="{{ asset('assets/images/values-1.png') }}" alt="" />
                  @endif
               </div>
               <div class="content__wrap">
                  <h2 class="f__h2 text__base__white">{{ $page['community']['title'] ?? 'A Community of Educators Creating Meaningful Learning' }}</h2>
                  @if(isset($page['community']['subtitle']))
                     <p class="spacing__24 text__base__white">{{ $page['community']['subtitle'] }}</p>
                  @else
                     <p class="spacing__24 text__base__white">At Sapphire International School, we believe that education goes beyond textbooks. Our mission is to create a vibrant learning environment where every child is empowered to think critically, express creatively, and lead confidently.</p>
                  @endif
                  @if(isset($page['community']['description']))
                     <p class="spacing__24 text__base__white">{{ $page['community']['description'] }}</p>
                  @else
                     <p class="spacing__24 text__base__white">Beginning as early as 18 months, our programs are designed to nurture curiosity and character through a blend of global teaching methodologies and Indian values. As students grow, they seamlessly progress into age-appropriate, inquiry-based learning guided by CBSE and international best practices—ensuring academic excellence and holistic development.</p>
                  @endif

                  <div class="button__wrapp spacing__64">
                     @if(isset($page['community']['link']) && isset($page['community']['link_text']))
                     <a href="{{ $page['community']['link'] }}"><i class="icon__box"><img src="{{ asset('assets/images/btn-arrow.svg') }}" alt=""></i>{{ $page['community']['link_text'] }}</a>
                     @else
                     <a href="#"><i class="icon__box"><img src="{{ asset('assets/images/btn-arrow.svg') }}" alt=""></i>ADMISSION OPEN 2025-2026</a>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Collaborations Section --}}
   <div class="large__block spacing__80">
      <div class="collaboration__wrap">
         <div class="container">
            <div class="colored__heading">
               <h2 class="f__h2__medium text__center">Knowledge Partners</h2>
            </div>
            <div id="collaboration__wrapp" class="collaboration__wrapp spacing__40">
               @if(isset($page['collaborations']['logos']) && is_array($page['collaborations']['logos']))
                  @foreach($page['collaborations']['logos'] as $logo)
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="{{ asset('storage/' . $logo) }}" alt="">
                     </div>
                  </div>
                  @endforeach
               @else
                  {{-- Fallback static logos --}}
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="assets/images/partner-logo-1.png" alt="">
                     </div>
                  </div>
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="assets/images/partner-logo-2.png" alt="">
                     </div>
                  </div>
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="assets/images/partner-logo-3.png" alt="">
                     </div>
                  </div>
               @endif
            </div>
         </div>
      </div>
   </div>
         <div class="large__block spacing__80">
            <div class="parents__testimonials">
               <div class="container">
                  <div class="two__col__heading two__col__heading__full">
                     <h2 class="f__h2">{{ $page['testimonials']['title'] ?? 'Hear From Our Parents' }}</h2>
                     <div class="content__wrap">
                        <!-- <p class="body__copy__small">We believe that the voices of our parents are the true testament to our school's impact. Their feedback and experiences inspire us to continuously improve and provide the best environment for every child's growth.</p> -->
                     </div>
                  </div>
                  <div id="parents__testimonials__wrapp" class="parents__testimonials__wrapp spacing__48">
                     @if(isset($page['testimonials']['items']) && is_array($page['testimonials']['items']))
                        @foreach($page['testimonials']['items'] as $index => $testimonial)

                        @if(isset($testimonial['thumbnail']))
                        <div class="slide-item slide__item">
                           <div class="video__item__card">
                              <div class="image__box">
                                 @if(isset($testimonial['thumbnail']))
                                    <img src="{{ asset('storage/' . $testimonial['thumbnail']) }}" alt="{{ $testimonial['name'] ?? 'Parent' }}" />
                                 @else
                                    <img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="{{ $testimonial['name'] ?? 'Parent' }}" />
                                 @endif
                              </div>

                              @if(isset($testimonial['thumbnail']))
                              <div class="item__content">
                                 <div class="item__footer">
                                    <h3 class="f__h3 text__base__white">{{ $testimonial['name'] ?? 'Parent' }} <span>{{ $testimonial['relation'] ?? 'Parent' }}</span></h3>
                                    @if(isset($testimonial['video_file']))
                                       <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#testimonialModal{{ $index }}"><i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i></a>
                                    @else
                                       <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $index }}"><i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i></a>
                                    @endif
                                 </div>
                              </div>
                              @endif

                           </div>
                        </div>
                        @endif


                        @endforeach
                     @else
                        {{-- Fallback static testimonials --}}
                        <div class="slide-item slide__item">
                           <div class="video__item__card">
                              <div class="image__box"><img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="" /></div>
                              <div class="item__content">
                                 <div class="item__footer">
                                    <h3 class="f__h3 text__base__white">Mr. Junaid Khan <span>Parent</span></h3>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i></a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>


         <div class="large__block spacing__80">
            <div class="full__wid__bg students__testimonials spacing__72 spacing__bottom__72">
               <div class="container">
                  <div class="two__col__wrapp">
                     <div class="content__wrap">
                        <h2 class="f__h2">{{ $page['voices']['title'] ?? 'Voices of Sapphire' }}</h2>
                        @if(isset($page['voices']['description']))
                           <div class="spacing__24">{!! $page['voices']['description'] !!}</div>
                        @else
                           <p class="spacing__24"><p>At Sapphire International School, we believe our students are the heart of everything we do. Their stories reflect the real impact of our learning environment, dedicated teachers, and holistic approach to education. Through their words, you'll discover how we inspire confidence, curiosity, and character every step of the way.</p>
                        @endif
                        <div class="button__wrapp spacing__48">
                           @php $currentSchoolSlug = $school_slug ?? request()->segment(1) ?? 'noida'; @endphp
                           @if(isset($page['voices']['cta_text']))
                              <a class="colored__btn" href="{{ route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => 'incredible-stories']) }}"><i class="icon__box"><img src="{{ asset('assets/images/btn-arrow.svg') }}" alt=""></i>{{ $page['voices']['cta_text'] }}</a>
                           @else
                              <a class="colored__btn" href="{{ route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => 'incredible-stories']) }}"><i class="icon__box"><img src="{{ asset('assets/images/btn-arrow.svg') }}" alt=""></i>READ MORE</a>
                           @endif
                        </div>
                     </div>
                     <div class="swiper gallery__slider">
                        <div class="swiper-wrapper">
                           @if(isset($page['voices']['items']) && is_array($page['voices']['items']))
                              @foreach($page['voices']['items'] as $index => $voice)
                              @if(isset($voice['image']))


                              <div class="swiper-slide gallery__slide">
                                 <div class="gallery__slide__inner">
                                    <div class="image__box">
                                       @if(isset($voice['image']))
                                          <img src="{{ asset('storage/' . $voice['image']) }}" alt="{{ $voice['name'] ?? 'Student' }}">
                                       @else
                                          <img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="{{ $voice['name'] ?? 'Student' }}">
                                       @endif
                                    </div>
                                    <div class="item__content">
                                       <div class="item__footer">
                                          <h3 class="f__h3 text__base__white">{{ $voice['name'] ?? 'Student' }} <span>{{ $voice['designation'] ?? 'Student' }}</span></h3>
                                          @if(isset($voice['video_file']))
                                             <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#voiceModal{{ $index }}"><i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i></a>
                                          @else
                                             <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-voice{{ $index }}"><i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i></a>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>

                              @endif
                              @endforeach
                           @else
                              {{-- Fallback static voices --}}
                              <div class="swiper-slide gallery__slide">
                                 <div class="gallery__slide__inner">
                                    <div class="image__box">
                                       <img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="">
                                    </div>
                                    <div class="item__content">
                                       <div class="item__footer">
                                          <h3 class="f__h3 text__base__white">Student Name <span>Student</span></h3>
                                          <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-3"><i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i></a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           @endif
                        </div>
                        <div class="swiper__actions">
                           <div class="swiper-pagination"></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="large__block spacing__80">
               <div class="sapphire__blog__wrap">
                  <div class="container">
                     <div class="two__col__wrapp">
                        <div class="event__wrapp">
                           <div class="heading__wrapp">
                              <h2 class="f__h2">Monthly Round Up</h2>
                              <div class="button__wrapp">
                                 {{-- <a href="#"><span>ADMISSION OPEN 2025-2026<i class="icon__box"><img src="assets/images/arrow-black.svg" alt=""></i></span></a> --}}
                              </div>
                           </div>
                           <div class="two__col__post__wrap spacing__48">
                              {{-- {{ isset($archive_events) && is_countable($archive_events) ? 'Archive events exist' : 'Archive events not set' }} - Count: {{ isset($archive_events) && is_countable($archive_events) ? count($archive_events) : 'N/A' }} --}}
                              {{-- {{ gettype($archive_events ?? 'null') }} --}}
                              @if(isset($archive_events))
                                 <!-- Debug: Archive Events Data: @foreach($archive_events as $event) {{ $event->title }} ({{ $event->event_date->format('Y-m-d') }}) @endforeach -->
                              @endif
                              <!-- Current Date: {{ now()->format('Y-m-d') }} -->
                              @if(isset($archive_events) && is_countable($archive_events) && count($archive_events) > 0)
                                 @foreach($archive_events as $event)
                                    <div class="single__post">
                                       <a href="{{ route('event.details', $event->id) }}">
                                          <div class="image__box">
                                             <!-- <img src="{{ $event->image ? asset($event->image) : 'assets/images/banner-bg-1.jpg' }}" alt="{{ $event->title }}" /> -->
                                              <img src="{{ $event->image ? asset('storage/' . $event->image) : 'assets/images/banner-bg-1.jpg' }}" alt="{{ $event->title }}" />
                                          </div>
                                          <h3 class="f__h3__medium spacing__24">{{ $event->title }}</h3>
                                          <p class="spacing__12">{{ Str::limit(strip_tags($event->description), 150) }}</p>
                                          <div class="post__footer spacing__margin__16 spacing__16">
                                             <div class="post__meta">
                                                <div class="category__item">{{ $event->category }}</div>
                                                <div class="date__item">{{ $event->event_date->format('M d, Y') }}</div>
                                             </div>
                                             <a href="{{ route('event.details', $event->id) }}">READ MORE <i class="icon__box"><img src="{{ asset('assets/images/arrow-orange.svg') }}" alt="" /></i></a>
                                          </div>
                                       </a>
                                    </div>
                                 @endforeach
                              @else
                                 <!-- Fallback to static content if no archive events -->
                                 <div class="single__post">
                                    <a href="#">
                                       <div class="image__box"><img src="{{ asset('assets/images/banner-bg-1.jpg') }}" alt="" /></div>
                                       <h3 class="f__h3__medium spacing__24">Entrepreneurial Mindset: Encouraging Innovation and Business Skills Development</h3>
                                       <p class="spacing__12">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                       <div class="post__footer spacing__margin__16 spacing__16">
                                          <div class="post__meta">
                                             <div class="category__item">Events</div>
                                             <div class="date__item">May 13, 2024</div>
                                          </div>
                                          <a href="#">READ MORE <i class="icon__box"><img src="{{ asset('assets/images/arrow-orange.svg') }}" alt="" /></i></a>
                                       </div>
                                    </a>
                                 </div>
                              @endif
                           </div>
                        </div>
                        <div class="events__list__outer">
                           <h2 class="f__h2">UPCOMING EVENTS</h2>
                           <div class="events__list spacing__margin__48">
                              <div class="two__col__heading two__col__heading__full">
                                 <h3 class="f__h3 text__base__white">UPCOMING EVENTS</h3>
                                 <a class="view__all__btn" href="#">View All</a>
                              </div>
                              @php
                                 $grouped_events = collect();
                                 if(isset($upcoming_events) && is_countable($upcoming_events) && count($upcoming_events) > 0) {
                                    $grouped_events = $upcoming_events->groupBy(function($event) {
                                        return $event->event_date->format('Y-m-d');
                                    })->take(6);
                                 }
                              @endphp
                              @if(isset($upcoming_events) && is_countable($upcoming_events) && count($upcoming_events) > 0 && $grouped_events->count() > 0)
                                 <ul class="nav nav-tabs nav__tabs spacing__margin__20" id="myTab" role="tablist">
                                    @foreach($grouped_events as $date_key => $events)
                                       @php $loop_index = $loop->index; @endphp
                                       <li class="nav-item nav__item" role="presentation">
                                          <button class="nav-link nav__link {{ $loop_index === 0 ? 'active' : '' }}"
                                                  id="date-{{ $loop_index + 1 }}"
                                                  data-bs-toggle="tab"
                                                  data-bs-target="#date-{{ $loop_index + 1 }}-pane"
                                                  type="button"
                                                  role="tab"
                                                  aria-controls="date-{{ $loop_index + 1 }}-pane"
                                                  aria-selected="{{ $loop_index === 0 ? 'true' : 'false' }}">
                                             {{ $events->first()->event_date->format('d') }}
                                             <span>{{ $events->first()->event_date->format('M') }}</span>
                                          </button>
                                       </li>
                                    @endforeach
                                 </ul>
                              @else
                                 <!-- Fallback to static tabs if no upcoming events -->
                                 <ul class="nav nav-tabs nav__tabs spacing__margin__20" id="myTab" role="tablist">
                                    <li class="nav-item nav__item" role="presentation">
                                       <button class="nav-link nav__link active" id="date-1" data-bs-toggle="tab" data-bs-target="#date-1-pane" type="button" role="tab" aria-controls="date-1-pane" aria-selected="true">20<span>May</span></button>
                                    </li>
                                    <li class="nav-item nav__item" role="presentation">
                                       <button class="nav-link nav__link" id="date-2" data-bs-toggle="tab" data-bs-target="#date-2-pane" type="button" role="tab" aria-controls="date-2-pane" aria-selected="false">21<span>May</span></button>
                                    </li>
                                 </ul>
                              @endif
                              <div class="tab-content tab__content spacing__4" id="myTabContent">
                                 @if(isset($upcoming_events) && is_countable($upcoming_events) && count($upcoming_events) > 0 && $grouped_events->count() > 0)
                                    @foreach($grouped_events as $date_key => $events)
                                       @php $loop_index = $loop->index; @endphp
                                       <div class="tab-pane tab__pane fade {{ $loop_index === 0 ? 'show active' : '' }}"
                                            id="date-{{ $loop_index + 1 }}-pane"
                                            role="tabpanel"
                                            aria-labelledby="date-{{ $loop_index + 1 }}"
                                            tabindex="0">
                                          @foreach($events as $event)
                                             <div class="event__item spacing__16 spacing__margin__20">
                                                <h3 class="f__h3__xs text__base__white">{{ $event->title }}</h3>
                                                <p class="spacing__8 text__base__white">{{ Str::limit(strip_tags($event->description), 200) }}</p>
                                                <div class="btn__wrap spacing__16">
                                                   <a href="{{ route('event.details', $event->id) }}">READ MORE <i class="icon__box"><img src="{{ asset('assets/images/arrow-orange.svg') }}" alt="" /></i></a>
                                                </div>
                                             </div>
                                          @endforeach
                                       </div>
                                    @endforeach
                                 @else
                                    <!-- Fallback to static content if no upcoming events -->
                                    <div class="tab-pane tab__pane fade show active" id="date-1-pane" role="tabpanel" aria-labelledby="date-1" tabindex="0">
                                       <div class="event__item spacing__16 spacing__margin__20">
                                          <h3 class="f__h3__xs text__base__white">Entrepreneurial Mindset: Encouraging Innovation and Business Skills Development</h3>
                                          <p class="spacing__8 text__base__white">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                          <div class="btn__wrap spacing__16">
                                             <a href="#">READ MORE <i class="icon__box"><img src="{{ asset('assets/images/arrow-orange.svg') }}" alt="" /></i></a>
                                          </div>
                                       </div>
                                    </div>
                                 @endif
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

         </div>
      </div>

{{-- Video Modals for Testimonials --}}
@if(isset($page['testimonials']['items']) && is_array($page['testimonials']['items']))
   @foreach($page['testimonials']['items'] as $index => $testimonial)
      @if(isset($testimonial['video_file']))
      <!-- Modal {{ $index }} -->
      <div class="modal fade" id="testimonialModal{{ $index }}" tabindex="-1" aria-labelledby="testimonialModal{{ $index }}Label" aria-hidden="true">
         <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="testimonialModal{{ $index }}Label">{{ $testimonial['name'] ?? 'Parent Testimonial' }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <video controls style="width: 100%; height: auto;">
                     <source src="{{ asset('storage/' . $testimonial['video_file']) }}" type="video/mp4">
                     Your browser does not support the video tag.
                  </video>
               </div>
            </div>
         </div>
      </div>
      @endif
   @endforeach
@endif

{{-- Video Modals for Voices --}}
@if(isset($page['voices']['items']) && is_array($page['voices']['items']))
   @foreach($page['voices']['items'] as $index => $voice)
      @if(isset($voice['video_file']))
      <!-- Modal {{ $index }} -->
      <div class="modal fade" id="voiceModal{{ $index }}" tabindex="-1" aria-labelledby="voiceModal{{ $index }}Label" aria-hidden="true">
         <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="voiceModal{{ $index }}Label">{{ $voice['name'] ?? 'Student Voice' }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <video controls style="width: 100%; height: auto;">
                     <source src="{{ asset('storage/' . $voice['video_file']) }}" type="video/mp4">
                     Your browser does not support the video tag.
                  </video>
               </div>
            </div>
         </div>
      </div>
      @endif
   @endforeach
@endif

@endsection

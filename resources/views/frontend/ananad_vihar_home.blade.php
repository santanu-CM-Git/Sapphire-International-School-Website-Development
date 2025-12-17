@extends('frontend.layouts.app')

@section('title', $page->title ?? 'Home')

@section('content')
 @php $c = $page->content ?? []; @endphp

 {{-- Banner --}}
 @php $b = $c['ananad_vihar_home_banner'] ?? []; @endphp
 <div class="main__banner__avd">
    <div class="main__banner__inner">
       <div class="image__box">
          @if(!empty($b['image']))
            <img src="{{ asset('storage/'.$b['image']) }}" alt="" />
          @else
            <img src="{{ asset('frontend/assets/images/avd/hero-bg.jpeg') }}" alt="" />
          @endif
       </div>
    </div>
    <div class="bannre__content home__banner__content">
       <div class="container">
          <div class="bannre__content__inner__wrapp">
             <div class="content__wrap">
                <h1 class="f__h1">{{ $b['title'] ?? ' ' }}</h1>
             </div>
          </div>
       </div>
    </div>
 </div>

 <div class="body__container">
    <div class="large__block">
       <div class="practice__bg__wrap">
          <section id="vertical-tab">
             <div class="vertical-tab-wrapper">

                @php $s2 = $c['ananad_vihar_home_section2'] ?? []; $items = $s2['items'] ?? []; @endphp
                <div class="vertical-tab">
                   @foreach($items as $idx => $it)
                   @php $tabIndex = $idx + 1; @endphp
                   <div id="Title-{{ $tabIndex }}" class="each-tab {{ $idx === 0 ? 'active' : '' }}" data-target="#Tab{{ $tabIndex }}">
                      <div class="title">
                         <span><i class="icon__box">
                           @if(!empty($it['image']))
                             <img src="{{ asset('frontend/assets/images/avd/title-img' . $tabIndex . '.svg') }}" alt="" />
                           @endif
                         </i></span>
                         {!! nl2br(e($it['title'] ?? '')) !!}
                      </div>
                   </div>
                   @endforeach
                </div>

                <div class="vertical__tabcontent__wrap">
                   @foreach($items as $idx => $it)
                   @php $tabIndex = $idx + 1; @endphp
                   <div id="Tab{{ $tabIndex }}" class="vertical-tab-content {{ $idx === 0 ? 'active' : '' }}">
                      @if(!empty($it['image']))
                        <img src="{{ asset('storage/'.$it['image']) }}" alt="" />
                      @endif
                   </div>
                   @endforeach
                </div>
             </div>
          </section>
       </div>
       <div class="practice__bg">
          <div class="container">
            <h2 class="f__h1__small text__base__white">{{ $s2['title'] ?? '' }}</h2>
          </div>
       </div>
    </div>

    <div class="large__block spacing__80">
       <div class="container">
          <div class="steps__wrapp">
            @php $pg = $c['ananad_vihar_home_programs_gallery'] ?? []; $pitems = $pg['items'] ?? []; @endphp
            <h2 class="f__h2 text__center">{{ $pg['title'] ?? '' }}</h2>
            @if(!empty($pg['description']))
              <p class="spacing__16 text__center">{!! nl2br(e($pg['description'])) !!}</p>
            @endif
             <div class="program__wrap spacing__48">
               @foreach($pitems as $pit)
               <div class="program__item">
                  <div class="item__wrapp">
                     <div class="image__box">
                        @if(!empty($pit['image']))
                          <img src="{{ asset('storage/'.$pit['image']) }}" alt="" />
                        @endif
                     </div>
                     <div class="item__footer">
                        <h3 class="f__h3__large text__base__white">{{ $pit['title'] ?? '' }}</h3>
                        @if(!empty($pit['years']))
                          <h4 class="f__h3 spacing__08">{{ $pit['years'] }}</h4>
                        @endif
                     </div>
                  </div>
               </div>
               @endforeach
             </div>
          </div>
       </div>
    </div>

    <div class="large__block spacing__80">
       <div class="image__gallery__wrapp">
          <div class="image__gallery__avd">
            @php $mg = $c['ananad_vihar_home_main_gallery'] ?? []; @endphp
            @if(!empty($mg['image']))
              <img src="{{ asset('storage/'.$mg['image']) }}" alt="">
            @endif
            <div class="bg__content__wrap">
               <h2 class="f__h2 text__base__white text__center">{{ $mg['title'] ?? '' }}</h2>
            </div>
          </div>
       </div>
    </div>

    <div class="large__block">
       <div class="colored__bg">
          <div class="container">
            @php $ts = $c['ananad_vihar_home_testimonial'] ?? []; $titems = $ts['items'] ?? []; @endphp
            <h2 class="f__h2 spacing__64">{{ $ts['title'] ?? '' }}</h2>
            @if(!empty($ts['description']))
              <p class="spacing__16">{{ $ts['description'] }}</p>
            @endif
            <div class="image__slider">
            <div id="img__slider__wrapp" class="img__slider__wrapp spacing__48">
               @foreach($titems as $idx => $t)
               <div class="slide-item slide__item">
                  <div class="image__bg__wrap">
                     <div class="overlay__image">
                        @if(!empty($t['image']))
                          <img src="{{ asset('storage/'.$t['image']) }}" alt="">
                        @endif
                     </div>
                     <div class="image__bg__content">
                        <p>{{ $t['message'] ?? '' }}</p>
                     </div>
                     <div class="item__footer">
                        <h3 class="f__h3 text__base__white">
                          {{ $t['student_name'] ?? '' }}
                          @if(!empty($t['father_name']))
                            <span>Father Of {{ $t['father_name'] }}</span>
                          @endif
                        </h3>
                        <i class="icon__box"><img src="{{ asset('frontend/assets/images/avd/Objects.svg') }}" alt=""></i>
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-{{ $idx }}">
                                 <div class="white__bg__box">
                                    <i class="icon__box"><span><img src="{{ asset('frontend/assets/images/avd/play-icon.svg') }}" alt=""></span></i>
                                 </div>
                              </a>
                     </div>
                  </div>
               </div>

               <div class="modal modal__warp fade" id="exampleModal-{{$idx}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal__dialog">
                     <div class="modal-content modal__content">
                        <button type="button" class="btn-close btn__close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="modal-body modal__body">
                           <iframe class="m__video" width="100%" src="https://www.youtube.com/embed/fowEEN1S4w8?si=8vlO9YOMBCpvZUEE" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                     </div>
                  </div>
               </div>

               @endforeach
            </div>
            <div class="slider__nav__wrap">
               <button class="slider-nav prev" type="button" aria-label="Previous">
                  <img src="{{ asset('frontend/assets/images/avd/left-arrow.svg') }}" alt="Previous">
               </button>
               <button class="slider-nav next" type="button" aria-label="Next">
                  <img src="{{ asset('frontend/assets/images/avd/right-arrow.svg') }}" alt="Next">
               </button>
            </div>
            </div>
          </div>
       </div>
    </div>

    <div class="large__block">
       <div class="container">
          <div class="heading__wrap spacing__80">
            @php $ct = $c['ananad_vihar_home_counters'] ?? []; $clist = $ct['counters'] ?? []; @endphp
            <h2 class="f__h2">{{ $ct['title'] ?? '' }}</h2>
            @if(!empty($ct['description']))
              <p>{{ $ct['description'] }}</p>
            @endif
          </div>
          <div class="counter__wrapp spacing__80">
            @foreach($clist as $ci)
            <div class="counter__item">
               <h4 class="f__h4">{{ $ci['title'] ?? '' }}</h4>
               <h2 class="f__h2__big">{{ $ci['head'] ?? '' }}</h2>
               @if(!empty($ci['description']))
                 <p class="spacing__32">{{ $ci['description'] }}</p>
               @endif
            </div>
            @endforeach
          </div>
       </div>
    </div>
 </div>
@endsection



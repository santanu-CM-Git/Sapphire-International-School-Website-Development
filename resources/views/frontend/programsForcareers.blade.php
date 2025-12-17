@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Programs for Careers')
@section('meta_description', 'Programs for Careers at Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['programs_career_banner']['title'] ?? 'Programs for Careers';
    $bannerImage = $page['programs_career_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $contentBox4 = $page['programs_career_content_box_4'] ?? [];
    $pointBox = $page['programs_career_point_box'] ?? [];
    $candidatesApply = $page['programs_career_candidates_apply'] ?? [];
@endphp

@section('content')
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('storage') .'/'. $bannerImage }}" alt="{{ $bannerTitle }}" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small">{{ $firstPart }}</h2>
                        <h1 class="f__h1">{{ $secondPart }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="#">People</a></li>
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

               @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Programs for Careers'])

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  @if(!empty($contentBox4))
                  <h2 class="f__h2">{{ $contentBox4['title'] ?? 'Careers' }}</h2>

                  <div class="two__col__wrap spacing__16">
                     <div class="content__wid__670">
                        @if(!empty($contentBox4['description']))
                        <div class="spacing__16">
                           {!! $contentBox4['description'] !!}
                        </div>
                        @endif

                        @if(!empty($contentBox4['subtitle']))
                        <h3 class="f__h3__large f90__font spacing__16">{{ $contentBox4['subtitle'] }}</h3>
                        @endif

                        @if(!empty($contentBox4['shortdesc']))
                        <p class="spacing__08">{{ $contentBox4['shortdesc'] }}</p>
                        @endif

                        @if(!empty($contentBox4['points']))
                        <div class="programs__wrap">
                           <ul class="experiment__list spacing__16">
                              @foreach($contentBox4['points'] as $point)
                              <li>{!! $point !!}</li>
                              @endforeach
                           </ul>
                        </div>
                        @endif
                     </div>

                     @if(!empty($contentBox4['image']))
                     <div class="content__wid__500">
                        <div class="long__image__box long__img__box">
                           <img src="{{ asset('storage') .'/'. $contentBox4['image'] }}" alt="{{ $contentBox4['title'] ?? 'Careers' }}" >
                        </div>
                     </div>
                     @endif
                  </div>
                  @endif

                  <!-- Other Perks Section -->
                  @if(!empty($pointBox))
                  <div class="bg__content__wrapp full__wid__bg corner__radious__56 padding__40 spacing__margin__80">
                     <h2 class="f__h2 ">{{ $pointBox['title'] ?? 'Others Perks:' }}</h2>
                     <div class="display__flex">
                        @if(!empty($pointBox['points']))
                        @php
                            $points = $pointBox['points'];
                            $pointsArray = array_values($points);
                            $halfCount = ceil(count($pointsArray) / 2);
                            $firstHalf = array_slice($pointsArray, 0, $halfCount);
                            $secondHalf = array_slice($pointsArray, $halfCount);
                        @endphp

                        <div class="content__wid__520 programs__wrap">
                           <ul class="experiment__list spacing__16">
                              @foreach($firstHalf as $point)
                              <li>{!! $point !!}</li>
                              @endforeach
                           </ul>
                        </div>

                        <div class="content__wid__520 programs__wrap padding__right__100">
                           <ul class="experiment__list spacing__16">
                              @foreach($secondHalf as $point)
                              <li>{!! $point !!}</li>
                              @endforeach
                           </ul>
                        </div>
                        @endif
                     </div>
                  </div>
                  @endif

                  <!-- Apply Section -->
                  @if(!empty($candidatesApply))
                  <div class="spacing__80">
                     @if(!empty($candidatesApply['title']))
                     <h3 class="f__h3__large f90__font"><span>{{ $candidatesApply['title'] }}</span></h3>
                     @endif

                     @if(!empty($candidatesApply['button_link']))
                     <div class="button__wrapp spacing__32">
                        <a class="colored__btn" href="{{ $candidatesApply['button_link'] }}">
                           <i class="icon__box"><img src="assets/images/btn-arrow.svg" alt=""></i>Apply Here
                        </a>
                     </div>
                     @endif

                     @if(!empty($candidatesApply['content']))
                     <div class="spacing__24">
                        {!! $candidatesApply['content'] !!}
                     </div>
                     @endif
                  </div>
                  @endif
               </div>
            </div>
         </div>
      </div>

@endsection

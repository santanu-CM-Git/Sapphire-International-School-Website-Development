@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Admission Procedure')
@section('meta_description', 'Admission Procedure at Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['admission_procedure_banner']['title'] ?? 'Admission Procedure';
    $bannerImage = $page['admission_procedure_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 1)); // first two words
    $secondPart = implode(' ', array_slice($parts, 1)); // remaining words

    // Get content sections
    $contentBox2 = $page['admission_procedure_content_box_2'] ?? [];
    $pointBoxOne = $page['admission_procedure_point_box_one'] ?? [];
    $pointBoxTwo = $page['admission_procedure_point_box_two'] ?? [];
    $pointBoxThree = $page['admission_procedure_point_box_three'] ?? [];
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
                <li><a href="#">Admission</a></li>
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Admission Procedure'])

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  @if(!empty($contentBox2))
                  <h2 class="f__h2">{{ $contentBox2['title'] ?? 'Admission Procedure' }}</h2>

                  <div class="two__col__wrap spacing__24">
                     @if(!empty($contentBox2['image']))
                     <div class="content__wid__450 spacing__bottom__90">
                        <div class="image__box__outer pos__sticky">
                           <div class="long__image__box">
                              <img src="{{ asset('storage') .'/'. $contentBox2['image'] }}" alt="{{ $contentBox2['title'] ?? 'Admission Procedure' }}" >

                              <div class="button__wrapp spacing__40">
                                 <a class="colored__btn" href="https://admissionsnoida.sapphireschool.in/" target="_blank"><i class="icon__box"><img src="{{ asset('assets/images/btn-arrow.svg')}} " alt=""></i>APPLY NOW</a>
                              </div>

                           </div>
                        </div>
                     </div>
                     @endif

                     <div class="content__wid__700">
                        <div class="programs__wrap">
                           @if(!empty($contentBox2['description']))
                           <div class="spacing__16">
                              {!! $contentBox2['description'] !!}
                           </div>
                           @endif

                           @if(!empty($contentBox2['points']))
                           <ul class="experiment__list spacing__16">
                              @foreach($contentBox2['points'] as $point)
                              <li>{!! $point !!}</li>
                              @endforeach
                           </ul>
                           @endif
                        </div>
                     </div>
                  </div>
                  @endif

                  <!-- Supporting Documents Section -->
                  @if(!empty($pointBoxOne))
                  <div class="purple__bg__color corner__radious__56 spacing__margin__40 padding__40">
                     <div class="inner__wrapp">
                        <h2 class="f__h2">{{ $pointBoxOne['title'] ?? 'Supporting Documents' }}</h2>
                        <div class="display__flex">
                           @if(!empty($pointBoxOne['points']))
                           @php
                               $points = $pointBoxOne['points'];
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

                           <div class="content__wid__520 programs__wrap">
                              <ul class="experiment__list spacing__16">
                                 @foreach($secondHalf as $point)
                                 <li>{!! $point !!}</li>
                                 @endforeach
                              </ul>
                           </div>
                           @endif
                        </div>
                     </div>
                  </div>
                  @endif

                  <!-- Admission Formalities Section -->
                  @if(!empty($pointBoxTwo))
                  <h2 class="f__h2 spacing__80">{{ $pointBoxTwo['title'] ?? 'Admission Formalities' }}</h2>
                  <div class="programs__wrap">
                     @if(!empty($pointBoxTwo['points']))
                     <ul class="experiment__list spacing__16">
                        @foreach($pointBoxTwo['points'] as $point)
                        <li>{!! $point !!}</li>
                        @endforeach
                     </ul>
                     @endif
                  </div>
                  @endif

                  <!-- Competency Level Test Section -->
                  @if(!empty($pointBoxThree))

                  @php
                            $points = $pointBoxThree['points'];
                            $pointsArray = array_values($points);
                            // dd($pointBoxThree['points']);
                  @endphp

                  <div class="bg__content__wrapp full__wid__bg corner__radious__56 padding__40 spacing__margin__80">
                     <h2 class="f__h2 ">{{ $pointBoxThree['title'] ?? 'Competency Level Test' }}</h2>
                     <p class="spacing__24">{{ $pointsArray[0] }}</p>
                     <div class="display__flex">
                        @if(!empty($pointBoxThree['points']))
                        @php


                            // ✅ Remove the first element
                            array_shift($pointsArray);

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

                        <div class="content__wid__520 programs__wrap">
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

                  <div class="button__wrapp spacing__48">
                     <a class="colored__btn margin__auto" href="https://admissionsnoida.sapphireschool.in/" target="_blank"><i class="icon__box"><img src="assets/images/btn-arrow.svg" alt=""></i>APPLY NOW</a>
                  </div>

               </div>
            </div>
         </div>
      </div>

@endsection

@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Scholarship & Financial')
@section('meta_description', 'Scholarship & Financial of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['scholarship_financial_banner']['title'] ?? 'Scholarship & Financial';
    $bannerImage = $page['scholarship_financial_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first word
    $secondPart = implode(' ', array_slice($parts, 2, 1)); // remaining words

    // Get content sections
    $entrySection = $page['scholarship_entry_section'] ?? [];
    $eligibilityCriteria = $page['eligibility_criteria'] ?? [];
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

              @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Scholarship & Financial'])

               <div class="inner__wrapp">
                  <!-- Entry Section -->
                  @if(!empty($entrySection))
                  <div class="two__col__wrapp">
                     <div class="content__wid__710">
                        <h2 class="f__h2">{{ $entrySection['heading'] ?? 'Scholarship & Financial' }}</h2>
                        <p class="spacing__24">{!! $entrySection['description'] ?? '' !!}</p>

                        @if(!empty($entrySection['second_heading']))
                        <h3 class="f__h3__large spacing__40">{!! $entrySection['second_heading'] !!}</h3>
                        @endif

                        @if(!empty($entrySection['points']))
                        <div class="display__flex">
                           @php
                              $points = $entrySection['points'];
                              $halfCount = ceil(count($points) / 2);
                              $firstHalf = array_slice($points, 0, $halfCount);
                              $secondHalf = array_slice($points, $halfCount);
                           @endphp

                           <div class="programs__wrap">
                              <ul class="experiment__list spacing__24">
                                 @foreach($firstHalf as $point)
                                 <li>{{ $point }}</li>
                                 @endforeach
                              </ul>
                           </div>

                           @if(!empty($secondHalf))
                           <div class="programs__wrap">
                              <ul class="experiment__list spacing__24">
                                 @foreach($secondHalf as $point)
                                 <li>{{ $point }}</li>
                                 @endforeach
                              </ul>
                           </div>
                           @endif
                        </div>
                        @endif
                     </div>

                     <div class="content__wid__645">
                        @if(!empty($entrySection['image']))
                        <div class="left__radius__img__box">
                           <img src="{{ asset('storage') .'/'. $entrySection['image'] }}" alt="{{ $entrySection['heading'] ?? 'Scholarship' }}" />
                        </div>
                        @endif
                     </div>
                  </div>
                  @endif

                  <!-- Eligibility Criteria Section -->
                  @if(!empty($eligibilityCriteria))
                  <h2 class="f__h2 spacing__80">{{ $eligibilityCriteria['heading'] ?? 'Scholarship Eligibility Criteria' }}</h2>

                  @if(!empty($eligibilityCriteria['sections']))
                     @foreach($eligibilityCriteria['sections'] as $index => $section)
                     <h3 class="f__h3__large f90__font spacing__40">{{ $section['title'] ?? '' }}</h3>

                     @if(!empty($section['points']))
                     <div class="programs__wrap">
                        <ul class="experiment__list spacing__24">
                           @foreach($section['points'] as $point)
                           <li>{{ $point }}</li>
                           @endforeach
                        </ul>
                     </div>
                     @endif

                     @if($index === 0 && !empty($eligibilityCriteria['notes']))
                     <!-- Notes Section - After First Section -->
                     <h3 class="f__h3__large spacing__24">Note:</h3>
                     <div class="programs__wrap">
                        <ul class="experiment__list spacing__24">
                           @foreach($eligibilityCriteria['notes'] as $note)
                           <li>{{ $note }}</li>
                           @endforeach
                        </ul>
                     </div>
                     @endif
                     @endforeach
                  @endif

                  <!-- Important Note -->
                  @if(!empty($eligibilityCriteria['important_note']))
                  <p class="black__para spacing__24">{{ $eligibilityCriteria['important_note'] }}</p>
                  @endif
                  @endif
               </div>
            </div>
         </div>
      </div>

@endsection

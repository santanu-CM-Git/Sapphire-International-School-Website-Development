@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Programs for Learner')
@section('meta_description', 'Programs for Learner at Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['learner_program_banner']['title'] ?? 'Programs for Learner';
    $bannerImage = $page['learner_program_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get curriculum tabs
    $curriculumTabs = $page['learner_program_curriculum_tab']['tabs'] ?? [];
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

                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Program for Learner'])

               <div class="inner__wrapp">
                  <div class="programs__wrap">
                     <!-- Dynamic Tabs Navigation -->
                     <ul class="nav nav-tabs programs__nav__tabs" id="myTab" role="tablist">
                        @foreach($curriculumTabs as $index => $tab)
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link {{ $index === 0 ? 'active' : '' }}"
                                   id="{{ strtolower(str_replace(' ', '', $tab['name'])) }}-tab"
                                   data-bs-toggle="tab"
                                   data-bs-target="#{{ strtolower(str_replace(' ', '', $tab['name'])) }}"
                                   type="button"
                                   role="tab"
                                   aria-controls="{{ strtolower(str_replace(' ', '', $tab['name'])) }}"
                                   aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                              {{ $tab['name'] }}
                           </button>
                        </li>
                        @endforeach
                     </ul>

                     <!-- Dynamic Tab Content -->
                     <div class="tab-content tab__content spacing__56" id="myTabContent">
                        @foreach($curriculumTabs as $tabIndex => $tab)
                        <div class="tab-pane tab__pane fade {{ $tabIndex === 0 ? 'show active' : '' }}"
                             id="{{ strtolower(str_replace(' ', '', $tab['name'])) }}"
                             role="tabpanel"
                             aria-labelledby="{{ strtolower(str_replace(' ', '', $tab['name'])) }}-tab">

                           @foreach($tab['contents'] as $contentIndex => $content)
                              @if($contentIndex === 0)
                                 <!-- First content item with tab header -->
                                 <div class="two__col__wrapp">
                                    <div class="content__wid__630">
                                       <h2 class="f__h2">{{ $tab['name'] }}</h2>
                                       <div class="tab__heading__wrapp spacing__48">
                                          <i class="icon__box"><img src="{{ asset('frontend/assets/images/bulb.svg') }} " alt=""></i>
                                          <h3 class="f__h3__large">{{ $content['heading'] }}</h3>
                                       </div>
                                       {!! $content['description'] !!}

                                       @if(isset($content['points']))
                                          <ul class="experiment__list spacing__24">
                                             @foreach($content['points'] as $point)
                                             <li>{{ $point }}</li>
                                             @endforeach
                                          </ul>
                                       @endif
                                    </div>
                                    <div class="content__wid__520">
                                       @if($content['image_position'] === 'right')
                                          <div class="{{ $tabIndex === 0 ? 'long__image__box' : 'image__box' }}">
                                             <img src="{{ asset('storage') .'/'. $content['image'] }}" alt="{{ $content['heading'] }}">
                                          </div>
                                       @endif
                                    </div>
                                 </div>

                                 @if($tab['gallery']['enable'] === 'yes')
                                 <!-- Gallery Section -->
                                 <div class="image__gallery__wrap spacing__56">
                                    <h3 class="f__h3__large">{{ $tab['gallery']['heading'] }}</h3>
                                    <div class="image__gallery spacing__32">
                                       <div id="image__gallery__swiper" class="image__gallery__swiper">
                                          @foreach($tab['gallery']['items'] as $item)
                                          <div class="slide-item slide__item">
                                             <div class="carousel__item">
                                                <div class="image__card">
                                                   <div class="image__box">
                                                      <img src="{{ asset('storage') .'/'. $item['image'] }}" alt="{{ $item['title'] }}" />
                                                   </div>
                                                   <h3 class="f__h3__medium spacing__24">{{ $item['title'] }}</h3>
                                                </div>
                                             </div>
                                          </div>
                                          @endforeach
                                       </div>
                                    </div>
                                 </div>
                                 @endif

                              @else
                                 <!-- Subsequent content items -->
                                 @php
                                        $descriptions = explode('</p>', $content['description']);
                                        $descriptions = array_filter($descriptions); // remove empty items
                                        $count = count($descriptions);

                                        $hasMultipleParagraphs = $count > 1;
                                        $firstParagraph = '';
                                        $remainingContent = '';

                                        if ($count === 2) {
                                            // Split 1:1
                                            $firstParagraph = trim($descriptions[0]) . '</p>';
                                            $remainingContent = trim($descriptions[1]) . '</p>';
                                        } elseif ($count === 3) {
                                            // Split 2:1
                                            $firstParagraph = trim($descriptions[0]) . '</p>' . trim($descriptions[1]) . '</p>';
                                            $remainingContent = trim($descriptions[2]) . '</p>';
                                        } elseif ($count > 3) {
                                            // Default rule: 2:1 (first two, rest)
                                            $firstParagraph = trim($descriptions[0]) . '</p>' . trim($descriptions[1]) . '</p>';
                                            $remainingContent = implode('</p>', array_slice($descriptions, 2)) . '</p>';
                                        }
                                    @endphp
                                 @if($content['bg_color'] === 'yes')
                                 <!-- Background colored section -->
                                 <div class="bg__content__wrapp full__wid__bg corner__radious__left__top corner__radious__left__bottom spacing__margin__80 padding__40">
                                    <div class="content__with__bg__color full__wid__bg"></div>
                                    <div class="inner__wrapp">
                                       <div class="two__col__wrapp">
                                          @if($content['image_position'] === 'left')
                                          <div class="content__wid__440">
                                             <div class="mdl__height__image__box lng__image__box">
                                                <img src="{{ asset('storage') .'/'. $content['image'] }}" alt="{{ $content['heading'] }}">
                                             </div>
                                          </div>
                                          @endif
                                          <div class="content__wid__630">
                                             <div class="tab__heading__wrapp spacing__48">
                                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/bulb.svg') }}" alt=""></i>
                                                <h3 class="f__h3__large">{{ $content['heading'] }}</h3>
                                             </div>
                                             {!! $content['description'] !!}
                                          </div>
                                          @if($content['image_position'] === 'right')
                                          <div class="content__wid__440">
                                             <div class="mdl__height__image__box lng__image__box">
                                                <img src="{{ asset('storage') .'/'. $content['image'] }}" alt="{{ $content['heading'] }}">
                                             </div>
                                          </div>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                                 @else
                                 <!-- Regular section -->
                                 <div class="two__col__wrapp spacing__{{ $content['heading'] === 'Learner Council' ? '72' : '80' }}">
                                    @if($content['image_position'] === 'left')
                                    <div class="content__wid__440">
                                       <div class="{{ $content['heading'] === 'The Human Library' ? 'small__img__box' : 'mdl__height__image__box' }}">
                                          <img src="{{ asset('storage') .'/'. $content['image'] }}" alt="{{ $content['heading'] }}">
                                       </div>
                                    </div>
                                    @endif
                                    <div class="content__wid__630">
                                       <div class="tab__heading__wrapp {{ $content['heading'] === 'The Human Library' ? '' : 'spacing__48' }}">
                                          <i class="icon__box"><img src="{{ asset('frontend/assets/images/bulb.svg') }}" alt=""></i>
                                          <h3 class="f__h3__large">{{ $content['heading'] }}</h3>
                                       </div>
                                       @if($hasMultipleParagraphs && ($content['heading'] === 'Learner Council' || $content['heading'] === 'The Human Library'))
                                          {!! $firstParagraph !!}
                                       @else
                                          {!! $content['description'] !!}
                                       @endif
                                    </div>
                                    @if($content['image_position'] === 'right')
                                    <div class="content__wid__440">
                                       <div class="mdl__height__image__box">
                                          <img src="{{ asset('storage') .'/'. $content['image'] }}" alt="{{ $content['heading'] }}">
                                       </div>
                                    </div>
                                    @endif
                                 </div>

                                 @if($hasMultipleParagraphs && ($content['heading'] === 'Learner Council' || $content['heading'] === 'The Human Library'))
                                    {!! $remainingContent !!}
                                 @endif
                                 @endif

                                 {{-- Points Section --}}
                                 @if(isset($content['points']) && $content['bg_color'] !== 'yes')
                                    @php
                                        $pointsToShow = $content['points'];
                                        $remainingPoints = [];

                                        // For Tab 3 only (index = 2)
                                        if($tabIndex === 2 && count($content['points']) > 2) {
                                            $pointsToShow   = array_slice($content['points'], 0, 2);
                                            $remainingPoints = array_slice($content['points'], 2);
                                        }
                                    @endphp

                                    <!-- First UL (always rendered) -->
                                    <ul class="experiment__list spacing__24">
                                        @foreach($pointsToShow as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>

                                    <!-- Second UL (only for Tab 3 when points > 2) -->
                                    @if(!empty($remainingPoints))
                                    <ul class="experiment__list spacing__24 full__width__list">
                                        @foreach($remainingPoints as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                    @endif
                                 @endif

                              @endif
                           @endforeach

                        </div>
                        @endforeach
                     </div>

                  </div>
               </div>
            </div>
         </div>
      </div>


@endsection



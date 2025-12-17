@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Why Sapphire')
@section('meta_description', 'Why Sapphire International School?')

@php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['why_sapphire_banner']['title'] ?? '';
    $titleParts = explode(' ', $bannerTitle);

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Legacy', 'url' => '#'],
        ['title' => 'Vision, Mission & Core Values', 'url' => '#'],
        ['title' => 'Why Sapphire', 'url' => '#'],
        ['title' => 'The Navigators', 'url' => '#'],
        ['title' => 'Awards & Accolades', 'url' => '#']
    ];
@endphp

@section('content')
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">

                <img src="{{ asset('storage') .'/'. $page['why_sapphire_banner']['image'] }}" alt="" />

        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small">{{ $titleParts[0] ?? '' }}</h2>
                        <h1 class="f__h1">{{ $titleParts[1] ?? '' }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="#">ABOUT US</a></li>
                <li>{{ $page['why_sapphire_banner']['title'] ?? '' }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

               <!-- Sidebar -->
               @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Why Sapphire'])

                @php
                     $whyTitle = $page['why_sapphire_school']['heading'] ?? '';
                     $whytitleParts = explode(' ', $whyTitle, 1);
                @endphp

               <div class="inner__wrapp">
                  <div class="two__col__wrapp">
                     <div class="content__wid__482 content__wid__full">
                        <h2 class="f__h2">{{ $page['why_sapphire_school']['heading'] ?? '' }} </h2>
                     </div>
                     <div class="content__wid__630 content__wid__full">
                       {!! html_entity_decode($page['why_sapphire_school']['description'] ?? '') !!}
                     </div>
                  </div>


                  <div class="img__content__card__list spacing__48">
                     <div class="flip-card" tabIndex="0">
                        <div class="flip-card-inner">
                           <div class="flip-card-front img__content__card">
                              <div class="number__wrap"></div>
                              <h3 class="f__h3__medium text__center spacing__24">{{ $page['why_sapphire_school']['items'][0]['title'] ?? '' }}</h3>
                           </div>
                           <div class="flip-card-back" style="background-image: url('{{ asset('storage') .'/'. $page['why_sapphire_school']['items'][0]['image'] }}')"></div>
                        </div>
                     </div>
                     <div class="flip-card" tabIndex="1">
                        <div class="flip-card-inner">
                           <div class="flip-card-front img__content__card">
                              <div class="number__wrap"></div>
                              <h3 class="f__h3__medium text__center spacing__24">{{ $page['why_sapphire_school']['items'][1]['title'] ?? '' }}</h3>
                           </div>
                           <div class="flip-card-back" style="background-image: url('{{ asset('storage') .'/'. $page['why_sapphire_school']['items'][1]['image'] }}')"></div>
                        </div>
                     </div>
                     <div class="flip-card" tabIndex="2">
                        <div class="flip-card-inner">
                           <div class="flip-card-front img__content__card">
                              <div class="number__wrap"></div>
                              <h3 class="f__h3__medium text__center spacing__24">{{ $page['why_sapphire_school']['items'][2]['title'] ?? '' }}</h3>
                           </div>
                           <div class="flip-card-back" style="background-image: url('{{ asset('storage') .'/'. $page['why_sapphire_school']['items'][2]['image'] }}')"></div>
                        </div>
                     </div>
                  </div>


                  <div class="content__wid__full margin__auto spacing__80">
                     <h2 class="f__h2 text__center">{{ $page['our_differentiator']['heading'] ?? '' }}</h2>
                     <p class="content__wid__877 margin__auto text__center spacing__24">{{ $page['our_differentiator']['description'] ?? '' }}</p>
                  </div>
                  <div class="purple__bg__color spacing__margin__40 padding__40 corner__radious__56">
                     <div class="inner__wrapp">
                        <h2 class="f__h2__medium">{{ $page['our_differentiator']['ginie_title'] ?? '' }}</h2>
                        <h4 class="f__h3__large spacing__24">Introduction & Vision</h4>
                        <p class="spacing__16">{!! html_entity_decode($page['our_differentiator']['intro_vision'] ?? '') !!}</p>
                        <div class="content__wid__full spacing__40">
                           <div class="two__col__wrapp">
                              <div class="content__wrap">
                                 <h4 class="f__h3__large">What Makes Ginie Unique</h4>
                                 <p class="spacing__16">{!! html_entity_decode($page['our_differentiator']['ginie_unique_desc'] ?? '') !!}</p>
                                 <div class="list__both__side">
                                    <ul class="list__main spacing__24">
                                        @foreach($page['our_differentiator']['unique_points'] as $unique)
                                            <li>{{$unique}}</li>

                                        @endforeach
                                    </ul>
                                 </div>
                                 <h4 class="f__h3__large spacing__48">Empowering Educators & Learners Alike</h4>
                                 <p class="spacing__16">{!! html_entity_decode($page['our_differentiator']['empowering_desc'] ?? '') !!}</p>
                              </div>
                              <div class="content__wid__410 content__wid__full margin__auto">
                                 <div class="small__img__box">
                                    @if(isset($page['our_differentiator']['image']))
                                        <img src="{{ asset('storage') .'/'. $page['our_differentiator']['image'] }}" alt="" />
                                    @endif
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>


                  <div class="content__wid__full spacing__margin__80">
                     <h2 class="f__h2">{{ $page['why_sapphire_student_led_conference']['heading'] ?? '' }}</h2>
                     <p class="spacing__24">{!! html_entity_decode($page['why_sapphire_student_led_conference']['description'] ?? '') !!}</p>

                    @foreach($page['why_sapphire_student_led_conference']['blocks'] as $slcblock)
                     <h3 class="f__h3__large text__secondary__color spacing__32">{{ $slcblock['title'] }}</h3>
                     <p class="spacing__16">{!! html_entity_decode($page['why_sapphire_student_led_conference']['description'] ?? '') !!}</p>
                     @endforeach
                    </div>


                  <div class="bg__content__wrapp full__wid__bg corner__radious__56 padding__40 spacing__margin__80">
                     <h2 class="f__h2__medium">{{ $page['why_sapphire_big_content_image']['heading'] ?? '' }}</h2>
                     <p class="spacing__24">{!! html_entity_decode($page['why_sapphire_big_content_image']['description'] ?? '') !!}</p>

                     {{-- First row --}}
                        @foreach($page['why_sapphire_big_content_image']['blocks'] as $index => $bigblock)
                            @if($index === 0)
                                <h3 class="f__h3__large text__secondary__color spacing__24">{{ $bigblock['title'] }}</h3>
                                <p class="spacing__16">{{ $bigblock['description'] }}</p>
                            @endif
                        @endforeach


                        {{-- Second + Third row with single image --}}
                        <div class="two__col__wrapp spacing__margin__40">
                            <div class="content__wid__410 content__wid__full margin__auto">
                                <div class="sm__height__img__box">
                                    @if(isset($page['why_sapphire_big_content_image']['image']))
                                        <img src="{{ asset('storage/'.$page['why_sapphire_big_content_image']['image']) }}" alt="" />
                                    @endif
                                </div>
                            </div>
                            <div class="content__wid__670 content__wid__full">
                                @foreach($page['why_sapphire_big_content_image']['blocks'] as $index => $bigblock)
                                    @if($index === 1 || $index === 2)
                                        <h3 class="f__h3__large text__secondary__color spacing__20">{{ $bigblock['title'] }}</h3>
                                        <p class="spacing__16">{{ $bigblock['description'] }}</p>
                                    @endif
                                @endforeach
                            </div>
                        </div>


                        {{-- Fourth row onwards --}}
                        @foreach($page['why_sapphire_big_content_image']['blocks'] as $index => $bigblock)
                            @if($index >= 3)
                                <h3 class="f__h3__large text__secondary__color spacing__40">{{ $bigblock['title'] }}</h3>
                                <p class="spacing__16">{{ $bigblock['description'] }}</p>
                            @endif
                        @endforeach
                    </div>
               </div>
            </div>
         </div>
      </div>


 @endsection







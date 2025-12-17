@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Vision, Mission & Core Values')
@section('meta_description', 'Vision, Mission & Core Values of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['corevalue_banner']['title'] ?? '';
    $titleParts = explode('&', $bannerTitle);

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
            <img src="{{ asset('storage') .'/'. $page['corevalue_banner']['image'] }}" alt="" />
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
                <li>{{ $page['corevalue_banner']['title'] ?? '' }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp spacing__margin__64 global__sidebar__direction">
               <!-- Sidebar -->
                {{-- @include('frontend.components.sidebar', [
                    'title' => 'About Us',
                    'items' => $sidebarItems,
                    'activeItem' => 'Vision, Mission & Core Values'
                ]) --}}
                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Vision, Mission & Core Values'])


               <div class="inner__wrapp">
                  <div class="two__col__wrapp">
                     <div class="content__wid__645 content__wrap">
                        <h2 class="f__h2">{!! html_entity_decode($page['corevalue_image_content']['title'] ?? '') !!}</h2>
                        <p class="spacing__24">{!! html_entity_decode($page['corevalue_image_content']['description'] ?? '') !!}</p>


                        @if(isset($page['corevalue_image_content']['labels']) && is_array($page['corevalue_image_content']['labels']))
                            @foreach($page['corevalue_image_content']['labels'] as $index => $label)
                                <div class="header__icon__wrap spacing__32">
                                   <div class="heading__wrapp">
                                      <i class="icon__box">
                                          @if(!empty($label['icon']))
                                              <img src="{{ asset('storage/' . $label['icon']) }}" alt="" />
                                          @endif
                                      </i>
                                      <h3 class="f__h3">{{ $label['title'] ?? '' }}</h3>
                                   </div>
                                </div>
                                @if($index == 0)
                                    <p class="spacing__24">{!! html_entity_decode($label['desc'] ?? '') !!}</p>
                                @else
                                    <div class="list__with__border spacing__24">
                                       {!! html_entity_decode($label['desc'] ?? '') !!}
                                    </div>
                                @endif
                            @endforeach
                        @endif




                     </div>
                     <div class="content__wid__450 content__wid__full">
                        <div class="single__image__box">
                           <img src="{{ asset('storage/' . ($page['corevalue_image_content']['image'] ?? '')) }}" alt="" />
                        </div>
                     </div>
                  </div>
                  <div class="content__wid__full spacing__margin__80">
                     <div class="purple__bg__color corner__radious__56">
                        <div class="image__box">
                           <img src="{{ asset('storage/' . ($page['corevalue_what_stand_for']['image'] ?? '')) }}" alt="" />
                        </div>
                        <div class="content__wid__570 content__wid__full">
                           <h2 class="f__h2">{!! html_entity_decode($page['corevalue_what_stand_for']['title'] ?? '') !!}</h2>
                           <p class="spacing__24">{!! html_entity_decode($page['corevalue_what_stand_for']['description'] ?? '') !!}</p>
                           <div class="list__both__side spacing__32">
                              <ul class="li__1">
                                  @if(isset($page['corevalue_what_stand_for']['values']) && is_array($page['corevalue_what_stand_for']['values']))
                                      @foreach(array_slice($page['corevalue_what_stand_for']['values'], 0, 3) as $value)
                                            <li class="f__h4">
                                                <i class="icon__box">
                                                    @if(!empty($value['icon']))
                                                        <img src="{{ asset('storage/'.$value['icon']) }}" alt="" />
                                                    @endif
                                                </i>
                                                {{ strtoupper($value['title'] ?? '') }}
                                            </li>
                                        @endforeach
                                  @endif
                              </ul>
                              <ul class="li__2">
                                  @if(isset($page['corevalue_what_stand_for']['values']) && is_array($page['corevalue_what_stand_for']['values']))
                                      @foreach(array_slice($page['corevalue_what_stand_for']['values'], 3) as $value)
                                            <li class="f__h4">
                                                <i class="icon__box">
                                                    @if(!empty($value['icon']))
                                                        <img src="{{ asset('storage/'.$value['icon']) }}" alt="" />
                                                    @endif
                                                </i>
                                                {{ strtoupper($value['title'] ?? '') }}
                                            </li>
                                        @endforeach
                                  @endif
                              </ul>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>





    @endsection

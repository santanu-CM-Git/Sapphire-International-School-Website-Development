@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Awards And Accolades')
@section('meta_description', 'Awards and accolades of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['award_accolades_banner']['title'] ?? 'Awards And Accolades';
    $bannerImage = $page['award_accolades_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first 3 words
    $secondPart = $parts[2] ?? '';

    // Get awards sections
    $awardsSections = $page['awards_and_accolades_content']['sections'] ?? [];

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
                <li><a href="#">ABOUT US</a></li>
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">
               @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Awards & Accolades'])

               <div class="inner__wrapp">
                  @foreach($awardsSections as $index => $section)
                  @php
                    $images = array_values(array_filter($section['images'] ?? [], function($img){
                      return !empty($img) && !empty($img['file']);
                    }));
                  @endphp
                  <div class="two__col__wrapp {{ $index > 0 ? 'spacing__64' : '' }}">
                     <div class="content__wid__450 content__wid__full">
                        <div class="image__carousel">
                           @if(count($images) > 1)
                           <!-- Multiple images - use carousel -->
                           <div id="carouselExampleIndicators-{{ $index }}" class="carousel slide" data-bs-ride="carousel">
                              @if(count($images) > 1)
                              <div class="carousel-indicators">
                                @foreach($images as $imgIndex => $image)
                                 <button type="button"
                                         data-bs-target="#carouselExampleIndicators-{{ $index }}"
                                         data-bs-slide-to="{{ $imgIndex }}"
                                         class="{{ $imgIndex === 0 ? 'active' : '' }}"
                                         aria-current="{{ $imgIndex === 0 ? 'true' : 'false' }}"
                                         aria-label="Slide {{ $imgIndex + 1 }}">
                                 </button>
                                 @endforeach
                              </div>
                              @endif

                              <div class="carousel-inner">
                                @foreach($images as $imgIndex => $image)
                                 <div class="carousel-item carousel__item {{ $imgIndex === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage') .'/'. $image['file'] }}" alt="{{ $section['title'] }}" />
                                 </div>
                                 @endforeach
                              </div>

                              @if(count($images) > 1)
                              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators-{{ $index }}" data-bs-slide="prev">
                                 <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                 <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators-{{ $index }}" data-bs-slide="next">
                                 <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                 <span class="visually-hidden">Next</span>
                              </button>
                              @endif
                           </div>
                           @else
                           <!-- Single image - no carousel needed -->
                           <div class="carousel-inner">
                              <div class="carousel-item carousel__item active">
                                @if(isset($images[0]))
                                <img src="{{ asset('storage') .'/'. $images[0]['file'] }}" alt="{{ $section['title'] }}" />
                                @endif
                              </div>
                           </div>
                           @endif
                        </div>
                     </div>

                     <div class="content__wrap">
                        <h2 class="f__h2">{{ $section['title'] }}</h2>
                        <div class="award__description spacing__24">
                           {!! $section['description'] !!}
                        </div>
                     </div>
                  </div>
                  @endforeach
               </div>
            </div>
         </div>
      </div>

@endsection

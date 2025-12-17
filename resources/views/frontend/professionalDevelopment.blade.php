@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Professional Development Programs')
@section('meta_description', 'Professional Development Programs at Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['professional_development_banner']['title'] ?? 'Professional Development Programs';
    $bannerImage = $page['professional_development_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $imageContent = $page['professional_development_image_content'] ?? [];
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

                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Professional Development Programs'])

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  @if(!empty($imageContent))
                  <h2 class="f__h2">{{ $imageContent['title'] ?? 'Professional Development Programs' }}</h2>

                  <div class="two__col__wrap spacing__32">
                     @if(!empty($imageContent['image']))
                     <div class="content__wid__450">
                        <div class="long__image__box long__img__box">
                           <img src="{{ asset('storage') .'/'. $imageContent['image'] }}" alt="{{ $imageContent['title'] ?? 'Professional Development Programs' }}" >
                        </div>
                     </div>
                     @endif

                     <div class="content__wid__680">
                        @if(!empty($imageContent['description']))
                        {!! $imageContent['description'] !!}
                        @endif
                     </div>
                  </div>
                  @endif
               </div>
            </div>
         </div>
      </div>

@endsection

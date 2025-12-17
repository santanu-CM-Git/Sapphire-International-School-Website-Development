@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Alums and Beyond')
@section('meta_description', 'Alums and Beyond at Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['alums_beyond_banner']['title'] ?? 'Alums and Beyond';
    $bannerImage = $page['alums_beyond_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $alumsContent = $page['alums_beyond_alums_and_beyond'] ?? [];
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
                <li><a href="#">Alumni</a></li>
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Alums and Beyond'])

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  @if(!empty($alumsContent))
                  <h2 class="f__h2">{{ $alumsContent['title'] ?? 'Alums and Beyond' }}</h2>

                  @if(!empty($alumsContent['description']))
                  <p class="spacing__12">{{ $alumsContent['description'] }}</p>
                  @endif

                  @if(!empty($alumsContent['main_image']))
                  <div class="content__wid__full">
                     <div class="full__img__box spacing__48">
                        <img src="{{ asset('storage') .'/'. $alumsContent['main_image'] }}" alt="Alumni" >
                     </div>
                  </div>
                  @endif

                  @if(!empty($alumsContent['subtitle']))
                  <h4 class="f__h4 spacing__48">{{ $alumsContent['subtitle'] }}</h4>
                  @endif

                  <!-- Alumni Cards Section -->
                  @if(!empty($alumsContent['alumnis']))
                  <div class="idea__card__wrap spacing__32">
                     @foreach($alumsContent['alumnis'] as $alumni)
                        @if(!empty($alumni['image']))
                        <div class="idea__card">
                           <div class="img__box">
                              <img src="{{ asset('storage') .'/'. $alumni['image'] }}" alt="Alumni" >
                           </div>
                           @if(!empty($alumni['text']) && trim(strip_tags($alumni['text'])) !== '')
                           <div class="card__content">
                              {!! $alumni['text'] !!}
                           </div>
                           @endif
                        </div>
                        @endif
                     @endforeach
                  </div>
                  @endif
                  @endif

                  <div class="button__wrapp spacing__48">
                     <a class="colored__btn margin__auto" href="https://docs.google.com/forms/d/e/1FAIpQLSdQ4iEU2S4DUwbRug_3v1YM3Tkm3DeY0x4vlmXrgrch6WIigA/viewform?usp=sharing&ouid=113728566910781360099" target="_blank"><i class="icon__box"><img src="assets/images/btn-arrow.svg" alt=""></i>JOIN OUR ALUMNI</a>
                  </div>

                  
               </div>

               
            </div>

            
         </div>
      </div>

@endsection

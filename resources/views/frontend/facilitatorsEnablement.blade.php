@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Facilitators - Enablement')
@section('meta_description', 'Facilitators - Enablement at Sapphire International School')

@push('styles')
<style>
.utable__wrap{width:100%;}
.utable__wrap table tr th{border:1px solid #000; padding:10rem;}
.utable__wrap table tr td{border:1px solid #000; padding:10rem; width:150rem; height:150rem;}
.utable__wrap table tr td img{width:100%; height:100%; object-fit:cover;}
</style>
@endpush

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['facilitator_enablement_banner']['title'] ?? 'Facilitators - Enablement';
    $bannerImage = $page['facilitator_enablement_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get facilitator content data
    $facilitatorContent = $page['facilitator_enablement_facilitator_content'] ?? [];
    $firstSection = $facilitatorContent['first'] ?? [];
    $secondSection = $facilitatorContent['second'] ?? [];
    $thirdSection = $facilitatorContent['third'] ?? [];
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

               @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Facilitators-Enablement'])

               <div class="inner__wrapp">
                  <!-- First Section -->
                  @if(!empty($firstSection))
                  <h2 class="f__h2">{{ $firstSection['heading'] ?? 'Facilitators - Enablement' }}</h2>
                  <p class="spacing__16">{{ $firstSection['description'] ?? '' }}</p>
                  @if(!empty($firstSection['image']))
                  <div class="content__wid__full spacing__40">
                     <div class="full__image__box">
                        <img src="{{ asset('storage') .'/'. $firstSection['image'] }}" alt="{{ $firstSection['heading'] ?? '' }}" >
                     </div>
                  </div>
                  @endif
                  @endif

                  <!-- Second Section -->
                  @if(!empty($secondSection))
                  <div class="two__col__wrap spacing__56">
                     <div class="content__wid__724">
                        @if(!empty($secondSection['title']))
                        <h3 class="f__h3__large">{{ $secondSection['title'] }}</h3>
                        @endif

                        @if(!empty($secondSection['description']))
                        {!! $secondSection['description'] !!}
                        @endif

                        @if(!empty($secondSection['subtitle']))
                        <h3 class="f__h3__large f90__font spacing__24">{{ $secondSection['subtitle'] }}</h3>
                        @endif

                        @if(!empty($secondSection['text_area']))
                        <div class="spacing__16">
                           {!! nl2br($secondSection['text_area']) !!}
                        </div>
                        @endif
                     </div>

                     @if(!empty($secondSection['image']))
                     <div class="content__wid__450">
                        <div class="sm__height__img__box">
                           <img src="{{ asset('storage') .'/'. $secondSection['image'] }}" alt="{{ $secondSection['title'] ?? '' }}" >
                        </div>
                     </div>
                     @endif
                  </div>
                  @endif

                  <!-- Third Section -->
                  @if(!empty($thirdSection))
                     @if(!empty($thirdSection['content']))
                     <div class="spacing__64">
                        {!! $thirdSection['content'] !!}
                     </div>
                     @endif

                     @if(!empty($thirdSection['image_one']) || !empty($thirdSection['image_two']))
                     <div class="two__col__wrap spacing__40">
                        @if(!empty($thirdSection['image_one']))
                        <div class="image__box">
                           <img src="{{ asset('storage') .'/'. $thirdSection['image_one'] }}" alt="Facilitator Image" >
                        </div>
                        @endif

                        @if(!empty($thirdSection['image_two']))
                        <div class="image__box">
                           <img src="{{ asset('storage') .'/'. $thirdSection['image_two'] }}" alt="Facilitator Image" >
                        </div>
                        @endif
                     </div>
                     @endif
                  @endif
               </div>
            </div>
         </div>
      </div>

@endsection

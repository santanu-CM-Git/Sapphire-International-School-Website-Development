@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Withdrawal & TC')
@section('meta_description', 'Withdrawal & TC of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['withdrawl_transfer_banner']['title'] ?? 'Withdrawal & TC';
    $bannerImage = $page['withdrawl_transfer_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $withdrawalRules = $page['withdrawl_transfer_rules'] ?? [];
    $transferCertificate = $page['transfer_certificate'] ?? [];
@endphp

@section('content')
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        @if(!empty($bannerImage))
        <div class="image__box">
            <img src="{{ asset('storage') .'/'. $bannerImage }}" alt="{{ $bannerTitle }}" />
        </div>
        @endif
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
                 @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Withdrawal & TC'])

               <div class="inner__wrapp">
                
                  <!-- Withdrawal Rules Section -->
                  @if(!empty($withdrawalRules))
                  <h2 class="f__h2">{{ $withdrawalRules['heading'] ?? '' }}</h2>

                  @if(!empty($withdrawalRules['sections']))
                     @foreach($withdrawalRules['sections'] as $section)
                     <h3 class="f__h3__large f90__font spacing__24">{{ $section['title'] ?? '' }}</h3>

                     @if(!empty($section['points']))
                     <div class="programs__wrap">
                        <ul class="experiment__list spacing__16">
                           @foreach($section['points'] as $point)
                           <li>{!! $point !!}</li>
                           @endforeach
                        </ul>
                     </div>
                     @endif
                     @endforeach
                  @endif
                  @endif

                  <!-- Transfer Certificate Section -->
                  @if(!empty($transferCertificate) && !empty($transferCertificate['certificates']))
                  <div class="bg__content__wrapp full__wid__bg corner__radious__56 padding__40 spacing__margin__80">
                     @foreach($transferCertificate['certificates'] as $certificate)
                     <h3 class="f__h3__large f90__font {{ !$loop->first ? 'spacing__24' : '' }}">{{ $certificate['title'] ?? '' }}</h3>
                     @if(!empty($certificate['url']))
                     <a href="{{ $certificate['url'] }}" class="underlined__anchor spacing__16">{{ $certificate['url'] }}</a>
                     @endif
                     @endforeach
                  </div>
                  @endif
               </div>
            </div>
         </div>
      </div>

@endsection

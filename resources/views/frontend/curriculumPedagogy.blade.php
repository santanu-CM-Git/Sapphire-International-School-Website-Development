@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Curriculum Pedagogy & Assessment')
@section('meta_description', 'Curriculum, Pedagogy and Assessment at Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['curriculum_pedagogy_banner']['title'] ?? 'Curriculum Pedagogy';
    $bannerImage = $page['curriculum_pedagogy_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 1)); // first 2 words
    $secondPart = implode(' ', array_slice($parts, 1)); // remaining words

    // Get curriculum content sections
    $curriculumContent = $page['curriculum_pedagogy_content_1'] ?? [];
    $pedagogyContent = $page['curriculum_pedagogy_content_2'] ?? [];
    $assessmentContent = $page['curriculum_pedagogy_content_3'] ?? [];

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Learning Stages', 'url' => '#'],
        ['title' => 'Curriculum Pedagogy & assessment', 'url' => '#'],
        ['title' => 'Programs for Learner', 'url' => '#'],
        ['title' => 'The Safety & Security Concept', 'url' => '#'],
        ['title' => 'Infrastructure for Noida/CR/AV', 'url' => '#'],
        ['title' => 'Panchkosh', 'url' => '#']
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
                <li><a href="#">Student Life</a></li>
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                 @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Curriculum Pedagogy assessment'])

               <div class="inner__wrapp">
                  <!-- Curriculum Section -->
                  @if(!empty($curriculumContent))
                  <div class="two__col__wrapp flex__dir__row__rev">
                     <div class="content__wid__520">
                        <div class="long__image__box">
                           @if(!empty($curriculumContent['image']))
                           <img src="{{ asset('storage') .'/'. $curriculumContent['image'] }}" alt="{{ $curriculumContent['title'] ?? '' }}">
                           @endif
                        </div>
                     </div>
                     <div class="content__wid__630">
                        @if(!empty($curriculumContent['title']))
                        <h2 class="f__h2">{{ $curriculumContent['title'] }}</h2>
                        @endif

                        @if(!empty($curriculumContent['description']))
                        {!! $curriculumContent['description'] !!}
                        @endif
                     </div>
                  </div>
                  @endif

                  <!-- Pedagogy Section with Background -->
                  @if(!empty($pedagogyContent))
                  <div class="bg__content__wrapp full__wid__bg corner__radious__left__top corner__radious__left__bottom spacing__margin__90 padding__40">
                     <div class="content__with__bg__color full__wid__bg"></div>
                     <div class="inner__wrapp">
                        <div class="two__col__wrapp">
                           <div class="content__wid__440">
                              <div class="mdl__height__image__box">
                                 @if(!empty($pedagogyContent['image']))
                                 <img src="{{ asset('storage') .'/'. $pedagogyContent['image'] }}" alt="{{ $pedagogyContent['title'] ?? '' }}">
                                 @endif
                              </div>
                           </div>
                           <div class="content__wid__630">
                              @if(!empty($pedagogyContent['title']))
                              <h2 class="f__h2">{{ $pedagogyContent['title'] }}</h2>
                              @endif

                              @if(!empty($pedagogyContent['description']))
                              {!! $pedagogyContent['description'] !!}
                              @endif
                           </div>
                        </div>
                     </div>
                  </div>
                  @endif

                  <!-- Assessment Section -->
                  @if(!empty($assessmentContent))
                  <div class="two__col__wrapp flex__dir__row__rev align__center spacing__80">
                     <div class="content__wid__520">
                        <div class="long__image__box">
                           @if(!empty($assessmentContent['image']))
                           <img src="{{ asset('storage') .'/'. $assessmentContent['image'] }}" alt="{{ $assessmentContent['title'] ?? '' }}">
                           @endif
                        </div>
                     </div>
                     <div class="content__wid__630">
                        @if(!empty($assessmentContent['title']))
                        <h2 class="f__h2">{{ $assessmentContent['title'] }}</h2>
                        @endif

                        @if(!empty($assessmentContent['description']))
                        {!! $assessmentContent['description'] !!}
                        @endif
                     </div>
                  </div>
                  @endif
               </div>
            </div>
         </div>
      </div>

@endsection

@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Safety And Security')
@section('meta_description', 'Safety And Security of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['safety_security_banner']['title'] ?? 'The Safety And Security';
    $bannerImage = $page['safety_security_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 3)); // first 3 words
    $secondPart = implode(' ', array_slice($parts, 3)); // remaining words

    // Get safety and security content
    $safetyContent = $page['safety_and_security'] ?? [];

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Learning Stages', 'url' => '#'],
        ['title' => 'Curriculum Pedagogy & assessment', 'url' => '#'],
        ['title' => 'Programs for Learner', 'url' => '#'],
        ['title' => 'The Safety & Security Concept', 'url' => '#'],
        ['title' => 'Infrastructure', 'url' => '#'],
        ['title' => 'Panchkosh', 'url' => '#']
    ];

    // Extract YouTube video ID from URL for modal
    function getYouTubeId($url) {
        if (empty($url)) return '';

        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
        return isset($matches[1]) ? $matches[1] : '';
    }

    $videoId = getYouTubeId($safetyContent['video_url'] ?? '');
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
                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Safety And Security'])

              <div class="inner__wrapp">
                 <!-- Dynamic Heading and Description -->
                 <!-- @if(!empty($safetyContent['heading']))
                 <h2 class="f__h2">{{ $safetyContent['heading'] }}</h2>
                 @endif

                 @if(!empty($safetyContent['description']))
                 <div class="spacing__24">
                    {!! $safetyContent['description'] !!}
                 </div>
                 @endif -->

                 <!-- Video Section -->
                 @if(!empty($safetyContent['video_url']) || !empty($safetyContent['video_overlay']))
                 <div class="video__box spacing__80">
                    <div class="image__box__full">
                       @if(!empty($safetyContent['video_overlay']))
                       <img src="{{ asset('storage') .'/'. $safetyContent['video_overlay'] }}" alt="Video Thumbnail">
                       @else
                       <img src="assets/images/49b327258af8afea8f26aa9e8e8e8a7242216140.png" alt="Video Thumbnail">
                       @endif

                       @if(!empty($videoId))
                       <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#safetyVideoModal"
                          class="video__btn"><i class="icon__box"><img src="assets/images/play-btn-white.svg"
                                alt="" /></i></a>
                       @endif
                    </div>
                 </div>
                 @endif

                 <!-- Safety Features Gallery -->
                 @if(!empty($safetyContent['gallery']) && count($safetyContent['gallery']) > 0)
                 <div class="image__gallery__wrap">
                    @if(!empty($safetyContent['gallery_heading']))
                    <h3 class="f__h2">{{ $safetyContent['gallery_heading'] }}</h3>
                    @endif

                    @php
                        $gallery = $safetyContent['gallery'];
                        $firstHalf = array_slice($gallery, 0, 4);
                        $secondHalf = array_slice($gallery, 4);
                    @endphp

                    <!-- First Row -->
                    @if(!empty($firstHalf))
                    <div class="image__gallery spacing__32">
                       @foreach($firstHalf as $item)
                       <div class="image__card">
                          <div class="image__box">
                             <img src="{{ asset('storage') .'/'. ($item['image'] ?? '') }}" alt="{{ $item['title'] ?? '' }}" />
                          </div>
                          @if(!empty($item['title']))
                          <h3 class="f__h3__medium spacing__24">{{ $item['title'] }}</h3>
                          @endif
                       </div>
                       @endforeach
                    </div>
                    @endif

                    <!-- Second Row -->
                    @if(!empty($secondHalf))
                    <div class="image__gallery spacing__32">
                       @foreach($secondHalf as $item)
                       <div class="image__card">
                          <div class="image__box">
                             <img src="{{ asset('storage') .'/'. ($item['image'] ?? '') }}" alt="{{ $item['title'] ?? '' }}" />
                          </div>
                          @if(!empty($item['title']))
                          <h3 class="f__h3__medium spacing__24">{{ $item['title'] }}</h3>
                          @endif
                       </div>
                       @endforeach
                    </div>
                    @endif
                 </div>
                 @endif
              </div>
           </div>
        </div>
    </div>

    <!-- Video Modal -->
    @if(!empty($videoId))
    <div class="modal fade" id="safetyVideoModal" tabindex="-1" aria-labelledby="safetyVideoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                title="Safety and Security Video"
                                allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection

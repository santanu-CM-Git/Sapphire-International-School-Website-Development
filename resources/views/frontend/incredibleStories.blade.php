@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Incredible Stories')
@section('meta_description', 'Incredible Stories of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $storiesBanner = $page['stories_banner'] ?? [];
    $bannerTitle = ($storiesBanner['sub_title'] ?? 'Incredible') . ' ' . ($storiesBanner['main_title'] ?? 'Stories');
    $bannerImage = $storiesBanner['image'] ?? '';
    $bannerSubTitle = $storiesBanner['sub_title'] ?? 'Incredible Stories';
    $bannerMainTitle = $storiesBanner['main_title'] ?? 'Every Child a Leader';
    $bannerButtonText = $storiesBanner['button_text'] ?? 'Submit a Story';
    $bannerButtonLink = $storiesBanner['button_link'] ?? '#';
    $bannerShortDetails = $storiesBanner['short_details'] ?? '';
    $bannerVideoBlocks = $storiesBanner['blocks'] ?? [];

    // Get stories content
    $storiesContent = $page['stories_content_box_2'] ?? [];
    $contentTitle = $storiesContent['title'] ?? 'Incredible Stories';
    $contentDescription = $storiesContent['description'] ?? '';
    $contentImage = $storiesContent['image'] ?? '';

    // Get role models data
    $roleModels = $page['stories_role_model'] ?? [];
    $roleModelHeading = $roleModels['heading_tagline'] ?? 'Meet Our Roles Model';
    $roleModelDescription = $roleModels['description_tagline'] ?? '';
    $roleModelItems = $roleModels['stories_tagline'] ?? [];
@endphp

@section('content')
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('storage') .'/'. $bannerImage }}" alt="{{ $bannerTitle }}" />
        </div>
        <div class="bannre__content banner__center">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp banner__story__center">
                    <div class="content__wrap">
                        <h2 class="f__h2__small text__center">{{ $bannerSubTitle }}</h2>
                        <h1 class="f__h1 text__center">{{ $bannerMainTitle }}</h1>
                        @if($bannerShortDetails)
                            <p class="spacing__32 text__center">{{ $bannerShortDetails }}</p>
                        @endif
                        <div class="button__wrapp spacing__40">
                            @if(count($bannerVideoBlocks) > 0 && isset($bannerVideoBlocks[0]['video_link']))
                                <a class="colored__btn banner__btn" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#videoModal-0">
                                    Watch the Series<i class="icon__box"><img src="{{ asset('assets/images/arrow.png') }}" alt="" style="width: 10px;"></i>
                                </a>
                            @else
                                <a class="colored__btn banner__btn" href="#">
                                    Watch the Series<i class="icon__box"><img src="{{ asset('assets/images/arrow.png') }}" alt="" style="width: 10px;"></i>
                                </a>
                            @endif
                            @if($bannerButtonText && $bannerButtonLink)
                                <a class="story__btn" href="{{ $bannerButtonLink }}">
                                    {{ $bannerButtonText }}<i class="icon__box"><img src="{{ asset('assets/images/arw-icon.svg') }}" alt=""></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="#">Home</a></li>
                <li>Incredible Stories</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Facilitators-Enablement'])


                <div class="inner__wrapp">
                    <div class="two__col__wrapp">
                        <div class="content__wid__570 content__wid__full">
                            <h2 class="f__h2">{{ $contentTitle }}</h2>
                            @if($contentDescription)
                                <p class="spacing__24">{{ $contentDescription }}</p>
                            @endif
                            <div class="button__wrapp spacing__48">
                                @if(count($bannerVideoBlocks) > 0 && isset($bannerVideoBlocks[0]['video_link']))
                                    <a class="colored__btn" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#videoModal-0">
                                        <i class="icon__box"><img src="{{ asset('assets/images/arrow.png') }}" alt="" style="width: 10px;"></i>Watch the Series
                                    </a>
                                @else
                                    <a class="colored__btn" href="#">
                                        <i class="icon__box"><img src="{{ asset('assets/images/arrow.png') }}" alt="" style="width: 10px;"></i>Watch the Series
                                    </a>
                                @endif
                            </div>
                        </div>
                        @if($contentImage)
                            <div class="content__wid__500">
                                <div class="image__box">
                                    <img src="{{ asset('storage') .'/'. $contentImage }}" alt="{{ $contentTitle }}" />
                                </div>
                            </div>
                        @else
                            <div class="content__wid__500">
                                <div class="image__box">
                                    <img src="assets/images/values-1.png" alt="" />
                                </div>
                            </div>
                        @endif
                    </div>

                    <h2 class="f__h2 spacing__64">Featured Stories</h2>
                    <div class="featured__card__wrap spacing__40">
                        @if(isset($featured_stories) && count($featured_stories) > 0)
                            @foreach($featured_stories as $index => $story)
                                <div class="featured__card">
                                    <div class="img__box">
                                        <img src="{{ $story->image ?? 'assets/images/ada5aa5a7319c28425647f6a50db59d9a73ae251(1).png' }}" alt="{{ $story->title }}" />
                                    </div>
                                    <div class="content__box spacing__24">
                                        <h3 class="f__h3__medium">{{ $story->title }}</h3>
                                        @if($story->description)
                                            <p class="spacing__12">{{ Str::limit(strip_tags($story->description), 100) }}</p>
                                        @endif
                                        <div class="tag__wrap spacing__12">
                                            <div class="tag__item">Featured</div>
                                            @if($story->status === 'active')
                                                <div class="tag__item">Active</div>
                                            @endif
                                        </div>
                                        <div class="spacing__24">
                                            @if($story->video)
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#storyModal-{{ $story->id }}">
                                                    <h4 class="f__h4">Watch Now</h4>
                                                    <i class="icon__box"><img src="{{ asset('assets/images/arw-icon.svg') }}" alt=""></i>
                                                </a>
                                            @else
                                                <a href="javascript:void(0)">
                                                    <h4 class="f__h4">Read More</h4>
                                                    <i class="icon__box"><img src="{{ asset('assets/images/arw-icon.svg') }}" alt=""></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Fallback to static content if no featured stories -->
                            <div class="featured__card">
                                <div class="img__box">
                                    <img src="assets/images/ada5aa5a7319c28425647f6a50db59d9a73ae251(1).png" alt="" />
                                </div>
                                <div class="content__box spacing__24">
                                    <h3 class="f__h3__medium">From Quiet to Confident: Aarav's Journey</h3>
                                    <div class="tag__wrap spacing__12">
                                        <div class="tag__item">Empathy</div>
                                        <div class="tag__item">Excellence</div>
                                    </div>
                                    <div class="spacing__24">
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-10">
                                            <h4 class="f__h4">Watch Now</h4>
                                            <i class="icon__box"><img src="{{ asset('assets/images/arw-icon.svg') }}" alt=""></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <h2 class="f__h2 spacing__80">Explore All Stories</h2>
                    <p class="spacing__16">Discover inspiring stories from our students, teachers, and community members that showcase the incredible journey of learning and growth at Sapphire International School.</p>
                    <div class="story__card__wrap spacing__40">
                        @if(isset($stories) && count($stories) > 0)
                            @foreach($stories as $story)
                                <div class="story__card">
                                    @if($story->video)
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#storyModal-{{ $story->id }}">
                                    @else
                                        <a href="javascript:void(0)">
                                    @endif
                                        <div class="img__box">
                                            <img src="{{ $story->image ?? 'assets/images/29a090c6fae6e504885c38532f12f89e74b57bd0.png' }}" alt="{{ $story->title }}" />
                                        </div>
                                        <div class="content__box spacing__32">
                                            <div class="btn">{{ $story->featured ? 'Featured' : 'Story' }}</div>
                                            <h3 class="f__h3__medium">{{ $story->title }}</h3>
                                            @if($story->description)
                                                <p class="spacing__12">{{ Str::limit(strip_tags($story->description), 150) }}</p>
                                            @else
                                                <p class="spacing__12">Read more about this inspiring story from our school community.</p>
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <!-- Fallback to static content if no stories -->
                            <div class="story__card">
                                <a href="#">
                                    <div class="img__box">
                                        <img src="assets/images/29a090c6fae6e504885c38532f12f89e74b57bd0.png" alt="" />
                                    </div>
                                    <div class="content__box spacing__32">
                                        <div class="btn">Leadership</div>
                                        <h3 class="f__h3__medium">International Day for Biological Diversity</h3>
                                        <p class="spacing__12">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                    </div>
                                </a>
                            </div>
                            <div class="story__card">
                                <a href="#">
                                    <div class="img__box">
                                        <img src="assets/images/29a090c6fae6e504885c38532f12f89e74b57bd0.png" alt="" />
                                    </div>
                                    <div class="content__box spacing__32">
                                        <div class="btn">Leadership</div>
                                        <h3 class="f__h3__medium">International Day for Biological Diversity</h3>
                                        <p class="spacing__12">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Role Models Section - Now Dynamic -->
                    <h2 class="f__h2 spacing__80">{{ $roleModelHeading }}</h2>
                    @if($roleModelDescription)
                        <p class="spacing__16">{{ $roleModelDescription }}</p>
                    @else
                        <p class="spacing__16">Lorem ipsum dolor sit amet, consectetur adipiscing elit. In semper a leo et viverra. Duis a mauris in massa imperdiet sollicitudin. Nulla interdum erat diam, vitae finibus nulla volutpat non.</p>
                    @endif

                    <div class="video__card__wrap spacing__48">
                        @if(count($roleModelItems) > 0)
                            @foreach($roleModelItems as $index => $roleModel)
                                <div class="video__item__card">
                                    <div class="image__box">
                                        <img src="{{ asset('storage') .'/'. ($roleModel['image'] ?? 'assets/images/chairperson-1.png') }}" alt="{{ $roleModel['title'] ?? '' }}" />
                                    </div>
                                    <div class="item__content">
                                        <div class="item__footer">
                                            <h3 class="f__h3 text__base__white">
                                                {{ $roleModel['title'] ?? '' }}
                                                @if(isset($roleModel['tagline']))
                                                    <span>{{ $roleModel['tagline'] }}</span>
                                                @endif
                                            </h3>
                                            @if(isset($roleModel['video_url']))
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#roleModelModal-{{ $index }}">
                                                    <i class="icon__box">
                                                        <span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span>
                                                    </i>
                                                </a>
                                            @else
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-{{ $index + 11 }}">
                                                    <i class="icon__box">
                                                        <span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span>
                                                    </i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Fallback to static content if no role model data -->
                            <div class="video__item__card">
                                <div class="image__box">
                                    <img src="assets/images/chairperson-1.png" alt="" />
                                </div>
                                <div class="item__content">
                                    <div class="item__footer">
                                        <h3 class="f__h3 text__base__white">Mr Jeevan Kumar Jain <span>Chairperson</span></h3>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-11">
                                            <i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="video__item__card">
                                <div class="image__box">
                                    <img src="assets/images/chairperson-1.png" alt="" />
                                </div>
                                <div class="item__content">
                                    <div class="item__footer">
                                        <h3 class="f__h3 text__base__white">Mr Jeevan Kumar Jain <span>Chairperson</span></h3>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-11">
                                            <i class="icon__box"><span><img src="{{ asset('assets/images/play-icon.svg') }}" alt=""></span></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modals for Banner Videos -->
    @if(count($bannerVideoBlocks) > 0)
        @foreach($bannerVideoBlocks as $index => $videoBlock)
            @if(isset($videoBlock['video_link']))
                @php
                    // Extract YouTube video ID from URL
                    $videoUrl = $videoBlock['video_link'];
                    $videoId = '';
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $videoUrl, $matches)) {
                        $videoId = $matches[1];
                    }
                @endphp
                <div class="modal fade" id="videoModal-{{ $index }}" tabindex="-1" aria-labelledby="videoModalLabel-{{ $index }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="videoModalLabel-{{ $index }}">Watch the Series</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                @if($videoId)
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}" title="YouTube video" allowfullscreen></iframe>
                                    </div>
                                @else
                                    <div class="p-4 text-center">
                                        <p>Video URL format not supported. <a href="{{ $videoUrl }}" target="_blank">Click here to watch</a></p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

    <!-- Video Modals for Role Model Videos -->
    @if(count($roleModelItems) > 0)
        @foreach($roleModelItems as $index => $roleModel)
            @if(isset($roleModel['video_url']))
                @php
                    // Extract YouTube video ID from URL
                    $videoUrl = $roleModel['video_url'];
                    $videoId = '';
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $videoUrl, $matches)) {
                        $videoId = $matches[1];
                    }
                @endphp
                <div class="modal fade" id="roleModelModal-{{ $index }}" tabindex="-1" aria-labelledby="roleModelModalLabel-{{ $index }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="roleModelModalLabel-{{ $index }}">{{ $roleModel['title'] ?? 'Role Model Video' }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                @if($videoId)
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}" title="YouTube video" allowfullscreen></iframe>
                                    </div>
                                @else
                                    <div class="p-4 text-center">
                                        <p>Video URL format not supported. <a href="{{ $videoUrl }}" target="_blank">Click here to watch</a></p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

    <!-- Video Modals for Story Videos -->
    @if(isset($stories) && count($stories) > 0)
        @foreach($stories as $story)
            @if($story->video)
                <div class="modal fade" id="storyModal-{{ $story->id }}" tabindex="-1" aria-labelledby="storyModalLabel-{{ $story->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="storyModalLabel-{{ $story->id }}">{{ $story->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="ratio ratio-16x9">
                                    <video controls style="width: 100%; height: 100%;">
                                        <source src="{{ $story->video }}" type="video/mp4">
                                        <source src="{{ $story->video }}" type="video/webm">
                                        <source src="{{ $story->video }}" type="video/ogg">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                @if($story->description)
                                    <div class="p-4">
                                        <h6>Story Description:</h6>
                                        <p>{{ $story->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

    <!-- Video Modals for Featured Story Videos -->
    @if(isset($featured_stories) && count($featured_stories) > 0)
        @foreach($featured_stories as $story)
            @if($story->video)
                <div class="modal fade" id="storyModal-{{ $story->id }}" tabindex="-1" aria-labelledby="storyModalLabel-{{ $story->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="storyModalLabel-{{ $story->id }}">{{ $story->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="ratio ratio-16x9">
                                    <video controls style="width: 100%; height: 100%;">
                                        <source src="{{ $story->video }}" type="video/mp4">
                                        <source src="{{ $story->video }}" type="video/webm">
                                        <source src="{{ $story->video }}" type="video/ogg">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                @if($story->description)
                                    <div class="p-4">
                                        <h6>Story Description:</h6>
                                        <p>{{ $story->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

@endsection

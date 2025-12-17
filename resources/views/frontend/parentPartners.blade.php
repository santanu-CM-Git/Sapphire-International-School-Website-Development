@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Parent as Partners')
@section('meta_description', 'Parent as Partners of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['parent_partners_banner']['title'] ?? 'Parent as Partners';
    $bannerImage = $page['parent_partners_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $parentPartnersContent = $page['parent_partners_content_box_3'] ?? [];
    $nepContent = $page['parent_partners_content_grid'] ?? [];
    $partnershipWays = $page['parent_partners_image_content_grid'] ?? [];
    $communityPartnership = $page['parent_partners_point_box'] ?? [];
    $collaborations = $page['parent_partners_collaboration'] ?? [];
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
                <li><a href="#">Parent's Corner</a></li>
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">
                 @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Parent as Partners'])

                <div class="inner__wrapp">
                    <!-- Main Content Section -->
                    @if(!empty($parentPartnersContent))
                    <h2 class="f__h2">{{ $parentPartnersContent['title'] ?? 'Parent As Partners' }}</h2>
                    <p class="spacing__24">{!! $parentPartnersContent['description'] ?? '' !!}</p>

                    @if(!empty($parentPartnersContent['subtitle']))
                    <h3 class="f__h3__large f90__font spacing__24">{{ $parentPartnersContent['subtitle'] }}</h3>
                    @endif

                    @if (!empty($parentPartnersContent['points']) && isset($parentPartnersContent['points'][0]) && $parentPartnersContent['points'][0] !== NULL)
                    <div class="programs__wrap">
                        <ul class="experiment__list spacing__24">
                            @foreach($parentPartnersContent['points'] as $point)
                            <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    @endif

                    <!-- NEP Section -->
                    @if(!empty($nepContent))
                    <h2 class="f__h2">{{ $nepContent['title'] ?? '' }}</h2>
                    <p class="spacing__16">{!! $nepContent['description'] ?? '' !!}</p>

                    @if(!empty($nepContent['items']))
                    <div class="policy__card__wrap spacing__24">
                        @foreach($nepContent['items'] as $item)
                        <div class="policy__card">
                            @if(!empty($item['image']))
                            <i class="icon__box">
                                <img src="{{ asset('storage') .'/'. $item['image'] }}" alt="{{ $item['title'] ?? '' }}" />
                            </i>
                            @endif
                            <h3 class="spacing__20">{{ $item['title'] ?? '' }}</h3>
                            <p class="spacing__16">{!! $item['description'] ?? '' !!}</p>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @endif

                    <!-- Partnership Ways Section -->
                    @if(!empty($partnershipWays))
                    <h2 class="f__h2 spacing__64">{{ $partnershipWays['title'] ?? '' }}</h2>

                    @if(!empty($partnershipWays['items']))
                    <div class="idea__card__wrap spacing__40">
                        @foreach($partnershipWays['items'] as $item)
                        <div class="idea__card">
                            @if(!empty($item['image']))
                            <div class="img__box">
                                <img src="{{ asset('storage') .'/'. $item['image'] }}" alt="{{ $item['title'] ?? '' }}" />
                            </div>
                            @endif
                            <h3 class="spacing__24">{{ $item['title'] ?? '' }}</h3>
                            <p class="spacing__16">{!! $item['description'] ?? '' !!}</p>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @endif

                    <!-- Community Partnership Section -->
                    @if(!empty($communityPartnership))
                    <h2 class="f__h2 spacing__40">{{ $communityPartnership['title'] ?? '' }}</h2>

                    @if(!empty($communityPartnership['points']))
                    <div class="display__flex spacing__24">
                        @php
                            $points = array_values($communityPartnership['points']);
                            $halfCount = ceil(count($points) / 2);
                            $firstHalf = array_slice($points, 0, $halfCount);
                            $secondHalf = array_slice($points, $halfCount);
                        @endphp

                        @if (!empty($firstHalf) && isset($firstHalf[0]) && $firstHalf[0] !== NULL)

                        <div class="content__wid__570 programs__wrap">
                            <ul class="experiment__list">
                                @foreach($firstHalf as $point)
                                <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @if (!empty($secondHalf) && isset($secondHalf[0]) && $secondHalf[0] !== NULL)
                        <div class="content__wid__570 programs__wrap">
                            <ul class="experiment__list">
                                @foreach($secondHalf as $point)
                                <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                    </div>
                    @endif
                    @endif

                    <!-- Collaborations Section -->
                    @if(!empty($collaborations))
                    <h2 class="f__h2 spacing__40">{{ $collaborations['heading'] ?? '' }}</h2>

                    @if(!empty($collaborations['items']))
                    <div class="collab__image__wrap spacing__32">
                        @foreach($collaborations['items'] as $item)
                        <div class="image__card">

                                @if(!empty($item['image']))
                                <div class="image__border">
                                    <div class="img__box">
                                        <img src="{{ asset('storage') .'/'. $item['image'] }}" alt="{{ $item['title'] ?? '' }}" />
                                    </div>
                                </div>
                                @endif

                            <h3 class="f__h3__xs spacing__04">{{ $item['title'] ?? '' }}</h3>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

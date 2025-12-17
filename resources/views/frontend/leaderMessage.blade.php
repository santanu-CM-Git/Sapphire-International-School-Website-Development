@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Message from our leaders')
@section('meta_description', 'Message from our leaders of Sapphire International School')

@php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['leader_msg_banner']['title'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart = implode(' ', array_slice($parts, 0, 3)); // first 3 words
    $secondPart = $parts[3] ?? '';

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Legacy', 'url' => '#'],
        ['title' => 'Vision, Mission & Core Values', 'url' => '#'],
        ['title' => 'Why Sapphire', 'url' => '#'],
        ['title' => 'The Navigators', 'url' => '#'],
        ['title' => 'Awards & Accolades', 'url' => '#'],
    ];
@endphp

@section('content')
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('storage') . '/' . $page['leader_msg_banner']['image'] }}" alt="" />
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
                <li>{{ $page['leader_msg_banner']['title'] ?? '' }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <!-- Sidebar -->
                @include('frontend.components.sidebar', [
                    'items' => $page_menus,
                    'activeItem' => 'Message from Leaders',
                ])


                <div class="inner__wrapp">
                    <div class="navigator__tab__wrap">
                        <ul class="nav nav-tabs navigator__nav__tabs" id="myTab" role="tablist">
                            @php $i=1; @endphp
                            @foreach ($page['leader_message_from_leader']['tabs'] as $tab)
                                <li class="nav-item nav__item" role="presentation">
                                    <button class="nav-link nav__link @if ($i == 1) active @endif"
                                        id="tab-{{ $i }}" data-bs-toggle="tab"
                                        data-bs-target="#tab-pane-{{ $i }}" type="button" role="tab"
                                        aria-controls="tab-pane-{{ $i }}"
                                        aria-selected="{{ $i == 1 ? 'true' : 'false' }}">
                                        {{ $tab['name'] }}
                                    </button>
                                </li>
                                @php $i++; @endphp
                            @endforeach
                        </ul>
                    </div>

                    <div class="tab-content tab__content accordion spacing__72" id="myTabContent">
                        @php $a=1; @endphp
                        @foreach ($page['leader_message_from_leader']['tabs'] as $tab)
                            <div class="tab-pane tab__pane fade @if ($a == 1) show active @endif message__item"
                                {{-- id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0"> --}}
                                id="tab-pane-{{ $a }}"
                                role="tabpanel"
                                aria-labelledby="tab-{{ $a }}"
                                tabindex="0"
                                >

                                <h2 class="f__h2">{{ $tab['name'] }}</h2>

                                <div class="two__col__wrapp spacing__64">
                                    <div class="image__box__outer content__wid__520 content__wid__full">
                                        <div class="image__box">
                                            <img src="{{ asset('storage/' . $tab['image']) }}" alt="{{ $tab['name'] }}" />
                                        </div>
                                        <h3 class="f__h3__large spacing__24">{{ $tab['leader_name'] ?? '' }}</h3>
                                        <p class="spacing__08">{{ $tab['leader_position'] ?? '' }}</p>
                                        <hr class="spacing__margin__16" />
                                    </div>


                                    <div class="content__wrap">
                                        <p class="body__copy__small">{!! $tab['description'] ?? '' !!}</p>
                                    </div>
                                </div>
                                <div class="full__wid__content spacing__24">
                                    <p class="spacing__24">{!! $tab['description_2'] ?? '' !!}</p>
                                </div>

                            </div>



                            @php $a++; @endphp
                        @endforeach
                    </div>
                </div>




            </div>
        </div>
    </div>


@endsection

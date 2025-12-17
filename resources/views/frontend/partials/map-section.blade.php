@php

    $content0 = json_decode($contact_info0->content) ?? null;
    $content1 = json_decode($contact_info1->content) ?? null;
    $content2 = json_decode($contact_info2->content) ?? null;
// dd($content0[0]->map_iframe);
@endphp

<div class="pay__btn">
    <a href="https://wa.me/917065000381" class="whatsapp__button" target="_blank">
        <img src="{{ asset('assets/images/whatsapp-icon.svg') }}" alt="WhatsApp Icon" />
     </a>
      </div>

@php
    $currentSchoolSlug = $school_slug ?? request()->segment(1);
    $activeTab = 'noida';
    if ($currentSchoolSlug === 'crossings-republik') {
        $activeTab = 'crossings';
    } elseif ($currentSchoolSlug === 'anand-vihar-delhi') {
        $activeTab = 'delhi';
    }
    $initialMap = '';
    if ($activeTab === 'noida') {
        $initialMap = $content0[0]->map_iframe ?? '';
    } elseif ($activeTab === 'crossings') {
        $initialMap = $content1[0]->map_iframe ?? '';
    } else {
        $initialMap = $content2[0]->map_iframe ?? '';
    }
@endphp

@if($contact_info)
<div class="large__block">
    <div class="sapphire__address">
        <div class="map__wrap">
            {!! $initialMap !!}
        </div>
        <div class="content__wrap">
            <div class="container">
                <div class="content__wrap__iner">
                    {{-- <h2 class="f__h2">{{ $contact_info->title }}</h2> --}}
                    <ul class="nav nav-pills nav__pills spacing__40" id="pills-tab" role="tablist">
                        <li class="nav-item nav__item" role="presentation">
                            <button class="nav-link nav__link {{ $activeTab === 'noida' ? 'active' : '' }}" id="pills-noida-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-noida" type="button" role="tab"
                                aria-controls="pills-noida" aria-selected="{{ $activeTab === 'noida' ? 'true' : 'false' }}">{{ $content0[0]->name }}</button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                            <button class="nav-link nav__link {{ $activeTab === 'crossings' ? 'active' : '' }}" id="pills-crossings-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-crossings" type="button" role="tab"
                                aria-controls="pills-crossings" aria-selected="{{ $activeTab === 'crossings' ? 'true' : 'false' }}">{{ $content1[0]->name }}</button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                            <button class="nav-link nav__link {{ $activeTab === 'delhi' ? 'active' : '' }}" id="pills-delhi-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-delhi" type="button" role="tab"
                                aria-controls="pills-delhi" aria-selected="{{ $activeTab === 'delhi' ? 'true' : 'false' }}">{{ $content2[0]->name }}</button>
                        </li>
                    </ul>
                    <div class="tab-content tab__content spacing__56" id="pills-tabContent">
                        <div class="tab-pane tab__pane fade {{ $activeTab === 'noida' ? 'show active' : '' }}" id="pills-noida" role="tabpanel"
                            aria-labelledby="pills-noida-tab">
                            <ul>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/location-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">ADDRESS</p>
                                        <h3 class="f__h3__xs">{{ $content0[0]->address }}</h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/call-icon-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">BUSINESS PHONE</p>
                                        <h3 class="f__h3__xs"><a href="tel:{{ $content0[0]->phone }}">{{ $content0[0]->phone }}</a></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/email-icon-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">EMAIL ADDRESS</p>
                                        <h3 class="f__h3__xs"><a href="mailto:{{ $content0[0]->email }}">{{ $content0[0]->email }}</a></h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane tab__pane fade {{ $activeTab === 'crossings' ? 'show active' : '' }}" id="pills-crossings" role="tabpanel"
                            aria-labelledby="pills-crossings-tab">
                            <ul>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/location-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">ADDRESS</p>
                                        <h3 class="f__h3__xs">{{ $content1[0]->address }}</h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/call-icon-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">BUSINESS PHONE</p>
                                        <h3 class="f__h3__xs"><a href="tel:+91-9650546546">{{ $content1[0]->phone }}</a></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/email-icon-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">EMAIL ADDRESS</p>
                                        <h3 class="f__h3__xs"><a href="mailto:{{ $content1[0]->email }}">{{ $content1[0]->email }}</a></h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane tab__pane fade {{ $activeTab === 'delhi' ? 'show active' : '' }}" id="pills-delhi" role="tabpanel"
                            aria-labelledby="pills-delhi-tab">
                            <ul>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/location-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">ADDRESS</p>
                                        <h3 class="f__h3__xs">{{ $content2[0]->address }}</h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/call-icon-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">BUSINESS PHONE</p>
                                        <h3 class="f__h3__xs"><a href="tel:{{ $content2[0]->phone }}">{{ $content2[0]->phone }}</a></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/email-icon-small.svg') }}" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">EMAIL ADDRESS</p>
                                        <h3 class="f__h3__xs"><a href="mailto:{{ $content2[0]->email }}">{{ $content2[0]->email }}</a></h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapContainer = document.querySelector('.map__wrap');
    const tabButtons = document.querySelectorAll('[data-bs-toggle="pill"]');

    // Store map data for each tab
    const mapData = {
        '#pills-noida': @json($content0[0]->map_iframe ?? ''),
        '#pills-crossings': @json($content1[0]->map_iframe ?? ''),
        '#pills-delhi': @json($content2[0]->map_iframe ?? '')
    };

    tabButtons.forEach(button => {
        button.addEventListener('shown.bs.tab', function(event) {
            const targetId = event.target.getAttribute('data-bs-target');
            const mapIframe = mapData[targetId];

            if (mapIframe && mapIframe.trim() !== '') {
                mapContainer.innerHTML = mapIframe;
            }
        });
    });
});
</script>
@endif

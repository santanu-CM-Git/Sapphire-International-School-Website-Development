@extends('frontend.layouts.app')

@section('title', 'FAQ | Sapphire International School')
@section('meta_description', 'Frequently Asked Questions')

@section('content')

    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('frontend/assets/images/hero-bg-2.jpg') }}" alt="" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        {{-- <h2 class="f__h2__small">Support</h2> --}}
                        <h1 class="f__h1">Frequently Asked Questions</h1>
                        {{-- @if(!empty($faq_posts) && $faq_posts->first())
                            <p class="body__copy__large">{{ $faq_posts->first()->title }}</p>
                        @endif --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="{{ route('front.home') }}">Home</a></li>
                <li>FAQ</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="single__col__wrapp spacing__margin__64">
                <div class="inner__wrapp faq__wrapp">

                    @php
                        $page = $faq_posts->first() ?? null;
                        $rawContent = data_get($page, 'content', []);
                        $content = is_array($rawContent) ? $rawContent : (json_decode($rawContent ?? '[]', true) ?: []);
                        $faqs = data_get($content, 'faq_section.items', []);

                    @endphp

                    @if(!empty($faqs))
                        <div class="accordion" id="faqAccordion">
                            @foreach($faqs as $index => $faq)
                                @php
                                    $headingId = 'faqHeading' . $index;
                                    $collapseId = 'faqCollapse' . $index;
                                    $title = data_get($faq, 'title', 'Untitled Question');
                                    // dd($title);
                                    $description = data_get($faq, 'description', '');
                                @endphp
                                <div class="accordion accordion__color__bg spacing__margin__24" id="accordionExample">
                                    <div class="accordion-item accordion__item">
                                        <h2 class="accordion-header accordion__header">
                                            <button class="accordion-button accordion__button f__h3__medium {{ $index > 0 ? 'collapsed' : '' }}"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                                aria-controls="collapse{{ $index }}">
                                                {!! html_entity_decode($title ?? '') !!}
                                            </button>
                                        </h2>
                                        <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body accordion__body spacing__24">
                                                <ul class="list__main">
                                                    <li>
                                                        {!! html_entity_decode($description ?? '') !!}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center p-5">
                            <h2 class="f__h2 spacing__24">No FAQs Found</h2>
                            <p class="body__copy__large spacing__32">Please check back later.</p>
                            <a href="{{ route('front.home') }}" class="btn btn__primary">
                                <span>Back to Home</span>
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/arrow-orange.svg') }}" alt="" />
                                </i>
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
<style>
.body__container .faq__wrapp{max-width:unset;}

</style>
@endpush


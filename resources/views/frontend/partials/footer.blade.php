@php
    $content0 = json_decode($contact_info0->content) ?? null;
    $content1 = json_decode($contact_info1->content) ?? null;
    $content2 = json_decode($contact_info2->content) ?? null;
@endphp
<footer>
    <div class="container">
        <div class="footer__grid">
            <div class="footer__col">
                <div class="footer__brand">
                    @if(isset($settings['footer_logo']) && $settings['footer_logo'])
                        <img src="{{ asset('storage/' . $settings['footer_logo']) }}" alt="Sapphire International School" />
                    @else
                        <img src="{{ asset('frontend/assets/images/logo-white.png') }}" alt="Sapphire International School" />
                    @endif
                </div>
                <p class="body__copy__small text__base__white content__wid__387 spacing__24 spacing__bottom__40">
                    @if(isset($settings['footer_about_text']) && $settings['footer_about_text'])
                        {!! $settings['footer_about_text'] !!}
                    @endif
                </p>
                <div class="col__heading">
                    <h3 class="f__h4 text__base__white">Connect With Us</h3>
                </div>
                <ul class="socila__connects spacing__26">
                    @if(isset($settings['facebook_url']) && $settings['facebook_url'])
                        <li><a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/facebook-white.svg') }}" alt="Facebook" /></i></a></li>
                    @endif
                    @if(isset($settings['linkedin_url']) && $settings['linkedin_url'])
                        <li><a href="{{ $settings['linkedin_url'] }}" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/linkedin-white.svg') }}" alt="LinkedIn" /></i></a></li>
                    @endif
                    @if(isset($settings['twitter_url']) && $settings['twitter_url'])
                        <li><a href="{{ $settings['twitter_url'] }}" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/twitterx-white.svg') }}" alt="Twitter/X" /></i></a></li>
                    @endif
                    @if(isset($settings['instagram_url']) && $settings['instagram_url'])
                        <li><a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener"><i class="icon__box"><img src="{{ asset('frontend/assets/images/instagram-white.svg') }}" alt="Instagram" /></i></a></li>
                    @endif
                </ul>
            </div>
            <div class="footer__col">
                <div class="footer__col__inner">
                    <div class="footer__col__links">
                        @php
                            $schoolSlug = $school_slug ?? request()->segment(1) ?? 'noida';
                            $isCrossings = $schoolSlug === 'crossings-republik';
                            $isAnand = $schoolSlug === 'anand-vihar-delhi';
                            
                            // Helper function to ensure array
                            $ensureArray = function($value) {
                                if (is_array($value)) {
                                    return $value;
                                }
                                if (is_string($value)) {
                                    $decoded = json_decode($value, true);
                                    return is_array($decoded) ? $decoded : [];
                                }
                                return [];
                            };
                            
                            if ($isCrossings) {
                                $quickLinksOne = $ensureArray($settings['quick_link_one_crossings'] ?? []);
                                $quickLinksTwo = $ensureArray($settings['quick_link_two_crossings'] ?? []);
                            } elseif ($isAnand) {
                                $quickLinksOne = $ensureArray($settings['quick_link_one_anand'] ?? []);
                                $quickLinksTwo = $ensureArray($settings['quick_link_two_anand'] ?? []);
                            } else {
                                // Default to Noida
                                $quickLinksOne = $ensureArray($settings['quick_link_one'] ?? []);
                                $quickLinksTwo = $ensureArray($settings['quick_link_two'] ?? []);
                            }
                        @endphp
                        @if(count($quickLinksOne) > 0)
                        <div class="links__wrap">
                            <div class="col__heading">
                                <h3 class="f__h4 text__base__white">Quick Links</h3>
                            </div>
                            <ul class="spacing__24">
                                @foreach($quickLinksOne as $link)
                                    @if(!empty($link['name']) && !empty($link['url']))
                                        <li><a href="{{ $link['url'] }}">{{ $link['name'] }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @if(count($quickLinksTwo) > 0)
                        <div class="links__wrap">
                            <div class="col__heading">
                                <h3 class="f__h4 text__base__white">Quick Links</h3>
                            </div>
                            <ul class="spacing__24">
                                @foreach($quickLinksTwo as $link)
                                    @if(!empty($link['name']) && !empty($link['url']))
                                        <li><a href="{{ $link['url'] }}">{{ $link['name'] }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="footer__col">
                <div class="col__heading">
                    <h3 class="f__h4 text__base__white">Address</h3>
                </div>
                <ul class="address__wrap spacing__32">

                            <li>
                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/location-icon-orange.svg') }}" alt="" /></i>
                                <div class="contact__info__details">
                                    <h4 class="f__h4">{{ $content0[0]->name }}</h4>
                                    <p class="body__copy__small text__base__white">{{ $content0[0]->address }}</p>
                                    <p class="body__copy__small text__base__white"><a href="tel:{{ $content0[0]->phone }}">{{ $content0[0]->phone }}</a>, <a href="mailto:{{ $content0[0]->email }}">{{ $content0[0]->email }}</a></p>
                                </div>
                            </li>

                            <li>
                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/location-icon-orange.svg') }}" alt="" /></i>
                                <div class="contact__info__details">
                                    <h4 class="f__h4">{{ $content1[0]->name }}</h4>
                                    <p class="body__copy__small text__base__white">{{ $content1[0]->address }}</p>
                                    <p class="body__copy__small text__base__white"><a href="tel:{{$content1[0]->phone}}">{{ $content1[0]->phone }}</a>, <a href="mailto:{{ $content1[0]->email }}">{{ $content1[0]->email }}</a></p>
                                </div>
                            </li>

                            <li>
                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/location-icon-orange.svg') }}" alt="" /></i>
                                <div class="contact__info__details">
                                    <h4 class="f__h4">{{ $content2[0]->name }}</h4>
                                    <p class="body__copy__small text__base__white">{{ $content2[0]->address }}</p>
                                    <p class="body__copy__small text__base__white"><a href="tel:{{$content2[0]->phone}}">{{ $content2[0]->phone }}</a>, <a href="mailto:{{ $content2[0]->email }}">{{ $content2[0]->email }}</a></p>
                                </div>
                            </li>

                </ul>
            </div>
        </div>
        <div class="footer__bottom spacing__16 spacing__bottom__16">
            <p class="body__copy__small text__base__white f__uppercase">
                @if(isset($settings['copyright_text']) && $settings['copyright_text'])
                    {{ $settings['copyright_text'] }}
                @else
                    Copyright © 2025 Sapphire International School. All Rights Reserved.
                @endif
            </p>
            <ul>
                @if(isset($settings['terms_conditions_url']) && $settings['terms_conditions_url'])
                    <li><a href="{{ $settings['terms_conditions_url'] }}">Terms & Conditions</a></li>
                @endif
                @if(isset($settings['privacy_policy_url']) && $settings['privacy_policy_url'])
                    <li><a href="{{ $settings['privacy_policy_url'] }}">Privacy Policy</a></li>
                @endif
            </ul>
        </div>
    </div>
</footer>

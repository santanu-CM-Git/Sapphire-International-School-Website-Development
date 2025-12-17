@php
    $currentSchoolSlug = $school_slug ?? request()->segment(1) ?? 'noida';
    $prefixMap = [
        'crossings-republik' => 'cross',
        'anand-vihar-delhi' => 'anand',
    ];
    $prefix = $prefixMap[$currentSchoolSlug] ?? null;

    $resolveSetting = function (string $baseKey) use ($settings, $prefix) {
        $prefixedKey = $prefix ? "{$prefix}_{$baseKey}" : null;
        return $prefixedKey && !empty($settings[$prefixedKey])
            ? $settings[$prefixedKey]
            : ($settings[$baseKey] ?? null);
    };

    $headerLogo = $resolveSetting('header_logo');
    $subLogo = $resolveSetting('sub_logo');
    $headerContact = $resolveSetting('header_contact_number');
    $headerVideoUrl = $resolveSetting('header_video_url');
    $homeRoute = route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => 'home']);
@endphp

<nav class="navbar navbar-expand-lg navbar__top">
    <div class="container-fluid navbar__top__inner">
        <a class="navbar-brand navbar__brand" href="{{ $homeRoute }}">
            @if($headerLogo)
                <img src="{{ asset('storage/' . $headerLogo) }}" alt="Sapphire International School" />
            @else
                <img src="{{ asset('assets/images/logo.png') }}" alt="Sapphire International School" />
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>

        <div class="collapse navbar-collapse navbar__collapse" id="navbarSupportedContent">
            <ul class="navbar-nav navbar__nav">

                @foreach ($page_menus as $menu)
                <li class="dropdown dropdown__wrap">
                    @if($menu->sub_menus->count() > 0)
                    <a class="dropdown-toggle dropdown__toggle offset__wrapp" href="#" role="button"
                        id="dropdownMenuLink{{ $loop->index }}" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ $menu->title }}
                        @if($menu->sub_title)
                            <span>{{ $menu->sub_title }}</span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown__menu" aria-labelledby="dropdownMenuLink{{ $loop->index }}">
                        @foreach($menu->sub_menus as $submenu)
                        <li>
                            @php
                                $currentPageSlug = $current_slug ?? request()->segment(2);
                                $isActive = ($submenu->page_slug && $submenu->page_slug === $currentPageSlug);
                            @endphp
                            <a href="{{
                                (!empty($submenu->page_slug) && $submenu->page_slug)
                                    ? route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => $submenu->page_slug])
                                    : ($submenu->url ?: '#')
                            }}" class="{{ $isActive ? 'active' : '' }}">
                                {{ $submenu->title }}
                                @if($submenu->sub_title)
                                    <span>{{ $submenu->sub_title }}</span>
                                @endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    {{-- If no submenus, make the main menu clickable --}}
                    <a href="{{
                        (!empty($menu->page_slug) && $menu->page_slug)
                            ? route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => $menu->page_slug])
                            : ($menu->url ?: '#')
                    }}" class="nav-link">
                        {{ $menu->title }}
                        @if($menu->sub_title)
                            <span>{{ $menu->sub_title }}</span>
                        @endif
                    </a>
                    @endif
                </li>
                @endforeach


                {{-- <li><a href="#">Student Life<span>AGE 03 - 17</span></a></li>
                <li class="dropdown dropdown__wrap">
                    <a class="dropdown-toggle dropdown__toggle offset__wrapp" href="#" role="button"
                        id="dropdownMenuLink2" data-bs-toggle="dropdown" aria-expanded="false">Admissions<span>HOW TO APPLY</span></a>
                    <ul class="dropdown-menu dropdown__menu" aria-labelledby="dropdownMenuLink2">
                        <li><a href="#">Application Forms</a></li>
                        <li class="dropdown-submenu dropdown__submenu">
                            <a href="#">Enrollment Procedure</a>
                            <ul class="dropdown-menu dropdown__menu">
                                <li><a href="#">Supporting Documents</a></li>
                                <li><a href="#">Admission Formalities</a></li>
                                <li><a href="#">Competency Level Test</a></li>
                            </ul>
                        </li>
                        <li class="dropdown-submenu dropdown__submenu">
                            <a href="#">Day Care</a>
                            <ul class="dropdown-menu dropdown__menu">
                                <li><a href="#">Extended Day Care</a></li>
                                <li><a href="#">Afterschool Day Care</a></li>
                            </ul>
                        </li>
                        <li class="dropdown-submenu dropdown__submenu">
                            <a href="#">Transport</a>
                            <ul class="dropdown-menu dropdown__menu">
                                <li><a href="#">Pick-Up and Drop-Off Guidelines</a></li>
                                <li><a href="#">Bus Route Policy</a></li>
                                <li><a href="#">Bus Conduct and Discipline</a></li>
                                <li><a href="#">Transport Fee Policy</a></li>
                                <li><a href="#">Opt-In and Withdrawal Rules</a></li>
                            </ul>
                        </li>
                        <li><a href="#">Scholarship & Financial</a></li>
                        <li><a href="#">Fee Structure 2024-25</a></li>
                        <li class="dropdown-submenu dropdown__submenu">
                            <a href="#">Withdrawal</a>
                            <ul class="dropdown-menu dropdown__menu">
                                <li><a href="#">Transfer Certificate</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#">Parent's Corner<span>SCHOOL GUIDE</span></a></li>
                <li><a href="#">People<span>EXPLORE</span></a></li>
                <li><a href="#">Incredible Stories<span>EXPLORE</span></a></li>
                <li><a href="#">Alumni<span>EXPLORE</span></a></li> --}}
            </ul>
        </div>

        <div class="uder__info">
            <div class="btn__wrap">
                @if($headerContact)
                    <a href="tel:{{ $headerContact }}">
                        <i class="icon__box"><img src="{{ asset('frontend/assets/images/call-ico.svg') }}" alt="" /></i>
                        <span class="contact__info"><span>{{ $headerContact }}</span></span>
                    </a>
                @endif
                @if($headerVideoUrl)
                    <a href="#" class="video__btn" data-bs-toggle="modal" data-bs-target="#videoModal"><i class="icon__box"><span>
                        <img src="{{ asset('frontend/assets/images/play-icon.svg') }}" alt="" /></span></i>WATCH VIDEO
                    </a>
                @endif
            </div>
            @if($subLogo)
                <img class="extranal__logo" src="{{ asset('storage/' . $subLogo) }}" alt="" />
            @endif
        </div>
    </div>
</nav>

<!-- Video Modal -->
<div class="header__modal">
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoModalLabel">School Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="video-container">
                    @if($headerVideoUrl)
                        @php
                            $videoUrl = $headerVideoUrl;
                            $embedUrl = '';

                            // Convert YouTube URL to embed URL
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                $videoId = substr(parse_url($videoUrl, PHP_URL_QUERY), 2);
                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                            } elseif (strpos($videoUrl, 'youtu.be/') !== false) {
                                $videoId = substr(parse_url($videoUrl, PHP_URL_PATH), 1);
                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                            } elseif (strpos($videoUrl, 'vimeo.com/') !== false) {
                                $videoId = substr(parse_url($videoUrl, PHP_URL_PATH), 1);
                                $embedUrl = 'https://player.vimeo.com/video/' . $videoId;
                            } else {
                                $embedUrl = $videoUrl;
                            }
                        @endphp
                        <iframe
                            id="videoFrame"
                            src="{{ $embedUrl }}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="width: 100%; height: 400px;">
                        </iframe>
                    @else
                        <div class="text-center p-5">
                            <p>No video URL configured. Please add a video URL in the admin settings.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<style>
.video-container {
    position: relative;
    width: 100%;
    height: 400px;
    background: #000;
    border-radius: 8px;
    overflow: hidden;
}

.video-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}

#videoModal .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

#videoModal .modal-header {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    padding: 1rem 1.5rem;
}

#videoModal .modal-title {
    font-weight: 600;
    color: #333;
}

#videoModal .btn-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    opacity: 0.7;
}

#videoModal .btn-close:hover {
    opacity: 1;
}

@media (max-width: 768px) {
    .video-container {
        height: 250px;
    }

    #videoModal .modal-dialog {
        margin: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const videoModal = document.getElementById('videoModal');
    const videoFrame = document.getElementById('videoFrame');

    // Reset video when modal is closed
    videoModal.addEventListener('hidden.bs.modal', function () {
        if (videoFrame) {
            const currentSrc = videoFrame.src;
            videoFrame.src = '';
            videoFrame.src = currentSrc;
        }
    });
});
</script>

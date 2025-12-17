@extends('frontend.layouts.app')

@section('title', $blog->title . ' | Sapphire International School')
@section('meta_description', Str::limit(strip_tags($blog->description), 160))

@section('content')

    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('frontend/assets/images/hero-bg-2.jpg')}}" alt="" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small">Blog Article</h2>
                        <h1 class="f__h1">{{ $blog->title }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="{{ route('front.home') }}">Home</a></li>
                <li><a href="{{ route('blog.list', ['school_slug' => $school_slug]) }}">Blog</a></li>
                <li>{{ $blog->title }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="single__col__wrapp spacing__margin__64">
                <div class="inner__wrapp full__wrapp">
                    <!-- Blog Header -->
                    <div class="blog__header spacing__48">
                        <div class="blog__meta spacing__24">
                            <div class="category__badge" style="display: block;">
                                <span class="badge" style="font-size: 18px;">{{ $blog->category }}</span>
                                <p class="date" style="font-size: 14px;">{{ $blog->event_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <h1 class="f__h1 spacing__24">{{ $blog->title }}</h1>

                        @if($blog->image)
                            <div class="blog__image spacing__40">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="img-fluid" />
                            </div>
                        @endif
                    </div>

                    <!-- Blog Content -->
                    <div class="blog__content spacing__48">
                        <div class="content__body" style="font-size: 18px;">
                            {!! $blog->description !!}
                        </div>
                    </div>

                    <!-- Social Sharing -->
                    <div class="share__buttons spacing__48">
                        <h4>Share this article:</h4>
                        <div class="social__links">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                               target="_blank"
                               rel="noopener"
                               class="social__link facebook">
                                <i class="fab fa-facebook-f"></i>
                                Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($blog->title) }}"
                               target="_blank"
                               rel="noopener"
                               class="social__link twitter">
                                <i class="fab fa-twitter"></i>
                                Twitter
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}"
                               target="_blank"
                               rel="noopener"
                               class="social__link linkedin">
                                <i class="fab fa-linkedin-in"></i>
                                LinkedIn
                            </a>
                        </div>
                    </div>

                    <!-- Related Blog Posts -->
                    @if(isset($related_posts) && count($related_posts) > 0)
                        <div class="related__posts spacing__80">
                            <h2 class="f__h2 spacing__48">Related Articles</h2>
                            <div class="two__col__post__wrap three__col__post__wrap spacing__40" style="display: grid;gap: 45px; grid-template-columns: auto auto auto;">
                                @foreach($related_posts as $related_post)
                                    <div class="single__post">
                                        <a href="{{ route('blog.details', ['slug' => $related_post->slug, 'school_slug' => $school_slug]) }}">
                                            <div class="image__box">
                                                <img src="{{ $related_post->image ? asset('storage/' . $related_post->image) : asset('frontend/assets/images/gallery-img-1.png') }}" alt="{{ $related_post->title }}" />
                                            </div>
                                            <h3 class="f__h3__medium spacing__24">{{ $related_post->title }}</h3>
                                            <p class="spacing__12">{{ Str::limit(strip_tags($related_post->description), 150) }}</p>
                                            <div class="post__footer spacing__margin__16 spacing__16">
                                                <div class="post__meta" style="display: flex; gap: 20px;">
                                                    <div class="category__item">{{ $related_post->category }}</div>
                                                    <div class="date__item">{{ $related_post->event_date->format('M d, Y') }}</div>
                                                </div>
                                                <a href="{{ route('blog.details', ['slug' => $related_post->slug, 'school_slug' => $school_slug]) }}">READ MORE <i class="icon__box"><img src="assets/images/arrow-orange.svg" alt="" /></i></a>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Back to Blog List -->
                    <div class="back__to__blog spacing__80">
                        <a href="{{ route('blog.list', ['school_slug' => $school_slug]) }}" class="btn btn__secondary">
                            <i class="icon__box">
                                <img src="{{ asset('frontend/assets/images/arrow-orange.svg') }}" alt="" style="transform: rotate(180deg);" />
                            </i>
                            <span>Back to Blog</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <div class="back__to__top">
        <a href="#" class="back__to__top__btn">
            <i class="fas fa-arrow-up"></i>
        </a>
    </div>

@endsection

@push('styles')
<style>
    .blog__header {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 2rem;
    }

    .blog__meta {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .category__badge {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .category__badge .badge {
        background: linear-gradient(45deg, #007bff, #0056b3);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .category__badge .date {
        color: #6c757d;
        font-size: 0.875rem;
    }

    .blog__image img {
        width: 100%;
        height: auto;
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }

    .content__body {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
    }

    .content__body h1,
    .content__body h2,
    .content__body h3,
    .content__body h4,
    .content__body h5,
    .content__body h6 {
        margin-top: 2rem;
        margin-bottom: 1rem;
        color: #2c3e50;
    }

    .content__body p {
        margin-bottom: 1.5rem;
    }

    .content__body ul,
    .content__body ol {
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }

    .content__body li {
        margin-bottom: 0.5rem;
    }

    .share__buttons h4 {
        margin-bottom: 1rem;
        color: #2c3e50;
        font-size: 18rem;
    }

    .social__links {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .social__link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .social__link.facebook {
        background: #1877f2;
        color: white;
    }

    .social__link.twitter {
        background: #1da1f2;
        color: white;
    }

    .social__link.linkedin {
        background: #0077b5;
        color: white;
    }

    .social__link:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.2);
        color: white;
        text-decoration: none;
    }

    .btn__secondary {
        display: inline-flex;
        align-items: center;
        gap: 10rem;
        background: #6c757d;
        color: white;
        padding: 1rem 2rem;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 20rem;
    }

    .btn__secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
        color: white;
        text-decoration: none;
    }

    .back__to__top {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 1000;
    }

    .back__to__top__btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 3rem;
        height: 3rem;
        background: #007bff;
        color: white;
        border-radius: 50%;
        text-decoration: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .back__to__top__btn:hover {
        background: #0056b3;
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }

    .body__container .full__wrapp{max-width:unset;}

    @media (max-width: 768px) {
        .social__links {
            flex-direction: column;
        }

        .social__link {
            justify-content: center;
        }

        .back__to__top {
            bottom: 1rem;
            right: 1rem;
        }

        .two__col__post__wrap.three__col__post__wrap {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scroll for back to top button
    document.addEventListener('DOMContentLoaded', function() {
        const backToTopBtn = document.querySelector('.back__to__top__btn');

        if (backToTopBtn) {
            backToTopBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Show/hide back to top button based on scroll position
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.style.opacity = '1';
                    backToTopBtn.style.visibility = 'visible';
                } else {
                    backToTopBtn.style.opacity = '0';
                    backToTopBtn.style.visibility = 'hidden';
                }
            });

            // Initially hide the button
            backToTopBtn.style.opacity = '0';
            backToTopBtn.style.visibility = 'hidden';
            backToTopBtn.style.transition = 'all 0.3s ease';
        }
    });
</script>
@endpush

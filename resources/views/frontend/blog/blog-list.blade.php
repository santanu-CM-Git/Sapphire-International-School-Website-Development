@extends('frontend.layouts.app')

@section('title', 'Blog | Sapphire International School')
@section('meta_description', 'Read our latest blog posts and articles about education, school life, and more at Sapphire International School.')

@section('content')

    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('frontend/assets/images/hero-bg-2.jpg')}}" alt="" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small">Latest Articles</h2>
                        <h1 class="f__h1">Our Blog</h1>
                        <p class="body__copy__large">Discover insights, stories, and updates from Sapphire International School</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="{{ route('front.cms_pages', ['school_slug' => $school_slug, 'slug' => 'home']) }}">Home</a></li>
                <li>Blog</li>
            </ul>
        </div>
    </div>

    <div class="body__container ">
        <div class="container container__large">
            <div class="single__col__wrapp ">
                <div class="">

                    @if($blog_posts->count() > 0)
                        <!-- Blog Posts Grid -->
                        <div class="blog__grid spacing__48">
                            <div class="two__col__post__wrap three__col__post__wrap spacing__40 grid__blog">
                                @foreach($blog_posts as $blog)
                                    <div class="single__post blog__card">
                                        <a href="{{ route('blog.details', ['slug' => $blog->slug, 'school_slug' => $school_slug]) }}">
                                            <div class="image__box">
                                                @if($blog->image)
                                                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" />
                                                @else
                                                    <img src="{{ asset('frontend/assets/images/gallery-img-1.png') }}" alt="{{ $blog->title }}" />
                                                @endif
                                                <div class="blog__overlay">
                                                    <span class="read__more">Read More</span>
                                                </div>
                                            </div>
                                            <div class="post__content">
                                                <div class="post__meta spacing__16">
                                                    <div class="date__item">{{ $blog->event_date->format('M d, Y') }}</div>
                                                </div>
                                                <h3 class="f__h3__medium spacing__24">{{ $blog->title }}</h3>
                                                <p class="blog__excerpt spacing__12">{{ Str::limit(strip_tags($blog->description), 150) }}</p>
                                                <div class="post__footer spacing__margin__16 spacing__16">
                                                    <span class="read__more__link">
                                                        READ MORE
                                                        <i class="icon__box">
                                                            <img src="{{ asset('frontend/assets/images/arrow-orange.svg') }}" alt="" />
                                                        </i>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Pagination (if needed in future) -->
                        <div class="pagination__wrap spacing__80">
                            <!-- Pagination will be added here when needed -->
                        </div>

                    @else
                        <!-- No Blog Posts -->
                        <div class="no__posts spacing__80">
                            <div class="text__center">
                                <div class="no__posts__icon spacing__32">
                                    <i class="fas fa-blog" style="font-size: 4rem; color: #ccc;"></i>
                                </div>
                                <h2 class="f__h2 spacing__24">No Blog Posts Yet</h2>
                                <p class="body__copy__large spacing__32">We're working on creating amazing content for you. Check back soon!</p>
                                <a href="{{ route('front.home') }}" class="btn btn__primary">
                                    <span>Back to Home</span>
                                    <i class="icon__box">
                                        <img src="{{ asset('frontend/assets/images/arrow-orange.svg') }}" alt="" />
                                    </i>
                                </a>
                            </div>
                        </div>
                    @endif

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
    .blog__grid {
        margin-top: 2rem;
    }

    .blog__card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .blog__card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .blog__card .image__box {
        position: relative;
        overflow: hidden;
        height: 250px;
    }

    .blog__card .image__box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .blog__card:hover .image__box img {
        transform: scale(1.05);
    }

    .blog__overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .blog__card:hover .blog__overlay {
        opacity: 1;
    }

    .read__more {
        color: white;
        font-weight: 600;
        font-size: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .post__content {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .post__content h3{overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;}

    .post__meta {
        display: flex;
        gap: 1rem;
        align-items: center;
        margin-bottom: 1rem;
    }

    .category__item {
        background: linear-gradient(45deg, #007bff, #0056b3);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .date__item {
        color: #6c757d;
        font-weight: 500;
        font-size: 14px;
    }

    /* Responsive 4-3-2-1 grid without right-side gap */
    .grid__blog {
        display: grid;
        gap: 35px;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        width: 100%;
    }

    @media (max-width: 1200px) {
        .grid__blog {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 992px) {
        .grid__blog {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .grid__blog {
            grid-template-columns: 1fr;
        }
    }

    .blog__excerpt {
        color: #666;
        line-height: 1.6;
        flex-grow: 1;
    }

    .read__more__link {
        display: inline-flex;
        align-items: center;
        gap: 10rem;
        color: #007bff;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
        margin-top: auto;
    }

    .read__more__link:hover {
        color: #0056b3;
        text-decoration: none;
    }

    .read__more__link .icon__box {
        transition: transform 0.3s ease;
    }

    .read__more__link:hover .icon__box {
        transform: translateX(3px);
    }

    .no__posts {
        text-align: center;
        padding: 4rem 2rem;
    }

    .no__posts__icon {
        margin-bottom: 2rem;
    }

    .btn__primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(45deg, #007bff, #0056b3);
        color: white;
        padding: 1rem 2rem;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn__primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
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

    @media (max-width: 768px) {
        .two__col__post__wrap.three__col__post__wrap {
            grid-template-columns: 1fr;
            gap: 24rem;
        }

        .blog__card .image__box {
            height: 200px;
        }

        .post__content {
            padding:20px;
        }

        .back__to__top {
            bottom: 1rem;
            right: 1rem;
        }
    }

    @media (max-width: 480px) {
        .post__meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .blog__card .image__box {
            height: 180px;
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

<?php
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
?>

<nav class="navbar navbar-expand-lg navbar__top">
    <div class="container-fluid navbar__top__inner">
        <a class="navbar-brand navbar__brand" href="<?php echo e($homeRoute); ?>">
            <?php if($headerLogo): ?>
                <img src="<?php echo e(asset('storage/' . $headerLogo)); ?>" alt="Sapphire International School" />
            <?php else: ?>
                <img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="Sapphire International School" />
            <?php endif; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>

        <div class="collapse navbar-collapse navbar__collapse" id="navbarSupportedContent">
            <ul class="navbar-nav navbar__nav">

                <?php $__currentLoopData = $page_menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="dropdown dropdown__wrap">
                    <?php if($menu->sub_menus->count() > 0): ?>
                    <a class="dropdown-toggle dropdown__toggle offset__wrapp" href="#" role="button"
                        id="dropdownMenuLink<?php echo e($loop->index); ?>" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo e($menu->title); ?>

                        <?php if($menu->sub_title): ?>
                            <span><?php echo e($menu->sub_title); ?></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown__menu" aria-labelledby="dropdownMenuLink<?php echo e($loop->index); ?>">
                        <?php $__currentLoopData = $menu->sub_menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <?php
                                $currentPageSlug = $current_slug ?? request()->segment(2);
                                $isActive = ($submenu->page_slug && $submenu->page_slug === $currentPageSlug);
                            ?>
                            <a href="<?php echo e((!empty($submenu->page_slug) && $submenu->page_slug)
                                    ? route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => $submenu->page_slug])
                                    : ($submenu->url ?: '#')); ?>" class="<?php echo e($isActive ? 'active' : ''); ?>">
                                <?php echo e($submenu->title); ?>

                                <?php if($submenu->sub_title): ?>
                                    <span><?php echo e($submenu->sub_title); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <?php else: ?>
                    
                    <a href="<?php echo e((!empty($menu->page_slug) && $menu->page_slug)
                            ? route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => $menu->page_slug])
                            : ($menu->url ?: '#')); ?>" class="nav-link">
                        <?php echo e($menu->title); ?>

                        <?php if($menu->sub_title): ?>
                            <span><?php echo e($menu->sub_title); ?></span>
                        <?php endif; ?>
                    </a>
                    <?php endif; ?>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                
            </ul>
        </div>

        <div class="uder__info">
            <div class="btn__wrap">
                <?php if($headerContact): ?>
                    <a href="tel:<?php echo e($headerContact); ?>">
                        <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/call-ico.svg')); ?>" alt="" /></i>
                        <span class="contact__info"><span><?php echo e($headerContact); ?></span></span>
                    </a>
                <?php endif; ?>
                <?php if($headerVideoUrl): ?>
                    <a href="#" class="video__btn" data-bs-toggle="modal" data-bs-target="#videoModal"><i class="icon__box"><span>
                        <img src="<?php echo e(asset('frontend/assets/images/play-icon.svg')); ?>" alt="" /></span></i>WATCH VIDEO
                    </a>
                <?php endif; ?>
            </div>
            <?php if($subLogo): ?>
                <img class="extranal__logo" src="<?php echo e(asset('storage/' . $subLogo)); ?>" alt="" />
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoModalLabel">School Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="video-container">
                    <?php if($headerVideoUrl): ?>
                        <?php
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
                        ?>
                        <iframe
                            id="videoFrame"
                            src="<?php echo e($embedUrl); ?>"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="width: 100%; height: 400px;">
                        </iframe>
                    <?php else: ?>
                        <div class="text-center p-5">
                            <p>No video URL configured. Please add a video URL in the admin settings.</p>
                        </div>
                    <?php endif; ?>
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
<?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/partials/header.blade.php ENDPATH**/ ?>
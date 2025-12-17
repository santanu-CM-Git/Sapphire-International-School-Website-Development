<?php $__env->startSection('title', 'Sapphire International School | Safety And Security'); ?>
<?php $__env->startSection('meta_description', 'Safety And Security of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['safety_security_banner']['title'] ?? 'The Safety And Security';
    $bannerImage = $page['safety_security_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 3)); // first 3 words
    $secondPart = implode(' ', array_slice($parts, 3)); // remaining words

    // Get safety and security content
    $safetyContent = $page['safety_and_security'] ?? [];

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Learning Stages', 'url' => '#'],
        ['title' => 'Curriculum Pedagogy & assessment', 'url' => '#'],
        ['title' => 'Programs for Learner', 'url' => '#'],
        ['title' => 'The Safety & Security Concept', 'url' => '#'],
        ['title' => 'Infrastructure', 'url' => '#'],
        ['title' => 'Panchkosh', 'url' => '#']
    ];

    // Extract YouTube video ID from URL for modal
    function getYouTubeId($url) {
        if (empty($url)) return '';

        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
        return isset($matches[1]) ? $matches[1] : '';
    }

    $videoId = getYouTubeId($safetyContent['video_url'] ?? '');
?>

<?php $__env->startSection('content'); ?>
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="<?php echo e(asset('storage') .'/'. $bannerImage); ?>" alt="<?php echo e($bannerTitle); ?>" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small"><?php echo e($firstPart); ?></h2>
                        <h1 class="f__h1"><?php echo e($secondPart); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="#">Student Life</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
           <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">
                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Safety And Security'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

              <div class="inner__wrapp">
                 <!-- Dynamic Heading and Description -->
                 <!-- <?php if(!empty($safetyContent['heading'])): ?>
                 <h2 class="f__h2"><?php echo e($safetyContent['heading']); ?></h2>
                 <?php endif; ?>

                 <?php if(!empty($safetyContent['description'])): ?>
                 <div class="spacing__24">
                    <?php echo $safetyContent['description']; ?>

                 </div>
                 <?php endif; ?> -->

                 <!-- Video Section -->
                 <?php if(!empty($safetyContent['video_url']) || !empty($safetyContent['video_overlay'])): ?>
                 <div class="video__box spacing__80">
                    <div class="image__box__full">
                       <?php if(!empty($safetyContent['video_overlay'])): ?>
                       <img src="<?php echo e(asset('storage') .'/'. $safetyContent['video_overlay']); ?>" alt="Video Thumbnail">
                       <?php else: ?>
                       <img src="assets/images/49b327258af8afea8f26aa9e8e8e8a7242216140.png" alt="Video Thumbnail">
                       <?php endif; ?>

                       <?php if(!empty($videoId)): ?>
                       <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#safetyVideoModal"
                          class="video__btn"><i class="icon__box"><img src="assets/images/play-btn-white.svg"
                                alt="" /></i></a>
                       <?php endif; ?>
                    </div>
                 </div>
                 <?php endif; ?>

                 <!-- Safety Features Gallery -->
                 <?php if(!empty($safetyContent['gallery']) && count($safetyContent['gallery']) > 0): ?>
                 <div class="image__gallery__wrap">
                    <?php if(!empty($safetyContent['gallery_heading'])): ?>
                    <h3 class="f__h2"><?php echo e($safetyContent['gallery_heading']); ?></h3>
                    <?php endif; ?>

                    <?php
                        $gallery = $safetyContent['gallery'];
                        $firstHalf = array_slice($gallery, 0, 4);
                        $secondHalf = array_slice($gallery, 4);
                    ?>

                    <!-- First Row -->
                    <?php if(!empty($firstHalf)): ?>
                    <div class="image__gallery spacing__32">
                       <?php $__currentLoopData = $firstHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                       <div class="image__card">
                          <div class="image__box">
                             <img src="<?php echo e(asset('storage') .'/'. ($item['image'] ?? '')); ?>" alt="<?php echo e($item['title'] ?? ''); ?>" />
                          </div>
                          <?php if(!empty($item['title'])): ?>
                          <h3 class="f__h3__medium spacing__24"><?php echo e($item['title']); ?></h3>
                          <?php endif; ?>
                       </div>
                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>

                    <!-- Second Row -->
                    <?php if(!empty($secondHalf)): ?>
                    <div class="image__gallery spacing__32">
                       <?php $__currentLoopData = $secondHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                       <div class="image__card">
                          <div class="image__box">
                             <img src="<?php echo e(asset('storage') .'/'. ($item['image'] ?? '')); ?>" alt="<?php echo e($item['title'] ?? ''); ?>" />
                          </div>
                          <?php if(!empty($item['title'])): ?>
                          <h3 class="f__h3__medium spacing__24"><?php echo e($item['title']); ?></h3>
                          <?php endif; ?>
                       </div>
                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                 </div>
                 <?php endif; ?>
              </div>
           </div>
        </div>
    </div>

    <!-- Video Modal -->
    <?php if(!empty($videoId)): ?>
    <div class="modal fade" id="safetyVideoModal" tabindex="-1" aria-labelledby="safetyVideoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/<?php echo e($videoId); ?>"
                                title="Safety and Security Video"
                                allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/safetySecurity.blade.php ENDPATH**/ ?>
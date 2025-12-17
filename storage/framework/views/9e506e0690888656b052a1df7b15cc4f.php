<?php $__env->startSection('title', 'Sapphire International School | School Infrastructure'); ?>
<?php $__env->startSection('meta_description', 'School Infrastructure of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['school_infrastructure_banner']['title'] ?? 'School Infrastructure';
    $bannerImage = $page['school_infrastructure_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 1)); // first word
    $secondPart = implode(' ', array_slice($parts, 1)); // remaining words

    // Get gallery showcase content
    $galleryShowcase = $page['gallery_showcase'] ?? [];
    $tabs = $galleryShowcase['tabs'] ?? [];

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Learning Stages', 'url' => '#'],
        ['title' => 'Curriculum Pedagogy & assessment', 'url' => '#'],
        ['title' => 'Programs for Learner', 'url' => '#'],
        ['title' => 'The Safety & Security Concept', 'url' => '#'],
        ['title' => 'Infrastructure', 'url' => '#'],
        ['title' => 'Panchkosh', 'url' => '#']
    ];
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

                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'School Infrastructure'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <!-- Dynamic Tabs Navigation -->
                  <?php if(!empty($tabs) && count($tabs) > 0): ?>
                  <ul class="nav nav-tabs curriculum__nav__tabs infra__tabs spacing__32" id="myTabHome" role="tablist">
                     <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <li class="nav-item nav__item" role="presentation">
                        <button class="nav-link nav__link <?php echo e($index === 0 ? 'active' : ''); ?>"
                                id="<?php echo e(strtolower($tab['name'])); ?>-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#<?php echo e(strtolower($tab['name'])); ?>"
                                type="button" role="tab"
                                aria-controls="<?php echo e(strtolower($tab['name'])); ?>"
                                aria-selected="<?php echo e($index === 0 ? 'true' : 'false'); ?>"
                                <?php echo e($index !== 0 ? 'tabindex="-1"' : ''); ?>>
                            <?php echo e($tab['name']); ?>

                        </button>
                     </li>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>

                  <!-- Dynamic Tab Content -->
                  <div class="tab-content tab__content spacing__32" id="myTabContent">
                     <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <div class="tab-pane tab__pane fade <?php echo e($index === 0 ? 'show active' : ''); ?>"
                          id="<?php echo e(strtolower($tab['name'])); ?>"
                          role="tabpanel"
                          aria-labelledby="<?php echo e(strtolower($tab['name'])); ?>-tab">

                        <h2 class="f__h2">Infrastructure</h2>

                        <?php if(!empty($tab['description'])): ?>
                        <div class="spacing__12">
                            <?php echo $tab['description']; ?>

                        </div>
                        <?php endif; ?>

                        <!-- Dynamic Gallery -->
                        <?php if(!empty($tab['galleries']) && count($tab['galleries']) > 0): ?>
                        <div class="infra__image__gallery spacing__32">
                           <?php $__currentLoopData = $tab['galleries']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galleryIndex => $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <?php if(!empty($gallery['images']) && count($gallery['images']) > 0): ?>
                              <div class="image__card">
                                 <div class="image__box">
                                    <?php if(count($gallery['images']) > 1): ?>
                                       <!-- Multiple Images - Show as Slider -->
                                       <div id="slider-<?php echo e($index); ?>-<?php echo e($galleryIndex); ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                                          <!-- Indicators -->
                                          <div class="carousel-indicators">
                                             <?php $__currentLoopData = $gallery['images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgIndex => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <button type="button"
                                                        data-bs-target="#slider-<?php echo e($index); ?>-<?php echo e($galleryIndex); ?>"
                                                        data-bs-slide-to="<?php echo e($imgIndex); ?>"
                                                        class="<?php echo e($imgIndex === 0 ? 'active' : ''); ?>"
                                                        aria-current="<?php echo e($imgIndex === 0 ? 'true' : 'false'); ?>"
                                                        aria-label="Slide <?php echo e($imgIndex + 1); ?>"></button>
                                             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                          </div>

                                          <!-- Carousel Inner -->
                                          <div class="carousel-inner">
                                             <?php $__currentLoopData = $gallery['images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgIndex => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="carousel-item carousel__item <?php echo e($imgIndex === 0 ? 'active' : ''); ?>">
                                                   <img src="<?php echo e(asset('storage') .'/'. $image); ?>"
                                                        alt="<?php echo e($gallery['name'] ?? 'Gallery Image'); ?>"
                                                        class="d-block w-100" />
                                                </div>
                                             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                          </div>

                                          <!-- Navigation Arrows -->
                                          <button class="carousel-control-prev" type="button" data-bs-target="#slider-<?php echo e($index); ?>-<?php echo e($galleryIndex); ?>" data-bs-slide="prev">
                                             <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                             <span class="visually-hidden">Previous</span>
                                          </button>
                                          <button class="carousel-control-next" type="button" data-bs-target="#slider-<?php echo e($index); ?>-<?php echo e($galleryIndex); ?>" data-bs-slide="next">
                                             <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                             <span class="visually-hidden">Next</span>
                                          </button>
                                       </div>
                                    <?php else: ?>
                                       <!-- Single Image - Show as Static -->
                                       <img src="<?php echo e(asset('storage') .'/'. $gallery['images'][0]); ?>" alt="<?php echo e($gallery['name'] ?? 'Gallery Image'); ?>" />
                                    <?php endif; ?>
                                 </div>
                                 <?php if(!empty($gallery['name'])): ?>
                                 <h3 class="f__h3__medium spacing__16"><?php echo e($gallery['name']); ?></h3>
                                 <?php endif; ?>
                              </div>
                              <?php endif; ?>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>
                     </div>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Carousel Customization for existing card layout */
.image__card .carousel {
    border-radius: 8px;
    overflow: hidden;
}

.image__card .carousel-indicators {
    bottom: 10px;
    margin-bottom: 0;
}

.image__card .carousel-indicators button {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    border: 1px solid #fff;
    background-color: rgba(255, 255, 255, 0.5);
    margin: 0 3px;
    transition: all 0.3s ease;
}

.image__card .carousel-indicators button.active {
    background-color: #fff;
    transform: scale(1.3);
}

.image__card .carousel-control-prev,
.image__card .carousel-control-next {
    width: 30px;
    height: 30px;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    transition: all 0.3s ease;
}

.image__card .carousel-control-prev {
    left: 10px;
}

.image__card .carousel-control-next {
    right: 10px;
}

.image__card .carousel-control-prev:hover,
.image__card .carousel-control-next:hover {
    background-color: rgba(0, 0, 0, 0.7);
    transform: translateY(-50%) scale(1.1);
}

.image__card .carousel-control-prev-icon,
.image__card .carousel-control-next-icon {
    width: 12px;
    height: 12px;
}

.infra__image__gallery .image__card .carousel__item{height:390rem;}
.infra__image__gallery .image__card .carousel__item img{width:100%; height:100%;}

.infra__image__gallery .image__card {
    position: relative;
    height: 426rem;

}
.infra__image__gallery .image__card h3{position: absolute;
  z-index: 3;
  bottom: -6rem;
  left: 0;
  color:#000;

}


/* Responsive Design */
@media (max-width: 768px) {
    .image__card .carousel-control-prev,
    .image__card .carousel-control-next {
        width: 25px;
        height: 25px;
    }

    .image__card .carousel-control-prev {
        left: 5px;
    }

    .image__card .carousel-control-next {
        right: 5px;
    }

    .image__card .carousel-control-prev-icon,
    .image__card .carousel-control-next-icon {
        width: 10px;
        height: 10px;
    }

    .image__card .carousel-indicators button {
        width: 6px;
        height: 6px;
        margin: 0 2px;
    }
}

@media (max-width: 576px) {
    .image__card .carousel-indicators button {
        width: 5px;
        height: 5px;
        margin: 0 1px;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/schoolInfrastructure.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Sapphire International School | Awards And Accolades'); ?>
<?php $__env->startSection('meta_description', 'Awards and accolades of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['award_accolades_banner']['title'] ?? 'Awards And Accolades';
    $bannerImage = $page['award_accolades_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first 3 words
    $secondPart = $parts[2] ?? '';

    // Get awards sections
    $awardsSections = $page['awards_and_accolades_content']['sections'] ?? [];

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Legacy', 'url' => '#'],
        ['title' => 'Vision, Mission & Core Values', 'url' => '#'],
        ['title' => 'Why Sapphire', 'url' => '#'],
        ['title' => 'The Navigators', 'url' => '#'],
        ['title' => 'Awards & Accolades', 'url' => '#']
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
                <li><a href="#">ABOUT US</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">
               <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Awards & Accolades'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <?php $__currentLoopData = $awardsSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php
                    $images = array_values(array_filter($section['images'] ?? [], function($img){
                      return !empty($img) && !empty($img['file']);
                    }));
                  ?>
                  <div class="two__col__wrapp <?php echo e($index > 0 ? 'spacing__64' : ''); ?>">
                     <div class="content__wid__450 content__wid__full">
                        <div class="image__carousel">
                           <?php if(count($images) > 1): ?>
                           <!-- Multiple images - use carousel -->
                           <div id="carouselExampleIndicators-<?php echo e($index); ?>" class="carousel slide" data-bs-ride="carousel">
                              <?php if(count($images) > 1): ?>
                              <div class="carousel-indicators">
                                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgIndex => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <button type="button"
                                         data-bs-target="#carouselExampleIndicators-<?php echo e($index); ?>"
                                         data-bs-slide-to="<?php echo e($imgIndex); ?>"
                                         class="<?php echo e($imgIndex === 0 ? 'active' : ''); ?>"
                                         aria-current="<?php echo e($imgIndex === 0 ? 'true' : 'false'); ?>"
                                         aria-label="Slide <?php echo e($imgIndex + 1); ?>">
                                 </button>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </div>
                              <?php endif; ?>

                              <div class="carousel-inner">
                                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgIndex => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <div class="carousel-item carousel__item <?php echo e($imgIndex === 0 ? 'active' : ''); ?>">
                                    <img src="<?php echo e(asset('storage') .'/'. $image['file']); ?>" alt="<?php echo e($section['title']); ?>" />
                                 </div>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </div>

                              <?php if(count($images) > 1): ?>
                              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators-<?php echo e($index); ?>" data-bs-slide="prev">
                                 <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                 <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators-<?php echo e($index); ?>" data-bs-slide="next">
                                 <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                 <span class="visually-hidden">Next</span>
                              </button>
                              <?php endif; ?>
                           </div>
                           <?php else: ?>
                           <!-- Single image - no carousel needed -->
                           <div class="carousel-inner">
                              <div class="carousel-item carousel__item active">
                                <?php if(isset($images[0])): ?>
                                <img src="<?php echo e(asset('storage') .'/'. $images[0]['file']); ?>" alt="<?php echo e($section['title']); ?>" />
                                <?php endif; ?>
                              </div>
                           </div>
                           <?php endif; ?>
                        </div>
                     </div>

                     <div class="content__wrap">
                        <h2 class="f__h2"><?php echo e($section['title']); ?></h2>
                        <div class="award__description spacing__24">
                           <?php echo $section['description']; ?>

                        </div>
                     </div>
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/awardsAccolades.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Sapphire International School | Alums and Beyond'); ?>
<?php $__env->startSection('meta_description', 'Alums and Beyond at Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['alums_beyond_banner']['title'] ?? 'Alums and Beyond';
    $bannerImage = $page['alums_beyond_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $alumsContent = $page['alums_beyond_alums_and_beyond'] ?? [];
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
                <li><a href="#">Alumni</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Alums and Beyond'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  <?php if(!empty($alumsContent)): ?>
                  <h2 class="f__h2"><?php echo e($alumsContent['title'] ?? 'Alums and Beyond'); ?></h2>

                  <?php if(!empty($alumsContent['description'])): ?>
                  <p class="spacing__12"><?php echo e($alumsContent['description']); ?></p>
                  <?php endif; ?>

                  <?php if(!empty($alumsContent['main_image'])): ?>
                  <div class="content__wid__full">
                     <div class="full__img__box spacing__48">
                        <img src="<?php echo e(asset('storage') .'/'. $alumsContent['main_image']); ?>" alt="Alumni" >
                     </div>
                  </div>
                  <?php endif; ?>

                  <?php if(!empty($alumsContent['subtitle'])): ?>
                  <h4 class="f__h4 spacing__48"><?php echo e($alumsContent['subtitle']); ?></h4>
                  <?php endif; ?>

                  <!-- Alumni Cards Section -->
                  <?php if(!empty($alumsContent['alumnis'])): ?>
                  <div class="idea__card__wrap spacing__32">
                     <?php $__currentLoopData = $alumsContent['alumnis']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alumni): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!empty($alumni['image'])): ?>
                        <div class="idea__card">
                           <div class="img__box">
                              <img src="<?php echo e(asset('storage') .'/'. $alumni['image']); ?>" alt="Alumni" >
                           </div>
                           <?php if(!empty($alumni['text']) && trim(strip_tags($alumni['text'])) !== ''): ?>
                           <div class="card__content">
                              <?php echo $alumni['text']; ?>

                           </div>
                           <?php endif; ?>
                        </div>
                        <?php endif; ?>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </div>
                  <?php endif; ?>
                  <?php endif; ?>

                  <div class="button__wrapp spacing__48">
                     <a class="colored__btn margin__auto" href="https://docs.google.com/forms/d/e/1FAIpQLSdQ4iEU2S4DUwbRug_3v1YM3Tkm3DeY0x4vlmXrgrch6WIigA/viewform?usp=sharing&ouid=113728566910781360099" target="_blank"><i class="icon__box"><img src="assets/images/btn-arrow.svg" alt=""></i>JOIN OUR ALUMNI</a>
                  </div>

                  
               </div>

               
            </div>

            
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/alumsBeyond.blade.php ENDPATH**/ ?>
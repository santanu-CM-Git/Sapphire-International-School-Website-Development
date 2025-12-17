<?php $__env->startSection('title', 'Sapphire International School | Professional Development Programs'); ?>
<?php $__env->startSection('meta_description', 'Professional Development Programs at Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['professional_development_banner']['title'] ?? 'Professional Development Programs';
    $bannerImage = $page['professional_development_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $imageContent = $page['professional_development_image_content'] ?? [];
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
                <li><a href="#">People</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Professional Development Programs'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  <?php if(!empty($imageContent)): ?>
                  <h2 class="f__h2"><?php echo e($imageContent['title'] ?? 'Professional Development Programs'); ?></h2>

                  <div class="two__col__wrap spacing__32">
                     <?php if(!empty($imageContent['image'])): ?>
                     <div class="content__wid__450">
                        <div class="long__image__box long__img__box">
                           <img src="<?php echo e(asset('storage') .'/'. $imageContent['image']); ?>" alt="<?php echo e($imageContent['title'] ?? 'Professional Development Programs'); ?>" >
                        </div>
                     </div>
                     <?php endif; ?>

                     <div class="content__wid__680">
                        <?php if(!empty($imageContent['description'])): ?>
                        <?php echo $imageContent['description']; ?>

                        <?php endif; ?>
                     </div>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/professionalDevelopment.blade.php ENDPATH**/ ?>
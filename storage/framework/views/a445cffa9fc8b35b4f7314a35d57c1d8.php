<?php $__env->startSection('title', 'Sapphire International School | Facilitators - Enablement'); ?>
<?php $__env->startSection('meta_description', 'Facilitators - Enablement at Sapphire International School'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.utable__wrap{width:100%;}
.utable__wrap table tr th{border:1px solid #000; padding:10rem;}
.utable__wrap table tr td{border:1px solid #000; padding:10rem; width:150rem; height:150rem;}
.utable__wrap table tr td img{width:100%; height:100%; object-fit:cover;}
</style>
<?php $__env->stopPush(); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['facilitator_enablement_banner']['title'] ?? 'Facilitators - Enablement';
    $bannerImage = $page['facilitator_enablement_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get facilitator content data
    $facilitatorContent = $page['facilitator_enablement_facilitator_content'] ?? [];
    $firstSection = $facilitatorContent['first'] ?? [];
    $secondSection = $facilitatorContent['second'] ?? [];
    $thirdSection = $facilitatorContent['third'] ?? [];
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

               <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Facilitators-Enablement'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <!-- First Section -->
                  <?php if(!empty($firstSection)): ?>
                  <h2 class="f__h2"><?php echo e($firstSection['heading'] ?? 'Facilitators - Enablement'); ?></h2>
                  <p class="spacing__16"><?php echo e($firstSection['description'] ?? ''); ?></p>
                  <?php if(!empty($firstSection['image'])): ?>
                  <div class="content__wid__full spacing__40">
                     <div class="full__image__box">
                        <img src="<?php echo e(asset('storage') .'/'. $firstSection['image']); ?>" alt="<?php echo e($firstSection['heading'] ?? ''); ?>" >
                     </div>
                  </div>
                  <?php endif; ?>
                  <?php endif; ?>

                  <!-- Second Section -->
                  <?php if(!empty($secondSection)): ?>
                  <div class="two__col__wrap spacing__56">
                     <div class="content__wid__724">
                        <?php if(!empty($secondSection['title'])): ?>
                        <h3 class="f__h3__large"><?php echo e($secondSection['title']); ?></h3>
                        <?php endif; ?>

                        <?php if(!empty($secondSection['description'])): ?>
                        <?php echo $secondSection['description']; ?>

                        <?php endif; ?>

                        <?php if(!empty($secondSection['subtitle'])): ?>
                        <h3 class="f__h3__large f90__font spacing__24"><?php echo e($secondSection['subtitle']); ?></h3>
                        <?php endif; ?>

                        <?php if(!empty($secondSection['text_area'])): ?>
                        <div class="spacing__16">
                           <?php echo nl2br($secondSection['text_area']); ?>

                        </div>
                        <?php endif; ?>
                     </div>

                     <?php if(!empty($secondSection['image'])): ?>
                     <div class="content__wid__450">
                        <div class="sm__height__img__box">
                           <img src="<?php echo e(asset('storage') .'/'. $secondSection['image']); ?>" alt="<?php echo e($secondSection['title'] ?? ''); ?>" >
                        </div>
                     </div>
                     <?php endif; ?>
                  </div>
                  <?php endif; ?>

                  <!-- Third Section -->
                  <?php if(!empty($thirdSection)): ?>
                     <?php if(!empty($thirdSection['content'])): ?>
                     <div class="spacing__64">
                        <?php echo $thirdSection['content']; ?>

                     </div>
                     <?php endif; ?>

                     <?php if(!empty($thirdSection['image_one']) || !empty($thirdSection['image_two'])): ?>
                     <div class="two__col__wrap spacing__40">
                        <?php if(!empty($thirdSection['image_one'])): ?>
                        <div class="image__box">
                           <img src="<?php echo e(asset('storage') .'/'. $thirdSection['image_one']); ?>" alt="Facilitator Image" >
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($thirdSection['image_two'])): ?>
                        <div class="image__box">
                           <img src="<?php echo e(asset('storage') .'/'. $thirdSection['image_two']); ?>" alt="Facilitator Image" >
                        </div>
                        <?php endif; ?>
                     </div>
                     <?php endif; ?>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/facilitatorsEnablement.blade.php ENDPATH**/ ?>
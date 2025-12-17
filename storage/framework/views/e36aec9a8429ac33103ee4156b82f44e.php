<?php $__env->startSection('title', 'Sapphire International School | Programs for Careers'); ?>
<?php $__env->startSection('meta_description', 'Programs for Careers at Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['programs_career_banner']['title'] ?? 'Programs for Careers';
    $bannerImage = $page['programs_career_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $contentBox4 = $page['programs_career_content_box_4'] ?? [];
    $pointBox = $page['programs_career_point_box'] ?? [];
    $candidatesApply = $page['programs_career_candidates_apply'] ?? [];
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

               <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Programs for Careers'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  <?php if(!empty($contentBox4)): ?>
                  <h2 class="f__h2"><?php echo e($contentBox4['title'] ?? 'Careers'); ?></h2>

                  <div class="two__col__wrap spacing__16">
                     <div class="content__wid__670">
                        <?php if(!empty($contentBox4['description'])): ?>
                        <div class="spacing__16">
                           <?php echo $contentBox4['description']; ?>

                        </div>
                        <?php endif; ?>

                        <?php if(!empty($contentBox4['subtitle'])): ?>
                        <h3 class="f__h3__large f90__font spacing__16"><?php echo e($contentBox4['subtitle']); ?></h3>
                        <?php endif; ?>

                        <?php if(!empty($contentBox4['shortdesc'])): ?>
                        <p class="spacing__08"><?php echo e($contentBox4['shortdesc']); ?></p>
                        <?php endif; ?>

                        <?php if(!empty($contentBox4['points'])): ?>
                        <div class="programs__wrap">
                           <ul class="experiment__list spacing__16">
                              <?php $__currentLoopData = $contentBox4['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li><?php echo $point; ?></li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           </ul>
                        </div>
                        <?php endif; ?>
                     </div>

                     <?php if(!empty($contentBox4['image'])): ?>
                     <div class="content__wid__500">
                        <div class="long__image__box long__img__box">
                           <img src="<?php echo e(asset('storage') .'/'. $contentBox4['image']); ?>" alt="<?php echo e($contentBox4['title'] ?? 'Careers'); ?>" >
                        </div>
                     </div>
                     <?php endif; ?>
                  </div>
                  <?php endif; ?>

                  <!-- Other Perks Section -->
                  <?php if(!empty($pointBox)): ?>
                  <div class="bg__content__wrapp full__wid__bg corner__radious__56 padding__40 spacing__margin__80">
                     <h2 class="f__h2 "><?php echo e($pointBox['title'] ?? 'Others Perks:'); ?></h2>
                     <div class="display__flex">
                        <?php if(!empty($pointBox['points'])): ?>
                        <?php
                            $points = $pointBox['points'];
                            $pointsArray = array_values($points);
                            $halfCount = ceil(count($pointsArray) / 2);
                            $firstHalf = array_slice($pointsArray, 0, $halfCount);
                            $secondHalf = array_slice($pointsArray, $halfCount);
                        ?>

                        <div class="content__wid__520 programs__wrap">
                           <ul class="experiment__list spacing__16">
                              <?php $__currentLoopData = $firstHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li><?php echo $point; ?></li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           </ul>
                        </div>

                        <div class="content__wid__520 programs__wrap padding__right__100">
                           <ul class="experiment__list spacing__16">
                              <?php $__currentLoopData = $secondHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li><?php echo $point; ?></li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           </ul>
                        </div>
                        <?php endif; ?>
                     </div>
                  </div>
                  <?php endif; ?>

                  <!-- Apply Section -->
                  <?php if(!empty($candidatesApply)): ?>
                  <div class="spacing__80">
                     <?php if(!empty($candidatesApply['title'])): ?>
                     <h3 class="f__h3__large f90__font"><span><?php echo e($candidatesApply['title']); ?></span></h3>
                     <?php endif; ?>

                     <?php if(!empty($candidatesApply['button_link'])): ?>
                     <div class="button__wrapp spacing__32">
                        <a class="colored__btn" href="<?php echo e($candidatesApply['button_link']); ?>">
                           <i class="icon__box"><img src="assets/images/btn-arrow.svg" alt=""></i>Apply Here
                        </a>
                     </div>
                     <?php endif; ?>

                     <?php if(!empty($candidatesApply['content'])): ?>
                     <div class="spacing__24">
                        <?php echo $candidatesApply['content']; ?>

                     </div>
                     <?php endif; ?>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/programsForcareers.blade.php ENDPATH**/ ?>
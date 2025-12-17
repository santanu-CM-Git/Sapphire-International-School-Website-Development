<?php $__env->startSection('title', 'Sapphire International School | Scholarship & Financial'); ?>
<?php $__env->startSection('meta_description', 'Scholarship & Financial of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['scholarship_financial_banner']['title'] ?? 'Scholarship & Financial';
    $bannerImage = $page['scholarship_financial_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first word
    $secondPart = implode(' ', array_slice($parts, 2, 1)); // remaining words

    // Get content sections
    $entrySection = $page['scholarship_entry_section'] ?? [];
    $eligibilityCriteria = $page['eligibility_criteria'] ?? [];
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
                <li><a href="#">Admission</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

              <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Scholarship & Financial'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <!-- Entry Section -->
                  <?php if(!empty($entrySection)): ?>
                  <div class="two__col__wrapp">
                     <div class="content__wid__710">
                        <h2 class="f__h2"><?php echo e($entrySection['heading'] ?? 'Scholarship & Financial'); ?></h2>
                        <p class="spacing__24"><?php echo $entrySection['description'] ?? ''; ?></p>

                        <?php if(!empty($entrySection['second_heading'])): ?>
                        <h3 class="f__h3__large spacing__40"><?php echo $entrySection['second_heading']; ?></h3>
                        <?php endif; ?>

                        <?php if(!empty($entrySection['points'])): ?>
                        <div class="display__flex">
                           <?php
                              $points = $entrySection['points'];
                              $halfCount = ceil(count($points) / 2);
                              $firstHalf = array_slice($points, 0, $halfCount);
                              $secondHalf = array_slice($points, $halfCount);
                           ?>

                           <div class="programs__wrap">
                              <ul class="experiment__list spacing__24">
                                 <?php $__currentLoopData = $firstHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <li><?php echo e($point); ?></li>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </ul>
                           </div>

                           <?php if(!empty($secondHalf)): ?>
                           <div class="programs__wrap">
                              <ul class="experiment__list spacing__24">
                                 <?php $__currentLoopData = $secondHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <li><?php echo e($point); ?></li>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </ul>
                           </div>
                           <?php endif; ?>
                        </div>
                        <?php endif; ?>
                     </div>

                     <div class="content__wid__645">
                        <?php if(!empty($entrySection['image'])): ?>
                        <div class="left__radius__img__box">
                           <img src="<?php echo e(asset('storage') .'/'. $entrySection['image']); ?>" alt="<?php echo e($entrySection['heading'] ?? 'Scholarship'); ?>" />
                        </div>
                        <?php endif; ?>
                     </div>
                  </div>
                  <?php endif; ?>

                  <!-- Eligibility Criteria Section -->
                  <?php if(!empty($eligibilityCriteria)): ?>
                  <h2 class="f__h2 spacing__80"><?php echo e($eligibilityCriteria['heading'] ?? 'Scholarship Eligibility Criteria'); ?></h2>

                  <?php if(!empty($eligibilityCriteria['sections'])): ?>
                     <?php $__currentLoopData = $eligibilityCriteria['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <h3 class="f__h3__large f90__font spacing__40"><?php echo e($section['title'] ?? ''); ?></h3>

                     <?php if(!empty($section['points'])): ?>
                     <div class="programs__wrap">
                        <ul class="experiment__list spacing__24">
                           <?php $__currentLoopData = $section['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <li><?php echo e($point); ?></li>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                     </div>
                     <?php endif; ?>

                     <?php if($index === 0 && !empty($eligibilityCriteria['notes'])): ?>
                     <!-- Notes Section - After First Section -->
                     <h3 class="f__h3__large spacing__24">Note:</h3>
                     <div class="programs__wrap">
                        <ul class="experiment__list spacing__24">
                           <?php $__currentLoopData = $eligibilityCriteria['notes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <li><?php echo e($note); ?></li>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                     </div>
                     <?php endif; ?>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php endif; ?>

                  <!-- Important Note -->
                  <?php if(!empty($eligibilityCriteria['important_note'])): ?>
                  <p class="black__para spacing__24"><?php echo e($eligibilityCriteria['important_note']); ?></p>
                  <?php endif; ?>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/scholarshipFinancial.blade.php ENDPATH**/ ?>
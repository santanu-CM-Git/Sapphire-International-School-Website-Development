<?php $__env->startSection('title', 'Sapphire International School | Admission Procedure'); ?>
<?php $__env->startSection('meta_description', 'Admission Procedure at Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['admission_procedure_banner']['title'] ?? 'Admission Procedure';
    $bannerImage = $page['admission_procedure_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 1)); // first two words
    $secondPart = implode(' ', array_slice($parts, 1)); // remaining words

    // Get content sections
    $contentBox2 = $page['admission_procedure_content_box_2'] ?? [];
    $pointBoxOne = $page['admission_procedure_point_box_one'] ?? [];
    $pointBoxTwo = $page['admission_procedure_point_box_two'] ?? [];
    $pointBoxThree = $page['admission_procedure_point_box_three'] ?? [];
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

                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Admission Procedure'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <!-- Main Content Section -->
                  <?php if(!empty($contentBox2)): ?>
                  <h2 class="f__h2"><?php echo e($contentBox2['title'] ?? 'Admission Procedure'); ?></h2>

                  <div class="two__col__wrap spacing__24">
                     <?php if(!empty($contentBox2['image'])): ?>
                     <div class="content__wid__450 spacing__bottom__90">
                        <div class="image__box__outer pos__sticky">
                           <div class="long__image__box">
                              <img src="<?php echo e(asset('storage') .'/'. $contentBox2['image']); ?>" alt="<?php echo e($contentBox2['title'] ?? 'Admission Procedure'); ?>" >

                              <div class="button__wrapp spacing__40">
                                 <a class="colored__btn" href="https://admissionsnoida.sapphireschool.in/" target="_blank"><i class="icon__box"><img src="<?php echo e(asset('assets/images/btn-arrow.svg')); ?> " alt=""></i>APPLY NOW</a>
                              </div>

                           </div>
                        </div>
                     </div>
                     <?php endif; ?>

                     <div class="content__wid__700">
                        <div class="programs__wrap">
                           <?php if(!empty($contentBox2['description'])): ?>
                           <div class="spacing__16">
                              <?php echo $contentBox2['description']; ?>

                           </div>
                           <?php endif; ?>

                           <?php if(!empty($contentBox2['points'])): ?>
                           <ul class="experiment__list spacing__16">
                              <?php $__currentLoopData = $contentBox2['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li><?php echo $point; ?></li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           </ul>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
                  <?php endif; ?>

                  <!-- Supporting Documents Section -->
                  <?php if(!empty($pointBoxOne)): ?>
                  <div class="purple__bg__color corner__radious__56 spacing__margin__40 padding__40">
                     <div class="inner__wrapp">
                        <h2 class="f__h2"><?php echo e($pointBoxOne['title'] ?? 'Supporting Documents'); ?></h2>
                        <div class="display__flex">
                           <?php if(!empty($pointBoxOne['points'])): ?>
                           <?php
                               $points = $pointBoxOne['points'];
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

                           <div class="content__wid__520 programs__wrap">
                              <ul class="experiment__list spacing__16">
                                 <?php $__currentLoopData = $secondHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <li><?php echo $point; ?></li>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </ul>
                           </div>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
                  <?php endif; ?>

                  <!-- Admission Formalities Section -->
                  <?php if(!empty($pointBoxTwo)): ?>
                  <h2 class="f__h2 spacing__80"><?php echo e($pointBoxTwo['title'] ?? 'Admission Formalities'); ?></h2>
                  <div class="programs__wrap">
                     <?php if(!empty($pointBoxTwo['points'])): ?>
                     <ul class="experiment__list spacing__16">
                        <?php $__currentLoopData = $pointBoxTwo['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo $point; ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </ul>
                     <?php endif; ?>
                  </div>
                  <?php endif; ?>

                  <!-- Competency Level Test Section -->
                  <?php if(!empty($pointBoxThree)): ?>

                  <?php
                            $points = $pointBoxThree['points'];
                            $pointsArray = array_values($points);
                            // dd($pointBoxThree['points']);
                  ?>

                  <div class="bg__content__wrapp full__wid__bg corner__radious__56 padding__40 spacing__margin__80">
                     <h2 class="f__h2 "><?php echo e($pointBoxThree['title'] ?? 'Competency Level Test'); ?></h2>
                     <p class="spacing__24"><?php echo e($pointsArray[0]); ?></p>
                     <div class="display__flex">
                        <?php if(!empty($pointBoxThree['points'])): ?>
                        <?php


                            // ✅ Remove the first element
                            array_shift($pointsArray);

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

                        <div class="content__wid__520 programs__wrap">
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

                  <div class="button__wrapp spacing__48">
                     <a class="colored__btn margin__auto" href="https://admissionsnoida.sapphireschool.in/" target="_blank"><i class="icon__box"><img src="assets/images/btn-arrow.svg" alt=""></i>APPLY NOW</a>
                  </div>

               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/admissionProcedure.blade.php ENDPATH**/ ?>
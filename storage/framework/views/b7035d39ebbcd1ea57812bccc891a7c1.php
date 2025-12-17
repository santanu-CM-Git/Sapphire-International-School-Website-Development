<?php $__env->startSection('title', 'Sapphire International School | Daycare Program'); ?>
<?php $__env->startSection('meta_description', 'Daycare Program of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['daycare_lagacy_banner']['title'] ?? 'Daycare Program';
    $bannerImage = $page['daycare_lagacy_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 1)); // first word
    $secondPart = implode(' ', array_slice($parts, 1)); // remaining words

    // Get content sections
    $daycareContent = $page['daycare_content_box'] ?? [];
    $daycareBox2One = $page['daycare_content_box_2_one'] ?? [];
    $daycareBox2Two = $page['daycare_content_box_2_two'] ?? [];
    $daycareBox2Three = $page['daycare_content_box_2_three'] ?? [];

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
                <li><a href="#">Admission</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Daycare'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  
                  <?php if(!empty($daycareContent['heading'])): ?>
                      <h2 class="f__h2"><?php echo e($daycareContent['heading']); ?></h2>
                  <?php endif; ?>

                  <?php if(!empty($daycareContent['description'])): ?>
                      <div class="spacing__12">
                          <?php echo $daycareContent['description']; ?>

                      </div>
                  <?php endif; ?>

                  
                  <?php if(!empty($daycareBox2One['title'])): ?>
                      <h3 class="f__h3__large spacing__56"><?php echo e($daycareBox2One['title']); ?></h3>
                  <?php endif; ?>

                  <div class="two__col__wrapp spacing__24">
                     <div class="content__wid__450">
                        <div class="more__long__img__box">
                           <?php if(!empty($daycareBox2One['image'])): ?>
                               <img src="<?php echo e(asset('storage') .'/'. $daycareBox2One['image']); ?>" alt="<?php echo e($daycareBox2One['title'] ?? 'Daycare'); ?>" />
                           <?php else: ?>
                               <img src="assets/images/hero-bg-1.jpg" alt="Daycare" />
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="content__wid__710">
                        <div class="programs__wrap">
                           <?php if(!empty($daycareBox2One['points']) && is_array($daycareBox2One['points'])): ?>
                               <ul class="experiment__list">
                                  <?php $__currentLoopData = $daycareBox2One['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                      <?php if(!empty($point)): ?>
                                          <li><?php echo e($point); ?></li>
                                      <?php endif; ?>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                               </ul>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>

                  
                  <?php if(!empty($daycareBox2One['description'])): ?>
                      <div class="black__para spacing__24">
                          <?php echo $daycareBox2One['description']; ?>

                      </div>
                  <?php endif; ?>

                  
                  <?php if(!empty($daycareBox2Two['title'])): ?>
                      <h2 class="f__h2 spacing__64"><?php echo e($daycareBox2Two['title']); ?></h2>
                  <?php endif; ?>

                  
                  <div class="bg__content__wrapp full__wid__bg corner__radious__left__top corner__radious__left__bottom spacing__margin__32 padding__40__wo__right__side">
                     <div class="content__with__bg__color full__wid__bg"></div>
                     <div class="two__col__wrapp">
                        <div class="content__wid__450">
                           <div class="mdl__height__image__box lng__image__box">
                              <?php if(!empty($daycareBox2Two['image'])): ?>
                                  <img src="<?php echo e(asset('storage') .'/'. $daycareBox2Two['image']); ?>" alt="Extended Day Care">
                              <?php else: ?>
                                  <img src="assets/images/e5cd0fe9b8e2ab944204b4984185bf07867d807d.png" alt="Extended Day Care">
                              <?php endif; ?>
                           </div>
                        </div>
                        <div class="content__wid__630">
                           <?php
                               // Extract title from description if it contains HTML bold tags
                               $description = $daycareBox2Two['description'] ?? '';
                               $title = '';

                               if (preg_match('/<b>(.*?)<\/b>/', $description, $matches)) {
                                   $title = $matches[1];
                                   $description = preg_replace('/<b>.*?<\/b>/', '', $description);
                               }
                           ?>

                           <?php if(!empty($title)): ?>
                               <h3 class="f__h3__large">Extended Day Care <span class="f__h3__small"><?php echo e(str_replace('Extended Day Care ', '', $title)); ?></span></h3>
                           <?php endif; ?>

                           <?php if(!empty($description)): ?>
                               <div class="spacing__24">
                                   <?php echo $description; ?>

                               </div>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>

                  
                  <div class="two__col__wrapp spacing__80">
                     <div class="content__wid__630">
                        <?php if(!empty($daycareBox2Three['title'])): ?>
                            <h3 class="f__h3__large padding__left__64"><?php echo e($daycareBox2Three['title']); ?></h3>
                        <?php endif; ?>

                        <?php if(!empty($daycareBox2Three['description'])): ?>
                            <div class="spacing__24 padding__left__64">
                                <?php echo $daycareBox2Three['description']; ?>

                            </div>
                        <?php endif; ?>
                     </div>
                     <div class="content__wid__450">
                        <div class="mdl__height__image__box lng__image__box">
                           <?php if(!empty($daycareBox2Three['image'])): ?>
                               <img src="<?php echo e(asset('storage') .'/'. $daycareBox2Three['image']); ?>" alt="<?php echo e($daycareBox2Three['title'] ?? 'Afterschool Day Care'); ?>">
                           <?php else: ?>
                               <img src="assets/images/image-91.png" alt="Afterschool Day Care">
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/dayCare.blade.php ENDPATH**/ ?>
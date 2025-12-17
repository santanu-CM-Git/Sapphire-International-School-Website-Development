<?php $__env->startSection('title', 'Sapphire International School | Vision, Mission & Core Values'); ?>
<?php $__env->startSection('meta_description', 'Vision, Mission & Core Values of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['corevalue_banner']['title'] ?? '';
    $titleParts = explode('&', $bannerTitle);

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
            <img src="<?php echo e(asset('storage') .'/'. $page['corevalue_banner']['image']); ?>" alt="" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small"><?php echo e($titleParts[0] ?? ''); ?></h2>
                        <h1 class="f__h1"><?php echo e($titleParts[1] ?? ''); ?></h1>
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
                <li><?php echo e($page['corevalue_banner']['title'] ?? ''); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp spacing__margin__64 global__sidebar__direction">
               <!-- Sidebar -->
                
                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Vision, Mission & Core Values'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


               <div class="inner__wrapp">
                  <div class="two__col__wrapp">
                     <div class="content__wid__645 content__wrap">
                        <h2 class="f__h2"><?php echo html_entity_decode($page['corevalue_image_content']['title'] ?? ''); ?></h2>
                        <p class="spacing__24"><?php echo html_entity_decode($page['corevalue_image_content']['description'] ?? ''); ?></p>


                        <?php if(isset($page['corevalue_image_content']['labels']) && is_array($page['corevalue_image_content']['labels'])): ?>
                            <?php $__currentLoopData = $page['corevalue_image_content']['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="header__icon__wrap spacing__32">
                                   <div class="heading__wrapp">
                                      <i class="icon__box">
                                          <?php if(!empty($label['icon'])): ?>
                                              <img src="<?php echo e(asset('storage/' . $label['icon'])); ?>" alt="" />
                                          <?php endif; ?>
                                      </i>
                                      <h3 class="f__h3"><?php echo e($label['title'] ?? ''); ?></h3>
                                   </div>
                                </div>
                                <?php if($index == 0): ?>
                                    <p class="spacing__24"><?php echo html_entity_decode($label['desc'] ?? ''); ?></p>
                                <?php else: ?>
                                    <div class="list__with__border spacing__24">
                                       <?php echo html_entity_decode($label['desc'] ?? ''); ?>

                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>




                     </div>
                     <div class="content__wid__450 content__wid__full">
                        <div class="single__image__box">
                           <img src="<?php echo e(asset('storage/' . ($page['corevalue_image_content']['image'] ?? ''))); ?>" alt="" />
                        </div>
                     </div>
                  </div>
                  <div class="content__wid__full spacing__margin__80">
                     <div class="purple__bg__color corner__radious__56">
                        <div class="image__box">
                           <img src="<?php echo e(asset('storage/' . ($page['corevalue_what_stand_for']['image'] ?? ''))); ?>" alt="" />
                        </div>
                        <div class="content__wid__570 content__wid__full">
                           <h2 class="f__h2"><?php echo html_entity_decode($page['corevalue_what_stand_for']['title'] ?? ''); ?></h2>
                           <p class="spacing__24"><?php echo html_entity_decode($page['corevalue_what_stand_for']['description'] ?? ''); ?></p>
                           <div class="list__both__side spacing__32">
                              <ul class="li__1">
                                  <?php if(isset($page['corevalue_what_stand_for']['values']) && is_array($page['corevalue_what_stand_for']['values'])): ?>
                                      <?php $__currentLoopData = array_slice($page['corevalue_what_stand_for']['values'], 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="f__h4">
                                                <i class="icon__box">
                                                    <?php if(!empty($value['icon'])): ?>
                                                        <img src="<?php echo e(asset('storage/'.$value['icon'])); ?>" alt="" />
                                                    <?php endif; ?>
                                                </i>
                                                <?php echo e(strtoupper($value['title'] ?? '')); ?>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  <?php endif; ?>
                              </ul>
                              <ul class="li__2">
                                  <?php if(isset($page['corevalue_what_stand_for']['values']) && is_array($page['corevalue_what_stand_for']['values'])): ?>
                                      <?php $__currentLoopData = array_slice($page['corevalue_what_stand_for']['values'], 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="f__h4">
                                                <i class="icon__box">
                                                    <?php if(!empty($value['icon'])): ?>
                                                        <img src="<?php echo e(asset('storage/'.$value['icon'])); ?>" alt="" />
                                                    <?php endif; ?>
                                                </i>
                                                <?php echo e(strtoupper($value['title'] ?? '')); ?>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  <?php endif; ?>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>





    <?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/ourCoreValues.blade.php ENDPATH**/ ?>
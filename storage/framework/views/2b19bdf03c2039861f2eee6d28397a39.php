<?php $__env->startSection('title', 'Sapphire International School | Withdrawal & TC'); ?>
<?php $__env->startSection('meta_description', 'Withdrawal & TC of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['withdrawl_transfer_banner']['title'] ?? 'Withdrawal & TC';
    $bannerImage = $page['withdrawl_transfer_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $withdrawalRules = $page['withdrawl_transfer_rules'] ?? [];
    $transferCertificate = $page['transfer_certificate'] ?? [];
?>

<?php $__env->startSection('content'); ?>
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <?php if(!empty($bannerImage)): ?>
        <div class="image__box">
            <img src="<?php echo e(asset('storage') .'/'. $bannerImage); ?>" alt="<?php echo e($bannerTitle); ?>" />
        </div>
        <?php endif; ?>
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
                 <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Withdrawal & TC'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                
                  <!-- Withdrawal Rules Section -->
                  <?php if(!empty($withdrawalRules)): ?>
                  <h2 class="f__h2"><?php echo e($withdrawalRules['heading'] ?? ''); ?></h2>

                  <?php if(!empty($withdrawalRules['sections'])): ?>
                     <?php $__currentLoopData = $withdrawalRules['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <h3 class="f__h3__large f90__font spacing__24"><?php echo e($section['title'] ?? ''); ?></h3>

                     <?php if(!empty($section['points'])): ?>
                     <div class="programs__wrap">
                        <ul class="experiment__list spacing__16">
                           <?php $__currentLoopData = $section['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <li><?php echo $point; ?></li>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                     </div>
                     <?php endif; ?>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php endif; ?>
                  <?php endif; ?>

                  <!-- Transfer Certificate Section -->
                  <?php if(!empty($transferCertificate) && !empty($transferCertificate['certificates'])): ?>
                  <div class="bg__content__wrapp full__wid__bg corner__radious__56 padding__40 spacing__margin__80">
                     <?php $__currentLoopData = $transferCertificate['certificates']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $certificate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <h3 class="f__h3__large f90__font <?php echo e(!$loop->first ? 'spacing__24' : ''); ?>"><?php echo e($certificate['title'] ?? ''); ?></h3>
                     <?php if(!empty($certificate['url'])): ?>
                     <a href="<?php echo e($certificate['url']); ?>" class="underlined__anchor spacing__16"><?php echo e($certificate['url']); ?></a>
                     <?php endif; ?>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/withdrawlTc.blade.php ENDPATH**/ ?>
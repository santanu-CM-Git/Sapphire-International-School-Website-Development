<?php $__env->startSection('title', 'Sapphire International School | Parent as Partners'); ?>
<?php $__env->startSection('meta_description', 'Parent as Partners of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $bannerTitle = $page['parent_partners_banner']['title'] ?? 'Parent as Partners';
    $bannerImage = $page['parent_partners_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get content sections
    $parentPartnersContent = $page['parent_partners_content_box_3'] ?? [];
    $nepContent = $page['parent_partners_content_grid'] ?? [];
    $partnershipWays = $page['parent_partners_image_content_grid'] ?? [];
    $communityPartnership = $page['parent_partners_point_box'] ?? [];
    $collaborations = $page['parent_partners_collaboration'] ?? [];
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
                <li><a href="#">Parent's Corner</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">
                 <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Parent as Partners'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div class="inner__wrapp">
                    <!-- Main Content Section -->
                    <?php if(!empty($parentPartnersContent)): ?>
                    <h2 class="f__h2"><?php echo e($parentPartnersContent['title'] ?? 'Parent As Partners'); ?></h2>
                    <p class="spacing__24"><?php echo $parentPartnersContent['description'] ?? ''; ?></p>

                    <?php if(!empty($parentPartnersContent['subtitle'])): ?>
                    <h3 class="f__h3__large f90__font spacing__24"><?php echo e($parentPartnersContent['subtitle']); ?></h3>
                    <?php endif; ?>

                    <?php if(!empty($parentPartnersContent['points']) && isset($parentPartnersContent['points'][0]) && $parentPartnersContent['points'][0] !== NULL): ?>
                    <div class="programs__wrap">
                        <ul class="experiment__list spacing__24">
                            <?php $__currentLoopData = $parentPartnersContent['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($point); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <!-- NEP Section -->
                    <?php if(!empty($nepContent)): ?>
                    <h2 class="f__h2"><?php echo e($nepContent['title'] ?? ''); ?></h2>
                    <p class="spacing__16"><?php echo $nepContent['description'] ?? ''; ?></p>

                    <?php if(!empty($nepContent['items'])): ?>
                    <div class="policy__card__wrap spacing__24">
                        <?php $__currentLoopData = $nepContent['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="policy__card">
                            <?php if(!empty($item['image'])): ?>
                            <i class="icon__box">
                                <img src="<?php echo e(asset('storage') .'/'. $item['image']); ?>" alt="<?php echo e($item['title'] ?? ''); ?>" />
                            </i>
                            <?php endif; ?>
                            <h3 class="spacing__20"><?php echo e($item['title'] ?? ''); ?></h3>
                            <p class="spacing__16"><?php echo $item['description'] ?? ''; ?></p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <!-- Partnership Ways Section -->
                    <?php if(!empty($partnershipWays)): ?>
                    <h2 class="f__h2 spacing__64"><?php echo e($partnershipWays['title'] ?? ''); ?></h2>

                    <?php if(!empty($partnershipWays['items'])): ?>
                    <div class="idea__card__wrap spacing__40">
                        <?php $__currentLoopData = $partnershipWays['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="idea__card">
                            <?php if(!empty($item['image'])): ?>
                            <div class="img__box">
                                <img src="<?php echo e(asset('storage') .'/'. $item['image']); ?>" alt="<?php echo e($item['title'] ?? ''); ?>" />
                            </div>
                            <?php endif; ?>
                            <h3 class="spacing__24"><?php echo e($item['title'] ?? ''); ?></h3>
                            <p class="spacing__16"><?php echo $item['description'] ?? ''; ?></p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <!-- Community Partnership Section -->
                    <?php if(!empty($communityPartnership)): ?>
                    <h2 class="f__h2 spacing__40"><?php echo e($communityPartnership['title'] ?? ''); ?></h2>

                    <?php if(!empty($communityPartnership['points'])): ?>
                    <div class="display__flex spacing__24">
                        <?php
                            $points = array_values($communityPartnership['points']);
                            $halfCount = ceil(count($points) / 2);
                            $firstHalf = array_slice($points, 0, $halfCount);
                            $secondHalf = array_slice($points, $halfCount);
                        ?>

                        <?php if(!empty($firstHalf) && isset($firstHalf[0]) && $firstHalf[0] !== NULL): ?>

                        <div class="content__wid__570 programs__wrap">
                            <ul class="experiment__list">
                                <?php $__currentLoopData = $firstHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($point); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($secondHalf) && isset($secondHalf[0]) && $secondHalf[0] !== NULL): ?>
                        <div class="content__wid__570 programs__wrap">
                            <ul class="experiment__list">
                                <?php $__currentLoopData = $secondHalf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($point); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                    </div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <!-- Collaborations Section -->
                    <?php if(!empty($collaborations)): ?>
                    <h2 class="f__h2 spacing__40"><?php echo e($collaborations['heading'] ?? ''); ?></h2>

                    <?php if(!empty($collaborations['items'])): ?>
                    <div class="collab__image__wrap spacing__32">
                        <?php $__currentLoopData = $collaborations['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="image__card">

                                <?php if(!empty($item['image'])): ?>
                                <div class="image__border">
                                    <div class="img__box">
                                        <img src="<?php echo e(asset('storage') .'/'. $item['image']); ?>" alt="<?php echo e($item['title'] ?? ''); ?>" />
                                    </div>
                                </div>
                                <?php endif; ?>

                            <h3 class="f__h3__xs spacing__04"><?php echo e($item['title'] ?? ''); ?></h3>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/parentPartners.blade.php ENDPATH**/ ?>
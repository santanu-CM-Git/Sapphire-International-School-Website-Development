<?php $__env->startSection('title', 'Sapphire International School | Message from our leaders'); ?>
<?php $__env->startSection('meta_description', 'Message from our leaders of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['leader_msg_banner']['title'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart = implode(' ', array_slice($parts, 0, 3)); // first 3 words
    $secondPart = $parts[3] ?? '';

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Legacy', 'url' => '#'],
        ['title' => 'Vision, Mission & Core Values', 'url' => '#'],
        ['title' => 'Why Sapphire', 'url' => '#'],
        ['title' => 'The Navigators', 'url' => '#'],
        ['title' => 'Awards & Accolades', 'url' => '#'],
    ];
?>

<?php $__env->startSection('content'); ?>
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="<?php echo e(asset('storage') . '/' . $page['leader_msg_banner']['image']); ?>" alt="" />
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
                <li><a href="#">ABOUT US</a></li>
                <li><?php echo e($page['leader_msg_banner']['title'] ?? ''); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <!-- Sidebar -->
                <?php echo $__env->make('frontend.components.sidebar', [
                    'items' => $page_menus,
                    'activeItem' => 'Message from Leaders',
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


                <div class="inner__wrapp">
                    <div class="navigator__tab__wrap">
                        <ul class="nav nav-tabs navigator__nav__tabs" id="myTab" role="tablist">
                            <?php $i=1; ?>
                            <?php $__currentLoopData = $page['leader_message_from_leader']['tabs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="nav-item nav__item" role="presentation">
                                    <button class="nav-link nav__link <?php if($i == 1): ?> active <?php endif; ?>"
                                        id="tab-<?php echo e($i); ?>" data-bs-toggle="tab"
                                        data-bs-target="#tab-pane-<?php echo e($i); ?>" type="button" role="tab"
                                        aria-controls="tab-pane-<?php echo e($i); ?>"
                                        aria-selected="<?php echo e($i == 1 ? 'true' : 'false'); ?>">
                                        <?php echo e($tab['name']); ?>

                                    </button>
                                </li>
                                <?php $i++; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>

                    <div class="tab-content tab__content accordion spacing__72" id="myTabContent">
                        <?php $a=1; ?>
                        <?php $__currentLoopData = $page['leader_message_from_leader']['tabs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="tab-pane tab__pane fade <?php if($a == 1): ?> show active <?php endif; ?> message__item"
                                
                                id="tab-pane-<?php echo e($a); ?>"
                                role="tabpanel"
                                aria-labelledby="tab-<?php echo e($a); ?>"
                                tabindex="0"
                                >

                                <h2 class="f__h2"><?php echo e($tab['name']); ?></h2>

                                <div class="two__col__wrapp spacing__64">
                                    <div class="image__box__outer content__wid__520 content__wid__full">
                                        <div class="image__box">
                                            <img src="<?php echo e(asset('storage/' . $tab['image'])); ?>" alt="<?php echo e($tab['name']); ?>" />
                                        </div>
                                        <h3 class="f__h3__large spacing__24"><?php echo e($tab['leader_name'] ?? ''); ?></h3>
                                        <p class="spacing__08"><?php echo e($tab['leader_position'] ?? ''); ?></p>
                                        <hr class="spacing__margin__16" />
                                    </div>


                                    <div class="content__wrap">
                                        <p class="body__copy__small"><?php echo $tab['description'] ?? ''; ?></p>
                                    </div>
                                </div>
                                <div class="full__wid__content spacing__24">
                                    <p class="spacing__24"><?php echo $tab['description_2'] ?? ''; ?></p>
                                </div>

                            </div>



                            <?php $a++; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>




            </div>
        </div>
    </div>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/leaderMessage.blade.php ENDPATH**/ ?>
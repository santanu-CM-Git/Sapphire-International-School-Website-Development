<?php $__env->startSection('title', 'Sapphire International School | Our Legacy'); ?>
<?php $__env->startSection('meta_description', 'Learn about the legacy and heritage of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['lagacy_banner']['title'] ?? '';
    $titleParts = explode(' ', $bannerTitle);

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
            <img src="<?php echo e(asset('storage') .'/'. $page['lagacy_banner']['image']); ?>" alt="" />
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
                <li><?php echo e($page['lagacy_banner']['title'] ?? ''); ?></li>
            </ul>
        </div>
    </div>

    <!-- Main Content Section -->
    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <!-- Sidebar -->
                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Legacy'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <!-- Main Content -->
                <div class="inner__wrapp">

                    <!-- First Content Section -->
                    <div class="two__col__wrapp">
                        <div class="content__wrap">
                            <h2 class="f__h2"><?php echo html_entity_decode($page['lagacy_image_content_1']['title'] ?? ''); ?></h2>
                            <p class="spacing__24"><?php echo html_entity_decode($page['lagacy_image_content_1']['description'] ?? ''); ?></p>

                            <?php $__currentLoopData = $page['lagacy_image_content_1']['labels'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="header__icon__wrap">
                                    <div class="heading__wrapp spacing__32">
                                        <?php if(isset($label['icon'])): ?>
                                            <i class="icon__box"><img src="<?php echo e(asset('storage').'/'.$label['icon']); ?>" alt=""></i>
                                        <?php endif; ?>
                                        <h3 class="f__h3"><?php echo html_entity_decode($label['title'] ?? ''); ?></h3>
                                    </div>
                                </div>
                                <p class="spacing__24"><?php echo html_entity_decode($label['desc'] ?? ''); ?></p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="content__wid__450 single__image__box">
                            <img src="<?php echo e(asset('storage').'/'.$page['lagacy_image_content_1']['image']); ?>" alt="" />
                        </div>
                    </div>

                    <!-- Second Content Section -->
                    <div class="two__col__wrapp spacing__80">
                        <div class="image__box__wrapp">
                            <img src="<?php echo e(asset('storage') .'/'. $page['lagacy_image_content_2']['image']); ?>" alt="" />
                        </div>
                        <div class="content__wid__690">
                            <h2 class="f__h2"><?php echo html_entity_decode($page['lagacy_image_content_2']['title'] ?? ''); ?></h2>
                            <p class="spacing__24"><?php echo html_entity_decode($page['lagacy_image_content_2']['description'] ?? ''); ?></p>
                        </div>
                    </div>

                    <!-- Third Content Section -->
                    <div class="two__col__wrapp spacing__80 flex__dir__row__rev">
                        <div class="single__image__box">
                            <img src="<?php echo e(asset('storage') .'/'. $page['lagacy_image_content_3']['image']); ?>" alt="" />
                        </div>
                        <div class="content__wid__690">
                            <h2 class="f__h2"><?php echo html_entity_decode($page['lagacy_image_content_3']['title'] ?? ''); ?></h2>
                            <p class="spacing__24"><?php echo html_entity_decode($page['lagacy_image_content_3']['description'] ?? ''); ?></p>
                        </div>
                    </div>

                    <!-- Fourth Content Section -->
                    <div class="two__col__wrapp align__center spacing__80">
                        <div class="image__box__wrapp">
                            <img src="<?php echo e(asset('storage') .'/'. $page['lagacy_image_content_4']['image']); ?>" alt="" />
                        </div>
                        <div class="content__wid__690">
                            <h2 class="f__h2"><?php echo html_entity_decode($page['lagacy_image_content_4']['title'] ?? ''); ?></h2>
                            <p class="spacing__24"><?php echo html_entity_decode($page['lagacy_image_content_4']['description'] ?? ''); ?></p>
                        </div>
                    </div>

                    <!-- Logo Section with Background -->
                    <div class="bg__content__wrapp full__wid__bg spacing__margin__90">
                        <div class="content__with__bg__color full__wid__bg"></div>
                        <div class="inner__wrapp">
                            <div class="two__col__wrapp">
                                <div class="content__wid__724">
                                    <h2 class="f__h2__medium content__wid__520">
                                        <?php echo html_entity_decode($page['lagacy_why_logo']['title'] ?? ''); ?>

                                    </h2>
                                    <p class="spacing__24"><?php echo html_entity_decode($page['lagacy_why_logo']['description'] ?? ''); ?></p>
                                </div>
                                <div class="sm__image__box">
                                    <img src="<?php echo e(asset('storage') .'/'. $page['lagacy_why_logo']['logo']); ?>" alt="">
                                </div>
                            </div>

                            <div class="content__wid__full">
                                <h3 class="f__h3__large text__secondary__color spacing__32">Why This Logo</h3>

                                <?php
    // Define Roman numerals for the first few items (you can extend if needed)
    $romanNumerals = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
?>

<?php $__currentLoopData = $page['lagacy_why_logo']['why_logo'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $whyLogo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="accordion accordion__color__bg spacing__margin__24" id="accordionExample">
        <div class="accordion-item accordion__item">
            <h2 class="accordion-header accordion__header">
                <button class="accordion-button accordion__button f__h3__medium <?php echo e($index > 0 ? 'collapsed' : ''); ?>"
                    type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse<?php echo e($index); ?>" aria-expanded="<?php echo e($index === 0 ? 'true' : 'false'); ?>"
                    aria-controls="collapse<?php echo e($index); ?>">
                    <span class="me-2"><?php echo e($romanNumerals[$index] ?? $index + 1); ?>.</span>
                    <?php echo html_entity_decode($whyLogo['title'] ?? ''); ?>

                </button>
            </h2>
            <div id="collapse<?php echo e($index); ?>" class="accordion-collapse collapse <?php echo e($index === 0 ? 'show' : ''); ?>"
                data-bs-parent="#accordionExample">
                <div class="accordion-body accordion__body spacing__24">
                    <ul class="list__main">
                        <li>
                            <?php echo html_entity_decode($whyLogo['description'] ?? ''); ?>

                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <h3 class="f__h3__large text__secondary__color spacing__margin__32">What It Represents</h3>
                                <h3 class="f__h3__small spacing__margin__16"><?php echo e($page['lagacy_why_logo']['title'] ?? ''); ?></h3>

                                <div class="list__both__side spacing__32">
                                    <?php $__currentLoopData = array_chunk($page['lagacy_why_logo']['represents'] ?? [], 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6">
                                            <ul class="list__main content__wid__full">
                                                <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $represent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><?php echo html_entity_decode($represent ?? ''); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legacy Image Section -->
                    <!-- <div class="content__wid__full spacing__80">
                        <h2 class="f__h2">Our Legacy</h2>
                        <div class="image__box__full spacing__40">
                            <img src="<?php echo e(asset('storage').'/'.$page['lagacy_image']['image']); ?>" alt="" />
                        </div>
                    </div> -->

                    <!-- Video Section -->
                    <!-- <div class="content__wid__full spacing__80">
                        <div class="video__box">
                            <div class="image__box__full">
                                <img src="<?php echo e(asset('storage').'/'.$page['lagacy_video']['video_overlay']); ?>" alt="">
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-8"
                                    class="video__btn"><i class="icon__box"><img
                                            src="<?php echo e(asset('frontend/assets/images/play-btn-white.svg')); ?>" alt="" /></i></a>
                            </div>
                        </div>
                    </div> -->

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/legacy.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'FAQ | Sapphire International School'); ?>
<?php $__env->startSection('meta_description', 'Frequently Asked Questions'); ?>

<?php $__env->startSection('content'); ?>

    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="<?php echo e(asset('frontend/assets/images/hero-bg-2.jpg')); ?>" alt="" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        
                        <h1 class="f__h1">Frequently Asked Questions</h1>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="<?php echo e(route('front.home')); ?>">Home</a></li>
                <li>FAQ</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="single__col__wrapp spacing__margin__64">
                <div class="inner__wrapp faq__wrapp">

                    <?php
                        $page = $faq_posts->first() ?? null;
                        $rawContent = data_get($page, 'content', []);
                        $content = is_array($rawContent) ? $rawContent : (json_decode($rawContent ?? '[]', true) ?: []);
                        $faqs = data_get($content, 'faq_section.items', []);

                    ?>

                    <?php if(!empty($faqs)): ?>
                        <div class="accordion" id="faqAccordion">
                            <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $headingId = 'faqHeading' . $index;
                                    $collapseId = 'faqCollapse' . $index;
                                    $title = data_get($faq, 'title', 'Untitled Question');
                                    // dd($title);
                                    $description = data_get($faq, 'description', '');
                                ?>
                                <div class="accordion accordion__color__bg spacing__margin__24" id="accordionExample">
                                    <div class="accordion-item accordion__item">
                                        <h2 class="accordion-header accordion__header">
                                            <button class="accordion-button accordion__button f__h3__medium <?php echo e($index > 0 ? 'collapsed' : ''); ?>"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse<?php echo e($index); ?>" aria-expanded="<?php echo e($index === 0 ? 'true' : 'false'); ?>"
                                                aria-controls="collapse<?php echo e($index); ?>">
                                                <?php echo html_entity_decode($title ?? ''); ?>

                                            </button>
                                        </h2>
                                        <div id="collapse<?php echo e($index); ?>" class="accordion-collapse collapse <?php echo e($index === 0 ? 'show' : ''); ?>"
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body accordion__body spacing__24">
                                                <ul class="list__main">
                                                    <li>
                                                        <?php echo html_entity_decode($description ?? ''); ?>

                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-5">
                            <h2 class="f__h2 spacing__24">No FAQs Found</h2>
                            <p class="body__copy__large spacing__32">Please check back later.</p>
                            <a href="<?php echo e(route('front.home')); ?>" class="btn btn__primary">
                                <span>Back to Home</span>
                                <i class="icon__box">
                                    <img src="<?php echo e(asset('frontend/assets/images/arrow-orange.svg')); ?>" alt="" />
                                </i>
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.body__container .faq__wrapp{max-width:unset;}

</style>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/faq/faq-list.blade.php ENDPATH**/ ?>
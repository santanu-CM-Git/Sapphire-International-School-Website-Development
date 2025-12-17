<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => '',
    'items' => [],
    'activeItem' => ''
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => '',
    'items' => [],
    'activeItem' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php if(count($items)): ?>
<div class="global__sidebar">
    <h2 class="f__h2__small sidebar__heading text__base__white"><?php echo e($menu_title ?? ''); ?></h2>
    <div class="sidebar__list">
        <ul>
            <?php
                $currentSlug = Request::segment(2); // Second segment is the page slug
                // Filter only active menu items and sort by order
                $activeSubMenus = $sub_menu->where('status', 'Active')->sortBy('order');
            ?>
            <?php $__currentLoopData = $activeSubMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    // Check if this item is active
                    $isActive = false;

                    // Compare with activeItem prop (passed from page)
                    if ($activeItem && str_replace(' ', '-', $item->title) === $activeItem) {
                        $isActive = true;
                    }

                    // Also check against current URL slug (segment 2)
                    if ($item->page_slug && $item->page_slug === $currentSlug) {
                        $isActive = true;
                    }
                ?>
                <li>
                    <?php $currentSchoolSlug = $school_slug ?? request()->segment(1); ?>
                    <a href="<?php echo e((!empty($item->page_slug) && $item->page_slug)
                            ? route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => $item->page_slug])
                            : ($item->url ?: '#')); ?>" class="<?php echo e($isActive ? 'active' : ''); ?>">
                        <?php echo e($item->title); ?>

                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
</div>
<?php endif; ?>
<?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/components/sidebar.blade.php ENDPATH**/ ?>
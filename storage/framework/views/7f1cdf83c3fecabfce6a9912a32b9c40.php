<?php

    $content0 = json_decode($contact_info0->content) ?? null;
    $content1 = json_decode($contact_info1->content) ?? null;
    $content2 = json_decode($contact_info2->content) ?? null;
// dd($content0[0]->map_iframe);
?>

<div class="pay__btn">
    <a href="https://wa.me/917065000381" class="whatsapp__button" target="_blank">
        <img src="<?php echo e(asset('assets/images/whatsapp-icon.svg')); ?>" alt="WhatsApp Icon" />
     </a>
      </div>

<?php
    $currentSchoolSlug = $school_slug ?? request()->segment(1);
    $activeTab = 'noida';
    if ($currentSchoolSlug === 'crossings-republik') {
        $activeTab = 'crossings';
    } elseif ($currentSchoolSlug === 'anand-vihar-delhi') {
        $activeTab = 'delhi';
    }
    $initialMap = '';
    if ($activeTab === 'noida') {
        $initialMap = $content0[0]->map_iframe ?? '';
    } elseif ($activeTab === 'crossings') {
        $initialMap = $content1[0]->map_iframe ?? '';
    } else {
        $initialMap = $content2[0]->map_iframe ?? '';
    }
?>

<?php if($contact_info): ?>
<div class="large__block">
    <div class="sapphire__address">
        <div class="map__wrap">
            <?php echo $initialMap; ?>

        </div>
        <div class="content__wrap">
            <div class="container">
                <div class="content__wrap__iner">
                    
                    <ul class="nav nav-pills nav__pills spacing__40" id="pills-tab" role="tablist">
                        <li class="nav-item nav__item" role="presentation">
                            <button class="nav-link nav__link <?php echo e($activeTab === 'noida' ? 'active' : ''); ?>" id="pills-noida-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-noida" type="button" role="tab"
                                aria-controls="pills-noida" aria-selected="<?php echo e($activeTab === 'noida' ? 'true' : 'false'); ?>"><?php echo e($content0[0]->name); ?></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                            <button class="nav-link nav__link <?php echo e($activeTab === 'crossings' ? 'active' : ''); ?>" id="pills-crossings-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-crossings" type="button" role="tab"
                                aria-controls="pills-crossings" aria-selected="<?php echo e($activeTab === 'crossings' ? 'true' : 'false'); ?>"><?php echo e($content1[0]->name); ?></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                            <button class="nav-link nav__link <?php echo e($activeTab === 'delhi' ? 'active' : ''); ?>" id="pills-delhi-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-delhi" type="button" role="tab"
                                aria-controls="pills-delhi" aria-selected="<?php echo e($activeTab === 'delhi' ? 'true' : 'false'); ?>"><?php echo e($content2[0]->name); ?></button>
                        </li>
                    </ul>
                    <div class="tab-content tab__content spacing__56" id="pills-tabContent">
                        <div class="tab-pane tab__pane fade <?php echo e($activeTab === 'noida' ? 'show active' : ''); ?>" id="pills-noida" role="tabpanel"
                            aria-labelledby="pills-noida-tab">
                            <ul>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/location-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">ADDRESS</p>
                                        <h3 class="f__h3__xs"><?php echo e($content0[0]->address); ?></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/call-icon-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">BUSINESS PHONE</p>
                                        <h3 class="f__h3__xs"><a href="tel:<?php echo e($content0[0]->phone); ?>"><?php echo e($content0[0]->phone); ?></a></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/email-icon-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">EMAIL ADDRESS</p>
                                        <h3 class="f__h3__xs"><a href="mailto:<?php echo e($content0[0]->email); ?>"><?php echo e($content0[0]->email); ?></a></h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane tab__pane fade <?php echo e($activeTab === 'crossings' ? 'show active' : ''); ?>" id="pills-crossings" role="tabpanel"
                            aria-labelledby="pills-crossings-tab">
                            <ul>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/location-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">ADDRESS</p>
                                        <h3 class="f__h3__xs"><?php echo e($content1[0]->address); ?></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/call-icon-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">BUSINESS PHONE</p>
                                        <h3 class="f__h3__xs"><a href="tel:+91-9650546546"><?php echo e($content1[0]->phone); ?></a></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/email-icon-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">EMAIL ADDRESS</p>
                                        <h3 class="f__h3__xs"><a href="mailto:<?php echo e($content1[0]->email); ?>"><?php echo e($content1[0]->email); ?></a></h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane tab__pane fade <?php echo e($activeTab === 'delhi' ? 'show active' : ''); ?>" id="pills-delhi" role="tabpanel"
                            aria-labelledby="pills-delhi-tab">
                            <ul>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/location-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">ADDRESS</p>
                                        <h3 class="f__h3__xs"><?php echo e($content2[0]->address); ?></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/call-icon-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">BUSINESS PHONE</p>
                                        <h3 class="f__h3__xs"><a href="tel:<?php echo e($content2[0]->phone); ?>"><?php echo e($content2[0]->phone); ?></a></h3>
                                    </div>
                                </li>
                                <li>
                                    <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/email-icon-small.svg')); ?>" alt="" /></i>
                                    <div class="contact__info__details">
                                        <p class="f__uppercase">EMAIL ADDRESS</p>
                                        <h3 class="f__h3__xs"><a href="mailto:<?php echo e($content2[0]->email); ?>"><?php echo e($content2[0]->email); ?></a></h3>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapContainer = document.querySelector('.map__wrap');
    const tabButtons = document.querySelectorAll('[data-bs-toggle="pill"]');

    // Store map data for each tab
    const mapData = {
        '#pills-noida': <?php echo json_encode($content0[0]->map_iframe ?? '', 15, 512) ?>,
        '#pills-crossings': <?php echo json_encode($content1[0]->map_iframe ?? '', 15, 512) ?>,
        '#pills-delhi': <?php echo json_encode($content2[0]->map_iframe ?? '', 15, 512) ?>
    };

    tabButtons.forEach(button => {
        button.addEventListener('shown.bs.tab', function(event) {
            const targetId = event.target.getAttribute('data-bs-target');
            const mapIframe = mapData[targetId];

            if (mapIframe && mapIframe.trim() !== '') {
                mapContainer.innerHTML = mapIframe;
            }
        });
    });
});
</script>
<?php endif; ?>
<?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/partials/map-section.blade.php ENDPATH**/ ?>
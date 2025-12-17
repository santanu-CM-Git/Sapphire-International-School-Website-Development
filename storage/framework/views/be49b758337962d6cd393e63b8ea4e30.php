<?php
    $content0 = json_decode($contact_info0->content) ?? null;
    $content1 = json_decode($contact_info1->content) ?? null;
    $content2 = json_decode($contact_info2->content) ?? null;
?>
<footer>
    <div class="container">
        <div class="footer__grid">
            <div class="footer__col">
                <div class="footer__brand">
                    <?php if(isset($settings['footer_logo']) && $settings['footer_logo']): ?>
                        <img src="<?php echo e(asset('storage/' . $settings['footer_logo'])); ?>" alt="Sapphire International School" />
                    <?php else: ?>
                        <img src="<?php echo e(asset('frontend/assets/images/logo-white.png')); ?>" alt="Sapphire International School" />
                    <?php endif; ?>
                </div>
                <p class="body__copy__small text__base__white content__wid__387 spacing__24 spacing__bottom__40">
                    <?php if(isset($settings['footer_about_text']) && $settings['footer_about_text']): ?>
                        <?php echo $settings['footer_about_text']; ?>

                    <?php endif; ?>
                </p>
                <div class="col__heading">
                    <h3 class="f__h4 text__base__white">Connect With Us</h3>
                </div>
                <ul class="socila__connects spacing__26">
                    <?php if(isset($settings['facebook_url']) && $settings['facebook_url']): ?>
                        <li><a href="<?php echo e($settings['facebook_url']); ?>" target="_blank" rel="noopener"><i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/facebook-white.svg')); ?>" alt="Facebook" /></i></a></li>
                    <?php endif; ?>
                    <?php if(isset($settings['linkedin_url']) && $settings['linkedin_url']): ?>
                        <li><a href="<?php echo e($settings['linkedin_url']); ?>" target="_blank" rel="noopener"><i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/linkedin-white.svg')); ?>" alt="LinkedIn" /></i></a></li>
                    <?php endif; ?>
                    <?php if(isset($settings['twitter_url']) && $settings['twitter_url']): ?>
                        <li><a href="<?php echo e($settings['twitter_url']); ?>" target="_blank" rel="noopener"><i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/twitterx-white.svg')); ?>" alt="Twitter/X" /></i></a></li>
                    <?php endif; ?>
                    <?php if(isset($settings['instagram_url']) && $settings['instagram_url']): ?>
                        <li><a href="<?php echo e($settings['instagram_url']); ?>" target="_blank" rel="noopener"><i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/instagram-white.svg')); ?>" alt="Instagram" /></i></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer__col">
                <div class="footer__col__inner">
                    <div class="footer__col__links">
                        <?php
                            $schoolSlug = $school_slug ?? request()->segment(1) ?? 'noida';
                            $isCrossings = $schoolSlug === 'crossings-republik';
                            $isAnand = $schoolSlug === 'anand-vihar-delhi';
                            
                            // Helper function to ensure array
                            $ensureArray = function($value) {
                                if (is_array($value)) {
                                    return $value;
                                }
                                if (is_string($value)) {
                                    $decoded = json_decode($value, true);
                                    return is_array($decoded) ? $decoded : [];
                                }
                                return [];
                            };
                            
                            if ($isCrossings) {
                                $quickLinksOne = $ensureArray($settings['quick_link_one_crossings'] ?? []);
                                $quickLinksTwo = $ensureArray($settings['quick_link_two_crossings'] ?? []);
                            } elseif ($isAnand) {
                                $quickLinksOne = $ensureArray($settings['quick_link_one_anand'] ?? []);
                                $quickLinksTwo = $ensureArray($settings['quick_link_two_anand'] ?? []);
                            } else {
                                // Default to Noida
                                $quickLinksOne = $ensureArray($settings['quick_link_one'] ?? []);
                                $quickLinksTwo = $ensureArray($settings['quick_link_two'] ?? []);
                            }
                        ?>
                        <?php if(count($quickLinksOne) > 0): ?>
                        <div class="links__wrap">
                            <div class="col__heading">
                                <h3 class="f__h4 text__base__white">Quick Links</h3>
                            </div>
                            <ul class="spacing__24">
                                <?php $__currentLoopData = $quickLinksOne; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(!empty($link['name']) && !empty($link['url'])): ?>
                                        <li><a href="<?php echo e($link['url']); ?>"><?php echo e($link['name']); ?></a></li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        <?php if(count($quickLinksTwo) > 0): ?>
                        <div class="links__wrap">
                            <div class="col__heading">
                                <h3 class="f__h4 text__base__white">Quick Links</h3>
                            </div>
                            <ul class="spacing__24">
                                <?php $__currentLoopData = $quickLinksTwo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(!empty($link['name']) && !empty($link['url'])): ?>
                                        <li><a href="<?php echo e($link['url']); ?>"><?php echo e($link['name']); ?></a></li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="footer__col">
                <div class="col__heading">
                    <h3 class="f__h4 text__base__white">Address</h3>
                </div>
                <ul class="address__wrap spacing__32">

                            <li>
                                <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/location-icon-orange.svg')); ?>" alt="" /></i>
                                <div class="contact__info__details">
                                    <h4 class="f__h4"><?php echo e($content0[0]->name); ?></h4>
                                    <p class="body__copy__small text__base__white"><?php echo e($content0[0]->address); ?></p>
                                    <p class="body__copy__small text__base__white"><a href="tel:<?php echo e($content0[0]->phone); ?>"><?php echo e($content0[0]->phone); ?></a>, <a href="mailto:<?php echo e($content0[0]->email); ?>"><?php echo e($content0[0]->email); ?></a></p>
                                </div>
                            </li>

                            <li>
                                <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/location-icon-orange.svg')); ?>" alt="" /></i>
                                <div class="contact__info__details">
                                    <h4 class="f__h4"><?php echo e($content1[0]->name); ?></h4>
                                    <p class="body__copy__small text__base__white"><?php echo e($content1[0]->address); ?></p>
                                    <p class="body__copy__small text__base__white"><a href="tel:<?php echo e($content1[0]->phone); ?>"><?php echo e($content1[0]->phone); ?></a>, <a href="mailto:<?php echo e($content1[0]->email); ?>"><?php echo e($content1[0]->email); ?></a></p>
                                </div>
                            </li>

                            <li>
                                <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/location-icon-orange.svg')); ?>" alt="" /></i>
                                <div class="contact__info__details">
                                    <h4 class="f__h4"><?php echo e($content2[0]->name); ?></h4>
                                    <p class="body__copy__small text__base__white"><?php echo e($content2[0]->address); ?></p>
                                    <p class="body__copy__small text__base__white"><a href="tel:<?php echo e($content2[0]->phone); ?>"><?php echo e($content2[0]->phone); ?></a>, <a href="mailto:<?php echo e($content2[0]->email); ?>"><?php echo e($content2[0]->email); ?></a></p>
                                </div>
                            </li>

                </ul>
            </div>
        </div>
        <div class="footer__bottom spacing__16 spacing__bottom__16">
            <p class="body__copy__small text__base__white f__uppercase">
                <?php if(isset($settings['copyright_text']) && $settings['copyright_text']): ?>
                    <?php echo e($settings['copyright_text']); ?>

                <?php else: ?>
                    Copyright © 2025 Sapphire International School. All Rights Reserved.
                <?php endif; ?>
            </p>
            <ul>
                <?php if(isset($settings['terms_conditions_url']) && $settings['terms_conditions_url']): ?>
                    <li><a href="<?php echo e($settings['terms_conditions_url']); ?>">Terms & Conditions</a></li>
                <?php endif; ?>
                <?php if(isset($settings['privacy_policy_url']) && $settings['privacy_policy_url']): ?>
                    <li><a href="<?php echo e($settings['privacy_policy_url']); ?>">Privacy Policy</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</footer>
<?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/partials/footer.blade.php ENDPATH**/ ?>
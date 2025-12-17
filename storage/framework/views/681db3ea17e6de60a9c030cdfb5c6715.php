<?php $__env->startSection('title', 'Sapphire International School | Home'); ?>
<?php $__env->startSection('meta_description', 'Sapphire International School'); ?>

<?php
    $page = $page->content;
?>

<?php $__env->startSection('content'); ?>


<div class="main__banner main__banner__border__rad">
   <div class="main__banner__inner">
      <div class="video__box">
         <?php if(isset($page['banner']['image'])): ?>
         <video autoplay="true" muted loop>
            <source src="<?php echo e(asset('storage/' . $page['banner']['image'])); ?>" type="video/mp4">
         </video>
         <?php else: ?>
         <video autoplay="true" muted>
            <source src="assets/images/sapphire-banner-video.mp4" type="video/mp4">
         </video>
         <?php endif; ?>
      </div>
   </div>
   <div class="bannre__content home__banner__content">
      <div class="container">
         <div class="bannre__content__inner__wrapp">
            <div class="content__wrap">
               <h1 class="f__h1"><?php echo e($page['banner']['title'] ?? 'A COMMUNITY OF EDUCATORS CREATING MEANINGFUL LEARNING FOR EVERY CHILD'); ?></h1>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="body__container spacing__bottom__80">
   
   <?php if(isset($page['welcome'])): ?>
   <div class="large__block spacing__80">
      <div class="container">
         <div class="two__col__wrapp">
            <div class="image__box">
               <div class="image__box__single">
                  <?php if(isset($page['welcome']['image'])): ?>
                  <img src="<?php echo e(asset('storage/' . $page['welcome']['image'])); ?>" alt="" />
                  <?php else: ?>
                  <img src="assets/images/body-bg.jpg" alt="" />
                  <?php endif; ?>
               </div>
               <div class="oberlap__image__box">
                  <?php if(isset($page['welcome']['sm_image'])): ?>
                  <img src="<?php echo e(asset('storage/' . $page['welcome']['sm_image'])); ?>" alt="" />
                  <?php else: ?>
                  <img src="assets/images/banner-bg-1.jpg" alt="" />
                  <?php endif; ?>
               </div>
            </div>
            <div class="content__wrap">
               <h2 class="f__h2"><?php echo e($page['welcome']['heading'] ?? 'A place where imagination thrives and innovation begins'); ?></h2>

               <?php if(isset($page['welcome']['label']) && is_array($page['welcome']['label'])): ?>
                  <?php $__currentLoopData = $page['welcome']['label']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <?php if($index == 0): ?>
                     <div class="header__icon__wrap spacing__32">
                        <div class="heading__wrapp">
                           <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow1.png')); ?>" alt="" /></i>
                           <h3 class="f__h3"><?php echo e($label['label'] ?? 'Our Vision'); ?></h3>
                        </div>
                     </div>
                     <p class="spacing__24"><?php echo e($label['details'] ?? 'To raise future-ready global citizens grounded in values who explore, enjoy and realize their potential'); ?></p>
                     <?php elseif($index == 1): ?>
                     <div class="header__icon__wrap spacing__32">
                        <div class="heading__wrapp">
                           <i class="icon__box"><img src="<?php echo e(asset('assets/images/rocket1.png')); ?>" alt="" /></i>
                           <h3 class="f__h3"><?php echo e($label['label'] ?? 'Our Mission'); ?></h3>
                        </div>
                     </div>
                     <div class="list__with__border spacing__24">
                        <ul>
                           <?php if(is_array($label['details'])): ?>
                              <?php $__currentLoopData = $label['details']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <li><?php echo $detail; ?></li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           <?php else: ?>
                              <li><?php echo $label['details']; ?></li>
                           <?php endif; ?>
                        </ul>
                     </div>
                     <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               <?php else: ?>
                  
                  <div class="header__icon__wrap spacing__32">
                     <div class="heading__wrapp">
                        <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow.svg')); ?>" alt="" /></i>
                        <h3 class="f__h3">Our Vision</h3>
                     </div>
                  </div>
                  <p class="spacing__24">To raise future-ready global citizens grounded in values who explore, enjoy and realize their potential</p>
                  <div class="header__icon__wrap spacing__32">
                     <div class="heading__wrapp">
                        <i class="icon__box"><img src="<?php echo e(asset('assets/images/rocket.svg')); ?>" alt="" /></i>
                        <h3 class="f__h3">Our Mission</h3>
                     </div>
                  </div>
                  <div class="list__with__border spacing__24">
                     <ul>
                        <li>To offer a safe and caring environment for the happy and healthy growth of our learners.</li>
                        <li>To create a research-based robust curriculum supported by technology.</li>
                        <li>To have a dedicated and passionate faculty.</li>
                        <li>To make parents partners.</li>
                     </ul>
                  </div>
               <?php endif; ?>

               <?php if(isset($page['welcome']['content'])): ?>
                  <div class="spacing__24"><?php echo $page['welcome']['content']; ?></div>
               <?php endif; ?>
            </div>
         </div>
      </div>
   </div>
   <?php endif; ?>

   
   <div class="large__block spacing__64">
      <div class="block__inner block__inner__with__bg">
         <div class="container">
            <div class="facilities__wrap">
               <div class="content__wrap__inner__large">
                  <h2 class="f__h2 text__base__white content__wid__450"><?php echo e($page['education_facilities']['title'] ?? 'Providing World Class Education and Facilities'); ?></h2>
                  <?php if(isset($page['education_facilities']['description'])): ?>
                     <div class="spacing__24 text__base__white"><?php echo $page['education_facilities']['description']; ?></div>
                  <?php else: ?>
                     <p class="spacing__24 text__base__white">We are committed to delivering world-class education that blends academic excellence with holistic development. Our curriculum is designed to meet global standards while nurturing critical thinking, creativity, and character. Supported by state-of-the-art facilities, including smart classrooms, modern laboratories, libraries, and sports infrastructure, we create an environment where students can thrive intellectually, physically, and emotionally.</p>
                  <?php endif; ?>

                  <div id="slider__wrapp" class="slider__wrapp">
                     <?php if(isset($page['education_facilities']['facilities']) && is_array($page['education_facilities']['facilities'])): ?>
                        <?php $__currentLoopData = $page['education_facilities']['facilities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <?php if(isset($facility['icon'])): ?>
                              <img class="f__image__size corner__radius__32" src="<?php echo e(asset('storage/' . $facility['icon'])); ?>" alt="">
                              <?php else: ?>
                              <img class="f__image__size corner__radius__32" src="<?php echo e(asset('assets/images/facilities-icon.svg')); ?>" alt="">
                              <?php endif; ?>
                              <h3 class="f__h3__small text__center text__base__white f__uppercase"><?php echo e($facility['label'] ?? 'FACILITY'); ?></h3>
                           </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     <?php else: ?>
                        
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="<?php echo e(asset('assets/images/facilities-icon.svg')); ?>" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">SWIMMING POOL</h3>
                           </div>
                        </div>
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="<?php echo e(asset('assets/images/facilities-icon.svg')); ?>" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">LIBRARY</h3>
                           </div>
                        </div>
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="<?php echo e(asset('assets/images/facilities-icon.svg')); ?>" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">DRAMA STUDIO</h3>
                           </div>
                        </div>
                        <div class="slide-item slide__item">
                           <div class="image__box">
                              <img class="f__image__size corner__radius__32" src="<?php echo e(asset('assets/images/facilities-icon.svg')); ?>" alt="">
                              <h3 class="f__h3__small text__center text__base__white f__uppercase">GYM</h3>
                           </div>
                        </div>
                     <?php endif; ?>
                  </div>
               </div>

               <div class="content__wrap">
                  <?php if(isset($page['education_facilities']['stats']) && is_array($page['education_facilities']['stats'])): ?>
                     <?php $__currentLoopData = $page['education_facilities']['stats']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="<?php echo e($stat['number'] ?? '0'); ?>">0</span><span>+</span>
                        </div>
                        <?php if(isset($stat['description'])): ?>
                           <div class="text__base__white"><?php echo $stat['description']; ?></div>
                        <?php endif; ?>
                     </div>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php else: ?>
                     
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="4">0</span><span>+</span>
                        </div>
                        <p class="text__base__white">Sapphire School is a distinguished member of one of the finest educational systems set up in the </p>
                     </div>
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="16">0</span><span>+</span>
                        </div>
                        <p class="text__base__white">Sapphire School is a distinguished member of one of the finest educational systems set up in the </p>
                     </div>
                     <div class="l__block__card spacing__40">
                        <div class="data__counter__card">
                           <span class="counter" data-count="20">0</span><span>+</span>
                        </div>
                        <p class="text__base__white">Sapphire School is a distinguished member of one of the finest educational systems set up in the</p>
                     </div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>
   </div>

   
   <div class="large__block spacing__80">
      <div class="full__wid__bg spacing__72 spacing__bottom__72">
         <div class="container">
            <div class="two__col__heading">
               <h2 class="f__h2"><?php echo e($page['why_sapphire']['heading'] ?? 'WHY Sapphire International School?'); ?></h2>
            </div>
         </div>
         <div id="agenda" class="custom__slider">
            <div class="container">
               <div class="swiper__container why__sapphire__container spacing__48">
                  <div class="swiper-wrapper swiper__wrapper">
                     <?php if(isset($page['why_sapphire']['features']) && is_array($page['why_sapphire']['features'])): ?>
                        <?php $__currentLoopData = $page['why_sapphire']['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="swiper-slide swiper__slide">
                            <div class="two__col__wrapp">
                                <div class="img__content__card__list">
                                <div class="flip-card flip__card" tabIndex="0">
                                    <div class="flip-card-inner">
                                        <div class="flip-card-front flip__front">
                                            <div class="content__box">
                                            <div class="number__wrap"><?php echo e($feature['number'] ?? ''); ?></div>
                                            <h3 class="f__h3__medium"><?php echo e($feature['title'] ?? 'Feature Title'); ?></h3>
                                            <p class="body__copy__small spacing__24"><?php if(isset($feature['description'])): ?>
                                                <div class="body__copy__small spacing__24"><?php echo $feature['description']; ?></div>
                                             <?php endif; ?></p>
                                            </div>
                                        </div>
                                        <div class="flip-card-back flip__back" style="background-image: url('<?php echo e(asset('storage/' . $feature['image'])); ?>')"></div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>

                        
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     <?php else: ?>
                        
                        <div class="swiper-slide swiper__slide">
                           <div class="content__box">
                              <div class="number__wrap">01</div>
                              <h3 class="f__h3__medium">Holistic, Future-Ready Education</h3>
                              <p class="body__copy__small spacing__24">Sapphire International School offers a balanced blend of academics, values, and life skills, preparing students to thrive in a global, ever-changing world with confidence and competence.</p>
                           </div>
                        </div>
                        <div class="swiper-slide swiper__slide">
                           <div class="image__box"><img src="<?php echo e(asset('assets/images/banner-bg-1.jpg')); ?>" alt="" /></div>
                        </div>
                        <div class="swiper-slide swiper__slide">
                           <div class="content__box">
                              <div class="number__wrap">02</div>
                              <h3 class="f__h3__medium">World-Class Infrastructure</h3>
                              <p class="body__copy__small spacing__24">With state-of-the-art facilities and a safe, inclusive campus, the school provides an ideal environment where students can explore their potential and grow intellectually, emotionally, and socially.</p>
                           </div>
                        </div>
                        <div class="swiper-slide swiper__slide">
                           <div class="image__box"><img src="<?php echo e(asset('assets/images/banner-bg-1.jpg')); ?>" alt="" /></div>
                        </div>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   
   <div class="large__block spacing__80">
      <div class="curriculum__wrapp">
         <div class="container">
            <div class="two__col__wrapp">
               <div class="content__box">
                  <h2 class="f__h2"><?php echo e($page['curriculum']['title'] ?? 'Our Curriculum: Nurturing Minds, Shaping Futures'); ?></h2>

                  <ul class="nav nav-tabs curriculum__nav__tabs spacing__32" id="myTabHome" role="tablist">
                     <?php if(isset($page['curriculum']['levels']) && is_array($page['curriculum']['levels'])): ?>
                        <?php $__currentLoopData = $page['curriculum']['levels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link <?php echo e($index == 0 ? 'active' : ''); ?>" id="<?php echo e(Str::slug($level['tab_label'] ?? 'level-' . $index)); ?>-tab" data-bs-toggle="tab" data-bs-target="#<?php echo e(Str::slug($level['tab_label'] ?? 'level-' . $index)); ?>" type="button" role="tab" aria-controls="<?php echo e(Str::slug($level['tab_label'] ?? 'level-' . $index)); ?>" aria-selected="<?php echo e($index == 0 ? 'true' : 'false'); ?>">
                              <?php echo e(strtoupper($level['tab_label'] ?? 'Level')); ?><span><?php echo e($level['tab_sub'] ?? 'Age Range'); ?></span>
                           </button>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     <?php else: ?>
                        
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link active" id="eyfs-tab" data-bs-toggle="tab" data-bs-target="#eyfs" type="button" role="tab" aria-controls="eyfs" aria-selected="true">EYFS<span>Early Years to Grade II</span></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link" id="primary-tab" data-bs-toggle="tab" data-bs-target="#primary" type="button" role="tab" aria-controls="primary" aria-selected="false">PRIMARY<span>Grades III till Grade V</span></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link" id="middle-tab" data-bs-toggle="tab" data-bs-target="#middle" type="button" role="tab" aria-controls="middle" aria-selected="false">Middle<span>Grades VI till Grade VIII</span></button>
                        </li>
                        <li class="nav-item nav__item" role="presentation">
                           <button class="nav-link nav__link" id="secondery-tab" data-bs-toggle="tab" data-bs-target="#secondery" type="button" role="tab" aria-controls="secondery" aria-selected="false">SECONDARY<span>Grades IX to Grade XII</span></button>
                        </li>
                     <?php endif; ?>
                  </ul>

                  <div class="tab-content tab__content spacing__32" id="myTabContent">
                     <?php if(isset($page['curriculum']['levels']) && is_array($page['curriculum']['levels'])): ?>
                        <?php $__currentLoopData = $page['curriculum']['levels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="tab-pane tab__pane fade <?php echo e($index == 0 ? 'show active' : ''); ?>" id="<?php echo e(Str::slug($level['tab_label'] ?? 'level-' . $index)); ?>" role="tabpanel" aria-labelledby="<?php echo e(Str::slug($level['tab_label'] ?? 'level-' . $index)); ?>-tab">
                           <div class="content__box">
                              <?php if(isset($level['description'])): ?>
                                 <div class="body__copy__small"><?php echo $level['description']; ?></div>
                              <?php else: ?>
                                 <p class="body__copy__small">At Sapphire International School, our curriculum goes beyond textbooks — it's a dynamic blend of academic excellence, value-based learning, and real-world readiness.</p>
                              <?php endif; ?>

                              <!-- <?php if(isset($page['curriculum']['cta_text']) && isset($page['curriculum']['cta_link'])): ?>
                              <div class="button__wrapp spacing__48">
                                 <a href="<?php echo e($page['curriculum']['cta_link']); ?>"><span><?php echo e($page['curriculum']['cta_text']); ?><i class="icon__box"><img src="assets/images/arrow-black.svg" alt="" /></i></span></a>
                              </div>
                              <?php else: ?>
                              <div class="button__wrapp spacing__48">
                                 <a href="#"><span>ADMISSION OPEN 2025-2026<i class="icon__box"><img src="assets/images/arrow-black.svg" alt="" /></i></span></a>
                              </div>
                              <?php endif; ?> -->

                              <?php $currentSchoolSlug = $school_slug ?? request()->segment(1) ?? 'noida'; ?>
                              <div class="button__wrapp spacing__48">
                                 <a href="<?php echo e(route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => 'learning-stages'])); ?>#<?php echo e(Str::slug($level['tab_label'] ?? 'level-' . $index)); ?>" style="padding: 0px 20px; color: #fff;">View More<i class="icon__box"><img src="<?php echo e(asset('assets/images/btn-arrow.svg')); ?>" alt="" /></i></a>
                              </div>
                              
                           </div>
                           <div class="data__box">
                              <div class="data__box__inner">
                                 <div class="image__box">
                                    <?php if(isset($level['image'])): ?>
                                    <img src="<?php echo e(asset('storage/' . $level['image'])); ?>" alt="" />
                                    <?php else: ?>
                                    <img src="<?php echo e(asset('assets/images/sapphire-png-1.png')); ?>" alt="" />
                                    <?php endif; ?>
                                 </div>
                                 <h3 class="f__h2"><?php echo e(strtoupper($level['card_heading'] ?? $level['tab_label'] ?? 'Level')); ?></h3>
                                 <div class="age__group spacing__margin__32"><?php echo e($level['age_range'] ?? '03 - 05 Years Old'); ?></div>
                              </div>
                           </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     <?php else: ?>
                        
                        <div class="tab-pane tab__pane fade show active" id="eyfs" role="tabpanel" aria-labelledby="eyfs-tab">
                           <div class="content__box">
                              <p class="body__copy__small">At Sapphire International School, our curriculum goes beyond textbooks — it's a dynamic blend of academic excellence, value-based learning, and real-world readiness. Designed to meet global education standards, our program encourages curiosity, critical thinking, and creativity across all age groups.</p>
                              <div class="button__wrapp spacing__48">
                                 <a href="#"><span>ADMISSION OPEN 2025-2026<i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow-black.svg')); ?>" alt="" /></i></span></a>
                              </div>
                           </div>
                           <div class="data__box">
                              <div class="data__box__inner">
                                 <div class="image__box"><img src="<?php echo e(asset('assets/images/sapphire-png-1.png')); ?>" alt="" /></div>
                                 <h3 class="f__h2">EYFS</h3>
                                 <div class="age__group spacing__margin__32">03 - 05 Years Old</div>
                              </div>
                           </div>
                        </div>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   
   <div class="large__block spacing__80">
      <?php if(isset($page['gallery']['title']) || isset($page['gallery']['subtitle'])): ?>
         <div class="container spacing__bottom__48">
            <div class="heading__wrapp text__center">
               <?php if(isset($page['gallery']['title'])): ?>
                  <h2 class="f__h2"><?php echo e($page['gallery']['title']); ?></h2>
               <?php endif; ?>
               <?php if(isset($page['gallery']['subtitle'])): ?>
                  <p class="spacing__24"><?php echo e($page['gallery']['subtitle']); ?></p>
               <?php endif; ?>
            </div>
         </div>
      <?php endif; ?>
      <div class="swiper gallery__swiper spacing__48">
         <div class="swiper-wrapper swiper__wrapper">
            <?php if(isset($page['gallery']['images']) && is_array($page['gallery']['images'])): ?>
               <?php
                  $imageChunks = array_chunk($page['gallery']['images'], 2);
               ?>
               <?php $__currentLoopData = $imageChunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <div class="swiper-slide swiper__slide">
                  <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="image__box">
                     <a href="<?php echo e(asset('storage/' . $image)); ?>" data-fancybox="gallery">
                        <img src="<?php echo e(asset('storage/' . $image)); ?>" alt="">
                     </a>
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </div>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
               
               <div class="swiper-slide swiper__slide">
                  <div class="image__box">
                     <a href="assets/images/gallery-img-1.png" data-fancybox="gallery">
                     <img src="assets/images/gallery-img-1.png" alt="">
                     </a>
                  </div>
                  <div class="image__box">
                     <a href="assets/images/gallery-img-2.png" data-fancybox="gallery">
                     <img src="assets/images/gallery-img-2.png" alt="">
                     </a>
                  </div>
               </div>
               <div class="swiper-slide swiper__slide">
                  <div class="image__box">
                     <a href="assets/images/gallery-img-3.png" data-fancybox="gallery">
                     <img src="assets/images/gallery-img-3.png" alt="">
                     </a>
                  </div>
               </div>
            <?php endif; ?>
         </div>
         <div class="swiper-pagination"></div>
      </div>
   </div>

   
   <div class="large__block spacing__80">
      <div class="educators__community">
         <div class="container">
            <div class="two__col__wrapp">
               <div class="image__box">
                  <?php if(isset($page['community']['images'])): ?>
                  <img src="<?php echo e(asset('storage/' . $page['community']['images'])); ?>" alt="" />
                  <?php else: ?>
                  <img src="<?php echo e(asset('assets/images/values-1.png')); ?>" alt="" />
                  <?php endif; ?>
               </div>
               <div class="content__wrap">
                  <h2 class="f__h2 text__base__white"><?php echo e($page['community']['title'] ?? 'A Community of Educators Creating Meaningful Learning'); ?></h2>
                  <?php if(isset($page['community']['subtitle'])): ?>
                     <p class="spacing__24 text__base__white"><?php echo e($page['community']['subtitle']); ?></p>
                  <?php else: ?>
                     <p class="spacing__24 text__base__white">At Sapphire International School, we believe that education goes beyond textbooks. Our mission is to create a vibrant learning environment where every child is empowered to think critically, express creatively, and lead confidently.</p>
                  <?php endif; ?>
                  <?php if(isset($page['community']['description'])): ?>
                     <p class="spacing__24 text__base__white"><?php echo e($page['community']['description']); ?></p>
                  <?php else: ?>
                     <p class="spacing__24 text__base__white">Beginning as early as 18 months, our programs are designed to nurture curiosity and character through a blend of global teaching methodologies and Indian values. As students grow, they seamlessly progress into age-appropriate, inquiry-based learning guided by CBSE and international best practices—ensuring academic excellence and holistic development.</p>
                  <?php endif; ?>

                  <div class="button__wrapp spacing__64">
                     <?php if(isset($page['community']['link']) && isset($page['community']['link_text'])): ?>
                     <a href="<?php echo e($page['community']['link']); ?>"><i class="icon__box"><img src="<?php echo e(asset('assets/images/btn-arrow.svg')); ?>" alt=""></i><?php echo e($page['community']['link_text']); ?></a>
                     <?php else: ?>
                     <a href="#"><i class="icon__box"><img src="<?php echo e(asset('assets/images/btn-arrow.svg')); ?>" alt=""></i>ADMISSION OPEN 2025-2026</a>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   
   <div class="large__block spacing__80">
      <div class="collaboration__wrap">
         <div class="container">
            <div class="colored__heading">
               <h2 class="f__h2__medium text__center">Knowledge Partners</h2>
            </div>
            <div id="collaboration__wrapp" class="collaboration__wrapp spacing__40">
               <?php if(isset($page['collaborations']['logos']) && is_array($page['collaborations']['logos'])): ?>
                  <?php $__currentLoopData = $page['collaborations']['logos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $logo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="<?php echo e(asset('storage/' . $logo)); ?>" alt="">
                     </div>
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               <?php else: ?>
                  
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="assets/images/partner-logo-1.png" alt="">
                     </div>
                  </div>
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="assets/images/partner-logo-2.png" alt="">
                     </div>
                  </div>
                  <div class="slide-item slide__item">
                     <div class="image__box">
                        <img class="f__image__size corner__radius__32" src="assets/images/partner-logo-3.png" alt="">
                     </div>
                  </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
   </div>
         <div class="large__block spacing__80">
            <div class="parents__testimonials">
               <div class="container">
                  <div class="two__col__heading two__col__heading__full">
                     <h2 class="f__h2"><?php echo e($page['testimonials']['title'] ?? 'Hear From Our Parents'); ?></h2>
                     <div class="content__wrap">
                        <!-- <p class="body__copy__small">We believe that the voices of our parents are the true testament to our school's impact. Their feedback and experiences inspire us to continuously improve and provide the best environment for every child's growth.</p> -->
                     </div>
                  </div>
                  <div id="parents__testimonials__wrapp" class="parents__testimonials__wrapp spacing__48">
                     <?php if(isset($page['testimonials']['items']) && is_array($page['testimonials']['items'])): ?>
                        <?php $__currentLoopData = $page['testimonials']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php if(isset($testimonial['thumbnail'])): ?>
                        <div class="slide-item slide__item">
                           <div class="video__item__card">
                              <div class="image__box">
                                 <?php if(isset($testimonial['thumbnail'])): ?>
                                    <img src="<?php echo e(asset('storage/' . $testimonial['thumbnail'])); ?>" alt="<?php echo e($testimonial['name'] ?? 'Parent'); ?>" />
                                 <?php else: ?>
                                    <img src="<?php echo e(asset('assets/images/banner-bg-1.jpg')); ?>" alt="<?php echo e($testimonial['name'] ?? 'Parent'); ?>" />
                                 <?php endif; ?>
                              </div>

                              <?php if(isset($testimonial['thumbnail'])): ?>
                              <div class="item__content">
                                 <div class="item__footer">
                                    <h3 class="f__h3 text__base__white"><?php echo e($testimonial['name'] ?? 'Parent'); ?> <span><?php echo e($testimonial['relation'] ?? 'Parent'); ?></span></h3>
                                    <?php if(isset($testimonial['video_file'])): ?>
                                       <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#testimonialModal<?php echo e($index); ?>"><i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i></a>
                                    <?php else: ?>
                                       <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo e($index); ?>"><i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i></a>
                                    <?php endif; ?>
                                 </div>
                              </div>
                              <?php endif; ?>

                           </div>
                        </div>
                        <?php endif; ?>


                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     <?php else: ?>
                        
                        <div class="slide-item slide__item">
                           <div class="video__item__card">
                              <div class="image__box"><img src="<?php echo e(asset('assets/images/banner-bg-1.jpg')); ?>" alt="" /></div>
                              <div class="item__content">
                                 <div class="item__footer">
                                    <h3 class="f__h3 text__base__white">Mr. Junaid Khan <span>Parent</span></h3>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i></a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>


         <div class="large__block spacing__80">
            <div class="full__wid__bg students__testimonials spacing__72 spacing__bottom__72">
               <div class="container">
                  <div class="two__col__wrapp">
                     <div class="content__wrap">
                        <h2 class="f__h2"><?php echo e($page['voices']['title'] ?? 'Voices of Sapphire'); ?></h2>
                        <?php if(isset($page['voices']['description'])): ?>
                           <div class="spacing__24"><?php echo $page['voices']['description']; ?></div>
                        <?php else: ?>
                           <p class="spacing__24"><p>At Sapphire International School, we believe our students are the heart of everything we do. Their stories reflect the real impact of our learning environment, dedicated teachers, and holistic approach to education. Through their words, you'll discover how we inspire confidence, curiosity, and character every step of the way.</p>
                        <?php endif; ?>
                        <div class="button__wrapp spacing__48">
                           <?php $currentSchoolSlug = $school_slug ?? request()->segment(1) ?? 'noida'; ?>
                           <?php if(isset($page['voices']['cta_text'])): ?>
                              <a class="colored__btn" href="<?php echo e(route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => 'incredible-stories'])); ?>"><i class="icon__box"><img src="<?php echo e(asset('assets/images/btn-arrow.svg')); ?>" alt=""></i><?php echo e($page['voices']['cta_text']); ?></a>
                           <?php else: ?>
                              <a class="colored__btn" href="<?php echo e(route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => 'incredible-stories'])); ?>"><i class="icon__box"><img src="<?php echo e(asset('assets/images/btn-arrow.svg')); ?>" alt=""></i>READ MORE</a>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="swiper gallery__slider">
                        <div class="swiper-wrapper">
                           <?php if(isset($page['voices']['items']) && is_array($page['voices']['items'])): ?>
                              <?php $__currentLoopData = $page['voices']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $voice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <?php if(isset($voice['image'])): ?>


                              <div class="swiper-slide gallery__slide">
                                 <div class="gallery__slide__inner">
                                    <div class="image__box">
                                       <?php if(isset($voice['image'])): ?>
                                          <img src="<?php echo e(asset('storage/' . $voice['image'])); ?>" alt="<?php echo e($voice['name'] ?? 'Student'); ?>">
                                       <?php else: ?>
                                          <img src="<?php echo e(asset('assets/images/banner-bg-1.jpg')); ?>" alt="<?php echo e($voice['name'] ?? 'Student'); ?>">
                                       <?php endif; ?>
                                    </div>
                                    <div class="item__content">
                                       <div class="item__footer">
                                          <h3 class="f__h3 text__base__white"><?php echo e($voice['name'] ?? 'Student'); ?> <span><?php echo e($voice['designation'] ?? 'Student'); ?></span></h3>
                                          <?php if(isset($voice['video_file'])): ?>
                                             <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#voiceModal<?php echo e($index); ?>"><i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i></a>
                                          <?php else: ?>
                                             <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-voice<?php echo e($index); ?>"><i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i></a>
                                          <?php endif; ?>
                                       </div>
                                    </div>
                                 </div>
                              </div>

                              <?php endif; ?>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           <?php else: ?>
                              
                              <div class="swiper-slide gallery__slide">
                                 <div class="gallery__slide__inner">
                                    <div class="image__box">
                                       <img src="<?php echo e(asset('assets/images/banner-bg-1.jpg')); ?>" alt="">
                                    </div>
                                    <div class="item__content">
                                       <div class="item__footer">
                                          <h3 class="f__h3 text__base__white">Student Name <span>Student</span></h3>
                                          <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-3"><i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i></a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           <?php endif; ?>
                        </div>
                        <div class="swiper__actions">
                           <div class="swiper-pagination"></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="large__block spacing__80">
               <div class="sapphire__blog__wrap">
                  <div class="container">
                     <div class="two__col__wrapp">
                        <div class="event__wrapp">
                           <div class="heading__wrapp">
                              <h2 class="f__h2">Monthly Round Up</h2>
                              <div class="button__wrapp">
                                 
                              </div>
                           </div>
                           <div class="two__col__post__wrap spacing__48">
                              
                              
                              <?php if(isset($archive_events)): ?>
                                 <!-- Debug: Archive Events Data: <?php $__currentLoopData = $archive_events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo e($event->title); ?> (<?php echo e($event->event_date->format('Y-m-d')); ?>) <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> -->
                              <?php endif; ?>
                              <!-- Current Date: <?php echo e(now()->format('Y-m-d')); ?> -->
                              <?php if(isset($archive_events) && is_countable($archive_events) && count($archive_events) > 0): ?>
                                 <?php $__currentLoopData = $archive_events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="single__post">
                                       <a href="<?php echo e(route('event.details', $event->id)); ?>">
                                          <div class="image__box">
                                             <!-- <img src="<?php echo e($event->image ? asset($event->image) : 'assets/images/banner-bg-1.jpg'); ?>" alt="<?php echo e($event->title); ?>" /> -->
                                              <img src="<?php echo e($event->image ? asset('storage/' . $event->image) : 'assets/images/banner-bg-1.jpg'); ?>" alt="<?php echo e($event->title); ?>" />
                                          </div>
                                          <h3 class="f__h3__medium spacing__24"><?php echo e($event->title); ?></h3>
                                          <p class="spacing__12"><?php echo e(Str::limit(strip_tags($event->description), 150)); ?></p>
                                          <div class="post__footer spacing__margin__16 spacing__16">
                                             <div class="post__meta">
                                                <div class="category__item"><?php echo e($event->category); ?></div>
                                                <div class="date__item"><?php echo e($event->event_date->format('M d, Y')); ?></div>
                                             </div>
                                             <a href="<?php echo e(route('event.details', $event->id)); ?>">READ MORE <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow-orange.svg')); ?>" alt="" /></i></a>
                                          </div>
                                       </a>
                                    </div>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              <?php else: ?>
                                 <!-- Fallback to static content if no archive events -->
                                 <div class="single__post">
                                    <a href="#">
                                       <div class="image__box"><img src="<?php echo e(asset('assets/images/banner-bg-1.jpg')); ?>" alt="" /></div>
                                       <h3 class="f__h3__medium spacing__24">Entrepreneurial Mindset: Encouraging Innovation and Business Skills Development</h3>
                                       <p class="spacing__12">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                       <div class="post__footer spacing__margin__16 spacing__16">
                                          <div class="post__meta">
                                             <div class="category__item">Events</div>
                                             <div class="date__item">May 13, 2024</div>
                                          </div>
                                          <a href="#">READ MORE <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow-orange.svg')); ?>" alt="" /></i></a>
                                       </div>
                                    </a>
                                 </div>
                              <?php endif; ?>
                           </div>
                        </div>
                        <div class="events__list__outer">
                           <h2 class="f__h2">UPCOMING EVENTS</h2>
                           <div class="events__list spacing__margin__48">
                              <div class="two__col__heading two__col__heading__full">
                                 <h3 class="f__h3 text__base__white">UPCOMING EVENTS</h3>
                                 <a class="view__all__btn" href="#">View All</a>
                              </div>
                              <?php
                                 $grouped_events = collect();
                                 if(isset($upcoming_events) && is_countable($upcoming_events) && count($upcoming_events) > 0) {
                                    $grouped_events = $upcoming_events->groupBy(function($event) {
                                        return $event->event_date->format('Y-m-d');
                                    })->take(6);
                                 }
                              ?>
                              <?php if(isset($upcoming_events) && is_countable($upcoming_events) && count($upcoming_events) > 0 && $grouped_events->count() > 0): ?>
                                 <ul class="nav nav-tabs nav__tabs spacing__margin__20" id="myTab" role="tablist">
                                    <?php $__currentLoopData = $grouped_events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date_key => $events): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                       <?php $loop_index = $loop->index; ?>
                                       <li class="nav-item nav__item" role="presentation">
                                          <button class="nav-link nav__link <?php echo e($loop_index === 0 ? 'active' : ''); ?>"
                                                  id="date-<?php echo e($loop_index + 1); ?>"
                                                  data-bs-toggle="tab"
                                                  data-bs-target="#date-<?php echo e($loop_index + 1); ?>-pane"
                                                  type="button"
                                                  role="tab"
                                                  aria-controls="date-<?php echo e($loop_index + 1); ?>-pane"
                                                  aria-selected="<?php echo e($loop_index === 0 ? 'true' : 'false'); ?>">
                                             <?php echo e($events->first()->event_date->format('d')); ?>

                                             <span><?php echo e($events->first()->event_date->format('M')); ?></span>
                                          </button>
                                       </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 </ul>
                              <?php else: ?>
                                 <!-- Fallback to static tabs if no upcoming events -->
                                 <ul class="nav nav-tabs nav__tabs spacing__margin__20" id="myTab" role="tablist">
                                    <li class="nav-item nav__item" role="presentation">
                                       <button class="nav-link nav__link active" id="date-1" data-bs-toggle="tab" data-bs-target="#date-1-pane" type="button" role="tab" aria-controls="date-1-pane" aria-selected="true">20<span>May</span></button>
                                    </li>
                                    <li class="nav-item nav__item" role="presentation">
                                       <button class="nav-link nav__link" id="date-2" data-bs-toggle="tab" data-bs-target="#date-2-pane" type="button" role="tab" aria-controls="date-2-pane" aria-selected="false">21<span>May</span></button>
                                    </li>
                                 </ul>
                              <?php endif; ?>
                              <div class="tab-content tab__content spacing__4" id="myTabContent">
                                 <?php if(isset($upcoming_events) && is_countable($upcoming_events) && count($upcoming_events) > 0 && $grouped_events->count() > 0): ?>
                                    <?php $__currentLoopData = $grouped_events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date_key => $events): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                       <?php $loop_index = $loop->index; ?>
                                       <div class="tab-pane tab__pane fade <?php echo e($loop_index === 0 ? 'show active' : ''); ?>"
                                            id="date-<?php echo e($loop_index + 1); ?>-pane"
                                            role="tabpanel"
                                            aria-labelledby="date-<?php echo e($loop_index + 1); ?>"
                                            tabindex="0">
                                          <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                             <div class="event__item spacing__16 spacing__margin__20">
                                                <h3 class="f__h3__xs text__base__white"><?php echo e($event->title); ?></h3>
                                                <p class="spacing__8 text__base__white"><?php echo e(Str::limit(strip_tags($event->description), 200)); ?></p>
                                                <div class="btn__wrap spacing__16">
                                                   <a href="<?php echo e(route('event.details', $event->id)); ?>">READ MORE <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow-orange.svg')); ?>" alt="" /></i></a>
                                                </div>
                                             </div>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                       </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 <?php else: ?>
                                    <!-- Fallback to static content if no upcoming events -->
                                    <div class="tab-pane tab__pane fade show active" id="date-1-pane" role="tabpanel" aria-labelledby="date-1" tabindex="0">
                                       <div class="event__item spacing__16 spacing__margin__20">
                                          <h3 class="f__h3__xs text__base__white">Entrepreneurial Mindset: Encouraging Innovation and Business Skills Development</h3>
                                          <p class="spacing__8 text__base__white">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                          <div class="btn__wrap spacing__16">
                                             <a href="#">READ MORE <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow-orange.svg')); ?>" alt="" /></i></a>
                                          </div>
                                       </div>
                                    </div>
                                 <?php endif; ?>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

         </div>
      </div>


<?php if(isset($page['testimonials']['items']) && is_array($page['testimonials']['items'])): ?>
   <?php $__currentLoopData = $page['testimonials']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(isset($testimonial['video_file'])): ?>
      <!-- Modal <?php echo e($index); ?> -->
      <div class="modal fade" id="testimonialModal<?php echo e($index); ?>" tabindex="-1" aria-labelledby="testimonialModal<?php echo e($index); ?>Label" aria-hidden="true">
         <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="testimonialModal<?php echo e($index); ?>Label"><?php echo e($testimonial['name'] ?? 'Parent Testimonial'); ?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <video controls style="width: 100%; height: auto;">
                     <source src="<?php echo e(asset('storage/' . $testimonial['video_file'])); ?>" type="video/mp4">
                     Your browser does not support the video tag.
                  </video>
               </div>
            </div>
         </div>
      </div>
      <?php endif; ?>
   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>


<?php if(isset($page['voices']['items']) && is_array($page['voices']['items'])): ?>
   <?php $__currentLoopData = $page['voices']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $voice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(isset($voice['video_file'])): ?>
      <!-- Modal <?php echo e($index); ?> -->
      <div class="modal fade" id="voiceModal<?php echo e($index); ?>" tabindex="-1" aria-labelledby="voiceModal<?php echo e($index); ?>Label" aria-hidden="true">
         <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="voiceModal<?php echo e($index); ?>Label"><?php echo e($voice['name'] ?? 'Student Voice'); ?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <video controls style="width: 100%; height: auto;">
                     <source src="<?php echo e(asset('storage/' . $voice['video_file'])); ?>" type="video/mp4">
                     Your browser does not support the video tag.
                  </video>
               </div>
            </div>
         </div>
      </div>
      <?php endif; ?>
   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/home.blade.php ENDPATH**/ ?>
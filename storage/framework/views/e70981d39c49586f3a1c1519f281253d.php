<?php $__env->startSection('title', $page->title ?? 'Home'); ?>

<?php $__env->startSection('content'); ?>
 <?php $c = $page->content ?? []; ?>

 
 <?php $b = $c['ananad_vihar_home_banner'] ?? []; ?>
 <div class="main__banner__avd">
    <div class="main__banner__inner">
       <div class="image__box">
          <?php if(!empty($b['image'])): ?>
            <img src="<?php echo e(asset('storage/'.$b['image'])); ?>" alt="" />
          <?php else: ?>
            <img src="<?php echo e(asset('frontend/assets/images/avd/hero-bg.jpeg')); ?>" alt="" />
          <?php endif; ?>
       </div>
    </div>
    <div class="bannre__content home__banner__content">
       <div class="container">
          <div class="bannre__content__inner__wrapp">
             <div class="content__wrap">
                <h1 class="f__h1"><?php echo e($b['title'] ?? ' '); ?></h1>
             </div>
          </div>
       </div>
    </div>
 </div>

 <div class="body__container">
    <div class="large__block">
       <div class="practice__bg__wrap">
          <section id="vertical-tab">
             <div class="vertical-tab-wrapper">

                <?php $s2 = $c['ananad_vihar_home_section2'] ?? []; $items = $s2['items'] ?? []; ?>
                <div class="vertical-tab">
                   <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                   <?php $tabIndex = $idx + 1; ?>
                   <div id="Title-<?php echo e($tabIndex); ?>" class="each-tab <?php echo e($idx === 0 ? 'active' : ''); ?>" data-target="#Tab<?php echo e($tabIndex); ?>">
                      <div class="title">
                         <span><i class="icon__box">
                           <?php if(!empty($it['image'])): ?>
                             <img src="<?php echo e(asset('frontend/assets/images/avd/title-img' . $tabIndex . '.svg')); ?>" alt="" />
                           <?php endif; ?>
                         </i></span>
                         <?php echo nl2br(e($it['title'] ?? '')); ?>

                      </div>
                   </div>
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="vertical__tabcontent__wrap">
                   <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                   <?php $tabIndex = $idx + 1; ?>
                   <div id="Tab<?php echo e($tabIndex); ?>" class="vertical-tab-content <?php echo e($idx === 0 ? 'active' : ''); ?>">
                      <?php if(!empty($it['image'])): ?>
                        <img src="<?php echo e(asset('storage/'.$it['image'])); ?>" alt="" />
                      <?php endif; ?>
                   </div>
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
             </div>
          </section>
       </div>
       <div class="practice__bg">
          <div class="container">
            <h2 class="f__h1__small text__base__white"><?php echo e($s2['title'] ?? ''); ?></h2>
          </div>
       </div>
    </div>

    <div class="large__block spacing__80">
       <div class="container">
          <div class="steps__wrapp">
            <?php $pg = $c['ananad_vihar_home_programs_gallery'] ?? []; $pitems = $pg['items'] ?? []; ?>
            <h2 class="f__h2 text__center"><?php echo e($pg['title'] ?? ''); ?></h2>
            <?php if(!empty($pg['description'])): ?>
              <p class="spacing__16 text__center"><?php echo nl2br(e($pg['description'])); ?></p>
            <?php endif; ?>
             <div class="program__wrap spacing__48">
               <?php $__currentLoopData = $pitems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <div class="program__item">
                  <div class="item__wrapp">
                     <div class="image__box">
                        <?php if(!empty($pit['image'])): ?>
                          <img src="<?php echo e(asset('storage/'.$pit['image'])); ?>" alt="" />
                        <?php endif; ?>
                     </div>
                     <div class="item__footer">
                        <h3 class="f__h3__large text__base__white"><?php echo e($pit['title'] ?? ''); ?></h3>
                        <?php if(!empty($pit['years'])): ?>
                          <h4 class="f__h3 spacing__08"><?php echo e($pit['years']); ?></h4>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             </div>
          </div>
       </div>
    </div>

    <div class="large__block spacing__80">
       <div class="image__gallery__wrapp">
          <div class="image__gallery__avd">
            <?php $mg = $c['ananad_vihar_home_main_gallery'] ?? []; ?>
            <?php if(!empty($mg['image'])): ?>
              <img src="<?php echo e(asset('storage/'.$mg['image'])); ?>" alt="">
            <?php endif; ?>
            <div class="bg__content__wrap">
               <h2 class="f__h2 text__base__white text__center"><?php echo e($mg['title'] ?? ''); ?></h2>
            </div>
          </div>
       </div>
    </div>

    <div class="large__block">
       <div class="colored__bg">
          <div class="container">
            <?php $ts = $c['ananad_vihar_home_testimonial'] ?? []; $titems = $ts['items'] ?? []; ?>
            <h2 class="f__h2 spacing__64"><?php echo e($ts['title'] ?? ''); ?></h2>
            <?php if(!empty($ts['description'])): ?>
              <p class="spacing__16"><?php echo e($ts['description']); ?></p>
            <?php endif; ?>
            <div class="image__slider">
            <div id="img__slider__wrapp" class="img__slider__wrapp spacing__48">
               <?php $__currentLoopData = $titems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <div class="slide-item slide__item">
                  <div class="image__bg__wrap">
                     <div class="overlay__image">
                        <?php if(!empty($t['image'])): ?>
                          <img src="<?php echo e(asset('storage/'.$t['image'])); ?>" alt="">
                        <?php endif; ?>
                     </div>
                     <div class="image__bg__content">
                        <p><?php echo e($t['message'] ?? ''); ?></p>
                     </div>
                     <div class="item__footer">
                        <h3 class="f__h3 text__base__white">
                          <?php echo e($t['student_name'] ?? ''); ?>

                          <?php if(!empty($t['father_name'])): ?>
                            <span>Father Of <?php echo e($t['father_name']); ?></span>
                          <?php endif; ?>
                        </h3>
                        <i class="icon__box"><img src="<?php echo e(asset('frontend/assets/images/avd/Objects.svg')); ?>" alt=""></i>
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-<?php echo e($idx); ?>">
                                 <div class="white__bg__box">
                                    <i class="icon__box"><span><img src="<?php echo e(asset('frontend/assets/images/avd/play-icon.svg')); ?>" alt=""></span></i>
                                 </div>
                              </a>
                     </div>
                  </div>
               </div>

               <div class="modal modal__warp fade" id="exampleModal-<?php echo e($idx); ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal__dialog">
                     <div class="modal-content modal__content">
                        <button type="button" class="btn-close btn__close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="modal-body modal__body">
                           <iframe class="m__video" width="100%" src="https://www.youtube.com/embed/fowEEN1S4w8?si=8vlO9YOMBCpvZUEE" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                     </div>
                  </div>
               </div>

               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="slider__nav__wrap">
               <button class="slider-nav prev" type="button" aria-label="Previous">
                  <img src="<?php echo e(asset('frontend/assets/images/avd/left-arrow.svg')); ?>" alt="Previous">
               </button>
               <button class="slider-nav next" type="button" aria-label="Next">
                  <img src="<?php echo e(asset('frontend/assets/images/avd/right-arrow.svg')); ?>" alt="Next">
               </button>
            </div>
            </div>
          </div>
       </div>
    </div>

    <div class="large__block">
       <div class="container">
          <div class="heading__wrap spacing__80">
            <?php $ct = $c['ananad_vihar_home_counters'] ?? []; $clist = $ct['counters'] ?? []; ?>
            <h2 class="f__h2"><?php echo e($ct['title'] ?? ''); ?></h2>
            <?php if(!empty($ct['description'])): ?>
              <p><?php echo e($ct['description']); ?></p>
            <?php endif; ?>
          </div>
          <div class="counter__wrapp spacing__80">
            <?php $__currentLoopData = $clist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ci): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="counter__item">
               <h4 class="f__h4"><?php echo e($ci['title'] ?? ''); ?></h4>
               <h2 class="f__h2__big"><?php echo e($ci['head'] ?? ''); ?></h2>
               <?php if(!empty($ci['description'])): ?>
                 <p class="spacing__32"><?php echo e($ci['description']); ?></p>
               <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
       </div>
    </div>
 </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/ananad_vihar_home.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Sapphire International School | Learning Stages'); ?>
<?php $__env->startSection('meta_description', 'Learning Stages of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data
    $bannerTitle = $page['learning_stages_banner']['title'] ?? 'Learning Stages';
    $bannerImage = $page['learning_stages_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 1)); // first 2 words
    $secondPart = implode(' ', array_slice($parts, 1)); // remaining words

    // Get curriculum tabs
    $curriculumTabs = $page['curriculum']['tabs'] ?? [];
    
    // Default to first tab (hash will be handled by JavaScript on client-side)
    $activeTabIndex = 0;

    // Prepare sidebar items
    $sidebarItems = [
        ['title' => 'Learning Stages', 'url' => '#', 'active' => true],
        ['title' => 'Curriculum Pedagogy & assessment', 'url' => '#'],
        ['title' => 'Programs for Learner', 'url' => '#'],
        ['title' => 'The Safety & Security Concept', 'url' => '#'],
        ['title' => 'Infrastructure for Noida/CR/AV', 'url' => '#'],
        ['title' => 'Panchkosh', 'url' => '#']
    ];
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
                <li><a href="#">Student Life</a></li>
                <li><?php echo e($bannerTitle); ?></li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Learning Stages'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

               <div class="inner__wrapp">
                  <h2 class="f__h2">Our Curriculum: Nurturing Minds, Shaping Futures</h2>
                  <div class="curriculum__wrapp">
                     <div class="two__col__wrapp">
                        <div class="content__box">
                           <ul class="nav nav-tabs curriculum__nav__tabs spacing__32" id="myTab" role="tablist">
                              <?php $__currentLoopData = $curriculumTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <?php
                                    $tabId = strtolower(str_replace(' ', '-', $tab['title']));
                                    $isActive = $index === $activeTabIndex;
                                 ?>
                                 <li class="nav-item nav__item" role="presentation">
                                    <button class="nav-link nav__link <?php if($isActive): ?> active <?php endif; ?>"
                                            id="<?php echo e($tabId); ?>-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#<?php echo e($tabId); ?>"
                                            type="button"
                                            role="tab"
                                            aria-controls="<?php echo e($tabId); ?>"
                                            aria-selected="<?php if($isActive): ?> true <?php else: ?> false <?php endif; ?>"
                                            <?php if(!$isActive): ?> tabindex="-1" <?php endif; ?>>
                                       <?php echo e(strtoupper($tab['title'])); ?>

                                       <span><?php echo e($tab['subtitle']); ?></span>
                                    </button>
                                 </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           </ul>
                           <div class="tab-content tab__content spacing__32" id="myTabContent">
                              <?php $__currentLoopData = $curriculumTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <?php
                                    $tabId = strtolower(str_replace(' ', '-', $tab['title']));
                                    $isActive = $index === $activeTabIndex;
                                 ?>
                                 <div class="tab-pane tab__pane fade <?php if($isActive): ?> show active <?php endif; ?>"
                                      id="<?php echo e($tabId); ?>"
                                      role="tabpanel"
                                      aria-labelledby="<?php echo e($tabId); ?>-tab">
                                    <div class="two__col__wrapp">
                                       <div class="content__wid__full">
                                          <?php $__currentLoopData = $tab['contents']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contentIndex => $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                             <div class="content__box <?php if($contentIndex > 0): ?> spacing__32 <?php endif; ?>">
                                                <div class="header__icon__wrap">
                                                   <div class="tab__heading__wrapp">
                                                      <i class="icon__box">
                                                         <img src="<?php echo e(asset('storage') .'/'. $content['icon']); ?>" alt="<?php echo e($content['heading']); ?>" />
                                                      </i>
                                                      <h3 class="f__h3__large"><?php echo e($content['heading']); ?></h3>
                                                   </div>
                                                   <ul class="list__main spacing__24">
                                                      <?php $__currentLoopData = $content['subcontents']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcontent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                         <li>
                                                            <span><?php echo e($subcontent['heading']); ?> –</span>
                                                            <?php if(is_array($subcontent['text'])): ?>
                                                               <?php echo $subcontent['text'][0] ?? $subcontent['text']; ?>

                                                            <?php else: ?>
                                                               <?php echo $subcontent['text']; ?>

                                                            <?php endif; ?>
                                                         </li>
                                                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                   </ul>
                                                </div>
                                             </div>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                       </div>
                                       <div class="sm__height__img__box">
                                          <img src="<?php echo e(asset('storage') .'/'. $tab['image']); ?>" alt="<?php echo e($tab['title']); ?>" />
                                       </div>
                                    </div>

                                    <?php if(strtolower($tab['title']) === 'secondary' && isset($page['curriculum']['subject_table'])): ?>
                                       <div class="content__wid__full">
                                          <div class="table__wrapp table-responsive spacing__margin__80">
                                             <table class="table table-bordered">
                                                <thead class="text__center f__uppercase f__h3__medium">
                                                   <tr>
                                                      <th scope="col"></th>
                                                      <?php $__currentLoopData = $page['curriculum']['subject_table']['streams']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stream): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                         <th scope="col"><?php echo e($stream); ?></th>
                                                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                   </tr>
                                                </thead>
                                                <tbody class="text__center">
                                                   <?php $__currentLoopData = $page['curriculum']['subject_table']['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subjectGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                      <?php $rowCount = count($subjectGroup['options']); ?>
                                                      <?php $__currentLoopData = $subjectGroup['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optionIndex => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                         <tr>
                                                            <?php if($optionIndex === 0): ?>
                                                               <th scope="row" rowspan="<?php echo e($rowCount); ?>">
                                                                  <?php echo e($subjectGroup['label']); ?>

                                                                  <?php if(isset($subjectGroup['note'])): ?>
                                                                     <br><?php echo e($subjectGroup['note']); ?>

                                                                  <?php endif; ?>
                                                               </th>
                                                            <?php endif; ?>
                                                            <?php $__currentLoopData = $option; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                               <td><?php echo e($subject); ?></td>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                         </tr>
                                                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    <?php endif; ?>
                                 </div>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to activate tab based on hash
        function activateTabFromHash() {
            const hash = window.location.hash.substring(1); // Remove the # symbol
            if (hash) {
                // Find the tab button with matching target
                const tabButton = document.querySelector(`button[data-bs-target="#${hash}"]`);
                if (tabButton) {
                    // Use Bootstrap's tab API to show the tab
                    const tab = new bootstrap.Tab(tabButton);
                    tab.show();
                    
                    // Scroll to the tab section smoothly
                    setTimeout(function() {
                        const tabElement = document.getElementById(hash);
                        if (tabElement) {
                            tabElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }, 100);
                }
            }
        }

        // Activate tab on page load if hash exists
        activateTabFromHash();

        // Listen for hash changes (when user clicks on links with hash)
        window.addEventListener('hashchange', function() {
            activateTabFromHash();
        });

        // Also handle clicks on tab buttons to update URL hash
        const tabButtons = document.querySelectorAll('#myTab button[data-bs-toggle="tab"]');
        tabButtons.forEach(function(button) {
            button.addEventListener('shown.bs.tab', function(event) {
                const targetId = event.target.getAttribute('data-bs-target');
                if (targetId) {
                    const hash = targetId.substring(1); // Remove the # symbol
                    // Update URL hash without triggering scroll
                    if (window.history.replaceState) {
                        window.history.replaceState(null, null, '#' + hash);
                    } else {
                        window.location.hash = hash;
                    }
                }
            });
        });
    });
    </script>

    <?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/learningStages.blade.php ENDPATH**/ ?>
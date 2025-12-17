<?php $__env->startSection('title', 'Sapphire International School | Incredible Stories'); ?>
<?php $__env->startSection('meta_description', 'Incredible Stories of Sapphire International School'); ?>

<?php
    $page = $page->content;

    // Prepare banner data from JSON
    $storiesBanner = $page['stories_banner'] ?? [];
    $bannerTitle = ($storiesBanner['sub_title'] ?? 'Incredible') . ' ' . ($storiesBanner['main_title'] ?? 'Stories');
    $bannerImage = $storiesBanner['image'] ?? '';
    $bannerSubTitle = $storiesBanner['sub_title'] ?? 'Incredible Stories';
    $bannerMainTitle = $storiesBanner['main_title'] ?? 'Every Child a Leader';
    $bannerButtonText = $storiesBanner['button_text'] ?? 'Submit a Story';
    $bannerButtonLink = $storiesBanner['button_link'] ?? '#';
    $bannerShortDetails = $storiesBanner['short_details'] ?? '';
    $bannerVideoBlocks = $storiesBanner['blocks'] ?? [];

    // Get stories content
    $storiesContent = $page['stories_content_box_2'] ?? [];
    $contentTitle = $storiesContent['title'] ?? 'Incredible Stories';
    $contentDescription = $storiesContent['description'] ?? '';
    $contentImage = $storiesContent['image'] ?? '';

    // Get role models data
    $roleModels = $page['stories_role_model'] ?? [];
    $roleModelHeading = $roleModels['heading_tagline'] ?? 'Meet Our Roles Model';
    $roleModelDescription = $roleModels['description_tagline'] ?? '';
    $roleModelItems = $roleModels['stories_tagline'] ?? [];
?>

<?php $__env->startSection('content'); ?>
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="<?php echo e(asset('storage') .'/'. $bannerImage); ?>" alt="<?php echo e($bannerTitle); ?>" />
        </div>
        <div class="bannre__content banner__center">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp banner__story__center">
                    <div class="content__wrap">
                        <h2 class="f__h2__small text__center"><?php echo e($bannerSubTitle); ?></h2>
                        <h1 class="f__h1 text__center"><?php echo e($bannerMainTitle); ?></h1>
                        <?php if($bannerShortDetails): ?>
                            <p class="spacing__32 text__center"><?php echo e($bannerShortDetails); ?></p>
                        <?php endif; ?>
                        <div class="button__wrapp spacing__40">
                            <?php if(count($bannerVideoBlocks) > 0 && isset($bannerVideoBlocks[0]['video_link'])): ?>
                                <a class="colored__btn banner__btn" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#videoModal-0">
                                    Watch the Series<i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow.png')); ?>" alt="" style="width: 10px;"></i>
                                </a>
                            <?php else: ?>
                                <a class="colored__btn banner__btn" href="#">
                                    Watch the Series<i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow.png')); ?>" alt="" style="width: 10px;"></i>
                                </a>
                            <?php endif; ?>
                            <?php if($bannerButtonText && $bannerButtonLink): ?>
                                <a class="story__btn" href="<?php echo e($bannerButtonLink); ?>">
                                    <?php echo e($bannerButtonText); ?><i class="icon__box"><img src="<?php echo e(asset('assets/images/arw-icon.svg')); ?>" alt=""></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="#">Home</a></li>
                <li>Incredible Stories</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
        <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                <?php echo $__env->make('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Facilitators-Enablement'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


                <div class="inner__wrapp">
                    <div class="two__col__wrapp">
                        <div class="content__wid__570 content__wid__full">
                            <h2 class="f__h2"><?php echo e($contentTitle); ?></h2>
                            <?php if($contentDescription): ?>
                                <p class="spacing__24"><?php echo e($contentDescription); ?></p>
                            <?php endif; ?>
                            <div class="button__wrapp spacing__48">
                                <?php if(count($bannerVideoBlocks) > 0 && isset($bannerVideoBlocks[0]['video_link'])): ?>
                                    <a class="colored__btn" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#videoModal-0">
                                        <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow.png')); ?>" alt="" style="width: 10px;"></i>Watch the Series
                                    </a>
                                <?php else: ?>
                                    <a class="colored__btn" href="#">
                                        <i class="icon__box"><img src="<?php echo e(asset('assets/images/arrow.png')); ?>" alt="" style="width: 10px;"></i>Watch the Series
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if($contentImage): ?>
                            <div class="content__wid__500">
                                <div class="image__box">
                                    <img src="<?php echo e(asset('storage') .'/'. $contentImage); ?>" alt="<?php echo e($contentTitle); ?>" />
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="content__wid__500">
                                <div class="image__box">
                                    <img src="assets/images/values-1.png" alt="" />
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h2 class="f__h2 spacing__64">Featured Stories</h2>
                    <div class="featured__card__wrap spacing__40">
                        <?php if(isset($featured_stories) && count($featured_stories) > 0): ?>
                            <?php $__currentLoopData = $featured_stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="featured__card">
                                    <div class="img__box">
                                        <img src="<?php echo e($story->image ?? 'assets/images/ada5aa5a7319c28425647f6a50db59d9a73ae251(1).png'); ?>" alt="<?php echo e($story->title); ?>" />
                                    </div>
                                    <div class="content__box spacing__24">
                                        <h3 class="f__h3__medium"><?php echo e($story->title); ?></h3>
                                        <?php if($story->description): ?>
                                            <p class="spacing__12"><?php echo e(Str::limit(strip_tags($story->description), 100)); ?></p>
                                        <?php endif; ?>
                                        <div class="tag__wrap spacing__12">
                                            <div class="tag__item">Featured</div>
                                            <?php if($story->status === 'active'): ?>
                                                <div class="tag__item">Active</div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="spacing__24">
                                            <?php if($story->video): ?>
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#storyModal-<?php echo e($story->id); ?>">
                                                    <h4 class="f__h4">Watch Now</h4>
                                                    <i class="icon__box"><img src="<?php echo e(asset('assets/images/arw-icon.svg')); ?>" alt=""></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)">
                                                    <h4 class="f__h4">Read More</h4>
                                                    <i class="icon__box"><img src="<?php echo e(asset('assets/images/arw-icon.svg')); ?>" alt=""></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <!-- Fallback to static content if no featured stories -->
                            <div class="featured__card">
                                <div class="img__box">
                                    <img src="assets/images/ada5aa5a7319c28425647f6a50db59d9a73ae251(1).png" alt="" />
                                </div>
                                <div class="content__box spacing__24">
                                    <h3 class="f__h3__medium">From Quiet to Confident: Aarav's Journey</h3>
                                    <div class="tag__wrap spacing__12">
                                        <div class="tag__item">Empathy</div>
                                        <div class="tag__item">Excellence</div>
                                    </div>
                                    <div class="spacing__24">
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-10">
                                            <h4 class="f__h4">Watch Now</h4>
                                            <i class="icon__box"><img src="<?php echo e(asset('assets/images/arw-icon.svg')); ?>" alt=""></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h2 class="f__h2 spacing__80">Explore All Stories</h2>
                    <p class="spacing__16">Discover inspiring stories from our students, teachers, and community members that showcase the incredible journey of learning and growth at Sapphire International School.</p>
                    <div class="story__card__wrap spacing__40">
                        <?php if(isset($stories) && count($stories) > 0): ?>
                            <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="story__card">
                                    <?php if($story->video): ?>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#storyModal-<?php echo e($story->id); ?>">
                                    <?php else: ?>
                                        <a href="javascript:void(0)">
                                    <?php endif; ?>
                                        <div class="img__box">
                                            <img src="<?php echo e($story->image ?? 'assets/images/29a090c6fae6e504885c38532f12f89e74b57bd0.png'); ?>" alt="<?php echo e($story->title); ?>" />
                                        </div>
                                        <div class="content__box spacing__32">
                                            <div class="btn"><?php echo e($story->featured ? 'Featured' : 'Story'); ?></div>
                                            <h3 class="f__h3__medium"><?php echo e($story->title); ?></h3>
                                            <?php if($story->description): ?>
                                                <p class="spacing__12"><?php echo e(Str::limit(strip_tags($story->description), 150)); ?></p>
                                            <?php else: ?>
                                                <p class="spacing__12">Read more about this inspiring story from our school community.</p>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <!-- Fallback to static content if no stories -->
                            <div class="story__card">
                                <a href="#">
                                    <div class="img__box">
                                        <img src="assets/images/29a090c6fae6e504885c38532f12f89e74b57bd0.png" alt="" />
                                    </div>
                                    <div class="content__box spacing__32">
                                        <div class="btn">Leadership</div>
                                        <h3 class="f__h3__medium">International Day for Biological Diversity</h3>
                                        <p class="spacing__12">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                    </div>
                                </a>
                            </div>
                            <div class="story__card">
                                <a href="#">
                                    <div class="img__box">
                                        <img src="assets/images/29a090c6fae6e504885c38532f12f89e74b57bd0.png" alt="" />
                                    </div>
                                    <div class="content__box spacing__32">
                                        <div class="btn">Leadership</div>
                                        <h3 class="f__h3__medium">International Day for Biological Diversity</h3>
                                        <p class="spacing__12">In an ever-evolving global economy, fostering an entrepreneurial mindset is crucial for preparing students to meet future challenges with creativity and resilience. Sapphire School, recognized as a Schools in Noida, is leading the charge in cultivating these vital skills among its students.</p>
                                    </div>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Role Models Section - Now Dynamic -->
                    <h2 class="f__h2 spacing__80"><?php echo e($roleModelHeading); ?></h2>
                    <?php if($roleModelDescription): ?>
                        <p class="spacing__16"><?php echo e($roleModelDescription); ?></p>
                    <?php else: ?>
                        <p class="spacing__16">Lorem ipsum dolor sit amet, consectetur adipiscing elit. In semper a leo et viverra. Duis a mauris in massa imperdiet sollicitudin. Nulla interdum erat diam, vitae finibus nulla volutpat non.</p>
                    <?php endif; ?>

                    <div class="video__card__wrap spacing__48">
                        <?php if(count($roleModelItems) > 0): ?>
                            <?php $__currentLoopData = $roleModelItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $roleModel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="video__item__card">
                                    <div class="image__box">
                                        <img src="<?php echo e(asset('storage') .'/'. ($roleModel['image'] ?? 'assets/images/chairperson-1.png')); ?>" alt="<?php echo e($roleModel['title'] ?? ''); ?>" />
                                    </div>
                                    <div class="item__content">
                                        <div class="item__footer">
                                            <h3 class="f__h3 text__base__white">
                                                <?php echo e($roleModel['title'] ?? ''); ?>

                                                <?php if(isset($roleModel['tagline'])): ?>
                                                    <span><?php echo e($roleModel['tagline']); ?></span>
                                                <?php endif; ?>
                                            </h3>
                                            <?php if(isset($roleModel['video_url'])): ?>
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#roleModelModal-<?php echo e($index); ?>">
                                                    <i class="icon__box">
                                                        <span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span>
                                                    </i>
                                                </a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-<?php echo e($index + 11); ?>">
                                                    <i class="icon__box">
                                                        <span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span>
                                                    </i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <!-- Fallback to static content if no role model data -->
                            <div class="video__item__card">
                                <div class="image__box">
                                    <img src="assets/images/chairperson-1.png" alt="" />
                                </div>
                                <div class="item__content">
                                    <div class="item__footer">
                                        <h3 class="f__h3 text__base__white">Mr Jeevan Kumar Jain <span>Chairperson</span></h3>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-11">
                                            <i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="video__item__card">
                                <div class="image__box">
                                    <img src="assets/images/chairperson-1.png" alt="" />
                                </div>
                                <div class="item__content">
                                    <div class="item__footer">
                                        <h3 class="f__h3 text__base__white">Mr Jeevan Kumar Jain <span>Chairperson</span></h3>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal-11">
                                            <i class="icon__box"><span><img src="<?php echo e(asset('assets/images/play-icon.svg')); ?>" alt=""></span></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modals for Banner Videos -->
    <?php if(count($bannerVideoBlocks) > 0): ?>
        <?php $__currentLoopData = $bannerVideoBlocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $videoBlock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(isset($videoBlock['video_link'])): ?>
                <?php
                    // Extract YouTube video ID from URL
                    $videoUrl = $videoBlock['video_link'];
                    $videoId = '';
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $videoUrl, $matches)) {
                        $videoId = $matches[1];
                    }
                ?>
                <div class="modal fade" id="videoModal-<?php echo e($index); ?>" tabindex="-1" aria-labelledby="videoModalLabel-<?php echo e($index); ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="videoModalLabel-<?php echo e($index); ?>">Watch the Series</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <?php if($videoId): ?>
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/<?php echo e($videoId); ?>" title="YouTube video" allowfullscreen></iframe>
                                    </div>
                                <?php else: ?>
                                    <div class="p-4 text-center">
                                        <p>Video URL format not supported. <a href="<?php echo e($videoUrl); ?>" target="_blank">Click here to watch</a></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <!-- Video Modals for Role Model Videos -->
    <?php if(count($roleModelItems) > 0): ?>
        <?php $__currentLoopData = $roleModelItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $roleModel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(isset($roleModel['video_url'])): ?>
                <?php
                    // Extract YouTube video ID from URL
                    $videoUrl = $roleModel['video_url'];
                    $videoId = '';
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $videoUrl, $matches)) {
                        $videoId = $matches[1];
                    }
                ?>
                <div class="modal fade" id="roleModelModal-<?php echo e($index); ?>" tabindex="-1" aria-labelledby="roleModelModalLabel-<?php echo e($index); ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="roleModelModalLabel-<?php echo e($index); ?>"><?php echo e($roleModel['title'] ?? 'Role Model Video'); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <?php if($videoId): ?>
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/<?php echo e($videoId); ?>" title="YouTube video" allowfullscreen></iframe>
                                    </div>
                                <?php else: ?>
                                    <div class="p-4 text-center">
                                        <p>Video URL format not supported. <a href="<?php echo e($videoUrl); ?>" target="_blank">Click here to watch</a></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <!-- Video Modals for Story Videos -->
    <?php if(isset($stories) && count($stories) > 0): ?>
        <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($story->video): ?>
                <div class="modal fade" id="storyModal-<?php echo e($story->id); ?>" tabindex="-1" aria-labelledby="storyModalLabel-<?php echo e($story->id); ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="storyModalLabel-<?php echo e($story->id); ?>"><?php echo e($story->title); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="ratio ratio-16x9">
                                    <video controls style="width: 100%; height: 100%;">
                                        <source src="<?php echo e($story->video); ?>" type="video/mp4">
                                        <source src="<?php echo e($story->video); ?>" type="video/webm">
                                        <source src="<?php echo e($story->video); ?>" type="video/ogg">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <?php if($story->description): ?>
                                    <div class="p-4">
                                        <h6>Story Description:</h6>
                                        <p><?php echo e($story->description); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <!-- Video Modals for Featured Story Videos -->
    <?php if(isset($featured_stories) && count($featured_stories) > 0): ?>
        <?php $__currentLoopData = $featured_stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($story->video): ?>
                <div class="modal fade" id="storyModal-<?php echo e($story->id); ?>" tabindex="-1" aria-labelledby="storyModalLabel-<?php echo e($story->id); ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="storyModalLabel-<?php echo e($story->id); ?>"><?php echo e($story->title); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="ratio ratio-16x9">
                                    <video controls style="width: 100%; height: 100%;">
                                        <source src="<?php echo e($story->video); ?>" type="video/mp4">
                                        <source src="<?php echo e($story->video); ?>" type="video/webm">
                                        <source src="<?php echo e($story->video); ?>" type="video/ogg">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <?php if($story->description): ?>
                                    <div class="p-4">
                                        <h6>Story Description:</h6>
                                        <p><?php echo e($story->description); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\subhabrata\sapphire\4\resources\views/frontend/incredibleStories.blade.php ENDPATH**/ ?>
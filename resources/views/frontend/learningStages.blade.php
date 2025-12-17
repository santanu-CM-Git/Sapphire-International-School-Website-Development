@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Learning Stages')
@section('meta_description', 'Learning Stages of Sapphire International School')

@php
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
@endphp

@section('content')
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('storage') .'/'. $bannerImage }}" alt="{{ $bannerTitle }}" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small">{{ $firstPart }}</h2>
                        <h1 class="f__h1">{{ $secondPart }}</h1>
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
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Learning Stages'])

               <div class="inner__wrapp">
                  <h2 class="f__h2">Our Curriculum: Nurturing Minds, Shaping Futures</h2>
                  <div class="curriculum__wrapp">
                     <div class="two__col__wrapp">
                        <div class="content__box">
                           <ul class="nav nav-tabs curriculum__nav__tabs spacing__32" id="myTab" role="tablist">
                              @foreach($curriculumTabs as $index => $tab)
                                 @php
                                    $tabId = strtolower(str_replace(' ', '-', $tab['title']));
                                    $isActive = $index === $activeTabIndex;
                                 @endphp
                                 <li class="nav-item nav__item" role="presentation">
                                    <button class="nav-link nav__link @if($isActive) active @endif"
                                            id="{{ $tabId }}-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#{{ $tabId }}"
                                            type="button"
                                            role="tab"
                                            aria-controls="{{ $tabId }}"
                                            aria-selected="@if($isActive) true @else false @endif"
                                            @if(!$isActive) tabindex="-1" @endif>
                                       {{ strtoupper($tab['title']) }}
                                       <span>{{ $tab['subtitle'] }}</span>
                                    </button>
                                 </li>
                              @endforeach
                           </ul>
                           <div class="tab-content tab__content spacing__32" id="myTabContent">
                              @foreach($curriculumTabs as $index => $tab)
                                 @php
                                    $tabId = strtolower(str_replace(' ', '-', $tab['title']));
                                    $isActive = $index === $activeTabIndex;
                                 @endphp
                                 <div class="tab-pane tab__pane fade @if($isActive) show active @endif"
                                      id="{{ $tabId }}"
                                      role="tabpanel"
                                      aria-labelledby="{{ $tabId }}-tab">
                                    <div class="two__col__wrapp">
                                       <div class="content__wid__full">
                                          @foreach($tab['contents'] as $contentIndex => $content)
                                             <div class="content__box @if($contentIndex > 0) spacing__32 @endif">
                                                <div class="header__icon__wrap">
                                                   <div class="tab__heading__wrapp">
                                                      <i class="icon__box">
                                                         <img src="{{ asset('storage') .'/'. $content['icon'] }}" alt="{{ $content['heading'] }}" />
                                                      </i>
                                                      <h3 class="f__h3__large">{{ $content['heading'] }}</h3>
                                                   </div>
                                                   <ul class="list__main spacing__24">
                                                      @foreach($content['subcontents'] as $subcontent)
                                                         <li>
                                                            <span>{{ $subcontent['heading'] }} –</span>
                                                            @if(is_array($subcontent['text']))
                                                               {!! $subcontent['text'][0] ?? $subcontent['text'] !!}
                                                            @else
                                                               {!! $subcontent['text'] !!}
                                                            @endif
                                                         </li>
                                                      @endforeach
                                                   </ul>
                                                </div>
                                             </div>
                                          @endforeach
                                       </div>
                                       <div class="sm__height__img__box">
                                          <img src="{{ asset('storage') .'/'. $tab['image'] }}" alt="{{ $tab['title'] }}" />
                                       </div>
                                    </div>

                                    @if(strtolower($tab['title']) === 'secondary' && isset($page['curriculum']['subject_table']))
                                       <div class="content__wid__full">
                                          <div class="table__wrapp table-responsive spacing__margin__80">
                                             <table class="table table-bordered">
                                                <thead class="text__center f__uppercase f__h3__medium">
                                                   <tr>
                                                      <th scope="col"></th>
                                                      @foreach($page['curriculum']['subject_table']['streams'] as $stream)
                                                         <th scope="col">{{ $stream }}</th>
                                                      @endforeach
                                                   </tr>
                                                </thead>
                                                <tbody class="text__center">
                                                   @foreach($page['curriculum']['subject_table']['subjects'] as $subjectGroup)
                                                      @php $rowCount = count($subjectGroup['options']); @endphp
                                                      @foreach($subjectGroup['options'] as $optionIndex => $option)
                                                         <tr>
                                                            @if($optionIndex === 0)
                                                               <th scope="row" rowspan="{{ $rowCount }}">
                                                                  {{ $subjectGroup['label'] }}
                                                                  @if(isset($subjectGroup['note']))
                                                                     <br>{{ $subjectGroup['note'] }}
                                                                  @endif
                                                               </th>
                                                            @endif
                                                            @foreach($option as $subject)
                                                               <td>{{ $subject }}</td>
                                                            @endforeach
                                                         </tr>
                                                      @endforeach
                                                   @endforeach
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    @endif
                                 </div>
                              @endforeach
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

    @endsection
